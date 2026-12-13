# Design

## Context

See proposal.md. A native option accepts almost nothing: browsers ignore padding, borders, radius and structure on `<option>`, and only Chromium/Firefox honour `background-color` and `color` reliably. The open list is drawn by the platform.

## Goals / Non-Goals

**Goals:** readable options in dark mode; an honest path to a fully styled list.

**Non-Goals:** faking a styled native dropdown, adding a listbox variant, publishing a second select.

## Decisions

### D1 — Style the only properties the platform accepts

`.ui-select option { background-color: var(--ui-card); color: var(--ui-foreground); }`, scoped to our own select so a host's selects are untouched.

- **Why:** it is the whole available surface; it fixes the dark-mode defect without pretending the panel can match the design.
- **Alternative rejected:** `appearance: none` plus a custom panel — that is combobox, already shipped.

### D2 — Point to combobox instead of duplicating it

The docs say: native select when the platform look is acceptable and no search is needed; `eli:combobox` when the list must match the interface, in which case the list is ours and search comes with it.

- **Why:** two components with one job is how a library rots; the user already has the styled list, under a different name.
- **Consequence:** select keeps its Phase 2 contract (native, `wire:model` on the element, `multiple` support) and gains no new behaviour.

## Risks / Trade-offs

- **Safari ignores option colours** → unchanged from today; documented.
- **A host expecting a styled select** → the docs redirect to combobox before they build one; the migration is a tag rename plus `wire:model` moving to the component.
