---
name: laravel-seeding-patterns
description: Build and review Laravel seeders with Eloquent factories. Ask the developer about uncovered seeding choices and contribute agreed conventions back to this skill.
compatibility: Designed for Open AI Codex (or similar products)
metadata:
  author: joostwaaijer
  version: "1.0"
---

# Laravel Seeding Patterns

Use this skill for Laravel seeders and the factories they use to build application data. Before editing, read the target seeder, the model factory (including its named states) and the existing seed entry point. Apply explicit user decisions and project rules. Follow the project’s existing seed orchestration.

## When a seeding choice is uncovered or corrected

Apply a rule here when its conditions hold. Look up unfamiliar factory APIs in the installed framework. When the open question is how the team wants to seed a case, ask the developer in the current chat. Use the available question tool, such as `request_user_input_async` in Codex Default mode or `request_user_input` in Plan mode. Ask in chat when a question tool is unavailable. Explain the options and what changes when the seeder runs. Wait for the answer on that part and continue independent work.

Use an explicit decision already given for this case. When the developer settles a new team convention or corrects an existing one, apply it and [submit the skill update](references/record-a-decision.md) in the same task. Keep scenario values, such as a particular role count or hourly rate, in the consuming project. If the intended scope of a correction is unclear, clarify whether it is a project exception or a reusable rule.

## Ordinary demo data

- Create records directly with Eloquent factory chains in the seeder. Use `count()` for interchangeable examples and reuse existing states such as `withRole()` for model behaviour.
- The factory owns ordinary attributes. Keep Faker-generated names, email addresses and colours in the factory definition. Seeded users inherit the factory password. Override a field only when its value is part of the requested scenario.
- Use `create([...])` for one scenario and `forEachSequence(...)` for one record per variation. Use `count(...)->sequence(...)` when the sequence should repeat. Put only the distinguishing attributes in each entry.
- Each demo seed run appends fresh records by default. Keep the project's existing startup command. Reserve existence checks, `firstOrCreate()` and upserts for records the project explicitly needs to identify or reuse across runs.
- Leave ordinary demo chains outside `DB::transaction()`. Wrap a group only when the scenario requires all of its writes to succeed or fail together. Keep short chains visible in `run()`. Extract a helper only when it removes duplication and keeps the seeded shape clear.

This example creates one owner and two employees. Only the roles and hourly rates are specific to the scenario.

```php
User::factory()->withRole('Eigenaar')->create(['hourly_rate' => null]);

User::factory()->withRole('Medewerker')
    ->forEachSequence(
        ['hourly_rate' => 0],
        ['hourly_rate' => 58.50],
    )
    ->create();
```

## Scenario records and relationships

- A named wireframe example, a known shared account or a reference catalogue can require fixed values. Set those specific attributes on the factory. Fetch an existing record once when later factories must refer to it.
- Build owned children from the parent with `has()`, attach existing parents with `for()`, and use `hasAttached()` for many-to-many relations and pivot data. Use the actual model relationship names. Use post-create work only for a step that the factory graph cannot express, such as linking imported records through identifiers available after creation.
- Where the project already uses domain seeders, let `DatabaseSeeder` coordinate them. Pass the records needed by later seeders through the project's existing convention, such as `callWith()`.
- Consult the [workspace examples](references/workspace-examples.md) for a matching shape. They cover named sequences, parent graphs, pivot data, and passing seeded collections between domain seeders.

## Verification and execution

Check that each overridden attribute, lookup and wrapper serves a scenario or project requirement. Leave existing data in place unless a reset or rebuild was explicitly requested. Run a seeder only against an authorized target database.

Only work on seeder tests or seeded test fixtures within the explicitly requested test scope. Isolated test factories may simplify relationships. For Vue component fixtures, use [vue-vitest-coverage](../vue-vitest-coverage/SKILL.md).

## Task

$ARGUMENTS
