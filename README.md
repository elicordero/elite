# Laravel UI

Composer-distributed UI components for Laravel and Livewire, built on Blade, the Tailwind CSS 4 CSS-first pipeline, and OKLCH design tokens.

> **Status: Core release.** This version ships the component pipeline — tag syntax, class composition, design tokens, Tailwind integration, Livewire behavior, configuration and diagnostics. The catalog of packaged components lands in later phases; until then you can add your own components with the same API (see [Using components](#using-components)).

## Requirements

- PHP 8.3 or newer
- Laravel 12 or 13
- Livewire 4
- Tailwind CSS 4

## Documentation

Task-oriented guides live in [docs/](docs/README.md): installation, theming, Livewire wiring, customisation and the release flow. The README stays the quick start; prop-level reference lives in the agent skill's references directory. 

## For AI agents

The package ships a Laravel Boost skill so an agent working in a host application knows the vocabulary without being told:

- `resources/boost/skills/elite/SKILL.md` — install steps, the rules that prevent broken output, and the traps that fail silently in the browser.
- `references/forms.md`, `references/layout-display-feedback.md`, `references/overlays.md`, `references/advanced.md` — every component's props, variants, sizes, slots and Livewire contract, read from the shipped views.

A host picks the skill up by running `php artisan boost:install` (or `boost:update` after upgrading; Boost 2.2 or newer). A short always-on guideline is injected into the host's `AGENTS.md` from `resources/boost/guidelines/core.blade.php`.

A test keeps this honest: every registered component must have a section in the references, and a documented component that is not shipped fails the suite.

## Installation

```bash
composer require elicordero/elite
```

The service provider is discovered automatically. Then check the environment and see the stylesheet snippet you need:

```bash
php artisan ui:install
```

## Tailwind CSS 4 integration

The package ships its stylesheet inside `vendor`; it is imported, never copied. Add these lines to your Tailwind stylesheet, after `tailwindcss`:

```css
@import "tailwindcss";
@import "../../vendor/elicordero/elite/resources/css/ui.css";
@source "../../vendor/elicordero/elite/resources/views";
@source "../../vendor/elicordero/elite/config/ui.php";
```

- The first `@import` brings Preflight, exactly once. The package stylesheet imports no Tailwind core and no Preflight, so nothing is duplicated.
- The `@source` lines are required: `vendor` is normally excluded from Tailwind's automatic scanning. The views contribute component markup and `config/ui.php` contributes the variant class names — without both, those utilities are never generated.
- Component styling itself comes from token-driven CSS, so tokens and primitives still work even if a source line is missing; only utilities disappear.

## Using components

Components are Blade views registered under the `eli` prefix. Create one at `resources/views/eli/card.blade.php`:

```blade
@props(['padding' => 'p-6'])

<div {{ $attributes->class(['rounded-[var(--ui-radius-md)] border border-ui-border bg-ui-card text-ui-card-foreground', $padding]) }}>
    {{ $slot }}
</div>
```

Use it with the package syntax:

```blade
<eli:card class="max-w-sm">
    Saved.
</eli:card>
```

The equivalent native Blade form is `<x-eli::card>`. Both compile to the same output, and the native form stays available as an escape hatch.

- **Application overrides win.** A view at `resources/views/eli/card.blade.php` takes precedence over a packaged component of the same name.
- **Dot notation maps to directories.** `resources/views/ui/card/header.blade.php` is `<eli:card.header>`.
- **`@verbatim` blocks are not rewritten.** Inside `@verbatim`, use `<x-eli::card>`.
- **The prefix is configurable.** With `prefix` set to `acme`, tags become `<acme:card>` and `<x-acme::card>`.
- **Attribute and slot passthrough are plain Blade.** `wire:*`, `id`, `data-*`, `aria-*`, default slots and `<x-slot:name>` work as usual.

## Components

Every component below ships in the package; an application view at `resources/views/eli/{name}.blade.php` overrides it.

### Button

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `primary`, `filled`, `outline`, `ghost`, `subtle`, `danger`, `link` | `outline` |
| `size` | `xs`, `sm`, `base`, `lg` | `base` |
| `square` | boolean — icon-only box | `false` |
| `loading` | boolean — busy state, non-interactive | `false` |
| `href` / `as="a"` | renders a link instead of a button | — |
| `type` | `button`, `submit` | `button` |
| `align` | `start`, `center`, `end` | `center` |

Slots: `icon`, `icon:trailing`, default. Phase 1 names keep working: `default`, `secondary` and `destructive` are aliases of `primary`, `subtle` and `danger`.

```blade
<eli:button variant="primary" wire:click="save">
    <x-slot:icon><eli:icon name="check" /></x-slot:icon>
    Save
</eli:button>
```

### Icon

| Prop | Values | Default |
| --- | --- | --- |
| `name` | any Lucide icon name | — |
| `set` | a registered Blade Icons set | `lucide` |
| `size` | `xs`, `sm`, `base`, `lg` (16/20/24/28 px) | `base` |
| `label` | accessible name; omit for decorative icons | `null` |

```blade
<eli:icon name="settings" />
<eli:icon name="user" size="lg" label="Account" />
```

Icons inherit the current text color. A themed palette of 1500+ icons costs about 1.5 MB in `vendor`; run `php artisan icons:cache` in production.

### Field

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `block`, `inline` | `block` |
| `label`, `description`, `badge` | text | — |
| `required` | boolean | `false` |
| `name` | the bound property, inherited by nested controls | — |

`ui:field.error` takes `name`, `message`, `bag` and `deep`. It renders nothing when there is no error.

```blade
<eli:field name="email" label="Email" description="We never share it." required>
    <eli:input type="email" wire:model.blur="email" />
    <eli:field.error name="email" />
</eli:field>
```

### Badge

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `solid`, `soft`, `outline` | `solid` |
| `color` | `neutral`, `primary`, `success`, `warning`, `danger`, `info` | `neutral` |
| `size` | `sm`, `default`, `lg` | `default` |
| `rounded` | boolean — pill shape | `false` |
| `as` | `span`, `a`, `button` | `span` |

Slots: `icon`, default.

```blade
<eli:badge color="success" variant="soft">Active</eli:badge>
<eli:badge color="danger" rounded>3</eli:badge>
```

### Card

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `raised`, `muted`, `soft`, `outline`, `filled` | `raised` |
| `size` | `xs`, `sm`, `md`, `lg` | `md` |

Parts: `card.header`, `card.heading` (`level`, `size`), `card.description`, `card.footer`. Parts render only when provided.

```blade
<eli:card>
    <eli:card.header>
        <eli:card.heading>Monthly usage</eli:card.heading>
        <eli:card.description>Updated hourly.</eli:card.description>
    </eli:card.header>

    <p>12,480 requests</p>

    <eli:card.footer>
        <eli:button size="sm" variant="ghost">Details</eli:button>
    </eli:card.footer>
</eli:card>
```

### Separator

| Prop | Values | Default |
| --- | --- | --- |
| `orientation` | `horizontal`, `vertical` | `horizontal` |
| `variant` | `default`, `subtle` | `default` |

An optional label splits the line around centered text.

```blade
<eli:separator />
<eli:separator>or</eli:separator>
```

### Label

| Prop | Values | Default |
| --- | --- | --- |
| `for` | the control id | — |
| `badge` | replaces the default required marker text | — |
| `required` | boolean | `false` |

Slots: default, `trailing`. Inside a `ui:field` the label is generated for you.

### Input

| Prop | Values | Default |
| --- | --- | --- |
| `type` | any input type | `text` |
| `size` | `xs`, `sm`, `base` | `base` |
| `label`, `description`, `badge` | text — renders a composed field | — |
| `invalid` | boolean — derived from the error bag when omitted | — |
| `disabled`, `readonly` | boolean | `false` |
| `viewable` | adds a show/hide toggle (password only) | `false` |

Slots: `icon`, `icon:trailing`. All attributes, including `wire:model*`, land on the `<input>` itself.

```blade
<eli:input type="email" size="sm" placeholder="you@example.com" wire:model.blur="email" />
```

```blade
<eli:input type="password" viewable wire:model="password" />
```

`viewable` renders an eye button that switches the field between masked and visible text in the browser: it does not submit, does not send a request, and leaves the bound value untouched. The button exposes `aria-pressed` and a translated label that flips between "Show password" and "Hide password". It renders only for `type="password"` and only when the prop is present.

Passing `label` or `description` makes the component render its own field; without them it is a bare control you compose inside `ui:field`.

### Textarea

| Prop | Values | Default |
| --- | --- | --- |
| `rows` | integer | `4` |
| `resize` | `vertical`, `horizontal`, `both`, `none` | `vertical` |
| `label`, `description`, `badge`, `invalid`, `disabled`, `readonly` | as Input | — |

```blade
<eli:textarea rows="6" resize="none" wire:model="notes" />
```

### Select

| Prop | Values | Default |
| --- | --- | --- |
| `size` | `xs`, `sm`, `base` | `base` |
| `multiple` | boolean — bound value is an array | `false` |
| `placeholder` | disabled empty option | — |
| `label`, `description`, `badge`, `invalid`, `disabled`, `name` | as Input | — |

This is a **native** `<select>`: search, chips and a custom listbox are not part of it. Passing `variant="listbox"` or `variant="combobox"` raises an error instead of degrading silently.

The **open list is drawn by the operating system**, so its options cannot take the library's radius, spacing or structure — only background and colour, which the package sets so the list stays legible in dark mode. When the list itself must match the interface, use [`<eli:combobox>`](#combobox): it is the same control backed by a listbox we own, with keyboard navigation and filtering.

A control bound with `wire:model.live` (or `.blur` / `.change`) shows a small indicator inside the field while that property's request is in flight, scoped with `wire:target` so it never appears for another field's round-trip.

```blade
<eli:select name="country" wire:model="country" placeholder="Choose a country">
    <option value="cr">Costa Rica</option>
    <option value="mx">Mexico</option>
</eli:select>
```

### Checkbox

| Prop | Values | Default |
| --- | --- | --- |
| `label`, `description` | text | — |
| `value`, `checked` | native state | — |
| `indeterminate` | boolean — tri-state, announced as mixed | `false` |
| `disabled`, `invalid` | boolean | `false` |

```blade
<eli:checkbox name="terms" label="I accept the terms" wire:model="terms" />
```

### Switch

| Prop | Values | Default |
| --- | --- | --- |
| `label`, `description` | text | — |
| `align` | `start`, `end` | `start` |
| `disabled`, `invalid` | boolean | `false` |

A checkbox input with `role="switch"`, so `wire:model` and keyboard Space work natively.

```blade
<eli:switch name="notifications" label="Email notifications" wire:model.live="notifications" />
```

### Radio Group

| Prop | Values | Default |
| --- | --- | --- |
| group `label`, `description`, `invalid` | text / boolean | — |
| item `value` | required value for that option | — |
| item `label`, `description`, `disabled`, `icon` | per option | — |

```blade
<eli:radio.group name="plan" wire:model="plan" label="Plan">
    <eli:radio.item value="free" label="Free" />
    <eli:radio.item value="pro" label="Pro" description="Everything in Free, plus reports." />
</eli:radio.group>
```

### Alert

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `secondary`, `success`, `warning`, `danger`, `info` | `secondary` |
| `icon` | `true` for the variant's icon, or an icon name | `false` |
| `heading` | text rendered above the body | — |
| `inline` | boolean — flows inside text | `false` |

Slots: default body, `actions`. `danger` announces urgently (`role="alert"`); the rest announce politely. There is no built-in dismiss — put your own button in `actions`.

```blade
<eli:alert variant="warning" heading="Unsaved changes" :icon="true">
    Your edits are only stored locally.
    <x-slot:actions>
        <eli:button size="sm" variant="ghost">Discard</eli:button>
    </x-slot:actions>
</eli:alert>
```

### Skeleton

| Prop | Values | Default |
| --- | --- | --- |
| `animate` | `shimmer`, `pulse` | `shimmer` |

`ui:skeleton.line` takes `size` (`base`, `lg`). Placeholders are hidden from assistive tech; announce loading yourself.

```blade
<div class="space-y-2">
    <eli:skeleton class="h-6 w-1/3" />
    <eli:skeleton.line class="w-full" />
</div>
```

### Spinner

| Prop | Values | Default |
| --- | --- | --- |
| `size` | `xs`, `sm`, `base`, `lg` | `base` |
| `label` | accessible status text | translated "Loading…" |

```blade
<eli:spinner size="sm" />
```

### Dialog

| Prop | Values | Default |
| --- | --- | --- |
| `name` | required — identifies the dialog for events | — |
| `size` | `sm`, `default`, `lg`, `xl`, `full` | `default` |
| `dismissible` | closes on backdrop click | `true` |
| `escapable` | closes on Escape | `true` |
| `closable` | renders a close control | `true` |

Slots: `header`, default, `footer`. Companions: `ui:dialog.trigger` (`for`) and `ui:dialog.close`.

A dialog is a native `<dialog>` opened with `showModal()`, so the browser owns focus trapping, background inertness, Escape ordering and focus return. **Open state is client-owned**: the server opens a dialog by dispatching an event, never by rendering an attribute.

```blade
<eli:dialog.trigger for="delete">Delete account</eli:dialog.trigger>

<eli:dialog name="delete" size="sm">
    <x-slot:header>Delete account</x-slot:header>
    This cannot be undone.
    <x-slot:footer>
        <eli:dialog.close for="delete"><eli:button variant="ghost">Cancel</eli:button></eli:dialog.close>
    </x-slot:footer>
</eli:dialog>
```

```php
$this->dispatch('ui-dialog-open', name: 'delete');
```

`wire:model` on the open state is **not supported**: Livewire's DOM morph strips the `open` attribute and closes the dialog. Use the event.

### Sheet and Drawer

Same props as Dialog, plus:

| Prop | Values | Default |
| --- | --- | --- |
| `position` (Sheet) | `right`, `left`, `top`, `bottom` | `right` |
| `handle` (Drawer) | renders a drag affordance | `true` |

Sheet is an edge panel; Drawer is the bottom surface. Drawer's handle is decorative — there is no drag-to-dismiss in this phase.

```blade
<eli:sheet name="filters" position="left">
    <x-slot:header>Filters</x-slot:header>
    …
</eli:sheet>
```

### Dropdown

| Prop | Values | Default |
| --- | --- | --- |
| `position` | `bottom`, `top`, `right`, `left` | `bottom` |
| `align` | `start`, `center`, `end` | `start` |

Slots: `trigger`, default (the menu). Items: `ui:dropdown.item` (`href`, `disabled`, `icon`), `ui:dropdown.separator`. Use `ui:dropdown.trigger` for the button — it renders the real control and carries the menu attributes.

```blade
<eli:dropdown>
    <x-slot:trigger>
        <eli:dropdown.trigger variant="ghost">Actions</eli:dropdown.trigger>
    </x-slot:trigger>

    <eli:dropdown.item href="/settings" icon="settings">Settings</eli:dropdown.item>
    <eli:dropdown.separator />
    <eli:dropdown.item disabled>Archive</eli:dropdown.item>
</eli:dropdown>
```

Keyboard: Down/Up move and wrap, Home/End jump, Escape closes and returns focus to the trigger, Tab leaves without trapping. Use a Dropdown for **actions**; use a Popover for content.

`aria-expanded` and `aria-controls` on the trigger are bound by the runtime: without the Alpine runtime the trigger renders collapsed and without a controls reference, and the panel stays hidden.

### Tooltip

| Prop | Values | Default |
| --- | --- | --- |
| `content` | text shown in the panel | — |
| `position` | `top`, `right`, `bottom`, `left` | `top` |
| `align` | `center`, `start`, `end` | `center` |
| `delay` | milliseconds before showing | `300` |
| `disabled` | renders no panel and no description | `false` |

The trigger references the panel through `aria-describedby`; the panel has the tooltip role and never receives focus. Escape hides it. Tooltips are for descriptions only — anything interactive belongs in a Popover.

```blade
<eli:tooltip content="Copy to clipboard">
    <eli:button variant="ghost" size="sm">Copy</eli:button>
</eli:tooltip>
```

### Popover

| Prop | Values | Default |
| --- | --- | --- |
| `position` | `bottom`, `top`, `left`, `right` | `bottom` |
| `align` | `start`, `center`, `end` | `start` |
| `dismissible` | closes on outside click (Escape always closes) | `true` |

Slots: `trigger`, default content. Companions: `ui:popover.trigger`.

```blade
<eli:popover>
    <x-slot:trigger>
        <eli:popover.trigger variant="outline">Filters</eli:popover.trigger>
    </x-slot:trigger>

    <eli:switch name="archived" label="Show archived" wire:model.live="archived" />
</eli:popover>
```

A popover is non-modal: the page behind stays interactive and focus is not trapped.

### Tabs

| Prop | Values | Default |
| --- | --- | --- |
| `default` | name of the tab selected first | — |
| `vertical` | stacks the tabs and switches the arrow axis | `false` |

Slots: default (the tabs) and `panels`. Panels live outside the tablist because ARIA forbids them inside it.

```blade
<eli:tabs default="general">
    <eli:tab name="general" label="General" />
    <eli:tab name="billing" label="Billing" />

    <x-slot:panels>
        <eli:tab.panel name="general">General settings.</eli:tab.panel>
        <eli:tab.panel name="billing">Invoices and payment methods.</eli:tab.panel>
    </x-slot:panels>
</eli:tabs>
```

Keyboard: Left/Right (Up/Down when vertical) move and activate, Home/End jump, disabled tabs are skipped, and only the active tab is in the tab order.

### Accordion

| Prop | Values | Default |
| --- | --- | --- |
| `exclusive` | only one item open at a time | `false` |
| `group` | name shared by the items for exclusivity | `ui-accordion` |

`ui:accordion.item` takes `heading`, `expanded` and `disabled`.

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

Items are native `<details>`/`<summary>`, so expansion, Enter/Space and screen-reader state come from the browser; exclusivity uses the platform's single-expansion attribute. Two exclusive accordions on one page need different `group` values. Tab moves between headers; arrow-key navigation between headers is not implemented.

### Combobox

| Prop | Values | Default |
| --- | --- | --- |
| `placeholder`, `empty` | text | translated "No results found" |
| `searchable` | filters as you type | `true` |
| `size` | `sm`, `base` | `base` |
| `disabled`, `invalid` | boolean | `false` |

Options: `ui:combobox.option` (`value`, `label`, `description`, `keywords`, `disabled`).

```blade
<eli:combobox name="country" wire:model="country" placeholder="Country">
    <eli:combobox.option value="cr" label="Costa Rica" />
    <eli:combobox.option value="mx" label="Mexico" keywords="mex" />
</eli:combobox>
```

`wire:model` lands on a hidden value input, so the bound property receives the option **value**, not its label. Filtering is client-side over the rendered options; for large sets, re-render options from the server — the component never issues requests itself. Keyboard: Down/Up move, Enter selects, Escape closes.

### Command

```blade
<eli:dialog name="command" size="lg">
    <eli:command>
        <eli:command.input placeholder="Search…" />

        <eli:command.item href="/settings" icon="settings">Settings</eli:command.item>
        <eli:command.item icon="user">Invite a teammate</eli:command.item>
    </eli:command>
</eli:dialog>
```

Command reuses the combobox runtime: the input filters items, Enter activates the active one. Items are links when they have a destination and buttons otherwise. Binding a global shortcut is the host's job.

### Calendar

| Prop | Values | Default |
| --- | --- | --- |
| `value` / `month` | `Y-m-d` / `Y-m` | today |
| `min`, `max` | `Y-m-d` bounds | — |
| `unavailable` | list of `Y-m-d` | — |
| `start-day` | `1` Monday … `7` Sunday | `1` |
| `locale` | any locale identifier | application locale |
| `with-today` | marks today | `false` |

The grid is rendered on the server; month and weekday names use the intl extension when available. Values are date-only strings — no time, no timezone conversion.

```blade
<eli:calendar value="2026-12-12" min="2026-01-01" max="2026-12-31" />
```

### Date Picker

| Prop | Values | Default |
| --- | --- | --- |
| `placeholder`, `label`, `description` | text | — |
| `min`, `max`, `unavailable` | as Calendar | — |

```blade
<eli:date-picker name="due" wire:model="due" label="Due date" />
```

The input is read-only; the value changes only through the calendar, which opens in a non-modal popover.

### Input OTP

| Prop | Values | Default |
| --- | --- | --- |
| `length` | number of characters | `6` |
| `mode` | `numeric`, `alpha`, `alphanumeric` | `numeric` |
| `private` | masks the characters | `false` |
| `submit` | submits the form when complete | `false` |

```blade
<eli:otp name="code" :length="6" wire:model="code" />
```

One input, segmented by CSS: autofill (`autocomplete="one-time-code"`), paste and screen readers work natively. A completion event fires once when the code is full.

### Data Table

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

**Sorting is server-driven.** Activating a sortable header dispatches `ui-table-sort` with the column key and the next direction; the host re-queries and passes `sorted`/`direction` back. There is no client-side reordering. The header carries `aria-sort`. Pagination belongs outside the table. A sticky column pairs `sticky` on the column with `sticky` on each of its cells.

### Chart

```blade
<eli:chart label="Requests per day" :labels="['Mon', 'Tue', 'Wed']" :series="[['name' => 'Requests', 'values' => [120, 180, 90]]]">
    <eli:chart.bar />
    <eli:chart.axis />
</eli:chart>
```

Charts are **server-rendered SVG** — no charting dependency, no canvas. Every chart also renders a visually hidden table with the same numbers, referenced by the svg, so the data is readable by assistive tech. Parts: `chart.line`, `chart.bar`, `chart.axis` (`axis="y"`, `tick-count`, `format`).

Deliberately absent: pie charts, tooltips, zoom and animation. One domain drives lines, bars and axis ticks: `baseline="zero"` (default) is 0..max for non-negative series and min..max when a value is negative; `baseline="min"` gives a zoomed trend line.

### Sidebar

| Prop | Values | Default |
| --- | --- | --- |
| `collapsible` | `false`, `true`, `mobile` | `false` |
| `breakpoint` | pixels for `mobile` mode | `1024` |
| `sticky` | keeps the region in view | `false` |

Parts: `sidebar.header`, `sidebar.brand`, `sidebar.nav`, `sidebar.group`, `sidebar.item` (`href`, `active`, `icon`), `sidebar.collapse`.

```blade
<eli:sidebar collapsible="mobile">
    <eli:sidebar.header>
        <eli:sidebar.brand href="/">Acme</eli:sidebar.brand>
        <eli:sidebar.collapse />
    </eli:sidebar.header>

    <eli:sidebar.nav>
        <eli:sidebar.item href="/dashboard" active icon="home">Dashboard</eli:sidebar.item>
        <eli:sidebar.item href="/projects" icon="folder">Projects</eli:sidebar.item>
    </eli:sidebar.nav>
</eli:sidebar>
```

The sidebar is a layout region, **not an overlay**: it never traps focus, never locks scroll and never takes the modal role. The active item carries `aria-current="page"`. Persisting the collapsed state is the host's job — the component writes no cookies or local storage.

### Context Menu

```blade
<eli:context-menu>
    <div class="rounded border p-8">Right-click anywhere here</div>

    <x-slot:menu>
        <eli:context-menu.item href="/duplicate">Duplicate</eli:context-menu.item>
        <eli:context-menu.separator />
        <eli:context-menu.item>Delete</eli:context-menu.item>
    </x-slot:menu>
</eli:context-menu>
```

The panel is a `popover="manual"` element placed at the pointer and clamped to the viewport, so it escapes `overflow: hidden` ancestors. The context-menu key and Shift+F10 open it from the keyboard. Arrows, Home/End, Escape (with focus back to the trigger area), outside click and scroll dismissal follow the menu contract. The panel is ignored by Livewire morphs, so an open menu survives a server update.

## Variants and sizes

Variants are data, declared per component in `config/ui.php`:

```php
'variants' => [
    'button' => [
        'base' => 'inline-flex items-center rounded-[var(--ui-radius-md)] text-sm',
        'defaults' => ['variant' => 'default', 'size' => 'default'],
        'variants' => [
            'default' => 'bg-ui-primary text-ui-primary-foreground',
            'outline' => 'border border-ui-border bg-ui-background',
        ],
        'sizes' => [
            'sm' => 'h-8 px-3',
            'default' => 'h-9 px-4',
        ],
    ],
],
```

Resolve them from a component view:

```blade
@props(['variant' => null, 'size' => null])

<button {{ $attributes->class(app(\EliCordero\Ui\Ui::class)->classes('button', $variant, $size)) }}>
    {{ $slot }}
</button>
```

Composition order is fixed: base, variant, size, then the caller's `class`, which is never dropped. An undeclared variant or size raises an error naming the component and the allowed values instead of rendering unstyled markup.

Class merging keeps every class and removes exact duplicates. To resolve conflicting utilities instead, bind another implementation through `merge.driver`:

```php
'merge' => [
    'driver' => \App\Support\TailwindMergeMerger::class,
],
```

## Themes and tokens

Tokens are CSS custom properties namespaced with `ui`, so loading the package never rewrites your own `--primary`, `--background` or `--ring`:

```css
--ui-background, --ui-foreground, --ui-card, --ui-card-foreground,
--ui-popover, --ui-popover-foreground, --ui-primary, --ui-primary-foreground,
--ui-secondary, --ui-secondary-foreground, --ui-muted, --ui-muted-foreground,
--ui-accent, --ui-accent-foreground, --ui-destructive, --ui-success,
--ui-warning, --ui-info, --ui-border, --ui-input, --ui-ring, --ui-radius
```

Each semantic color has a `-foreground` partner for text placed on it.

Every color is authored in OKLCH. Light values live in `:root`, dark values under `.dark`.

**Palettes.** Five themes ship as separate stylesheets: `neutral` (default, already included), `zinc`, `slate`, `stone` and `gray`. A static stylesheet cannot switch palettes at runtime, so import the one you want after the base import:

```css
@import "../../vendor/elicordero/elite/resources/css/themes/zinc.css";
```

**Dark mode.** The package flips token values under `.dark` and never toggles anything itself. A class-driven host works as-is; a media-driven host redefines the same tokens inside `@media (prefers-color-scheme: dark)`.

**Override a token.** Redefine it after the package import and every component follows:

```css
:root {
    --ui-primary: oklch(0.55 0.2 264);
}
```

**Radius.** One base value drives the whole scale:

```css
:root {
    --ui-radius: 0.75rem;
}
```

Components reference `var(--ui-radius-md)` and its siblings, so changing the base rescales all of them.

When your Tailwind build processes the package stylesheet, the tokens are also available as utilities: `bg-ui-primary`, `text-ui-foreground`, `border-ui-border`, and so on.

## Livewire integration

Package components are ordinary markup, so Livewire directives pass through untouched:

```blade
<eli:field>
    <eli:label for="email">Email</eli:label>

    <eli:input id="email" type="email" wire:model.live.blur="email" />

    <eli:field.error name="email" />
</eli:field>
```

- `wire:model`, `.live`, `.blur`, `.change`, `wire:key`, `wire:ignore`, `wire:transition`, `wire:loading` and `wire:target` are forwarded verbatim.
- A binding must land on the real `input`, `select` or `textarea`, never on a wrapper. Components that wrap a control forward attributes to the control.
- Validation stays server-side. The control exposes an invalid state, renders the associated message, and links to it with `aria-describedby`; clearing the error removes all three.
- **Alpine is owned by Livewire.** The package never bundles or starts Alpine; it only adds registrations during `livewire:init`.

Load the package script with the directive, which works in plain Blade views too:

```blade
@uiScripts
```

Publish the script first if your asset pipeline does not serve it from `vendor`:

```bash
php artisan ui:publish --tag=ui-assets
```

`@script` inside a Livewire component view remains available and behaves as Livewire documents it.

## Configuration

Publish the configuration only if you need to change a default:

```bash
php artisan ui:publish --tag=ui-config
```

| Key | Default | Purpose |
| --- | --- | --- |
| `prefix` | `eli` | Tag prefix for both `<eli:x>` and `<x-eli::x>` |
| `theme` | `neutral` | Palette reported as active; switching is done by importing a theme stylesheet |
| `dark_mode` | `class` | `class` follows `.dark`; `media` follows `prefers-color-scheme` |
| `merge.driver` | `concat` | `concat`, or a `ClassMerger` implementation class |
| `components.only` | `null` | Restrict registration to the listed components |
| `components.except` | `[]` | Disable the listed components; their tags fail loudly |
| `variants` | two entries | Per-component variant and size declarations |

Disabling a component removes it from the registry, so its tag raises an error instead of rendering nothing.

## Artisan commands

| Command | Purpose |
| --- | --- |
| `php artisan ui:install` | Report PHP, Laravel, Livewire and Tailwind state plus the CSS snippet. Writes nothing; `--publish` also publishes the config |
| `php artisan ui:publish` | Publish `ui-config`, `ui-lang` and `ui-assets`; pass `--tag` for one group |
| `php artisan ui:components` | List registered components with their enabled or disabled state |
| `php artisan ui:about` | Report the package version and the effective configuration |

Publishing never overwrites an existing file unless you ask for it.

## Translations

Shared strings ship in English and Spanish as the `ui` namespace, group `messages`:

```blade
{{ __('ui::messages.close') }}
```

Override them by publishing the language files (or creating the file yourself) at `lang/vendor/ui/{locale}/messages.php`.

## Testing

```bash
composer test        # Larastan, Pint check, type coverage, Pest
composer test:unit   # Pest only
```

The suite runs against Orchestra Testbench, with Livewire installed for the integration tests.

## Troubleshooting

**Component not found.** Check the tag prefix in `config/ui.php`, and that the view lives under `resources/views/eli/` (application) or the package's component directory. Disabled components fail the same way by design.

**An override or a new prefix has no effect.** Compiled views are keyed by component name, not by the resolved path: run `php artisan view:clear` after adding `resources/views/eli/{name}.blade.php` or changing `prefix`.

**Tailwind utilities missing, styling present.** The `@source` lines are missing or point at the wrong path. Remember `vendor` is not scanned automatically.

**Double Preflight or reset styles.** Another stylesheet in the pipeline imports `tailwindcss`. Import Tailwind once, in your application stylesheet.

**Dark mode does nothing.** The package follows `.dark` by default. Either toggle that class yourself or redefine the tokens under `prefers-color-scheme`.

**Styles differ from the docs.** Check that a theme stylesheet is imported after the base import, and that nothing redefines `--ui-*` unexpectedly.

## License

MIT. See [LICENSE.md](LICENSE.md).
