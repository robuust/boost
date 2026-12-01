---
name: a11y
description: Accessibility scope for frontend UI. Use when building, slicing or changing templates, components or interactions, and when the user asks for accessibility work.
metadata:
  author: rutgerbakker
  version: "1.0"
---

# Accessibility scope

Accessibility in Robuust projects is native-first and minimal: semantic HTML carries it, and a frontend slice keeps the scope of the requested design and behavior. Explicit user instructions and project rules take precedence.

## Every UI change

- Follow the project's existing accessibility patterns. Build with native semantic HTML: `button` for actions, `a` for navigation, a logical heading order, lists, a `label` for each form field and `alt` on images (empty for decorative ones).
- Give a control without visible text, such as an icon-only button, an accessible name: `aria-label`, or the project's visually-hidden text pattern. Add `aria-hidden="true"` to decorative icons. Beyond that, use ARIA only where the existing pattern already does.
- When changing UI, preserve its accessible names, keyboard interaction, focus behavior and meaningful HTML.
- Keep the implementation focused on the requested design and behavior. Accessibility plugins (such as Swiper's A11y module), extensive ARIA configuration, and accessibility-specific interaction logic, state or abstractions are accessibility work: add them only when the user explicitly requests it.

## Requested accessibility work

A request names accessibility itself, for example "make the carousel keyboard-operable", "trap focus in this modal" or "fix these audit findings". Treat it as its own scope:

- Implement what was asked, in this order of preference: native elements and existing project components, then the library's own accessibility option, then custom ARIA or interaction logic.
- Report what changed and what remains unverified, such as a screen reader or keyboard check.
