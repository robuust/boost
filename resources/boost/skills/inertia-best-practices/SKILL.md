---
name: inertia-best-practices
description: Implement or review Laravel, Inertia and Vue forms, dialogs, validation, search, controller responses and page or layout props using Robuust conventions.
---

# Inertia best practices

Trace the affected interaction from the rendered control through its route and controller to the component consuming the response. Apply the project's rules and reuse decisions and evidence already established in the current task.

## Check the installed contract

- Check the installed Inertia client and Laravel adapter versions. Follow the project's `inertia-vue-development` skill or equivalent guidance for that version. Before choosing behavior, consult Laravel Boost documentation with the `inertiajs/inertia-laravel` package filter. Check the returned package, major and relevance. Reuse matching results from this session. Styling or copy changes alone need no new lookup.
- When results are unavailable or mismatched, use the matching official documentation or installed source. Verify newer APIs against the installed release and report any unresolved uncertainty.
- For `@robuust-digital/vue-components`, resolve the component contract with `vue-components-mcp`. For a supplied design, pair with [design-slice-inertia](../design-slice-inertia/SKILL.md).

## Choose the owner

- **Ordinary submissions.** Start with `<Form :action="update(user.id)">`, named fields and a real submit button for create, edit, delete and submitted GET searches. Use the generated Wayfinder action and its method when available. Read errors and processing from the form slot.
- **Programmatic control.** Use `useForm` when the interaction requires it, such as reordering a draft, keeping a selection across pages or handling distinct completion paths. Multiple buttons or a reusable dialog alone are insufficient. One submission has one owner for the request, errors and processing. Avoid mirroring that state into refs, a second helper or page errors.
- **Editing.** Use native defaults for simple fields. Bind reactive inputs to a separate draft so unsaved edits cannot change the displayed record. Render server-owned props reactively under their canonical names.

Read the relevant section for [forms, dialogs and retries](references/interaction-patterns.md), [search and pickers](references/interaction-patterns.md#search-and-filters), or [responses, navigation and page data](references/responses-and-props.md). For exceptions and worked examples, see [review decisions](references/review-decisions.md), including the [PDF dialog](references/review-decisions.md#pdf-dialog).

## Resolve uncovered decisions

Look up unknown API behavior. If these conventions and the project leave a team choice open, ask the developer about the viable options and observable consequences. Use the available question tool (`request_user_input_async` in Codex Default mode or `request_user_input` in Plan mode), or ask in chat if unavailable. Wait for that decision before implementing the affected part and continue independent work. Reuse an explicit choice already made for this case.

Apply the decision and [submit the skill update](references/record-a-decision.md) to `robuust/boost` as a pull request in the same task, respecting local-only instructions and publication permissions. Keep project-specific rules in `.ai/rules`. Never edit generated skill copies.

## Review the changed flow

Check the rendered form boundary, submission owner, validation failure, success and record switches. Verify that handlers, watchers and remounts implement required behavior and that refreshed props reach the view. Follow the project's verification policy and any explicit deferral. Report checks performed and outstanding gaps. This review grants no permission to run tests or publish changes.
