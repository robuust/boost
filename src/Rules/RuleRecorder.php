<?php

namespace Robuust\Boost\Rules;

use Robuust\Boost\Sync\Changeset;

/**
 * Records a project rule the way Laravel Boost's `record-rule` tool does.
 *
 * Mirrors `Laravel\Boost\Rules\RuleRepository::write()`: a rule only joins a file
 * whose `paths:` is exactly its glob, otherwise it starts a new file named after
 * the glob's directories. The index is regenerated after every write, and a legacy
 * `craft_twig_rules` index is migrated first so no rule drops out of it.
 */
final class RuleRecorder
{
    private const MANAGED_DIRECTORY = RulesIndex::DIRECTORY.'/boost/';

    public function __construct(private readonly string $root)
    {
    }

    /**
     * Record a rule and return the rule file it was stored in, relative to the project root.
     *
     * @throws \InvalidArgumentException when the glob, title or note is empty
     */
    public function record(string $glob, string $title, string $note): string
    {
        $glob = $this->normalizeGlob($glob);
        $title = trim(str_replace(["\r\n", "\r", "\n"], ' ', $title));
        $note = trim($note);

        $missing = array_keys(array_filter(['glob' => $glob, 'title' => $title, 'note' => $note], static fn (string $value): bool => '' === $value));
        if ([] !== $missing) {
            throw new \InvalidArgumentException('A rule needs a non-empty glob, title, and note. Missing or empty: '.implode(', ', $missing).'.');
        }

        $planned = LegacyRules::migration($this->root);
        $files = array_values(array_filter(
            RulesIndex::ruleFiles($this->root, $planned),
            static fn (array $rule): bool => !str_starts_with($rule['file'], self::MANAGED_DIRECTORY),
        ));

        $target = null;
        foreach ($files as $rule) {
            if ($rule['paths'] === [$glob]) {
                $target = $rule['file'];

                break;
            }
        }

        if (null === $target) {
            $target = $this->uniqueFilePath($glob, array_column($files, 'file'));
            $contents = $this->frontmatter([$glob]).'# '.$this->headline(basename($target, '.md'));
        } else {
            $contents = $planned[$target] ?? (string) file_get_contents($this->root.'/'.$target);
        }

        $planned[$target] = rtrim($contents, "\n")."\n\n## ".$title."\n".$note."\n";

        $changes = new Changeset($this->root);
        foreach ($planned as $path => $content) {
            $changes->put($path, $content);
        }
        $changes->put(RulesIndex::INDEX, RulesIndex::render($this->root, $planned));
        $changes->apply();

        return $target;
    }

    /**
     * Trim the glob and strip an absolute project root, as Boost's `normalizeGlob()` does.
     */
    private function normalizeGlob(string $glob): string
    {
        $glob = str_replace(\DIRECTORY_SEPARATOR, '/', trim($glob));
        $base = rtrim(str_replace(\DIRECTORY_SEPARATOR, '/', $this->root), '/').'/';

        return ltrim(str_starts_with($glob, $base) ? substr($glob, \strlen($base)) : $glob, '/');
    }

    /**
     * The first free file name: the last directory, then the last two segments, then ever more directories.
     *
     * @param list<string> $taken rule files relative to the project root
     */
    private function uniqueFilePath(string $glob, array $taken): string
    {
        $segments = $this->segments($glob);
        $directories = array_values(array_filter($segments, static fn (string $segment): bool => !str_contains($segment, '*') && !str_contains($segment, '.')));
        $meaningful = [] !== $directories ? $directories : $segments;

        $slugs = [
            $this->slug(\array_slice($meaningful, -1)),
            $this->slug(\array_slice($segments, -2)),
        ];
        for ($take = 2; $take <= \count($meaningful); ++$take) {
            $slugs[] = $this->slug(\array_slice($meaningful, -$take));
        }

        $candidates = array_values(array_unique(array_filter($slugs, static fn (string $slug): bool => '' !== $slug)));
        if ([] === $candidates) {
            $candidates[] = 'general';
        }

        foreach ($candidates as $candidate) {
            $path = RulesIndex::DIRECTORY.'/'.$candidate.'.md';
            if ($this->isFree($path, $taken)) {
                return $path;
            }
        }

        $base = end($candidates);
        $suffix = 2;
        do {
            $path = RulesIndex::DIRECTORY.'/'.$base.'-'.$suffix.'.md';
            ++$suffix;
        } while (!$this->isFree($path, $taken));

        return $path;
    }

    /**
     * @param list<string> $taken
     */
    private function isFree(string $path, array $taken): bool
    {
        return RulesIndex::INDEX !== $path && !\in_array($path, $taken, true) && !file_exists($this->root.'/'.$path);
    }

    /**
     * @return list<string>
     */
    private function segments(string $glob): array
    {
        return array_values(array_filter(explode('/', $glob), static fn (string $segment): bool => '' !== $segment));
    }

    /**
     * Slug a list of glob segments: wildcard segments keep their words, directories become snake case.
     *
     * @param list<string> $segments
     */
    private function slug(array $segments): string
    {
        $words = array_map(
            fn (string $segment): string => str_contains($segment, '*') || str_contains($segment, '.')
                ? strtolower(str_replace('.', ' ', $segment))
                : $this->snake($segment),
            $segments,
        );

        $slug = strtolower(implode(' ', $words));
        $slug = str_replace(['@', '_'], ['-at-', '-'], $slug);
        $slug = (string) preg_replace('/[^-a-z0-9\s]+/', '', $slug);
        $slug = (string) preg_replace('/[-\s]+/', '-', $slug);

        return trim($slug, '-');
    }

    private function snake(string $value): string
    {
        if (ctype_lower($value)) {
            return $value;
        }

        return strtolower((string) preg_replace('/(.)(?=[A-Z])/', '$1_', (string) preg_replace('/\s+/', '', ucwords($value))));
    }

    /**
     * Turn a file slug into a heading, such as `http-controllers` into `Http Controllers`.
     */
    private function headline(string $slug): string
    {
        $words = preg_split('/[-_\s]+|(?<=[a-z0-9])(?=[A-Z])/', $slug, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        // Title case as Boost's Str::headline(): a letter after a digit is capitalized too (`i18n` becomes `I18N`).
        return implode(' ', array_map(
            static fn (string $word): string => (string) preg_replace_callback('/(?<![a-zA-Z])[a-z]/', static fn (array $letter): string => strtoupper($letter[0]), strtolower($word)),
            $words,
        ));
    }

    /**
     * @param list<string> $paths
     */
    private function frontmatter(array $paths): string
    {
        $lines = array_map(static fn (string $path): string => "  - '".str_replace("'", "''", $path)."'", $paths);

        return "---\npaths:\n".implode("\n", $lines)."\n---\n\n";
    }
}
