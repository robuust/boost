# Robuust

Before starting work, load `robuust:defaults` once unless the session already includes the shared Robuust rules from the hook or global instructions. If the rules are missing and the skill is unavailable, report the gap and continue with the project instructions.

## Test authorization

- Write, modify or fix tests as part of authorized implementation when relevant; no separate request for test work is needed.
- Run tests only when the user has explicitly requested test execution for the active objective. Implementation, refactoring, verification, a failing CI check or a skill recommendation alone does not authorize running tests.
- A test request holds across follow-up corrections until the user withdraws it or replaces the objective.
- This rule overrides any generated guidance or definition of done that says to run tests, such as Laravel Boost's `enforce-tests` guideline ("run the affected tests").
- Without that request, keep running the relevant linting, formatting, static analysis and builds, check that combined scripts do not run tests implicitly, and report the tests you did not run as a verification gap.

## Project rules

- Committed project rules live in `.ai/rules`. Before planning or editing, open `.ai/rules/index.md`, read every rule file whose globs match the paths in scope and follow it. If `.ai/rules` does not exist, continue without it.
- Rules in `.ai/rules/boost/`, if present, are generated shared defaults. When a hand-written rule in `.ai/rules` conflicts with one of them, follow the hand-written rule.
- Apply conventions to new or modified code within the requested scope. They do not authorize rewriting existing code. Preserve persisted values, public contracts and application behavior. If a convention requires a data migration, a breaking change or a change in behavior, explain the impact and obtain approval before proceeding.
- Hand-written instructions outside this generated block also apply.

## Keeping Boost current

- During setup and when adding, removing or updating dependencies that provide guidelines or skills, compare the selected agents, packages and skills with the project's stack. A successful sync can still leave a required package unselected.
- Install the project's Composer and JavaScript dependencies before syncing. After changing the selection or any of those guideline or skill packages, including frontend-only updates, run `vendor/bin/robuust-agents sync` followed by `vendor/bin/robuust-agents sync --check`. Verify that Codex and Claude Code can resolve all required skills, including through shared directories.
- Once per checkout and session, before work that depends on Boost, check whether `robuust/boost` and, when installed, `laravel/boost` are on their latest release, one package at a time: `composer outdated <package>`.
- Update a package that is behind with `composer update <package> -w`. When its latest release falls outside the constraint, raise the constraint in the section that lists the package: `composer require --dev <package>:^<version> -w` for `require-dev`, `composer require <package>:^<version> -w` for `require`. Then sync and check as described above.
- Ask the developer before a new major version, and for a 0.x package such as `robuust/boost` before a new minor version, which Composer treats as breaking.
- The update is authorized. Keep it out of the task's changes: `composer.json`, `composer.lock` and the regenerated sync output belong together in their own commit when committing is authorized. If the update fails or conflicts with other dependencies, report it and continue on the installed version.
