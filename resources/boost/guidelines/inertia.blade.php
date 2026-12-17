@if (\Robuust\Boost\Stack::current()->usesInertia())
# Robuust Inertia

- Before changing Laravel + Vue Inertia behavior (forms, responses, props, dialogs), follow `inertia-best-practices` and its references for the affected interaction.
- When the skill leaves a choice open, ask the developer, apply their decision and submit the agreed convention to `robuust/boost` as a pull request in the same task, as the skill describes.
- Never edit generated skills in `.agents/skills` or `.claude/skills`. The next sync overwrites them.
- Keep defensive programming to a minimum: no speculative guards, silent fallbacks, broad exception handling or duplicate validation for states excluded by established contracts. Necessary validation at untrusted boundaries remains required.
- Follow the closest existing page or component pattern before inventing local state, especially for status maps, table rows, filters and date formatting.
@if (null === \Robuust\Boost\Stack::current()->craftMajor())

@scoped(['app/**'])
# Laravel application code

## Use arrays for data transfer
Pass application data between layers as arrays; reserve `app/ValueObjects` for values with domain behavior rather than transport DTOs.

## Coordinate workflows with direct calls
Use direct action and job calls for application workflows; reserve events and listeners for framework or lifecycle integrations.

## Choose iteration by data contract
Use `array_map` for simple array-to-array value transforms, Collection pipelines for existing collections or multi-stage or keyed transforms, and `foreach` for side effects or accumulator mutation.

## Choose string APIs by operation
Use native PHP functions for primitive string and regex or array parsing, static `Str` methods for single Laravel-specific helpers, and `Str::of` for fluent string-only normalization chains.

## Match date operations to the required precision
Prefer Carbon methods and existing project macros for date arithmetic, comparison and formatting. Use `isSameDay()` for calendar days and `equalTo()` for exact instants. Keep date objects until an operation needs another representation, such as a grouping or sort key, serialized value or display label. Avoid formatting a date only to parse it again.

## Inject application collaborators
Inject application collaborators through constructors or container-invoked methods. Reserve `app()` for framework context and infrastructure container boundaries.

## Respect package action contracts
When a package owns the endpoint and invokes an application action, preserve its signature, lifecycle, error bags and response contract. If it passes raw input to the action for validation, validate it there and use only validated values. Do not add a route, controller or Form Request solely to reproduce a package-owned endpoint.

## Name stored attributes after their columns
A stored model attribute matches its database column name, which is the canonical application key. Frontend consumers adapt to that key. Use a different resource key only for a genuinely computed or semantically distinct value, or for explicit external API compatibility.

## Document every new or modified method
Add a PHPDoc block to every new or modified method. Start with one concise summary line, document every parameter with `@param`, document non-void return types with `@return`, and document every intentionally thrown or propagated exception with `@throws`. Let PHP-CS-Fixer determine tag formatting and omit `@return void`. `{@inheritdoc}` is valid for methods that override or extend parent-class logic; the inherited documentation may then replace the repeated summary and tags. Document any additional contract or exceptions the override introduces.
@endscoped

@scoped(['app/Http/**'])
# Laravel HTTP layer

## Use Form Requests for validation
Validate input for application-owned HTTP endpoints with dedicated Form Request classes. Do not validate inline in controllers.

## Retrieve request values by source and type
Use `query()` for uncoerced query-string filters. When coercion or fluent string normalization is required, prefer Laravel request getters such as `string()`, `integer()`, `enum()`, `date()` and `boolean()` over Symfony parameter-bag getters. Typed getters coerce input; validate input separately when the endpoint requires validation. Avoid generic `input()` and `get()` when the input source or expected type is known.

## Shape frontend model data with resources
Use `JsonResource` classes to shape model data returned to frontend clients instead of building ad hoc response arrays.
@endscoped

@scoped(['app/Http/**', 'routes/**'])
# Laravel authorization

## Separate endpoint authorization from capability checks
Authorize endpoint access on routes with `can` middleware or policies. Use user `can`/`cannot` checks inside HTTP code only to constrain data, validation or rendered capabilities after access is granted.
@endscoped

@scoped(['app/Http/Controllers/**'])
# Laravel controllers

## Use multi-method controllers
Group related endpoint actions in plain multi-method controllers; use invokable controllers only for genuinely single-action endpoints.

## Query Eloquent directly in controllers
Implement endpoint-specific queries and mutations directly with Eloquent rather than introducing service, repository or query-object layers. When a domain workflow is shared across entry points, put that workflow and its transaction in a reusable action and keep its callers thin.

## Consume validated form input safely
For mutation endpoints using Form Requests, assign `$request->safe()` before reading validated input and pass that validated input into the mutation.

## Use model search scopes
Where models have a search scope, use it for reusable list filtering instead of inline `ilike` conditions in controllers. Keep filtering in the controller when it is specific to a single endpoint and does not belong to the model's general search behavior.

## Resolve morphs through model relationships
Resolve persisted polymorphic associations through model-defined `morphTo`, `morphOne` or `morphMany` relationships. Eager load and traverse those relationships, using `MorphTo::morphWith()` for type-specific nested relations, instead of reconstructing morph identities or issuing manual per-type lookup queries.
@endscoped

@scoped(['app/Actions/**', 'app/Http/Controllers/**', 'app/Models/**'])
# Laravel relationship keys

## Manage relationship keys through relationships
Keep relationship foreign keys and morph columns out of `$fillable`. Connect individual models through Eloquent relationship methods such as `associate()`, `save()`, `create()`, `attach()` or `sync()`; direct foreign-key updates are reserved for intentional bulk query operations.
@endscoped

@scoped(['app/Http/Requests/**'])
# Laravel Form Requests

## Define validation labels on requests
When custom validation attribute names or request-specific messages are needed, define them alongside the request rules. Keep dedicated external API requests in the language their contract requires rather than inheriting translated UI labels.
@endscoped

@scoped(['app/Http/Resources/**'])
# Laravel API resources

## Include relationships according to the resource contract
Access relationships directly when the resource contract requires them; use `whenLoaded()` for relationships whose presence varies by caller. `whenLoaded()` requires an Eloquent model-backed resource; do not use it on already serialized arrays.

## Use one serialized key per relationship
Keep Eloquent relationship methods in camelCase and expose each relationship under its snake_case key, for example `workOrders()` as `work_orders`. When both sides ship together, update the resource and its consumers together. Do not emit duplicate keys or read both spellings in the client. Update affected tests when authorized, otherwise report outdated expectations. Never add production compatibility code for test fixtures. Keep a temporary alias only for an identified, independently released consumer with a documented removal condition.

## Extend resource base arrays
When a resource extends its model serialization, spread `parent::toArray($request)` and append the resource-specific fields.

## Compose nested resources consistently
Serialize loaded relationships through their dedicated resources and wrap optional relationships with `whenLoaded()`. Use an explicit field list when the response contract must expose a constrained set of attributes.

## Load relationships at the query boundary
Eager-load every relationship a resource needs before serialization. Read loaded relationship properties rather than starting relationship queries inside resources; use `morphWith` for nested relationships on `morphTo` types.
@endscoped

@scoped(['app/Models/**'])
# Laravel models

## Use fillable allow-lists
Define mass-assignable attributes with `protected $fillable` allow-lists; do not use `$guarded` block-lists.

## Keep model events in booted
Register model lifecycle hooks in `protected static booted()` methods rather than separate observer classes.

## Use Attribute accessors and mutators
Define accessors and mutators with methods returning `Attribute`; do not add legacy `getXxxAttribute()` or `setXxxAttribute()` methods. When converting legacy accessors, preserve their caching behavior: `Attribute` caches object-valued results by default, so use `withoutObjectCaching()` for computed collections that must be recalculated on each access. Do not disable object caching universally or confuse it with relationship or permission caching.

## Model list search
For searchable list models in a project with a `HasSearch` trait, use it and declare the searchable columns on the model. When adding or changing search functionality, review the entire affected query, including existing search columns and indexes. Add missing indexes that support the database engine, operator and query shape. PostgreSQL `ILIKE '%term%'` searches require trigram indexes. Weigh separate and multicolumn GIN indexes against selectivity and write cost. Avoid redundant indexes and report gaps outside the affected search separately.

Use reversible migrations and account for locking and recovery after interruption. When verification is authorized, compare representative search results and query plans in isolation before and after the change.

## Define polymorphic ownership on models
Represent persisted `*_type` and `*_id` pairs with `morphTo` and add inverse `morphOne` or `morphMany` relationships only where application code needs them. When a record has no morph owner, define the ordinary keyed relationship matching its stored columns so callers can eager load the complete graph.
@endscoped

@scoped(['app/Casts/**', 'app/Models/**', 'app/ValueObjects/**'])
# Laravel casts and value objects

## Model persisted values with casts and value objects
Place reusable persisted transformations in `app/Casts`. Keep serialization and display formatting for domain values on paired `app/ValueObjects` classes.
@endscoped

@scoped(['app/Enums/**'])
# Laravel enums

## Use backed application enums
Define application enums as string- or int-backed enums in `app/Enums`, with PascalCase case names. For new int-backed status enums, use negative integers for rejected statuses and assign initial values in increments of 100 (100, 200, 300), leaving room for intermediate steps. When extending an existing enum, preserve its backing values and follow its numbering scheme. Never renumber existing cases as a style change.

## Serialize Inertia enums with Arrayable
When an enum crosses an Inertia boundary, implement an `Arrayable` label/value contract and pass enum cases directly instead of rebuilding option maps.
@endscoped

@scoped(['routes/**'])
# Laravel routes

## Bind routed models implicitly
Use implicit Eloquent route model binding by default. When a placeholder resolves to different model classes through a sibling morph alias, register an explicit binding in a service provider; do not make shared base-model binding depend on request state.
@endscoped

@scoped(['database/migrations/**'])
# Laravel migrations

## Declare foreign keys by column name
Declare foreign keys with `foreignId('...')->constrained()`; do not use `foreignIdFor()`.
@endscoped

@scoped(['lang/*.json'])
# Translations

## Use dotted semantic translation keys
When adding JSON translations, use dotted semantic keys; reserve full-sentence keys for package compatibility. Where frontend translation support is configured, reference the same keys from PHP and Vue.
@endscoped

@scoped(['app/Http/Controllers/Api/**', 'app/Http/Requests/Api/**', 'app/Http/Resources/Api/**', 'routes/api.php', 'routes/api/**'])
# External APIs

These rules apply when developing an external integration API. They do not require adding one or changing existing first-party authentication.

## Keep integration contracts independent of the UI
Use a stateless, versioned contract with stable JSON resource shapes, ISO dates, documented pagination and standard HTTP status codes. Do not expose UI-only props or require consumers to reproduce Inertia behavior. Additive changes can stay in the current version; breaking changes require a new version.

## Share domain validation across transports
Use dedicated API Form Requests with the same domain validation semantics as the Inertia forms. Share rule definitions where useful, keeping transport-specific payload shapes at the request boundary.

## Preserve complete domain values
When domain enums provide a full `toArray()` representation, serialize that representation. Return `JsonSerializable` or `Arrayable` value objects directly rather than reducing them to only their raw value or label. Configure a common API date format centrally and return date objects instead of formatting dates in each resource.

## Maintain the documented contract
When an OpenAPI generator is configured, keep its metadata in sync with route, request, response, authentication and scope changes. Review authorization scopes when scoped endpoints change, and document breaking changes before release.
@endscoped

@scoped(['tests/Feature/**'])
# Feature tests

## Assert successful mutations have no errors
For successful session-backed form submissions, call `assertSessionHasNoErrors()` first. Assert the response or redirect target when it is part of the contract, then verify the intended effect, such as a persisted change, stored file or dispatched job. A redirect alone does not prove that the mutation succeeded.

## Isolate database-refresh tests
When test execution is authorized, make sure tests using database refresh traits such as `RefreshDatabase` run against an isolated testing database or environment. Never run them against the development database.
@endscoped
@endif

@scoped(['resources/js/**'])
# Robuust Vue

## Use JavaScript script setup SFCs
Write Vue SFCs in JavaScript with `<script setup>`. Do not introduce TypeScript-only props or Options API components.

## Prefer shared Vue components
Use `@robuust-digital/vue-components` before creating local UI primitives. Add local primitives only for behavior that is demonstrably project-specific.

## Use generated frontend route contracts
When the project has Wayfinder, use its generated functions from `@/routes` and `@/actions` for URLs and endpoint actions. Do not construct URLs by hand.

## Match date operations to the required precision
Prefer the project's date library for arithmetic and comparisons. Distinguish calendar days from exact instants. For example, adding one calendar day can differ from adding 24 hours across a daylight saving change. Keep date objects until an operation needs another representation, such as a grouping or sort key, serialized value or display label. Avoid formatting a date only to parse it again.

## Format display values with useIntl
Format user-facing dates, times, numbers and currency with the project's `useIntl` composable when it has one.

## Use declarative Inertia forms
Use the native Inertia `<Form>` component with named inputs and generated Wayfinder actions for ordinary endpoint forms, and read validation errors and form state from its slot instead of page-level errors. Keep `useForm` when programmatic state or submission control has a concrete benefit, and preserve existing reset, focus and submission behavior when converting a form. The `inertia-best-practices` skill holds the details.

## Prefix Vue template keys
Every dynamic `:key` includes a stable semantic prefix that identifies the rendered collection or component context. Prefer domain identifiers over array indexes, for example ``:key="`action-${action.value}`"``. Never use an array index solely to satisfy this convention.

## Resolve UI capabilities client-side
When the project has a `usePermissions` composable, use it for UI-only permission checks on authenticated pages. Check the permissions required by both the destination and its enclosing route groups. Use permissions instead of role names and apply the same checks to desktop and mobile navigation, including on shared pages. Do not duplicate complex policies in Vue or add backend capability props solely to control frontend visibility. Always enforce access on the server.

## Use canonical Tailwind utilities
Use the canonical utility when the tooling suggests one, for example `aspect-106/99` instead of `aspect-[106/99]`.

## Mock backend data in its Laravel shape
For pure frontend shell slices, mock backend data the way Laravel and Inertia deliver it: `snake_case` field names, raw ISO date strings and the existing formatting helpers. Keep small static option arrays inline in Vue props when readable, and larger repeated mock datasets in script data.
@endscoped

@scoped(['resources/js/pages/**'])
# Inertia pages

## Declare persistent page layouts
Declare each page layout in `defineOptions` and compose persistent layouts there instead of in the template.
@endscoped

@scoped(['resources/js/components/**'])
# Vue components

## Use declarative Inertia forms in dialogs
For ordinary forms, use `:as="Form"` when the installed Drawer or Modal forwards the required props, events and scoped slots. Otherwise compose an explicit `<Form>`. Verify that named fields and the actual submit button belong to the same HTML form, including across Teleport. Keep one owner for submission, errors and processing. Use `useForm` for a concrete programmatic need such as a selection spanning pages or actions with different completion behavior. Multiple buttons alone do not justify it.

## Model component-owned v-model state
Use `defineModel()` for component-owned `v-model` contracts. Avoid computed pass-through adapters that do not transform the model value.

## Define runtime component props
Define component props with runtime Vue prop definitions, including type and required or default behavior where relevant.
@endscoped

@scoped(['resources/js/layouts/**'])
# Inertia layouts

## Pass persistent layout state explicitly
Pass page-specific state through `setLayoutProps` where the project provides it. Keep shared modal and navigation handling in the persistent layout when it owns that UI.
@endscoped

@scoped(['resources/css/**'])
# Tailwind CSS

These rules follow the `laravel-inertia-template` stylesheet layout; where a project's layout differs, follow the project.

## Reserve component files for multi-part styling
Create `resources/css/components/<component>.css` only for reusable styling with coordinated parts and variants or states, or for rich text and integration markup that cannot take utilities, such as `wysiwyg.css`. Ordinary layout, spacing and typography stay as utilities in Vue templates.

## Register components with a layer
Import a component file in `resources/css/styles.css` with `@import "./components/<component>.css" layer(components);`; the component file itself has no `@layer components` wrapper.

## Prefer @apply
Prefer `@apply` over native properties; use native CSS only for custom properties, unsupported utilities or complex custom styling. Put each utility on its own line when an `@apply` holds more than four.

## Keep the style areas
Import styles through `resources/css/styles.css` and keep its order of Tailwind, vendor, config, base and components. Theme tokens live in `resources/css/base/config.css`; third-party styles and their configuration, such as the `--rvc-*` custom properties for `@robuust-digital/vue-components`, live in `resources/css/vendor`.

## Follow the Stylelint config
Follow `.stylelintrc.yml`.
@endscoped
@endif
