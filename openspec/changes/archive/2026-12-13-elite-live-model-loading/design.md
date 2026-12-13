# Design

## Context

See proposal.md. Livewire already ships the mechanism: `wire:loading` toggles an element while a request runs, and `wire:target="property"` narrows it to that property. The package can therefore implement this without a line of JavaScript — its only job is to detect the live binding and place the element.

## Goals / Non-Goals

**Goals:** a per-field indicator with no JS, no layout shift, and no markup change for controls that do not need it.

**Non-Goals:** blocking the control, optimistic updates, a global indicator, remembering the loading state across renders.

## Decisions

### D1 — Detect the binding from the component's attributes, not from a new prop

If an attribute key starts with `wire:model` and contains `.live`, `.blur` or `.change`, its value is the target.

- **Why:** a `loading` prop would force every caller to repeat what the binding already says, and would drift from the actual modifier.
- **Consequence:** `wire:model` without a live modifier renders nothing — the request only happens on submit, where a field spinner would be wrong.

### D2 — The indicator is `wire:loading` + `wire:target`, delayed

`wire:loading.delay.shorter` with `wire:target="{{ $property }}"`.

- **Why:** the platform already knows when the request starts and ends; a delay avoids a flash on a fast round-trip.
- **Consequence:** the target must be the exact property string, dotted paths included. A wrong target silently never shows — so the tests cover both cases.

### D3 — One partial, four consumers

`field.loading` renders the element; input, textarea, select and combobox include it. Bare controls gain a `relative` wrapper **only** when the indicator exists.

- **Why:** four copies of a spinner would drift; wrapping unconditionally would change markup for every host.
- **Consequence:** the spec pins the "byte-identical without a live binding" rule so the wrapper cannot leak.

### D4 — Decorative, not announced

`aria-hidden="true"` on the indicator, no `role="status"`.

- **Why:** a live region firing on every keystroke is hostile to screen-reader users; the control's own value change is the feedback that matters.
- **Consequence:** reduced motion is inherited from the spinner animation's existing neutralization.

## Risks / Trade-offs

- **Delayed indicator missed on very fast requests** → that is the point of the delay; a flash is worse.
- **`wire:target` mismatch** → silent absence, so covered by tests for plain and dotted bindings.
- **A host that renders its own spinner** → two indicators; documented that the package adds it only for live bindings, so a host adding its own `wire:loading` around the field should drop one of them.
