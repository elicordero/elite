# Advanced components

Read this file when you build a combobox, command palette, calendar, date picker, data table, sidebar, context menu or chart and need the exact props, parts and server contract.

## combobox

Single-select field that filters already-rendered options in the browser.

```blade
<eli:combobox name="country" wire:model="country" placeholder="Country">
    <eli:combobox.option value="cr" label="Costa Rica" />
    <eli:combobox.option value="mx" label="Mexico" keywords="mex" />
</eli:combobox>
```

| Prop | Values | Default |
| --- | --- | --- |
| `placeholder` | text | `null` -> translated select placeholder |
| `empty` | text | `null` -> translated "No results found" |
| `searchable` | bool | `true` |
| `disabled` | bool | `false` |
| `invalid` | bool | `false` |
| `name` | string | `null` |
| `size` | `sm`, `base` | `null` (no size token) |

Sizes: `sm` (`h-8`), `base` (`h-9`). No config default exists, so omitting `size` adds no height class.

Slots: default (options only); the input is built in, there is no trigger slot.

Parts: `eli:combobox.option` (`value`, `label`, `description`, `keywords`, `disabled`); `value` defaults to `label`, `label` to the slot text.

Server contract: `wire:model*` and `wire:change` move to a hidden value input, so the bound property receives the option **value**, never its label; selecting fires native `input` and `change` on that input and dispatches `ui-combobox-select` with `{ value, label }`. No request is ever issued.

Gotchas: the visible input holds only the typed query, and the hidden value input exists only when `name`, a `wire:model` attribute or `wire:change` is present, so a bare `<eli:combobox>` submits nothing. Filtering is case-insensitive over `data-label`/`data-keywords` of rendered options; there is no remote search. Keyboard: Down/Up move with wrap, Enter selects the active option, Escape closes; Tab closes without `preventDefault` and focus never leaves the input (`aria-activedescendant` only). The panel is `absolute` inside the `relative` wrapper, so an `overflow-hidden` ancestor clips it. An undeclared `size` throws.

## command

Dialog-sized palette that filters links and actions with the combobox runtime.

```blade
<eli:dialog name="palette" size="lg">
    <eli:command placeholder="Search actions...">
        <eli:command.item href="/settings">Settings</eli:command.item>
        <eli:command.item value="logout">Log out</eli:command.item>
    </eli:command>
</eli:dialog>
```

| Prop | Values | Default |
| --- | --- | --- |
| `placeholder` | text | `null` -> translated "Search" |
| `empty` | text | `null` -> translated "No results found" |

Slots: default (the items); the search input is built in.

Parts: `eli:command.item` (`href`, `value`, `label`, `disabled`) - `href` renders an `<a>`, otherwise a `<button type="button">`. The root renders `eli:command.input` itself, so adding one yourself gives a second input.

Server contract: Enter or a click closes the palette first and then clicks the item, so a button item's `wire:click` runs after close; there is no value input, so put the action on the item instead of `wire:model`.

Gotchas: it is designed to live inside `eli:dialog` (or a popover): the palette is open on mount and owns no trigger. Items declare no `icon` prop - `icon="settings"` lands as a literal HTML attribute, so put the icon inside the slot. Filtering and the empty state are the combobox ones; items must be rendered on the server. `value` is only the filter/selection key; nothing is submitted.

## calendar

Server-rendered month grid that reports the chosen day.

```blade
<eli:calendar value="2026-12-13" month="2026-12" start-day="1" min="2026-01-01" :unavailable="['2026-12-25']" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `value` | `Y-m-d` or date object | today |
| `month` | `Y-m` | month of `value` |
| `min`, `max` | `Y-m-d` or date object | `null` |
| `unavailable` | list of `Y-m-d` | `[]` |
| `start-day` | `1` (Monday) to `7` (Sunday) | `1` |
| `locale` | locale identifier | application locale |
| `with-today` | bool | `false` |
| `navigation` | bool | `true` |
| `name` | string | `null` |

Slots: none - the root renders no slot and builds the grid itself.

Parts: `eli:calendar.day` (`date`, `day`, `selected`, `today`, `disabled`, `focused`), rendered internally; compose it only if you rebuild the grid.

Server contract: previous/next dispatch `ui-calendar-month` with `{ month: 'Y-m' }`; choosing a day dispatches `ui-calendar-select` with `{ date: 'Y-m-d' }`. Neither touches the DOM, so a Livewire listener must re-render with the new `month`/`value`.

Gotchas: `month` is `Y-m` - a `Y-m-d` value breaks the grid. Values are date-only strings; no time and no timezone conversion (a `DateTimeInterface` is formatted, never shifted). `start-day` is explicit ISO, header included; out-of-range falls back to 1. Only one day has `tabindex="0"`; when `value` is outside `month`, the first selectable day takes the stop. Disabled days keep `aria-disabled="true"` and dispatch nothing, and `unavailable` matches exact `Y-m-d` strings, so a datetime string never matches. `with-today="false"` and `navigation="false"` are truthy strings - omit them or bind `:with-today="false"`.

## date-picker

Read-only date field with a calendar in a popover.

```blade
<eli:date-picker name="due" value="2026-12-13" label="Due date" min="2026-01-01" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `value` | `Y-m-d` or date object | today |
| `min`, `max` | `Y-m-d` or date object | `null` |
| `unavailable` | list of `Y-m-d` | `[]` |
| `placeholder` | text | `null` |
| `label` | text | `null` |
| `description` | text | `null` |
| `name` | string | `null` |
| `size` | button size (`xs`, `sm`, `base`, `lg`) | `base` |

Slots: none; the input, trigger and popover are built in.

Parts: composes `eli:popover` (non-modal) and `eli:calendar`; it exposes no parts of its own.

Server contract: choosing a day writes the input, fires a native `input` event on it and closes the popover. `wire:model` and other attributes render on the wrapper `<div>`; only `id`, `name` and the description ARIA hook reach the input, so listen for `ui-calendar-select` in the host when you need the value.

Gotchas: the input is `readonly`, so typing can never invent a date. `value` defaults to today, so an "empty" picker already shows a date and `placeholder` is effectively unreachable. Only `value`, `min`, `max` and `unavailable` are forwarded to the calendar: no `start-day`, no `locale`, no `month`. The popover calendar's month arrows dispatch `ui-calendar-month`, but the picker has no listener, so the grid never changes month. `size` resizes the trigger button only; the input stays `h-9`.

## table

Native table with server-driven sorting, sticky columns and an empty state.

```blade
<eli:table>
    <eli:table.columns>
        <eli:table.column key="name" sortable :sorted="true" direction="asc">Name</eli:table.column>
        <eli:table.column key="usage" align="right">Usage</eli:table.column>
    </eli:table.columns>

    <eli:table.rows>
        <eli:table.row>
            <eli:table.cell>Ada</eli:table.cell>
            <eli:table.cell align="right">12,480</eli:table.cell>
        </eli:table.row>
    </eli:table.rows>

    <x-slot:empty>No projects yet.</x-slot:empty>
</eli:table>
```

| Prop | Values | Default |
| --- | --- | --- |
| `loading` | bool | `false` |

Parts: `eli:table.columns` (thead), `eli:table.column` (`key`, `sortable`, `sorted`, `direction`, `align`, `sticky`), `eli:table.rows` (tbody), `eli:table.row` (renders only when the slot contains a `td`/`th`), `eli:table.cell` (`colspan`, `align`, `sticky`).

Slots: default (columns and rows); `empty` (injected as a full-width body row).

Server contract: a sortable header dispatches `ui-table-sort` with `{ column: key, direction: next }`; re-query in the Livewire component and pass `sorted`/`direction` back. No client-side sorting ships.

Gotchas: there is no sorting, filtering or pagination in the component - the header only reports. `aria-sort` sits on the `<th>` and only when `sortable`; an unsorted sortable column reports `none`. `next` derives from `sorted` + `direction`, so `sorted` without `direction` starts at `asc`. A sticky column needs `sticky` on the column **and** on each of its cells. Alignment is not inherited either: `align` on the column styles the header only, so repeat it on every cell (an unknown value falls back to `left`). `empty` is injected into the first `</tbody>` and spans the header `<th>` count. `loading` is not boolean-parsed: `loading="false"` is truthy - omit it or bind `:loading="false"`.

## sidebar

Layout region for primary navigation.

```blade
<eli:sidebar collapsible="mobile" :breakpoint="1024">
    <eli:sidebar.header>
        <eli:sidebar.brand href="/">Acme</eli:sidebar.brand>
        <eli:sidebar.collapse />
    </eli:sidebar.header>

    <eli:sidebar.nav label="Main">
        <eli:sidebar.item href="/dashboard" active icon="home">Dashboard</eli:sidebar.item>
        <eli:sidebar.group label="Workspace">
            <eli:sidebar.item href="/projects" icon="folder">Projects</eli:sidebar.item>
        </eli:sidebar.group>
    </eli:sidebar.nav>
</eli:sidebar>
```

| Prop | Values | Default |
| --- | --- | --- |
| `collapsible` | `false`, `true`, `mobile` | `false` |
| `sticky` | bool | `false` |
| `breakpoint` | pixels, used by `mobile` | `1024` |

Slots: default (header, nav and any other regions).

Parts: `eli:sidebar.header`, `eli:sidebar.brand` (`href`), `eli:sidebar.nav` (`label`), `eli:sidebar.group` (`label`), `eli:sidebar.item` (`href`, `active`, `icon`), `eli:sidebar.collapse` (`label`).

Gotchas: it is an `<aside>` layout region, never an overlay - no dialog role, no focus trap, no scroll lock; use `eli:sheet` when the menu must cover content. `sidebar.collapse` calls `toggle()` on the surrounding `uiSidebar`, so without `collapsible` there is no `x-data` and the button throws on click. `collapsible="mobile"` follows `matchMedia` at `breakpoint - 1` and re-collapses on resize, but never persists (no cookie, no storage) - that is the host's job. `sticky` adds `sticky top-0 self-start` and needs a scrolling ancestor. `active` adds `aria-current="page"`. `sticky="false"` is truthy - omit it.

## context-menu

Right-click menu anchored to the pointer.

```blade
<eli:context-menu>
    <div class="rounded border p-8">Right-click anywhere here</div>

    <x-slot:menu>
        <eli:context-menu.item href="/duplicate">Duplicate</eli:context-menu.item>
        <eli:context-menu.separator />
        <eli:context-menu.item disabled>Delete</eli:context-menu.item>
    </x-slot:menu>
</eli:context-menu>
```

| Prop | Values | Default |
| --- | --- | --- |
| (none) | - | - |

Slots: default (the trigger area); `menu` (the panel content).

Parts: `eli:context-menu.item` (`href`, `disabled`, `icon`) and `eli:context-menu.separator`; items are `role="menuitem"` with `tabindex="-1"`.

Server contract: the panel is a `popover="manual"` carrying `wire:ignore`, so Livewire morphs skip it while the trigger area keeps updating.

Gotchas: it opens at `clientX`/`clientY` inside a manual popover, clamped to the viewport with a 4px margin, so `overflow: hidden` ancestors cannot clip it. Keyboard open is the context-menu key or `Shift+F10`, anchored to the trigger area instead of the pointer. `@contextmenu.prevent` blocks the browser menu for the whole area. `wire:ignore` also means menu items never update from server state - keep the panel content static or re-render it yourself. Arrows/Home/End move focus, Escape closes and returns focus to the area, outside click and scroll close. `disabled` keeps the item in the DOM but skips it in keyboard navigation and drops its `href`. Without the runtime the panel stays `hidden`.

## chart

Server-rendered SVG chart with a hidden table of the same numbers.

```blade
<eli:chart label="Requests per day" :labels="['Mon', 'Tue', 'Wed']" :series="[['name' => 'Requests', 'values' => [120, 180, 90]]]">
    <eli:chart.bar />
    <eli:chart.axis />
</eli:chart>
```

| Prop | Values | Default |
| --- | --- | --- |
| `labels` | array of strings | `[]` |
| `series` | array of `['name' => string, 'values' => array]` | `[]` |
| `height` | pixels | `160` |
| `label` | string, the SVG accessible name | `''` |
| `baseline` | `zero`, `min` | `zero` |

Slots: default (the marks: `chart.line`, `chart.bar`, `chart.axis`).

Parts: `eli:chart.line` and `eli:chart.bar` (`values`, `field`), `eli:chart.axis` (`axis` `x`/`y`, `tick-count` 4, `format` callable or sprintf string). `field` selects the series index; parts read `series`/`labels` through `@aware`, so they must sit in the chart slot.

Server contract: labels and series are plain PHP arrays rendered into the SVG and the hidden table; a Livewire update replaces the whole chart. There is no JS, no fetch and no client state.

Gotchas: the viewBox is fixed at `320x160` - `height` only sets the SVG height attribute, so marks scale with it. One domain drives every mark and the y axis: `baseline="zero"` (default) spans 0..max for non-negative series and min..max when a value is negative, so bars straddle the zero line; `baseline="min"` always spans min..max and zooms the chart for trend lines. Pass the same `baseline` you give the chart and lines, bars and ticks stay aligned. Each line/bar builds its scale from its own values while `chart.axis` uses every series, so series of different magnitude disagree with the ticks. A single-value or flat line collapses to mid-height only under a `min` baseline. There is no tooltip, zoom, animation or pie chart. The `sr-only` table repeats the numbers and is referenced by `aria-describedby`; `label` is the SVG `aria-label` and is empty by default, so pass it or the image is unnamed. `series` entries must be arrays; missing labels/values render empty cells and no marks.
