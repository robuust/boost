# Responses, navigation and page data

## Match the response to the caller

| What the caller needs | Laravel and Vue contract |
| --- | --- |
| An Inertia page | Return `Inertia::render()` with the page's props. Use a Link for ordinary Inertia navigation and the router for programmatic visits. Keep document navigation for destinations outside the Inertia app. |
| Save and display the resulting state | Validate with the project's Form Request, persist, then return `to_route(...)` or `back()` to the intended GET page. Let Laravel/Inertia carry validation errors through the redirect. Consume the refreshed props and form lifecycle. Add a second reload only for a separate update the response cannot supply. |
| One-time feedback or a created/job ID | Follow the existing producer and consumer. Native `Inertia::flash()` is read from `page.flash` on supporting adapters. Some projects expose Laravel session flash via `page.props.flash` to a layout toast. Reuse the established channel and show the message once. A queued job's completion is separate from the submission's `processing`. |
| A standalone JSON result, file or stream | Use the endpoint's established HTTP client and response format. A search form can navigate to a results page while its autocomplete consumes JSON. Preserve backend-specific error handling for those requests. |

A computed preview may deliberately return the current page component and just the requested result. Preserve a direct page response after a write only when its route, canonical URL, validation and refresh behavior are deliberate. See the [review examples](review-decisions.md#response-contracts) for both cases.

## Prefetch detail links

When adding prefetching to a small, bounded list of GET detail links, use `prefetch="hover"` on the Inertia `Link` to limit speculative requests to links the user points at. Set `cache-for` to the agreed window for reusing a prefetched response.

## Give each prop a scope and a lifetime

1. **Who consumes it?** Return screen-specific data from the page controller. Put genuinely cross-page data (for example, authenticated user or navigation) in `HandleInertiaRequests`. Preserve parent shares and existing auth/resource fields. An enum used on a single screen can be a page prop even when its value is stable. For page-specific persistent layout state, follow the project's `setLayoutProps` convention where available.
2. **When can it change?** Keep user, tenant, permissions and route-sensitive flags current across visits. Return both applicable and cleared values when changing context. Consider a page-level `Inertia::once()` or middleware `shareOnce()` for reusable stable data when the cache lifetime and invalidation fit the audience, locale and scope.
3. **When is it needed?** Supply essential content in the initial response. Use deferred props for content that should load automatically after first render, with a suitable fallback. Use an optional prop plus a targeted `only` request for data first needed when a user opens a dialog. Put expensive reads inside the callback so omitted props skip the work.
4. **What else changes with it?** On same-component partial visits, include every dependent prop, such as rows, totals, available options or pagination. Reset previously merged or infinite-scroll results when a new filter starts a different collection. Verify that the chosen Form, Link or router API forwards the visit option in the installed release.

**Related records on a detail page.** Load the relation on the parent and expose it once through the parent's resource, for example `'work_orders' => WorkOrderResource::collection($this->whenLoaded('workOrders'))`. Derive subsets such as open and archived records from that collection in Vue. Even a collapsed archive stays in the same collection. Do not introduce separate top-level, deferred or optional props for the relation or its subsets. Ask the developer when the relation is large enough to need pagination.

Read shared data reactively in persistent layouts. Do not copy page props into refs on mount. Use computed values for real transformations. Follow the project's convention for explicit component props or page-specific drawers reading `usePage()`.

Put a visit-specific effect in its callback and a user-edit-only effect on the input event. A scoped watcher remains appropriate when a change in server context must invalidate local state, for example clearing sensitive drafts on a project switch.
