# Proposal

## Why

Phase 2 shipped 16 components that are static or form-bound: they render markup, forward `wire:*`, and need no client state. The half of a UI library that teams actually spend time fighting — overlays and disclosure — is still missing, and it is the half where accessibility, focus management and Livewire re-rendering break first.

Phase 3 adds the eight interactive components, built on platform primitives where they exist (native `<dialog>`, `<details>`) instead of re-implementing focus traps and roving tabindex in JavaScript.

## What Changes

- Adds **Dialog, Sheet, Drawer, Dropdown Menu, Tooltip, Popover, Tabs and Accordion** as anonymous Blade views plus a shared client runtime.
- Extends `resources/js/ui.js` into a real runtime: `Alpine.data` registrations under a `ui` prefix inside `livewire:init`, open/close state, focus return, Escape and outside-click dismissal, and teardown that survives Livewire DOM morphs.
- Keeps the Phase 1 rule intact: the package never bundles or starts Alpine. Any Alpine plugin it needs is registered against Livewire's instance, and a missing plugin degrades to a documented fallback rather than a broken widget.
- Uses the **native modal primitive** for Dialog/Sheet/Drawer so focus trapping, Escape, background inertness and the top layer come from the browser, and **`<details>`** for Accordion's baseline disclosure.
- Adds configuration for overlay animation duration/easing and default placement, reusing the token layer (`--ui-duration-*`, `--ui-ease-*`).
- Documents keyboard interaction and ARIA per component, and keeps the doc-compile test honest about every snippet.
- **Not included:** Combobox, Command palette, Context Menu, Hover Card, Alert Dialog, Date Picker, Calendar, Sidebar, Data Table, Chart, Toast. Popover and Dropdown do not gain nested submenus.

## Capabilities

### New Capabilities

- `overlay-dialog`: Modal surfaces — Dialog, Sheet and Drawer: open/close lifecycle, focus trap and focus return, Escape and backdrop dismissal, scroll containment, side placement, and the distinction between a dismissible and a non-dismissible surface.
- `overlay-menu`: Dropdown Menu — trigger semantics, item roles, roving focus, type-ahead-free keyboard navigation, selection and dismissal, and separation of trigger from panel.
- `overlay-floating`: Anchored surfaces — Tooltip and Popover: placement relative to a trigger, hover/focus versus click triggers, light dismissal, and the accessibility difference between a description (tooltip) and content (popover).
- `disclosure`: State-toggling content — Tabs and Accordion: single/multiple expansion, roving tabindex for tabs, `aria-expanded`/`aria-controls` wiring, and state that survives a Livewire update.
- `client-runtime`: The shared browser contract — Alpine registration through `livewire:init`, idempotent boot, teardown on morph, reduced-motion handling, and the no-own-Alpine rule.

### Modified Capabilities

None. Phase 1 and Phase 2 contracts stay as they are; these capabilities consume the tag syntax, variants, tokens and Livewire passthrough unchanged.

## Impact

- **New files:** eight component views plus sub-views (e.g. `dropdown/item`, `tabs/list`, `tabs/panel`, `accordion/item`), a shared overlay partial, and `resources/js/ui.js` growing from a hook into a runtime with per-widget Alpine components.
- **Dependencies:** none expected in PHP. On the client, either the package implements a small focus/positioning layer itself or it depends on an Alpine plugin registered against Livewire's Alpine — decided in `design.md` from verified platform facts, not assumed.
- **Config:** overlay animation and placement defaults, added to the existing `ui.php` surface.
- **Tests:** Alpine-driven behavior cannot be asserted in PHP alone; the suite covers rendered ARIA wiring, attribute passthrough, state classes and Livewire round-trips, and names explicitly which behaviors need a browser harness.
- **Risk:** the largest in the project so far — focus management, Escape stacking (tooltip inside dialog), and Livewire morphs destroying listeners. Each gets an explicit scenario, and anything unverifiable is stated as a limitation instead of claimed.
