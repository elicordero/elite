# Proposal

## Why

A control bound with `wire:model.live` (or `.blur` / `.change`) fires a request as the user interacts, but nothing in the UI says so. Teams either add `wire:loading` by hand around every field or accept a form that feels dead for the round-trip. Flux solves this inside the field: the control shows a small indicator while its own request is in flight.

## What Changes

- A control that carries a live model binding renders a **field-level loading indicator scoped to its own property** — `wire:loading` with `wire:target` set to the bound property, delayed so a fast round-trip does not flash.
- Applies to input, textarea, select and combobox. Checkbox, switch and radio bindings are toggled by a click and do not get a spinner; a spinner inside a checkbox is noise.
- The indicator is decorative and hidden from assistive tech; announcing "loading" for every keystroke would be worse than silence.
- Bare controls gain a positioning wrapper **only when** a live binding exists, so existing markup is unchanged for everyone else.
- **Not included:** disabling the control during the request, optimistic values, or a global request indicator — the first changes behaviour, the last is the host's decision.

## Capabilities

### New Capabilities

None.

### Modified Capabilities

- `livewire-integration`: gains the rule that a live-bound control reports its own loading state, scoped to its property, and that the indicator is decoration rather than an announcement.

## Impact

- One new partial (`field.loading`), a small CSS primitive, four control views, tests per control and the documentation.
- **Risk:** `wire:target` must match the property exactly, including dotted paths; a mismatch shows an indicator that never appears. Verified by tests for the plain and dotted cases.
