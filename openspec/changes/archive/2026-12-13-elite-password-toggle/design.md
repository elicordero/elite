# Design

## Context

See proposal.md. The input already merges its `type` from a prop, and a registered-widget runtime exists (`Ui.register` handed to Alpine once at `livewire:init`).

## Goals / Non-Goals

**Goals:** one behaviour, correct for keyboard and screen readers, no impact on the bound value; zero markup change unless opted in.

**Non-Goals:** caps-lock hints, clipboard, strength meters, toggling on non-password inputs.

## Decisions

### D1 — `viewable` is opt-in and type-gated

The toggle renders only when the prop is passed **and** the type is `password`.

- **Why:** an eye icon on an email field is noise; a host with its own toggle keeps full control.
- **Consequence:** `viewable` on other types renders nothing rather than throwing — the prop describes an intent the control cannot honour, and failing a render for it would be hostile.

### D2 — The widget flips `type`, nothing else

`uiPassword` holds one boolean and binds `x-bind:type="shown ? 'text' : 'password'"`.

- **Why:** the value, the model binding and the element's identity stay untouched, so `wire:model` never re-syncs and no request fires.
- **Alternative rejected:** replacing the input — it would lose focus, selection and Livewire's binding.

### D3 — A real button with a stateful, translated label

`type="button"`, `aria-pressed` (static `false` plus a live binding), and `aria-label`/`title` swapping between two keys in `ui::messages`.

- **Why:** `type="button"` is the difference between a reveal and a submitted form; the label is what a screen reader announces, so it must describe the *action*, not the icon.
- **Consequence:** two new translation keys per locale; a missing translation would render the key, which the tests catch.

### D4 — The toggle sits in the control row, not absolutely positioned, when the field is composed

In the shorthand field it is a flex sibling after the input, ahead of any trailing icon; in a bare input it is absolutely positioned inside the conditional wrapper.

- **Why:** absolute positioning over a trailing icon produced an overlap once already (the loading ring); a row slot cannot collide.
- **Consequence:** the bare-input wrapper now also exists for `viewable`, not only for a live binding.

## Risks / Trade-offs

- **Two eye buttons** for a host that already renders one → opt-in prop; documented.
- **`type` swapping and password managers** → they track the field by name/id, both unchanged; the known caveat is that some managers stop offering to save a field that is currently `text`, which is inherent to the feature.
