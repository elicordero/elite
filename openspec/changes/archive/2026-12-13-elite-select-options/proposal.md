# Proposal

## Why

The native `<select>` renders its option list with the operating system's widget, so the panel cannot match the rest of the interface. Worse, in dark mode many platforms paint the list with a light system background while our select keeps dark text — an unreadable combination.

Two things are conflated in the complaint: the *closed* control (ours, styled) and the *open* list (the OS, unstyled). Only the second is a platform limitation.

## What Changes

- The select element gains a stable `ui-select` class and a scoped rule that hands our tokens to the option list (`background-color`, `color`), which is the entire surface a native option accepts. This fixes dark-mode legibility.
- Documentation states the constraint plainly and points to `eli:combobox` as the component that renders a fully styled, keyboard-accessible list, since that is what it already is.
- **Not included:** a `variant="listbox"` on select. It would duplicate combobox and re-implement listbox ARIA, which the archive explicitly rejected.

## Capabilities

### New Capabilities

None — visual correction and documentation.

### Modified Capabilities

None.

## Impact

- One class in `select.blade.php`, one scoped rule in `components.css`, a paragraph in the README and the agent skill, and a test asserting the rule targets the select's own options only.
- **Risk:** option styling support varies (Chromium and Firefox honour it, Safari partially). The fix never makes things worse: where unsupported, the OS default applies as today.
