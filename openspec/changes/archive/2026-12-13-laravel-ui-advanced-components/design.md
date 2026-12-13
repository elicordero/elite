# Design

## Context

See proposal.md — Why. Verified facts that shape the phase:

- Flux 2's `chart` is a **zero-dependency SVG** component, not a Chart.js wrapper (its 2025 release post says so). Chart.js 4.6.3 is 75 KB gzip and canvas-only, which is opaque to assistive tech by design; uPlot is 22 KB gzip but line/area/bar only; Frappe is 28 KB gzip.
- Flux has no standalone data table (primitives only), no separate combobox component (`select variant="combobox"`, Pro), but does ship OTP and a context menu.
- APG combobox requires DOM focus to stay in the input with `aria-activedescendant` pointing at the active option; `aria-autocomplete` describes the filtering mode.
- No platform element positions a menu at arbitrary pointer coordinates; `popover` gives the top layer, `position: fixed` with client coordinates gives the spot. CSS anchor positioning anchors to elements, not points.
- `Intl.DateTimeFormat` is enough to render a localized month grid; `Temporal` is at ~73% and PHP has none. Sortable headers use `aria-sort`; `role="grid"` is only for cell-level arrow navigation, which a sortable table is not.
- `autocomplete="one-time-code"` enables SMS autofill; there is no segmented-input element.

## Goals / Non-Goals

**Goals:**
- Zero new dependencies, PHP or JS. Chart proves it is possible.
- Server-driven data table: sort and pagination are Livewire state, never a client illusion.
- Charts that are readable when the SVG does not render.

**Non-Goals:**
- Chart interactivity (tooltips, cursor, zoom), chart animations, stacked/pie charts in this phase.
- Calendar range/multiple modes, timezone conversion, recurring dates.
- Table column resizing, drag reordering, inline editing.
- Command palette global shortcut registration (the host binds its own key).

## Decisions

### D1 — Chart is server-rendered SVG with an accessible data alternative

`ui:chart` takes `labels` and `series` and renders an `<svg>` with a computed viewBox; `ui:chart.line`, `ui:chart.bar` and `ui:chart.axis` render the marks. Every chart also renders a visually hidden `<table>` of the same data, referenced by `aria-describedby`, and the svg carries `role="img"` with a label.

- **Why:** Flux proved the model; 0 KB beats 22–75 KB, and a canvas chart cannot be made accessible without duplicating the data anyway. Computing path points in PHP is straightforward arithmetic over a normalized scale.
- **Alternatives rejected:** Chart.js UMD (75 KB, canvas, needs a script tag and a canvas id per chart), uPlot (smallest credible but line-only and still 22 KB), Frappe (28 KB, weaker maintenance).
- **Consequence:** no tooltips, no zoom, no animation. Pie charts are deferred (arc math + legend is its own chunk); the README says so.

### D2 — Combobox follows APG with `aria-activedescendant`

Focus stays in the input; the active option is indicated by `aria-activedescendant`, options get stable ids, the listbox has `role="listbox"` with `aria-selected` on the active option, and the input carries `aria-expanded` and `aria-controls`.

- **Why:** roving focus is only correct when the popup is a grid or tree; for a listbox the APG pattern is active descendant, and moving focus out of the input breaks typing.
- **Server search:** filtering is client-side over the rendered options. A `search` prop/event lets a Livewire host re-render options; the component never issues requests itself.
- **Consequence:** very large option sets need server search; the README states the boundary.

### D3 — Command is a combobox over actions, not a second widget

`ui:command` reuses the combobox mechanics (input, filtered list, active option, Enter to activate) with `role="listbox"` semantics and items that are actions or links. It is designed to sit inside `ui:dialog` for a ⌘K surface.

- **Why:** two implementations of "filter a list and act on it" would diverge; the difference is the item's job, not the mechanics.
- **Consequence:** the global shortcut is the host's; we do not bind document keys for it.

### D4 — Calendar renders the grid in PHP; the client only moves

The month grid, day cells, disabled/out-of-range states and locale month/weekday names are rendered server-side (`IntlDateFormatter` when the intl extension is present, English fallback otherwise). `start-day` is an explicit prop defaulting to Monday. The client handles arrow-key navigation between day cells and month switching events.

- **Why:** rendering the grid in JS would duplicate date logic and make the component untestable in PHP. `getWeekInfo()` support is uneven, so locale week start is a prop rather than a guess.
- **Value format:** `Y-m-d` strings only; no timezone conversion, no `Temporal`, no date library.
- **Consequence:** changing locale re-renders from the server; that is correct for a server-rendered library.

### D5 — Date Picker composes Calendar inside Popover

`ui:date-picker` renders a read-only text input, a trigger button and a popover containing `ui:calendar`. Selecting a day writes the value and closes the popover; the input reflects the `Y-m-d` value.

- **Why:** reuse beats a second calendar; the Popover primitive already owns dismissal and placement.
- **Consequence:** the picker is non-modal, so it never traps focus; the input remains the focus target.

### D6 — OTP is one input, segmented by CSS

A single `<input>` with `autocomplete="one-time-code"`, `inputmode` from `mode` (numeric/alphanumeric/alpha), `maxlength=length`, `pattern` validation and CSS letter-spacing to show segments. Paste fills the field natively.

- **Why:** one field keeps focus, paste, autofill and screen-reader semantics intact. N inputs require focus-advance JS and make backspace and paste a small project of their own.
- **Alternative rejected:** per-character inputs (Flux's model) — more moving parts, worse paste behavior, and the visual difference is styling.
- **Consequence:** the visual segmentation is cosmetic; a host wanting boxes must style it.

### D7 — Data Table is server-driven and uses native table semantics

`ui:table`, `table.columns`, `table.column`, `table.rows`, `table.row`, `table.cell`. A sortable column renders a button in `<th>` with `aria-sort` (`ascending`/`descending`/`none`) and dispatches a sort event carrying the column and direction; the host re-queries. `role="grid"` is not used.

- **Why:** `aria-sort` is the correct pattern for a sortable table, and `grid` implies cell-level arrow navigation we do not implement. Client-side sorting of a paginated page is a correctness bug, so sorting is an event.
- **Consequence:** empty and loading states are explicit props/slots; selection and pagination UI are the host's, with the sort contract being ours.

### D8 — Sidebar is layout, not an overlay

`ui:sidebar` renders a `<aside>` region with `collapsible` (`false` | `true` | `mobile`), `sticky`, `breakpoint`, and item sub-components marking the active one with `aria-current="page"`. Collapsing is a client state that toggles a width class; focus is never trapped and page scroll is never locked.

- **Why:** a sidebar that behaves like a modal is the most common regression in admin layouts.
- **Consequence:** on mobile the collapsed state is a drawer-like presentation but still not modal; no focus trap, documented.

### D9 — Context Menu reuses the menu contract at pointer coordinates

`ui:context-menu` wraps a trigger area and a menu; on `contextmenu` it opens a `popover="manual"` element positioned with `position: fixed` at the pointer, clamped to the viewport, focuses the first item, and closes on Escape or outside click with focus returned to the trigger area.

- **Why:** the menu keyboard contract already exists from Phase 3; only the anchor changes. `manual` popover keeps our dismissal logic authoritative while giving the top layer.
- **Consequence:** the element is positioned by inline styles, so a re-render during an open menu must not overwrite them; the menu content is `wire:ignore`d.

### D10 — The runtime gains four registrations, nothing else

`uiCombobox` (shared by Command), `uiCalendar`, `uiSidebar`, `uiContextMenu` join the existing widget registry; the core guarantees (single init, teardown, no Alpine ownership, no leaked document listeners) are unchanged and keep their tests.

## Risks / Trade-offs

- **Combobox is the hardest ARIA pattern shipped** → `aria-activedescendant` is asserted in markup and the widget's active-id contract is tested; real focus movement stays browser-only and is named as such.
- **Charts invite scope creep** → marks are line/bar/axis only; pie, tooltips and animation are explicit non-goals.
- **Server-driven table can be mistaken for client sorting** → the sort event is the only path; no client sort code exists.
- **OTP without focus advance feels different from Flux** → documented; paste and autofill work better, which is the trade we chose.
- **`IntlDateFormatter` may be unavailable** (no intl extension) → English fallback, and a test asserts both paths render a valid grid.
- **Context menu inline positioning vs Livewire morphs** → menu content is `wire:ignore`d; a re-render cannot clobber the coordinates.
- **Chart accessibility** → the hidden table is part of the component, not an option; a test asserts it exists and carries the same numbers.

## Migration Plan

1. Extend `resources/js/ui.js` consumers: `ui-combobox.js`, `ui-calendar.js`, `ui-sidebar.js`, `ui-context-menu.js`.
2. Add the component views and their parts.
3. Extend `config/ui.php` with table/calendar/sidebar/chart keys.
4. README sections per component plus the chart accessibility note.
5. Rollback: pre-1.0, no tagged release — revert the commit.

## Open Questions

- Whether pie charts belong in Phase 5 or are dropped entirely — deferred; the SVG scale code is reusable either way.
