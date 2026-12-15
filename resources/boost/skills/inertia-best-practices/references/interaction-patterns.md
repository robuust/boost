# Forms, dialogs and search

## Submission and payload

- Bind named controls to the Form Request's expected shape, including nested fields, arrays and checkbox values. Check what custom controls submit. Disabled fields are omitted from native form data. Confirm whether a read-only value must travel. Use a transform only for a real payload difference, such as rows outside the DOM. Let the request or resource provide canonical types and defaults.
- Use the form's `errors`, `processing`, `isDirty` and `submit` where needed. Bind visible spinners, including the footer, to the same processing state. Use `disable-while-processing` when the whole form should be inert. Prefer `reset-on-success` for completed entries or `set-defaults-on-success` for editors that stay open. Keep callbacks for behavior such as closing on success. Use a direct router visit for navigation or requirements the form APIs cannot cover.
- For multiple actions on one endpoint, a named submit button can distinguish “save” from “save and continue”. For different destinations, check how the installed Form resolves its action. A button's `formaction` alone does not determine the Inertia URL. Use programmatic control for genuinely different completion paths, as in the [PDF dialog](review-decisions.md#pdf-dialog).

## Dialog composition

- Check Drawer and Modal separately. Use `<Drawer :as="Form">` or `<Modal :as="Form">` when the installed component forwards the required props, events and scoped slots. An `as` prop alone is insufficient. Verify that named fields and the footer's real submit button belong to the same HTML form across Teleport. Avoid nested forms.
- Otherwise use an explicit form that exposes state where needed. An outer Form can provide missing slot state. An inner Form with a ref and a footer button linked by form ID can give a close handler access to `isDirty`. Match the component's actual slot and event names. Do not copy form state through event handlers.
- For a delete confirmation, use the existing route and HTTP method, disable the destructive action during submission and close only after success. Show failures in the open dialog.

## Editable drafts

- Start with named inputs and native defaults when fields have no reactive dependencies. When fields depend on each other or drive a live preview, bind `v-model` to a local draft. Use `defineModel()` when sharing that draft with a child editor. Do not bind to the original record or share mutable nested values with it.
- A separate draft may own edits and dirty tracking while `<Form>` owns submission. Keep dialog visibility and record identity local as needed. Initialize fields and defaults on open or record switch, clear the previous record's errors and discard unsaved changes on cancel. Render the refreshed server data after saving.
- Do not overwrite a draft on every prop update. Prefer native defaults, reset and dirty state before snapshots or watchers. A new key may represent a different record, but avoid remounting merely to refresh defaults.

## Validation and retry

Use Laravel's redirect and session errors for ordinary Inertia forms. Display each form's own errors, including any named error bag. Keep a separate API's error contract where applicable. Do not parse JSON `422` responses or maintain a second error store for a session-backed form.

Preserve unsaved input, selections and focus across validation errors and rerenders. Keep the dialog open until the action succeeds. Reset sensitive fields such as passwords only when the flow requires it.

When verification is authorized, edit two fields, trigger a server error on one, correct only that field and inspect the retry payload. For example, enter `37.15` in a euro-prefixed hourly rate field and submit a duplicate email address. The form must retain and resubmit `37.15` after correcting the email. In one native input, `:value.attr` set the initial value without replacing the live edit on rerender. Use it only where the rendered input has that contract.

## Search and filters

- For an explicit search submission, prefer a GET `<Form>` with named controls, the existing route, and its own processing state for action availability.
- For page-level searches, keep URL query parameters as the submitted filter contract. Preserve unrelated query parameters and reset pagination where the existing search contract requires it.
- Do not add manual serialization, a separate loading ref, or a router wrapper when the form already handles the required submission. Live/debounced search may justify a handler. Follow that interaction's existing history and state-preservation behavior.

For a remote combobox whose results belong to the current Inertia page, expose the matches as a page prop. Use `Inertia::optional()` when the results are first needed in the picker. In the search callback, use the project's `reloadProp` helper or `router.reload({ only: [prop] })` with the search data. Preserve the current URL and cancel superseded searches so late responses cannot replace newer matches. Multiple pages can share the query and resource while each reloads its own page prop.

## Dialog pickers

- Keep temporary search, filters and pagination out of the page URL and history unless the dialog state is explicitly shareable. Keep the pending selection separate from the current results so it survives searches, category changes and pagination.
- Cancel superseded reads. On close or apply, cancel pending debounced searches and in-flight reads owned by this dialog. Leave saves and unrelated visits alone. Late responses must never change the URL, replace current results or restore discarded state.
- When verification is authorized, change pages with items selected, close before a debounce fires and while a read is in flight, then reopen. Check both cancel and apply, including which selections persist and whether the URL stayed unchanged.

## Framework references

The conventions above choose among supported APIs. Use the installed version's documentation for their exact signatures and behavior. For v3, see [forms](https://inertiajs.com/docs/v3/the-basics/forms) and [validation](https://inertiajs.com/docs/v3/the-basics/validation).
