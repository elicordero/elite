# Tasks

## 1. Agent skill

- [x] 1.1 Create `resources/boost/skills/laravel-ui/SKILL.md` with the front matter Boost parses (`name` matching the directory, `description`) and the body an agent needs first: integration snippet, the twelve rules that prevent broken output, and the reference index; verify `tests/Feature/AgentDocsTest.php` asserts the front matter and the directory name.
- [x] 1.2 Create the always-on guideline `resources/boost/guidelines/core.blade.php` with at most five lines (package, prefix, dialog event rule, table sort rule, pointer to the skill); verify the test asserts it stays under 20 lines.
- [x] 1.3 Point the README at the skill and state how a host picks it up (`boost:install` / `boost:update`, Boost 2.2+); verify the documentation test still compiles the README snippets.

## 2. Per-component references

- [x] 2.1 Write `references/forms.md` from the actual views and config: button, icon, label, input, textarea, select, checkbox, switch, radio group/item, field, field error, OTP — every prop with its real default, variants, sizes, slots, Livewire placement and traps.
- [x] 2.2 Write `references/layout-display-feedback.md`: card (+ parts), separator, badge, alert, skeleton, spinner, including the accessibility contract per component.
- [x] 2.3 Write `references/overlays.md`: dialog, sheet, drawer, dropdown, tooltip, popover, tabs, accordion, plus `tab` as its own section; document that dialog open state comes from events and that triggers need the runtime.
- [x] 2.4 Write `references/advanced.md`: combobox, command, calendar, date picker, table, sidebar, context menu, chart, documenting the server contracts (table sorting, calendar events) and the missing capabilities (no pie, no tooltips, no drag).
- [x] 2.5 Verify `tests/Feature/AgentDocsTest.php` proves every registered root component has a section and that no documented heading is a component that does not exist.

## 3. Fixes the documentation surfaced

- [x] 3.1 Checkbox `indeterminate` only set an attribute, so the native tri-state never rendered: set the DOM property during initialisation and assert it in the test.
- [x] 3.2 `combobox` and `otp` declared sizes but no default, contradicting the documented `base` default: add `defaults.size` to both entries and verify the rendered class.
- [x] 3.3 The date picker's embedded calendar drew month arrows that dispatched an event nothing handled: render it without navigation and document that month paging needs the standalone calendar.

## 4. Verification

- [x] 4.1 Run the full gate on Laravel 13 + Testbench 11 and on Laravel 12 + Testbench 10; verify both exit 0 with no skipped tests and with Pint, Larastan and 100% type coverage green.
- [x] 4.2 Confirm the skill directory ships inside the package (no publish step required) and that the reference files are listed in `SKILL.md`.
