# Proposal

## Why

A combobox option highlights only when it is the keyboard-active one (`option-active`), so a user moving the pointer over the list gets no feedback and cannot tell what a click would select. The command palette shares the same gap.

## What Changes

- `combobox.option` and `command.item` gain the hover treatment (`bg-ui-accent` / `text-ui-accent-foreground`), matching the menu items that already have it.
- The option element reports the same class on hover as the keyboard-active state, so pointer and keyboard read identically.
- **Not included:** hover changing the active option (Enter selecting the hovered one) unless it is trivial to wire; the visual is the request.

## Capabilities

### New Capabilities

None.

### Modified Capabilities

None — visual state only.

## Impact

- Two entries in `config/ui.php` and, if wired, a small addition to the combobox widget.
- **Risk:** none beyond hover and keyboard fighting for the same colour; both use the same pair, so they cannot look different.
