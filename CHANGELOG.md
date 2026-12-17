# Changelog

## 0.4.0 (2026-12-15)

### Changed

- `inertia-best-practices` now includes the guidance from `inertia-patterns` on forms, dialogs, validation, search and page data.
- The Laravel and Vue guidelines clarify how to preserve stored values, expose relationships, check permissions, index searches and verify form submissions.
- The Laravel and Vue guidelines explain when to compare calendar days or exact instants and when to convert dates to strings.

### Upgrade

- Replace references to `inertia-patterns` with `inertia-best-practices`. If you use Vue Components, upgrade to a package version that points to the consolidated skill first or alongside Boost. Install Composer and JavaScript dependencies, run `vendor/bin/robuust-agents sync` and verify the expected skills for both agents.

## 0.3.2 (2026-12-13)

### Added

- Generated project instructions ask agents to load `robuust:defaults` when the shared Robuust rules are missing from the session.

## 0.3.1 (2026-12-11)

### Added

- The guidelines tell agents how to keep `robuust/boost` and `laravel/boost` on their latest release, as a change separate from the task.
- The README describes how to update the package.

## 0.3.0 (2026-12-11)

### Added

- Laravel + Inertia projects get Robuust's shared backend, Vue and Tailwind conventions as path-scoped rules in `.ai/rules/boost/`, so they no longer need copying from the template. Hand-written project rules take precedence.

### Changed

- Boost's own `@scoped` guidelines also move from `AGENTS.md` to `.ai/rules/boost/`.

### Upgrade

- After syncing, remove the hand-copied template rules from a project's `.ai/rules` and keep only deliberate project-specific rules and overrides.

## 0.2.4 (2026-12-04)

### Changed

- Document that an Inertia detail page receives related records through its parent resource and derives subsets itself.

## 0.2.3 (2026-12-02)

### Changed

- Document how page-scoped Inertia comboboxes reload their search results.

## 0.2.2 (2026-12-02)

### Fixed

- Craft docs searches return results and errors through Laravel Boost's MCP server on Craft 6.

## 0.2.1 (2026-12-01)

### Changed

- `laravel-seeding-patterns` now requires direct factory chains for demo data and routes new or corrected team conventions into reviewed Boost pull requests.

## 0.2.0 (2026-12-01)

### Added

- An `a11y` skill on every stack: accessibility stays native-first and within the requested scope, with plugins and extra ARIA or interaction logic only on explicit request.
- `record-rule` on the `robuust` MCP server for Craft 5, recording project rules in `.ai/rules` the way Laravel Boost's `record-rule` does and regenerating the index.

### Changed

- Craft 5 routes element queries in templates to `fe-craft`, which now asks to eager-load every relation a template's partials render and to order date lists explicitly in structure sections.
- `infer-craft-conventions` and the Craft 5 guideline record rules through `record-rule` instead of writing rule files by hand.

### Fixed

- `sync` on Laravel and Craft 6 links `.claude/skills` to `.agents/skills` when Claude Code and Codex are both selected, so Claude Code gets the project skills from the one committed copy.
- Docs search excerpts keep code examples whole instead of cutting them off mid-block, and skip a code block that ends before the match.
- The generated `.ai/rules/index.md` tells agents to read every rule file whose glob matches a path, matching Laravel Boost's `boost:index-rules` again.

## 0.1.0 (2026-11-25)

### Added

- Laravel Boost extension for Laravel and Craft 6: a core guideline with the test authorization rule, an Inertia guideline, a Craft 6 (beta) guideline and the Laravel and Inertia skills, selected per stack.
- `vendor/bin/robuust-agents sync` for Craft 5, writing the same layout as Boost: a generated `AGENTS.md` block, `CLAUDE.md`, `.ai/rules/index.md`, skills for Codex and Claude Code, and MCP config.
- `sync` on Boost projects runs `boost:update` behind a guard that stops when a selected package is not installed; `sync --check` fails CI when generated files are out of date.
- Craft CMS 5 and 6 docs search from the versioned `craft-llms` index, without falling back to another major, and Tailwind CSS 4 docs search. Code terms such as `@apply` or `with()` rank first, a matching heading opens the excerpt, and the Tailwind version check reads `yarn.lock` or `package-lock.json` when `node_modules` is missing.
- `vendor/bin/robuust-agents mcp` serving the docs search to Craft 5 projects, and `index-rules` to regenerate `.ai/rules/index.md`.
- Published as a public package under the MIT license, installable over HTTPS without credentials.
- Craft docs search falls back to the published full text, so API names that only appear in page text, such as `andWhere()`, are found.
- The move from Craft 5 to Craft 6 retires the Craft 5 block, skills and MCP entries once `boost:update` has written its replacement, and puts them back when it has not.
