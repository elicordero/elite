# Proposal

## Why

Phases 1–3 shipped the pipeline, the 16 everyday components and the overlays. What remains is the layer that separates a component kit from an application toolkit: filtering selection over large lists, a keyboard command surface, date input, one-time codes, data tables, app navigation, pointer menus and charts.

These are also the components most likely to be faked — a "combobox" that is a `<select>`, a "data table" that sorts only what is already in the browser, a "chart" that ships a 300 KB dependency nobody asked for. This phase's job is to add them without either pretending or over-reaching.

## What Changes

- Adds **Combobox, Command, Calendar, Date Picker, Input OTP, Data Table, Sidebar, Context Menu and Chart**.
- Combobox and Command share one filtered-list contract: keyboard-driven selection over a client-filtered set, with server-side search available through Livewire events rather than a hidden request loop.
- Calendar renders a locale-aware month grid using the platform's date formatting; Date Picker composes it into an input with a trigger, reusing the Popover primitive from Phase 3.
- Input OTP uses a segmented input with `autocomplete="one-time-code"`, numeric input mode and paste handling, not nine separate inputs pretending to be one field.
- Data Table is a **server-driven** table: sorting, selection and pagination are expressed as Livewire events/props, because a table that sorts only the rendered page is a lie the first time it is used on real data.
- Sidebar is a layout region with collapsible/responsive states, not an overlay.
- Context Menu reuses the Phase 3 menu contract, positioned at pointer coordinates.
- Chart ships **only if a charting dependency can be added honestly** — the decision (bundle, peer dependency, or defer) is made in `design.md` from verified license/size/accessibility facts, not assumed. If no option is acceptable, Chart is dropped from this phase and the proposal says so instead of shipping a fake.
- **Not included:** editor, file upload, time picker, rich text, drag-and-drop reordering, and any server-side chart rendering.

## Capabilities

### New Capabilities

- `combobox`: Filtered selection over a list — Combobox and Command palette: input-driven filtering, active-option management, keyboard selection, empty state, and the boundary between client filtering and server search.
- `calendar`: Date surfaces — Calendar month grid and Date Picker composition: locale-aware rendering, month/year navigation, disabled and out-of-range dates, value format, and keyboard navigation of the grid.
- `otp`: One-time-code input: segmentation, paste and autofill behavior, numeric constraints, completion event, and accessible grouping.
- `data-table`: Server-driven tables: column definitions, sort state as a Livewire property, selection, empty and loading states, and header semantics.
- `navigation`: The Sidebar region: collapsible and responsive states, active-item marking, and the guarantee that it never traps focus or scroll.
- `context-menu`: Pointer-anchored menus reusing the menu contract: open at coordinates, keyboard operation, dismissal, and viewport clamping.
- `chart`: Chart rendering contract — series/labels input, accessible alternative, and the dependency policy this phase settles.

### Modified Capabilities

- `client-runtime`: the runtime gains combobox/command filtering, calendar grid navigation, context-menu positioning and chart lifecycle registration; its existing guarantees (single init, teardown, no Alpine ownership) are unchanged and must keep passing.

## Impact

- **New files:** nine component views plus sub-views (combobox option/list, command item, calendar grid/day, date-picker trigger, otp slots, table parts, sidebar parts, chart wrapper), one runtime file per widget family, and README sections.
- **Dependencies:** possibly one JavaScript charting library. This is the only dependency question in the phase and it is decided explicitly in `design.md`; PHP dependencies stay at zero.
- **Config:** combobox/command filtering and empty-state strings, calendar week start and locale, table defaults, sidebar width tokens, chart palette mapping onto the existing semantic tokens.
- **Risk:** combobox is the hardest ARIA pattern shipped so far (active descendant vs roving focus); a server-driven table can be mistaken for a client one; charts invite scope creep into axes/tooltips/animations. Each risk gets a boundary in the design and, where relevant, an explicit non-goal.
