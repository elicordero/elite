# Design

## Context

See proposal.md — Why. Verified platform facts that drive every decision here:

- `<dialog>` + `showModal()` is Baseline Widely (97%+): focus moves inside, outside content becomes inert, Escape fires a preventable `cancel` then `close`, `::backdrop` and the top layer are free, and the browser restores focus to the previously focused element. Nested modals stack and Escape closes the top one. **Scroll lock is not included.** `aria-modal` is implicitly true only for `showModal()`.
- Livewire's DOM morph strips the `open` attribute from a `<dialog>`, auto-closing it (upstream PR #9569 exists for exactly this). Open state therefore cannot live in server-rendered markup.
- Livewire 4.4 **bundles `@alpinejs/focus`**, so `x-trap` is available inside a Livewire host with no extra plugin — but the package does not need it once dialogs are native.
- Popover API is Baseline (2025): `popover="auto"` gives light dismiss, `popover="hint"` does not exist in Safari.
- CSS anchor positioning only reached Baseline "newly" on 2026-12-08 (Safari 27, Firefox 162). It is **not** safe as the only placement mechanism.
- Flux has no Sheet or Drawer; its closest primitive is a modal flyout with a side position. Tabs are a Pro component there.

## Goals / Non-Goals

**Goals:**
- Overlays that are accessible by construction: the browser owns the modal contract; our JS owns only state.
- Zero new dependencies, PHP or JS.
- State that survives Livewire updates without listeners piling up.

**Non-Goals:**
- `wire:model` on overlay open state (see D2).
- Anchor positioning, submenus, context menus, hover cards, command palette.
- Drag-to-dismiss physics on Drawer.
- Full parity with Flux's Pro tabs (scrollable variants, segmented/pills are Phase 4 styling, not this change).

## Decisions

### D1 — Dialog, Sheet and Drawer are native `<dialog>` elements

`showModal()` on open, `close()` on dismiss. Sheet and Drawer are the same primitive with edge placement (`right`, `left`, `top`, `bottom`) and different framing: Sheet is an edge panel with a header/footer; Drawer is bottom-anchored with a visible handle.

- **Why:** the browser provides focus trapping, inert background, top-layer stacking, Escape ordering and focus return. Re-implementing any of that is the single biggest source of overlay bugs.
- **Alternatives rejected:** `x-trap` + a positioned `<div>` (re-implements inertness, stacking and focus return, and only works where Alpine exists); the Popover API (always non-modal, so no trap or inert background).
- **Consequence:** the dialog element is marked `wire:ignore`, and modal semantics require Livewire/Alpine to be present. Without it, the element can still be shown non-modally with the `open` attribute — documented, not silently different.

### D2 — Open state is client-owned; the server talks through events

The component renders a `<dialog>` with `wire:ignore` and an Alpine `x-data` holding `open`. Server-side code opens it by dispatching an event (`$this->dispatch('ui-dialog-open', name: 'edit')`), never by rendering `open`.

- **Why:** Livewire's morph strips `open` (verified upstream), so a server-rendered open state closes the dialog on the next update. Keeping state client-side is the only stable option short of re-implementing the morph fix.
- **`wire:model` rejected:** Flux supports it by entangling their own JS with Livewire's internals; doing that here would couple us to Livewire internals for a feature the event API covers.
- **Consequence:** the README states plainly that `wire:model` on a dialog is not supported, and shows the event pattern instead. Tests assert the dispatch, not a model round-trip.

### D3 — Placement is absolute positioning, not anchor positioning

Dropdown, Popover and Tooltip render a `relative` wrapper with an absolutely positioned panel; placement comes from `position`/`align` props mapped to inset classes.

- **Why:** anchor positioning became Baseline four days ago (Safari 27). Shipping it as the only mechanism breaks every Safari ≤26 user, which is most of them.
- **Alternative deferred:** adopt `anchor-name`/`position-area` behind `CSS.supports()` once Safari 27 is the floor; the props already map 1:1 onto `position-area` values.
- **Consequence:** panels are clipped by `overflow: hidden` ancestors. Documented as a known limitation; portals are out of scope.

### D4 — Dropdown is a menu button; Popover is non-modal content

Dropdown: trigger carries `aria-haspopup="menu"` and `aria-expanded`; panel is `role="menu"`; items are `role="menuitem"`; Arrow/Home/End move focus, Escape closes and returns focus to the trigger, focus moves to the first item on open.

Popover: no `aria-modal`, no inert background, no focus trap — it is content anchored to a trigger, dismissed by Escape or an outside click, and its content is interactive.

- **Why:** they are different ARIA patterns (APG menu button vs non-modal dialog); collapsing them into one widget would produce a menu that traps focus or a popover that steals it.
- **Consequence:** Dropdown is for actions, Popover for content. The README says so in one line each.

### D5 — Tooltip is a description, never a container

`role="tooltip"` on the panel, `aria-describedby` on the trigger, shown after a short delay on hover and on focus, dismissed by Escape and blur. It never receives focus and never contains interactive content.

- **Why:** APG is explicit that a tooltip must not be interactive and must not be a focus target; using it for menus is the most common overlay mistake.
- **Consequence:** there is no `toggleable`/`interactive` prop (Flux has both). Anything interactive belongs in Popover. Without the runtime the tooltip stays hidden — there is no CSS-hover fallback, because a hover-only panel would also appear in hosts that do run the runtime and would not be announced by assistive tech.

### D6 — Accordion is `<details>`, with native exclusivity

Each item is `<details>` + `<summary>`; `exclusive` maps to the `name` attribute on `<details>`, which the platform honours for single-expansion.

- **Why:** disclosure semantics, keyboard operation and state come free, and it works even without Alpine. Alpine is used only to animate height.
- **Consequence:** the arrow-key-between-headers behaviour of the APG accordion is not implemented (it is optional in APG and the platform does not provide it); Tab between summaries is the supported navigation, documented.

### D7 — Tabs own their roving tabindex in Alpine

`role="tablist"`, each tab `role="tab"` with `aria-selected`, only the active tab `tabindex="0"`, Arrow keys move and activate, Home/End jump to the ends, panels are `role="tabpanel"` with `aria-labelledby` and `tabindex="0"` when they hold no focusable content.

- **Why:** roving tabindex is the part of the tabs pattern that cannot be expressed in markup; it must be scripted.
- **Consequence:** Tabs require the Alpine runtime (Livewire). The selected tab can be driven by a Livewire property through an event, not `wire:model`, for the same reason as D2.

### D8 — Scroll lock is ours; motion respects the user

Opening a modal adds a class that sets `overflow: hidden` on the document element and removes it on close, counting nested opens so two stacked dialogs do not unlock the page early. Open/close transitions use `--ui-duration-*`/`--ui-ease-*` and are disabled under `prefers-reduced-motion`.

- **Why:** `<dialog>` does not lock scroll; a modal that lets the page scroll behind it is a visible defect.
- **Consequence:** the lock is applied to `document.documentElement`, not `body`, and is always released on `close`, including Escape.

### D9 — One runtime, registered once, torn down on morph

All widgets register through `Alpine.data('ui…')` inside a single `livewire:init` listener, guarded by a boot flag. Widgets read state from their own root element and clean up in `destroy()`.

- **Why:** Livewire morphs replace nodes; listeners bound to removed nodes leak and double-fire. Alpine's `destroy` hook is the teardown point.
- **Consequence:** no widget binds document-level listeners without removing them; the suite asserts the runtime file registers nothing outside `livewire:init` and never starts Alpine.

## Risks / Trade-offs

- **No `wire:model` on open state** → the event API is the documented path; a team expecting Flux parity will notice. Stated in the README and in the proposal.
- **Clipping inside `overflow: hidden`** → known limitation of absolute positioning; portal/anchor-positioning adoption is the fix, recorded for Phase 4.
- **Escape stacking** (tooltip inside dialog) → handled by native dialog ordering plus our own listeners stopping propagation; tested at the markup level and stated as browser-verified only in a real browser.
- **`<details name>` exclusivity** → platform support is broad but recent; a non-supporting browser renders an independent accordion, which is a graceful degradation.
- **Alpine is unavailable without Livewire** → modal and tab behaviour requires the runtime; the README states which components degrade (Accordion works, Tooltip shows on hover via CSS, Dialog can be shown non-modally).
- **Browser behaviour cannot be asserted in PHP** → tests cover ARIA wiring, attributes, state classes and event dispatches; anything requiring a real browser is named as a limitation instead of claimed as verified.

## Migration Plan

1. Extend `resources/js/ui.js` with the widget registrations.
2. Add the eight component views and their sub-views.
3. Add overlay config (duration, placement defaults) to `config/ui.php`.
4. Update the README component reference and the doc-compile test.
5. Rollback: pre-1.0, no release tagged — revert the commit.

## Open Questions

- Whether Sheet and Drawer should collapse into one component with a `variant` — deferred until both are used in the workbench demo; does not change these specs.
