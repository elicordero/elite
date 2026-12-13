# laravel-ui-advanced-components

Phase 4: Combobox, Command, Calendar, Date Picker, Input OTP, Data Table, Sidebar, Context Menu and Chart

## Verification evidence

`composer test` (Larastan level 7, Pint, 100% type coverage, Pest) exited 0 on Laravel 13 + Testbench 11 **and** Laravel 12 + Testbench 10, with **395 tests / 3734 assertions** and no skipped tests.

| Component | Spec | Proving tests |
| --- | --- | --- |
| Combobox | `combobox` (11) | `tests/Feature/ComboboxTest.php` — combobox role, `aria-expanded`/`aria-controls`/`aria-autocomplete`, `aria-activedescendant` with and without an active option, option roles and ids, filtering resets the active option, empty state, value reaches the hidden bound input, disabled skipped, no request code |
| Command | `combobox` | `tests/Feature/CommandTest.php` — shared runtime, filtered items, link vs action, activation, dialog composition |
| Calendar | `calendar` (11) | `tests/Feature/CalendarTest.php` — server-rendered grid, Monday/Sunday start, localized names (en/es), month change, min/max, `unavailable`, `Y-m-d` value, today marker, single tab stop, runtime contract |
| Date Picker | `calendar` | `tests/Feature/DatePickerTest.php` — read-only input, popover composition, selection closes, bounds passthrough |
| Input OTP | `otp` (8) | `tests/Feature/OtpTest.php` — single field, autocomplete/inputmode, mode patterns, length bound, completion event and submit, private masking, invalid/disabled |
| Data Table | `data-table` (9) | `tests/Feature/DataTableTest.php` — native table, no grid role, `aria-sort` per state, sort event with column and next direction, alignment, sticky header **and** cells, composition, empty keeps the header, loading busy state, no sorting JS |
| Sidebar | `navigation` (9) | `tests/Feature/SidebarTest.php` — aside landmark, no modal role/trap/scroll lock, collapse control and binding, mobile breakpoint, single `aria-current`, links, no persistence, sticky, nested lists |
| Context Menu | `context-menu` (11) | `tests/Feature/ContextMenuTest.php` — pointer coordinates in a `popover="manual"` panel, clamping math, keyboard open, first-item focus, dismissal wiring, link vs action, separators, `wire:ignore`, one registration |
| Chart | `chart` (9) | `tests/Unit/ChartGeometryTest.php`, `tests/Feature/ChartTest.php` — pure geometry (single, equal, negative, empty), SVG with no canvas, path, rects from a zero baseline, axis ticks and format, `role="img"` + name, hidden table matching the plotted numbers, empty state, height, no hover handlers |

### Browser-only behavior, stated rather than claimed

- combobox focus retention, arrow/Enter/Escape/Tab behavior and outside-click dismissal;
- calendar day-to-day keyboard movement and month paging;
- sidebar breakpoint presentation, collapse reflection and sticky behavior;
- context-menu pointer placement, viewport clamping, top-layer escaping and focus return;
- chart rendering fidelity in a real viewport (geometry is unit-tested; layout is not).

PHP proves markup, attributes and the widget source contract. This change does not claim runtime verification for the list above.

### Deviations from the plan, with reasons

- **Bar baseline**: the shared scale put the smallest bar at zero height; bars now scale from zero for non-negative series and straddle the zero line only when negatives exist. Lines keep the min/max domain.
- **Combobox binding**: `wire:model` is routed to the hidden value input (the visible input carries the query), and the widget fires native `input`/`change` so Livewire receives the option value, not its label.
- **Sticky columns**: a cell cannot know its column, so a sticky column pairs `sticky` on `table.column` with `sticky` on its `table.cell` parts.
- **OTP**: one input segmented by CSS instead of per-character inputs; autofill and paste work better and no focus-advance JS is needed.
- **Calendar**: the no-intl fallback cannot be forced in-process, so it is asserted as a source contract rather than skipped.
- **Chart**: server-rendered SVG with a hidden data table; no charting dependency, and pie/tooltips/zoom are explicit non-goals.
