<?php

namespace Robuust\Boost\Mcp;

use Mcp\Schema\Content\TextContent;
use Mcp\Schema\Enum\ProtocolVersion;
use Mcp\Schema\Result\CallToolResult;
use Mcp\Schema\ToolAnnotations;
use Mcp\Server\Builder;
use Mcp\Server\Transport\StdioTransport;
use Robuust\Boost\Docs\DocsSearch;
use Robuust\Boost\Rules\RuleRecorder;

/**
 * The `robuust` stdio MCP server for projects without Laravel Boost (Craft 5).
 *
 * Serves the docs search and `record-rule`, which records project rules the way
 * Laravel Boost's tool does. Built on the official PHP MCP SDK, pinned to protocol
 * 2025-06-18. Every tool result carries `structuredContent` as a JSON object, also
 * on errors.
 */
final class McpServer
{
    public const NAME = 'robuust';

    public const VERSION = '0.1.0';

    public const INSTRUCTIONS = 'Documentation search and rule recording for this project. Use search-craft-docs for a concrete Craft CMS, Yii or Craft/Twig API question, and search-tailwind-docs for a concrete Tailwind CSS v4 question. Call neither when repository evidence is enough. Use record-rule only when the user explicitly asks to record a project rule. Read project rules from .ai/rules/index.md as AGENTS.md describes.';

    /**
     * Same description as Laravel Boost's `record-rule`, so agents treat both tools alike.
     */
    public const RECORD_RULE_DESCRIPTION = 'Record a durable project rule in the shared, committed markdown notes in .ai/rules, grouped by area. Only call this when the user explicitly asks for a rule to be recorded, remembered, or documented. Instructions for the work at hand are not rules, no matter how emphatic: "remove this typo", "use X here", and "don\'t do that again" are work to do, not rules to record. A rule constrains future work across many files; it never describes a single fix. Never call this on your own initiative, as a byproduct of a change, or to summarize what you just did. When in doubt, do not call it. Pass a glob for the files it applies to (e.g. templates/_components/**). Keep the note to a few lines. Do not record secrets, transient state, or anything already obvious from the code. Use this rather than your native memory or notes tool, because only .ai/rules is shared with the team and persists in the repo.';

    public function __construct(
        private readonly DocsSearch $docs,
        private readonly RuleRecorder $rules,
    ) {
    }

    /**
     * JSON Schema for the `record-rule` tool input, matching Laravel Boost's.
     *
     * @return array<string, mixed>
     */
    public static function recordRuleSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'glob' => ['type' => 'string', 'description' => 'Glob for the files this rule applies to, for example "templates/_components/**" or "modules/*/jobs/*.php". Rules with the same glob share a file, and the glob is how agents find them later.'],
                'title' => ['type' => 'string', 'description' => 'A short, specific heading, for example "Pass content through explicit props".'],
                'note' => ['type' => 'string', 'description' => 'A few lines stating the rule plainly. No essays.'],
            ],
            'required' => ['glob', 'title', 'note'],
        ];
    }

    public function builder(): Builder
    {
        $readOnly = new ToolAnnotations(readOnlyHint: true, openWorldHint: true);
        $write = new ToolAnnotations(readOnlyHint: false, destructiveHint: false, idempotentHint: false, openWorldHint: false);

        return (new Builder())
            ->setServerInfo(self::NAME, self::VERSION)
            ->setInstructions(self::INSTRUCTIONS)
            ->setProtocolVersion(ProtocolVersion::V2025_06_18)
            ->withoutModernEra()
            ->addTool(
                fn (string $query, int|string|null $major = null, int $max_results = 5): CallToolResult => $this->call(
                    fn (): array => $this->docs->craft($query, $major, $max_results),
                ),
                'search-craft-docs',
                'Search Craft CMS docs',
                DocsSearch::CRAFT_DESCRIPTION,
                $readOnly,
                DocsSearch::craftSchema(),
            )
            ->addTool(
                fn (string $query, int $max_results = 5): CallToolResult => $this->call(
                    fn (): array => $this->docs->tailwind($query, $max_results),
                ),
                'search-tailwind-docs',
                'Search Tailwind CSS docs',
                DocsSearch::TAILWIND_DESCRIPTION,
                $readOnly,
                DocsSearch::tailwindSchema(),
            )
            ->addTool(
                fn (string $glob, string $title, string $note): CallToolResult => $this->call(
                    fn (): array => $this->recordRule($glob, $title, $note),
                ),
                'record-rule',
                'Record a project rule',
                self::RECORD_RULE_DESCRIPTION,
                $write,
                self::recordRuleSchema(),
            );
    }

    /**
     * Record a rule; errors other than missing input read "Failed to write rule: …", as in Boost.
     *
     * @return array{file: string, title: string, message: string}
     */
    private function recordRule(string $glob, string $title, string $note): array
    {
        try {
            $file = $this->rules->record($glob, $title, $note);
        } catch (\InvalidArgumentException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            throw new \RuntimeException('Failed to write rule: '.$exception->getMessage(), 0, $exception);
        }

        $title = trim(str_replace(["\r\n", "\r", "\n"], ' ', $title));

        return ['file' => $file, 'title' => $title, 'message' => "Recorded rule in {$file}: {$title}."];
    }

    /**
     * Serve over stdin and stdout until the client disconnects.
     */
    public function run(): void
    {
        $this->builder()->build()->run(new StdioTransport());
    }

    /**
     * Wrap a search in a tool result whose structured content is always an object.
     *
     * @param \Closure(): array<string, mixed> $search
     */
    public static function call(\Closure $search): CallToolResult
    {
        try {
            $result = $search();
            $isError = false;
        } catch (\Throwable $exception) {
            $result = ['error' => $exception->getMessage()];
            $isError = true;
        }

        $structured = (object) $result;
        $text = json_encode($structured, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

        return new CallToolResult([new TextContent((string) $text)], $isError, $structured);
    }
}
