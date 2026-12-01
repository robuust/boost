<?php

namespace Robuust\Boost\Tests;

use Robuust\Boost\Rules\RuleRecorder;
use Robuust\Boost\Rules\RulesIndex;

/**
 * @internal
 */
final class RuleRecorderTest extends TestCase
{
    public function testCreatesAFileNamedAfterTheGlobsDirectory(): void
    {
        $root = $this->project('craft5');

        $file = (new RuleRecorder($root))->record('templates/_components/**', 'Pass content through explicit props', "Components receive CMS content through named props.\n");

        self::assertSame('.ai/rules/components.md', $file);
        self::assertSame(
            "---\npaths:\n  - 'templates/_components/**'\n---\n\n# Components\n\n"
            ."## Pass content through explicit props\nComponents receive CMS content through named props.\n",
            file_get_contents($root.'/.ai/rules/components.md'),
        );
        self::assertSame(RulesIndex::render($root), file_get_contents($root.'/'.RulesIndex::INDEX));
        self::assertStringContainsString('| templates/_components/** | .ai/rules/components.md |', (string) file_get_contents($root.'/'.RulesIndex::INDEX));
    }

    public function testAppendsToTheFileWithExactlyThatGlob(): void
    {
        $root = $this->project('craft5');

        $file = (new RuleRecorder($root))->record('templates/**', 'Prefer includes', 'Use include for components.');

        self::assertSame('.ai/rules/templates.md', $file);
        self::assertSame(
            "---\npaths:\n  - 'templates/**'\n---\n\n# Templates\n\n"
            ."## Keep components small\nSplit a component once it renders more than one section.\n\n"
            ."## Prefer includes\nUse include for components.\n",
            file_get_contents($root.'/.ai/rules/templates.md'),
        );
    }

    public function testNeverJoinsAFileWithMoreThanOneGlob(): void
    {
        $root = $this->project('craft5');
        $this->write($root.'/.ai/rules/templates.md', "---\npaths:\n  - 'templates/**'\n  - 'translations/**'\n---\n\n# Templates\n");
        $this->write($root.'/.ai/rules/css.md', "---\npaths:\n  - 'templates/**/*.twig'\n  - 'src/css/**'\n---\n\n# CSS\n");
        $recorder = new RuleRecorder($root);

        self::assertSame('.ai/rules/templates-2.md', $recorder->record('templates/**', 'A', 'B'));
        self::assertSame('.ai/rules/src-css.md', $recorder->record('src/css/**', 'C', 'D'));
        self::assertSame("---\npaths:\n  - 'templates/**'\n  - 'translations/**'\n---\n\n# Templates\n", file_get_contents($root.'/.ai/rules/templates.md'));
        self::assertStringStartsWith("---\npaths:\n  - 'templates/**'\n---\n\n# Templates 2\n\n## A\nB\n", (string) file_get_contents($root.'/.ai/rules/templates-2.md'));
    }

    public function testNamesFilesLikeBoost(): void
    {
        $root = $this->project('craft5');
        $recorder = new RuleRecorder($root);

        self::assertSame('.ai/rules/view-models.md', $recorder->record('app/ViewModels/**', 'A', 'B'));
        self::assertStringContainsString("\n# View Models\n", (string) file_get_contents($root.'/.ai/rules/view-models.md'));
        self::assertSame('.ai/rules/jobs.md', $recorder->record('modules/*/jobs/*.php', 'C', 'D'));
        self::assertSame('.ai/rules/general.md', $recorder->record('**/*', 'E', 'F'));
        self::assertSame('.ai/rules/i18n.md', $recorder->record('src/i18n/**', 'G', 'H'));
        self::assertStringContainsString("\n# I18N\n", (string) file_get_contents($root.'/.ai/rules/i18n.md'), 'headings follow Str::headline()');
    }

    public function testNormalizesInput(): void
    {
        $root = $this->project('craft5');

        $file = (new RuleRecorder($root))->record("  {$root}/modules/** ", "Retry\nqueue jobs", "  Allow three attempts.\n\n");

        self::assertSame('.ai/rules/modules.md', $file);
        self::assertStringEndsWith("- 'modules/**'\n---\n\n# Modules\n\n## Retry queue jobs\nAllow three attempts.\n", (string) file_get_contents($root.'/'.$file));
    }

    public function testRejectsEmptyInputAndWritesNothing(): void
    {
        $root = $this->project('craft5');
        $before = $this->files($root);

        try {
            (new RuleRecorder($root))->record(' ', 'Title', '');
            self::fail('Expected an exception.');
        } catch (\InvalidArgumentException $exception) {
            self::assertSame('A rule needs a non-empty glob, title, and note. Missing or empty: glob, note.', $exception->getMessage());
        }

        self::assertSame($before, $this->files($root));
    }

    public function testMigratesALegacyIndexFirst(): void
    {
        $root = $this->project('craft5');
        $this->write($root.'/'.RulesIndex::INDEX, "# Project rules\n\nPath-scoped project conventions.\n\n"
            ."| Glob | Rule | Note |\n| --- | --- | --- |\n"
            ."| `src/css/**` | [Use prefixed form APIs](./src-css.md) | Expose form styling through `form-*` classes. |\n");
        $this->write($root.'/.ai/rules/src-css.md', "## Use prefixed form APIs\n\nExpose form styling through `form-*` classes.\n");

        $file = (new RuleRecorder($root))->record('src/css/**', 'Keep tokens in theme', 'Define design tokens in the theme file.');

        self::assertSame('.ai/rules/src-css.md', $file);
        self::assertSame(
            "---\npaths:\n  - 'src/css/**'\n---\n\n# Src css\n\n"
            ."## Use prefixed form APIs\n\nExpose form styling through `form-*` classes.\n\n"
            ."## Keep tokens in theme\nDefine design tokens in the theme file.\n",
            file_get_contents($root.'/.ai/rules/src-css.md'),
        );
        self::assertStringContainsString('| src/css/** | .ai/rules/src-css.md |', (string) file_get_contents($root.'/'.RulesIndex::INDEX));
    }

    public function testSkipsBoostManagedRules(): void
    {
        $root = $this->project('craft5');
        $this->write($root.'/.ai/rules/boost/inertia.md', "---\npaths:\n  - 'resources/js/**'\n---\n\n# Inertia\n");

        self::assertSame('.ai/rules/js.md', (new RuleRecorder($root))->record('resources/js/**', 'A', 'B'));
        self::assertSame("---\npaths:\n  - 'resources/js/**'\n---\n\n# Inertia\n", file_get_contents($root.'/.ai/rules/boost/inertia.md'));
    }
}
