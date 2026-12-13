# Proposal

## Why

A password field gives no way to check what was typed. Every authentication form in the wild re-implements the same eye button, badly: a button that submits the form, loses focus, or resets the value. The package can ship it once, correctly.

## What Changes

- `eli:input` gains a **`viewable`** prop. With it, a `type="password"` input renders a trailing eye toggle that switches between masked and visible text in the browser.
- The toggle is a real button (`type="button"`, so it never submits), exposes `aria-pressed`, and carries a translated label (`Show password` / `Hide password`) in English and Spanish.
- The value and the Livewire binding are untouched: only the input's `type` changes, so `wire:model` keeps working and no request is issued.
- **Not included:** a toggle on non-password inputs (it renders nothing there), caps-lock warnings, and copy-to-clipboard.

## Capabilities

### New Capabilities

None.

### Modified Capabilities

- `form-controls`: gains the rule that a password control can be revealed, that the toggle is a non-submitting button with a translated, stateful label, and that revealing does not alter the value or the binding.

## Impact

- `input.blade.php`, a small `input/password-toggle` partial (included, not a component), a `uiPassword` widget, two translation keys per locale, tests and docs.
- **Risk:** a host with its own eye button now renders two. The prop is opt-in, so nothing changes unless `viewable` is passed.
