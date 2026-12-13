# Tasks

## 1. Shared foundations

- [x] 1.1 Add the variant/structural entries for the new components to `config/ui.php` (`combobox`, `command`, `otp`, `calendar`, `date-picker`, `table`, `sidebar`, `context-menu`, `chart`), reusing existing tokens only; verify `tests/Unit/VariantConfigTest.php` asserts an entry exists for every component that resolves classes.
- [x] 1.2 Extend `tests/ArchTest.php` so the existing widget-name guard also covers the new runtime files, and add a check that no new view renders a `<canvas>` element; verify the arch suite passes.
- [x] 1.3 Extend `tests/Feature/ClientAssetsTest.php` to assert the four new runtime files register exactly one widget each and never import or start Alpine; verify it fails if a registration is duplicated.

## 2. Combobox and Command

- [x] 2.1 Implement `combobox.blade.php` and `combobox/option.blade.php` with the APG contract (input role, `aria-expanded`, `aria-controls`, `aria-activedescendant`, listbox options with stable ids and `aria-selected`); verify the `combobox` spec scenarios for roles, active option, filtering, empty state and disabled options.
- [x] 2.2 Implement `ui-combobox.js`: query filtering by label/keywords, active-option management with wrap, Enter/Escape/Tab handling, and a completion/selection event; verify the widget registers once, keeps DOM focus in the input, and adds no document listener that outlives the widget.
- [x] 2.3 Verify value selection: choosing an option writes the value and shows its label, and a host can re-render options from the server without the component issuing requests.
- [x] 2.4 Implement `command.blade.php`, `command/input.blade.php` and `command/item.blade.php` on the same runtime (link or action items, filtered list, Enter activates); verify the command scenarios and that it composes inside `ui:dialog`.
- [x] 2.5 Document Combobox and Command in `README.md` (client filtering boundary, server search, ⌘K inside a dialog, keyboard table) and verify the documented snippets compile.

## 3. Calendar and Date Picker

- [x] 3.1 Implement `calendar.blade.php` and `calendar/day.blade.php`: server-rendered month grid from a `Y-m-d` value, weekday headers honouring `start-day`, localized names through `IntlDateFormatter` with an English fallback, and a table structure; verify both intl paths render a valid grid and that `start-day` moves the first column.
- [x] 3.2 Implement range and availability rules: `min`, `max`, `unavailable` mark days unselectable, `with-today` marks today, and navigation controls change month and year; verify each scenario.
- [x] 3.3 Implement `ui-calendar.js`: arrow-key movement across the grid, Home/End within a week, PageUp/PageDown for months, single tab stop, and selection dispatch; verify the tab-stop contract in markup and the widget registration.
- [x] 3.4 Implement `date-picker.blade.php` composing a read-only input, a trigger and the calendar inside `ui:popover`; verify the input is read-only, the value is `Y-m-d`, selection closes the popover, and `min`/`max` pass through.
- [x] 3.5 Document Calendar and Date Picker in `README.md` (date-only values, no timezones, locale and week start, deferred range mode) and verify the snippets compile.

## 4. Input OTP

- [x] 4.1 Implement `otp.blade.php` as a single input with `autocomplete="one-time-code"`, `inputmode` from `mode`, `maxlength=length`, `pattern`, CSS segmentation and `private` masking; verify the mode constraints, length bound and masking scenarios.
- [x] 4.2 Implement completion reporting (event at full length, optional submit of the surrounding form) and paste handling; verify both scenarios with a real Livewire round-trip.
- [x] 4.3 Document Input OTP in `README.md` (single-field rationale, autofill, paste, no per-character inputs) and verify the snippet compiles.

## 5. Data Table

- [x] 5.1 Implement `table.blade.php`, `table/columns.blade.php`, `table/column.blade.php`, `table/rows.blade.php`, `table/row.blade.php`, `table/cell.blade.php` on a native table with header cells; verify native semantics and that no grid role is used.
- [x] 5.2 Implement sortable headers: a button inside the header cell, `aria-sort` on exactly one header at a time, direction toggle on re-activation and ascending on a new column, dispatching a sort event with column and direction; verify every scenario and that no client-side reordering exists.
- [x] 5.3 Implement alignment, sticky columns, row/cell composition, empty slot and the loading busy state; verify each scenario, including that the header survives an empty body.
- [x] 5.4 Document Data Table in `README.md` (server-driven sort, pagination stays with the host, `aria-sort`, empty/loading) and verify the snippets compile.

## 6. Sidebar

- [x] 6.1 Implement `sidebar.blade.php` and its parts (`header`, `brand`, `nav`, `item`, `collapse`) as an `aside` landmark with list-based navigation, active marking via `aria-current="page"` and link items; verify the landmark, active-item and nested-list scenarios.
- [x] 6.2 Implement collapsing: `collapsible` false/true/mobile, breakpoint behaviour, the collapse control and the collapsed state on the element, with no focus trap and no scroll lock; verify the non-trapping scenarios and the mobile breakpoint.
- [x] 6.3 Implement `sticky` and verify the component never writes cookies or local storage.
- [x] 6.4 Document Sidebar in `README.md` (layout region, not an overlay; persistence is the host's job) and verify the snippets compile.

## 7. Context Menu

- [x] 7.1 Implement `context-menu.blade.php` and `ui-context-menu.js`: open on `contextmenu` at pointer coordinates inside a `popover="manual"` element, clamped to the viewport, with the menu roles and first-item focus; verify coordinates, clamping and top-layer markup.
- [x] 7.2 Implement keyboard opening (context-menu key and Shift+F10 at the element), arrow/Home/End navigation, Escape with focus restored to the trigger area, and dismissal on outside click and scroll; verify each scenario.
- [x] 7.3 Mark the panel `wire:ignore` so a server re-render cannot move or close an open menu, and verify that contract.
- [x] 7.4 Document Context Menu in `README.md` (pointer placement, keyboard alternative, morph immunity) and verify the snippets compile.

## 8. Chart

- [x] 8.1 Implement the scale and geometry helper used by the chart parts (normalize values to a viewBox, compute path points and bar rectangles) with unit tests covering a single point, all-equal values, negative values and an empty series.
- [x] 8.2 Implement `chart.blade.php`, `chart/line.blade.php`, `chart/bar.blade.php` and `chart/axis.blade.php` rendering server-side SVG with `role="img"` and an accessible name; verify marks, axes, tick count, label format and height.
- [x] 8.3 Implement the accessible alternative: a visually hidden table with the same labels and values, referenced by the svg's described-by relationship, present for line and bar; verify the table matches the plotted numbers in order.
- [x] 8.4 Verify the empty state (no data renders no marks but keeps the name) and that no hover or interactive handler exists in the chart markup.
- [x] 8.5 Document Chart in `README.md` (SVG, no dependency, hidden table, what is deliberately absent: pie, tooltips, animation) and verify the snippets compile.

## 9. Integration verification

- [x] 9.1 Run the full gate (`composer test`) on Laravel 13 + Testbench 11 and on Laravel 12 + Testbench 10; verify both exit 0, no skipped tests, Pint, Larastan and 100% type coverage green.
- [x] 9.2 Record in the change README which behaviors are browser-only (combobox focus movement, calendar key navigation, sidebar breakpoint, pointer positioning, menu focus) and which are proven in PHP, so no scenario is claimed as verified when it is not.
- [x] 9.3 Confirm no regression across Phases 1–3: the archived suites still pass unchanged and the runtime keeps its single-init and no-Alpine guarantees.
- [x] 9.4 Walk the nine components against their spec scenarios and record, per component, the test that proves it.

## Workflow follow-up

- Archive this change after review, then run `openspec validate --specs` to confirm the seven new capabilities and the `client-runtime` additions landed.
