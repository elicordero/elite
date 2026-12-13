# Overlays and disclosure

Read this file when you need the exact props, placement values, slots, keyboard contract and pitfalls of `dialog`, `sheet`, `drawer`, `dropdown`, `tooltip`, `popover`, `tabs` and `accordion`.

## dialog

Modal surface for a blocking task, opened by event and rendered as a native `<dialog>`.

```blade
<eli:dialog.trigger for="delete">Delete account</eli:dialog.trigger>

<eli:dialog name="delete" size="sm">
    <x-slot:header>Delete account</x-slot:header>
    This action cannot be undone.
    <x-slot:footer>
        <eli:dialog.close for="delete" class="text-sm underline">Cancel</eli:dialog.close>
    </x-slot:footer>
</eli:dialog>
```

| Prop | Values | Default |
| --- | --- | --- |
| `name` | required — identifies the dialog for events | — |
| `size` | `sm`, `default`, `lg`, `xl`, `full` | `null` → `default` |
| `dismissible` | `true`, `false` — closes on backdrop click | `true` |
| `escapable` | `true`, `false` — closes on Escape | `true` |
| `closable` | `true`, `false` — renders the labelled close button | `true` |

Sizes: `sm` `max-w-sm`, `default` `max-w-lg`, `lg` `max-w-2xl`, `xl` `max-w-4xl`, `full` `h-screen max-w-none`.

Parts: `eli:dialog.trigger` (`for`) renders the `<button aria-haspopup="dialog">` that dispatches `ui-dialog-open`; `eli:dialog.close` (`for`, `label`) dispatches `ui-dialog-close` and is a bare button, so style it with `class` instead of nesting a `eli:button` inside it.

Slots: `header` (itself names the dialog via `aria-labelledby`), default body, `footer`.

Keyboard: Escape closes only when `escapable` and refuses otherwise; Tab cycles inside the modal and closing returns focus to whatever was focused before.

Gotchas: the open state is client-owned — `wire:model` on open is not supported, because morphing strips `open`; open with `$this->dispatch('ui-dialog-open', name: 'delete')` and close with `ui-dialog-close`. The `<dialog>` carries `wire:ignore`, so Livewire re-renders never update the dialog's subtree. Without a `header` slot the accessible name is the raw `name` value.

## sheet

Edge-anchored panel for filters, navigation or secondary detail.

```blade
<eli:sheet name="filters" position="left" size="sm">
    <x-slot:header>Filters</x-slot:header>
    <eli:switch name="archived" label="Show archived" wire:model.live="archived" />
</eli:sheet>
```

| Prop | Values | Default |
| --- | --- | --- |
| `name` | required — identifies the sheet for events | — |
| `position` | `right`, `left`, `top`, `bottom` | `right` |
| `size` | `sm`, `default`, `lg`, `full` | `null` → `default` |
| `dismissible` | `true`, `false` | `true` |
| `escapable` | `true`, `false` | `true` |
| `closable` | `true`, `false` | `true` |

Placement: `right` `ml-auto`, `left` `mr-auto`, `top` `mb-auto w-full max-w-none`, `bottom` `mt-auto w-full max-w-none`.

Sizes: `sm` `max-w-sm`, `default` `max-w-md`, `lg` `max-w-xl`, `full` `max-w-none`.

Slots: `header`, default body, `footer`.

Keyboard: identical to dialog — Escape honours `escapable`, Tab stays in the modal, focus returns on close.

Gotchas: `position` is validated against the config map and an unknown value throws `InvalidArgumentException` at render. There is no `xl` size; an undeclared `size` throws too. Same `wire:ignore` / event-only open rule as dialog, and `ui-dialog-open`/`ui-dialog-close` are the events — not `ui-sheet-*`.

## drawer

Bottom sheet with a decorative handle, for short mobile actions or detail.

```blade
<eli:drawer name="share" size="sm">
    <x-slot:header>Share</x-slot:header>
    <p>Send this report to a teammate.</p>
</eli:drawer>
```

| Prop | Values | Default |
| --- | --- | --- |
| `name` | required — identifies the drawer for events | — |
| `size` | `sm`, `default`, `lg` | `null` → `default` |
| `handle` | `true`, `false` — renders the grab affordance | `true` |
| `dismissible` | `true`, `false` | `true` |
| `escapable` | `true`, `false` | `true` |
| `closable` | `true`, `false` | `true` |

Sizes: `sm` `max-h-[40vh]`, `default` `max-h-[60vh]`, `lg` `max-h-[85vh]`.

Slots: `header`, default body, `footer`.

Keyboard: same modal contract as dialog and sheet — Escape when `escapable`, trapped Tab, focus return.

Gotchas: the handle is decoration only; there is no drag gesture and no `position` prop, the surface is always bottom. Only `sm`, `default` and `lg` exist — `xl` and `full` throw. Opened and closed by the shared `ui-dialog-open`/`ui-dialog-close` events.

## dropdown

Menu of actions behind a button. Use it for commands, not for content.

```blade
<eli:dropdown position="bottom" align="end">
    <x-slot:trigger>
        <eli:dropdown.trigger variant="ghost">Actions</eli:dropdown.trigger>
    </x-slot:trigger>

    <eli:dropdown.item href="/settings" icon="settings">Settings</eli:dropdown.item>
    <eli:dropdown.separator />
    <eli:dropdown.item disabled>Archive</eli:dropdown.item>
</eli:dropdown>
```

| Prop | Values | Default |
| --- | --- | --- |
| `position` | `bottom`, `top`, `right`, `left` | `bottom` |
| `align` | `start`, `center`, `end` | `start` |

Placement: `position` places the panel against the trigger edge, `align` offsets it along it; the panel stays inside the trigger's relative container, so no portal coordinates.

Parts: `trigger` slot must hold `eli:dropdown.trigger` (`variant`, `size` of a button) — it renders the real button and owns `x-ref="trigger"` plus `toggle()`. `eli:dropdown.item` takes `href` (renders a link, otherwise a button), `disabled` and `icon`; `eli:dropdown.separator` renders a non-focusable divider. The panel is the default slot.

Slots: `trigger`, default (menu contents).

Keyboard: Down/Up move and wrap, Home/End jump to the ends, Escape closes and returns focus to the trigger, Tab closes without trapping, Enter/Space activates the focused item.

Gotchas: never nest an `eli:button` in the trigger slot — the plain button gets no toggle handler and the menu never opens. `aria-expanded` and `aria-controls` are bound at runtime, so without the Alpine runtime the trigger renders collapsed and the panel stays `display: none`. Raw `<button>` children are not menu items; only `eli:dropdown.item` carries `role="menuitem"`.

## tooltip

Short text description attached to a control; never a container for interactive content.

```blade
<eli:tooltip content="Copy to clipboard" position="top">
    <eli:button variant="ghost" size="sm">Copy</eli:button>
</eli:tooltip>
```

| Prop | Values | Default |
| --- | --- | --- |
| `content` | panel text | `null` |
| `position` | `top`, `right`, `bottom`, `left` | `top` |
| `align` | `center`, `start`, `end` | `center` |
| `gap` | integer pixels, overrides the configured offset | `null` |
| `delay` | milliseconds before showing | `300` |
| `disabled` | `true` renders no panel and no description reference | `false` |

Placement: `position` picks the side, `align` the offset along that side; `gap` applies a `margin-*` on the facing edge instead of the config offset.

Slots: default — the trigger content, wrapped in the `aria-describedby` span.

Keyboard: opens on focus after `delay` and closes on blur; Escape hides it without moving focus. It is never focusable itself.

Gotchas: the panel is a `<span role="tooltip">` with no interactive children — anything clickable belongs in a popover. `disabled` skips the widget entirely, so no `aria-describedby` and no panel. Without the runtime `x-show` never runs and the panel keeps its inline `display: none`.

## popover

Small anchored panel of interactive content, non-modal by design.

```blade
<eli:popover position="bottom" align="start">
    <x-slot:trigger>
        <eli:popover.trigger variant="outline">Filters</eli:popover.trigger>
    </x-slot:trigger>

    <eli:switch name="archived" label="Show archived" wire:model.live="archived" />
</eli:popover>
```

| Prop | Values | Default |
| --- | --- | --- |
| `position` | `bottom`, `top`, `left`, `right` | `bottom` |
| `align` | `start`, `center`, `end` | `start` |
| `gap` | integer pixels, overrides the configured offset | `null` |
| `dismissible` | `true`, `false` — closes on outside click | `true` |

Placement: same `position` × `align` map as tooltip; the panel is `w-72` with `p-4` from config.

Parts: the `trigger` slot must hold `eli:popover.trigger` (`variant`, `size`), which carries the toggle handler and the runtime-bound `aria-expanded`/`aria-controls`; the panel is the default slot.

Slots: `trigger`, default (panel content).

Keyboard: Escape always closes; Tab moves through the panel's controls and out, since focus is not trapped. There is no arrow navigation inside the panel.

Gotchas: do not wrap an `eli:button` in the trigger slot — it renders without `toggle()` and the panel cannot open. Without the runtime the panel stays hidden and the trigger never reports expansion. The panel has no `role="dialog"`; if you need announced modal semantics use `eli:dialog` instead.

## tabs

Switches between sibling panels inside one region, with the tablist and panels as separate slots.

```blade
<eli:tabs default="general">
    <eli:tab name="general" label="General" />
    <eli:tab name="billing" label="Billing" icon="card" />

    <x-slot:panels>
        <eli:tab.panel name="general">General settings.</eli:tab.panel>
        <eli:tab.panel name="billing">Invoices and payment methods.</eli:tab.panel>
    </x-slot:panels>
</eli:tabs>
```

| Prop | Values | Default |
| --- | --- | --- |
| `default` | name of the tab rendered selected | `null` |
| `vertical` | `true` stacks tabs and switches the arrow axis | `false` |

Parts: `eli:tab` (`name`, `label`, `disabled`, `icon`) renders the `role="tab"` button; `eli:tab.panel` (`name`) renders the `role="tabpanel"`, hidden while unselected and given `tabindex="0"` only when it holds no focusable content.

Slots: default (the tabs, inside the tablist) and `panels` (the panels, siblings of the tablist).

Keyboard: Left/Right move and activate with wrap (Up/Down when `vertical`), Home/End jump to the ends, disabled tabs are skipped, and only the selected tab is in the tab order.

Gotchas: panels must go in the `panels` slot — inside the tab list they break the ARIA parent/child contract. With no `default`, no tab is selected and every panel starts hidden. Element ids come from the slug of `name`, so two tab groups sharing names on one page collide; the server selects a tab with `$this->dispatch('ui-tabs-select', name: 'billing')`, and without the runtime selection and panels do not follow.

## accordion

Stacked disclosures, optionally limited to one open item.

```blade
<eli:accordion exclusive group="faq">
    <eli:accordion.item heading="How do I install it?" expanded>
        With Composer, then import the stylesheet.
    </eli:accordion.item>
    <eli:accordion.item heading="Is Livewire required?">
        Yes, for the interactive components.
    </eli:accordion.item>
</eli:accordion>
```

| Prop | Values | Default |
| --- | --- | --- |
| `exclusive` | `true` closes other items when one opens | `false` |
| `group` | name of the native exclusivity set | `ui-accordion` |

Parts: `eli:accordion.item` (`heading`, `expanded`, `disabled`) renders a native `<details>` with a `<summary>` holding the heading and the default slot as content.

Slots: default — the items.

Keyboard: Enter/Space on a summary toggles it through native disclosure behaviour; Tab moves between summaries. Arrow keys between headers are not implemented.

Gotchas: `exclusive` relies on the platform's `name` attribute on `<details>`, so two exclusive accordions on one page need distinct `group` values or they close each other's items. A `disabled` item is pointer-inert and not focusable, so it cannot be expanded, and `expanded` is ignored on it. Works without the Alpine runtime.
## tab

One selectable tab inside a `tabs` group. Keyboard: arrows move and activate within the group, Home/End jump to the ends, disabled tabs are skipped, and only the active tab is in the tab order.

```blade
<eli:tab name="billing" label="Billing" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `name` | unique tab identifier | required |
| `label` | visible text | required |
| `disabled` | boolean | `false` |
| `icon` | icon name rendered before the label | `null` |

Slots: none (the label is a prop).

Gotchas: ids derive from the slugged `name`, so two tabs with the same name in one page collide; a `tabs` group without `default` starts with nothing selected, which means no panel is focusable until the user picks one.