<p align="center"><img src="docs/assets/banner.png" alt="robuust/boost"></p>

# Robuust Boost · PHP

Agent guidelines and skills for Laravel Boost and Craft.

Robuust's project layer for coding agents. One Composer package gives Laravel, Craft 6 and Craft 5 projects the same agent setup for Codex and Claude Code:

- **Guidelines** in a generated block in `AGENTS.md` (on Laravel and Craft 6, `@scoped` parts go to `.ai/rules/boost/` instead), including the test authorization rule. A root `CLAUDE.md` imports `@AGENTS.md`, so Claude Code reads the same file.
- **Stack skills** in `.agents/skills` (Codex) and `.claude/skills` (Claude Code; a symlink to `.agents/skills` when both agents are selected).
- **Shared rules** for Laravel + Inertia projects: Robuust's conventions per path (controllers, models, resources, Vue pages and components, CSS and more), generated as rule files in `.ai/rules/boost/`.
- **Project rules** in Boost's `.ai/rules` format, with a generated `.ai/rules/index.md`, recorded through a `record-rule` MCP tool: Boost's own on Laravel and Craft 6, the `robuust` server's on Craft 5.
- **Docs search** for Craft CMS (5 and 6) and Tailwind CSS 4, as MCP tools.

The `robuust` plugin from the `robuust-agents` marketplace supplies the shared defaults and workflow skills for Git, pull requests and reviews. In Codex Cloud, enable the plugin in the workspace. The [shared guideline](resources/boost/guidelines/core.md) in the generated `AGENTS.md` loads `robuust:defaults` when the session lacks the rules. Sessions with the local hook or global Robuust instructions skip this step.

## What each stack gets

| Stack | Route | Guidelines | Skills | Docs tools |
| --- | --- | --- | --- | --- |
| Laravel + Inertia + Vue | Laravel Boost extension | core, Inertia, shared project rules in `.ai/rules/boost/` | `a11y`, `inertia-best-practices`, `design-slice-inertia`, `vue-vitest-coverage`, `laravel-seeding-patterns` | Boost's `search-docs` |
| Laravel without Inertia | Laravel Boost extension | core | `a11y`, `laravel-seeding-patterns` | Boost's `search-docs` |
| Craft 6 (beta) | Laravel Boost extension | core, Craft 6 (beta), Inertia only when the project requires `inertiajs/inertia-laravel` itself, then with the shared Vue and CSS rules (not the Laravel backend rules) | `a11y`, `laravel-seeding-patterns`, the Inertia skills only with Inertia | `search-craft-docs` on Boost's MCP server |
| Craft 5 | `vendor/bin/robuust-agents sync` | core, Craft 5 | `a11y`, `fe-craft`, `be-craft`, `hotwired-patterns-craft`, `tailwind-patterns-twig`, `seo-patterns-craft`, `gtm-patterns-craft`, `infer-craft-conventions` | `search-craft-docs`, `search-tailwind-docs` and `record-rule` on the `robuust` MCP server |

A Laravel project gets no Craft content. Selected packages that ship `resources/boost/skills` (for example `@robuust-digital/vue-components`) add their own skills on every stack.

Install the project's Composer and JavaScript dependencies before syncing. Check the agents and packages in `boost.json` or, for Craft 5, `robuust-agents.json`. After changing the selection or updating a package that ships guidelines or skills, including an npm package, run `vendor/bin/robuust-agents sync` and `vendor/bin/robuust-agents sync --check`. Check that the expected skills are available to both agents. A missing package selection can pass `--check`.

## Install

The package is public and distributed through GitHub. Add the following repository to your project's `composer.json`.

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/robuust/boost.git" }
    ]
}
```

Use `composer require --dev robuust/boost` in the [rollout steps](#rollout) below so Composer selects a compatible release. Projects pinned to `dev-develop` cannot follow the release update workflow.

No credentials are needed, also not in Docker builds or CI. Without a GitHub token, Composer reads this repository through GitHub's unauthenticated API, which allows 60 requests per hour per IP address; a shared CI runner that hits that limit needs a GitHub token in `COMPOSER_AUTH`. Heroku builds run with `--no-dev`, so they never install the package.

## Updating

The generated guidelines tell agents to keep `robuust/boost` and `laravel/boost` on their latest release. By hand:

1. Check each package on its own: `composer outdated robuust/boost`, and `composer outdated laravel/boost` when it is installed.
2. Update with `composer update <package> -w`. When the latest release falls outside the constraint, raise it in the section that lists the package, for example `composer require --dev robuust/boost:^0.4 -w`. For a 0.x package a new minor version counts as breaking.
3. Run `vendor/bin/robuust-agents sync` and `vendor/bin/robuust-agents sync --check`. A `post-update-cmd` that runs the sync already covers the first.
4. Commit `composer.json`, `composer.lock` and the regenerated files together, apart from other work.

## Rollout

### Laravel and Craft 6

1. `composer require --dev robuust/boost` (with the repository above). `laravel/boost` must be installed too.
2. Make sure the root `CLAUDE.md` imports `@AGENTS.md`. Create it with just that line if the project has none.
3. Run `php artisan boost:install` and select Codex, Claude Code and `robuust/boost`. To do it without prompts, put `"agents": ["claude_code", "codex"]` and `"robuust/boost"` under `packages` in `boost.json`, then run `php artisan boost:install --no-interaction --guidelines --skills --mcp`.
4. Run `vendor/bin/robuust-agents sync`. With Claude Code and Codex, it replaces the copy `boost:install` wrote to `.claude/skills` with a symlink to `../.agents/skills`.
5. Replace any `@php artisan boost:update` in the Composer `post-update-cmd` with `vendor/bin/robuust-agents sync`.
6. Commit `boost.json`, `AGENTS.md`, `CLAUDE.md`, `.agents/skills`, the `.claude/skills` symlink and the MCP config. Remove `/.claude/skills` from `.gitignore` if the project ignores it.

The package sets `boost.agents.claude_code.guidelines_path` to `AGENTS.md`, so Boost writes one block, to `AGENTS.md`, even when a `CLAUDE.md` exists. Boost writes the same skills for both agents, so later updates write through the `.claude/skills` symlink. A `.claude/skills` directory with skills that are neither in `boost.json` nor in `.agents/skills` stops the sync before `boost:update` runs; move them to `.agents/skills` first. A `skills_path` override in `config/boost.php` keeps the separate copies.

### Craft 5

1. `composer require --dev robuust/boost` (with the repository above).
2. Run `vendor/bin/robuust-agents sync`. The first run creates `robuust-agents.json`:

   ```json
   {
       "agents": ["codex", "claude_code"],
       "packages": []
   }
   ```

   `packages` lists Composer or npm packages whose `resources/boost/skills` are synced, for example `@robuust-digital/vue-components`.
3. Add `vendor/bin/robuust-agents sync` to the Composer `post-update-cmd` if you want it to run on every update.
4. Commit `robuust-agents.json` and everything the sync writes.

Craft 5 cannot run Laravel Boost, so the Craft 5 sync writes the agent files itself:

- a generated block in `AGENTS.md`, between `<robuust-agents-guidelines>` tags; text outside the block is kept. After a move to Craft 6, the first `sync` replaces this block, the generated skills and the `robuust` MCP entries with Boost's own. If `boost:update` fails or writes no `<laravel-boost-guidelines>` block, those Craft 5 files are put back;
- `CLAUDE.md` importing `@AGENTS.md`, added at the top of an existing file;
- `.ai/rules/index.md`, regenerated from the rule files in `.ai/rules`. Rules recorded by the legacy `craft_twig_rules` MCP keep their globs only in a `# Project rules` index table; the first sync moves those globs into each rule file's `paths:` frontmatter, so no rule drops out of the index;
- skills in `.agents/skills`, with a `.robuust-agents-manifest.json` so skills that are no longer shipped get removed; skills you add yourself are left alone. A hand-written skill with the same name as a shipped one stops the sync until you rename or remove it. With both agents, `.claude/skills` is a symlink to `../.agents/skills`, so the project holds one copy. Move hand-written skills from an existing `.claude/skills` to `.agents/skills` first; the sync stops until you do;
- the `robuust` MCP server (`php vendor/bin/robuust-agents mcp`) in `.mcp.json` and `.codex/config.toml`, next to any other servers. In `.codex/config.toml` the sync sets only `command` and `args`, so other keys in the `[mcp_servers.robuust]` table, such as `env` or a timeout, stay.

Removing an agent from `robuust-agents.json` removes what the sync generated for it: its skills (or the `.claude/skills` symlink) and its `robuust` MCP entry. Hand-written skills, other servers and the `@AGENTS.md` import in `CLAUDE.md` stay.

## Commands

| Command | What it does |
| --- | --- |
| `vendor/bin/robuust-agents sync` | Checks that every selected package is installed, then runs `php artisan boost:update` (Laravel, Craft 6) or writes the Craft 5 layout. |
| `vendor/bin/robuust-agents sync --check` | Runs the same sync without leaving changes and exits 1 when the generated files would change. |
| `vendor/bin/robuust-agents mcp` | Runs the `robuust` MCP server over stdio (Craft 5): docs search and `record-rule`. |
| `vendor/bin/robuust-agents index-rules` | Regenerates `.ai/rules/index.md` in Boost's format, migrating a legacy `craft_twig_rules` index first. Needed only after editing rule files by hand. |

All commands take `--root=<path>` to work on another directory.

**The guard.** If a package selected in `boost.json` or `robuust-agents.json` is missing from `vendor/` or `node_modules/`, sync names the package and the install command, exits 1 and writes nothing. This stops a Composer update that runs before `yarn install` from dropping an npm package's skills. Install the dependencies and run the same command again. To remove a package on purpose, remove it from the selection and sync.

**`--check` on Boost projects.** The check runs `boost:update`, compares the files each agent in `boost.json` writes (by Boost's default paths for that agent) and puts back every path that changed, including permission bits and directories. It reports changed files and executable bits; directories alone do not count, because Git does not track them. The check stops before running anything if `boost.json` lists an agent this package does not know, or if `config/boost.php` sets `guidelines_path`, `skills_path` or `mcp_config_path`: Boost would then write files the check cannot restore.

**Boost and the environment.** Boost registers its commands only in a local or debug environment, so sync runs `boost:update` with `APP_ENV=local`.

## CI

Run the check after both Composer and Yarn have installed, so a stale skill after a Yarn-only change fails the build:

```yaml
- composer install
- yarn install --frozen-lockfile
- vendor/bin/robuust-agents sync --check
```

## Docs search

Craft docs come from the versioned index that `robuust/craft-llms` builds and Netlify serves (`{major}/index.json` and `{major}/pages/{path}`). Every result names the requested major, the served major, the page URL, its source path and the docs revision. When the requested major has no index, the tool says so and does not fall back to another major.

When no page title, heading or path matches the query, the Craft search falls back to `{major}/llms-full.txt` from the same base URL. It scans the page bodies for the query's code terms (or plain words when there are none) and matches the pages to the index by title, so names that only appear in page text, such as `andWhere()`, are still found. The full text is downloaded only when that fallback runs, at most once per index revision per process, and a failed download gives no results. A long-term option is for `craft-llms` to publish per-page body terms (for example code identifiers) in `index.json`, which would make the fallback unnecessary.

The default base URL is `https://craft-llms.netlify.app`. Override it with the `ROBUUST_DOCS_BASE_URL` environment variable, `docs_base_url` in `robuust-agents.json` (Craft 5) or `robuust-boost.docs_base_url` in Laravel config. The environment variable wins.

Tailwind CSS 4 docs come from the official `tailwindlabs/tailwindcss.com` source, pinned to the commit they were read at. The tool refuses projects whose Tailwind major is not 4.

The `robuust` MCP server uses the official PHP MCP SDK, speaks protocol `2025-06-18` and always returns `structuredContent` as an object.

## Recording rules

On Craft 5, `record-rule` on the `robuust` MCP server records a project rule the way Laravel Boost's `record-rule` does, so a project records rules the same way before and after its move to Craft 6. It takes the same `glob`, `title` and `note`, and Boost's description with Craft example globs: agents call it only when the user asks for a rule.

- A rule joins the file in `.ai/rules` whose `paths:` is exactly its glob. Otherwise the tool creates a file named after the glob's last directory, such as `.ai/rules/components.md` for `templates/_components/**`. When that name is taken it tries more of the glob's directories (`src/css/**` becomes `src-css.md`), and only then adds a `-2` suffix.
- Each rule is appended as `## <title>` with the note, and `.ai/rules/index.md` is regenerated. A legacy `craft_twig_rules` index is migrated first, as `index-rules` does.
- Files in `.ai/rules/boost/` are never written to.

## Changing guidelines and skills

- Guidelines live in `resources/boost/guidelines` (Laravel and Craft 6) and `resources/craft5/guidelines`. `core.md` is shared by both routes.
- Skills live in `resources/boost/skills` and `resources/craft5/skills`. Edit them here, never in a project's `.agents/skills` or `.claude/skills`; the next sync overwrites those copies.
- New conventions from `inertia-best-practices` and `laravel-seeding-patterns` come in as pull requests to this repository.
- Shared conventions for one part of a project go in a `@scoped(['app/Models/**'])` … `@endscoped` block in a Boost guideline. The package turns on `boost.rules.scoped_guidelines`, so Boost writes each block to `.ai/rules/boost/` with its globs and adds it to `.ai/rules/index.md`; blocks with the same globs, also Boost's own, share one file. A project overrides a shared rule with a hand-written rule in `.ai/rules`, which wins on conflict. The package always enables this setting, also for Boost's own `@scoped` guidelines; a project cannot turn it off. After upgrading, remove hand-copied rules that the shared rules now cover. Never edit `.ai/rules/boost/` in a project; the next sync rewrites it.
- Guidelines select their stack with Blade conditions on `Robuust\Boost\Stack::current()`; Boost drops a guideline that renders empty. Skills select their stack through `boost.skills.exclude`, set by the service provider. A skill in `resources/boost/skills` that applies to every stack, such as `a11y`, also goes in `Craft5Sync::SHARED_SKILLS`, so Craft 5 projects get it too.

## Development

```sh
composer install
vendor/bin/php-cs-fixer fix --dry-run --diff
vendor/bin/phpstan analyse
vendor/bin/phpunit
```

Buildkite (`buildkite.yml`) runs these on PHP 8.5 in `ghcr.io/robuust/heroku-php:heroku26`, with `mcp/sdk` 0.9 (the version Craft 5.12 and Craft 6 lock) and 0.10.
