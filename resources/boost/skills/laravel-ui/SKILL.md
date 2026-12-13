---
name: laravel-ui
description: Use the elicordero/laravel-ui Blade components (eli: prefix) in Laravel 12/13 apps with Livewire 4 and Tailwind CSS 4 — install steps, component props, variants, and the traps that produce broken UI.
metadata:
  license: MIT
---

# laravel-ui

This application has `elicordero/laravel-ui` installed: Blade components written as `<eli:button>`, with `ui` kept as an alias. Read this before writing UI markup; wrong guesses here fail silently in the browser, not in PHP.

## Integration (only if the app has not done it yet)

The host imports the package stylesheet once and scans its sources:

```css
@import "tailwindcss";
@import "../../vendor/elicordero/laravel-ui/resources/css/ui.css";
@source "../../vendor/elicordero/laravel-ui/resources/views";
@source "../../vendor/elicordero/laravel-ui/config/ui.php";
```

Load the client runtime with `@uiScripts` (or `php artisan ui:publish --tag=ui-assets` and a manual tag). The runtime needs Livewire: without it, modals and tabs do not open and menu triggers stay collapsed.

Diagnostics: `php artisan ui:about` (that is `ui:`, not `eli:` — the command namespace did not change) and `php artisan ui:components`.

## Rules that prevent broken output

1. **Tags**: `<eli:card>`, `<eli:card.header>`, `<eli:input />`. Native form is `<x-eli::card>`. Never use `<x-eli-…>` or a bare `<card>`.
2. **Override a component** by creating `resources/views/eli/{name}.blade.php`. After adding an override or changing the prefix, run `php artisan view:clear` — compiled views are keyed by name, so stale markup persists otherwise.
3. **Dialogs cannot be opened from the server.** `wire:model` on a dialog's open state is unsupported: the DOM morph strips `open`. Dispatch `$this->dispatch('ui-dialog-open', name: 'edit')` and close with `ui-dialog-close`.
4. **Combobox**: put `wire:model` on the component. The bound property receives the option **value**; the visible input only holds the query. Filtering is client-side — do not expect the component to query the server.
5. **Table sorting is a server event**: `ui-table-sort` carries the column key and the next direction (`asc`/`desc`). Re-query in the Livewire component and pass `sorted`/`direction` back. Never sort rows in Blade or JS.
6. **A sticky column** needs `sticky` on `table.column` **and** on each of its `table.cell` parts.
7. **Tabs**: panels go in the `panels` slot, never inside the list.
8. **Accordion**: `exclusive` needs a different `group` per accordion on the same page.
9. **Tooltip is a description**, not a container: no buttons or links inside, and it is never focusable. For interactive content use `popover`.
10. **Charts are server-rendered SVG** with a hidden data table. There is no tooltip, zoom or pie chart — do not promise them. Marks play a CSS-only entrance. One domain drives lines, bars and ticks: `baseline="zero"` (default) is 0..max for non-negative series and min..max when a value is negative; `baseline="min"` gives a zoomed trend line.
11. Buttons follow Flux's vocabulary: `variant="primary|filled|outline|ghost|subtle|danger|link"` (default `outline`), `size="xs|sm|base|lg"`. `default`, `secondary` and `destructive` still work as aliases.
12. Forms: a control nested in `eli:field` inherits `name`, so the error component binds without repetition; `field.error` renders nothing when there is no error.
13. **Motion is tokenised**: reuse `ui-transition` and the `ui-` animation utilities; never add a literal duration. Looping animations use the ambient token, and every animation is already disabled under reduced motion.

## Reference files

Read only the file you need — each documents every prop, variant, size, slot, Livewire behaviour and trap for its components, taken from the shipped views.

- `references/forms.md` — button, icon, label, input, textarea, select, checkbox, switch, radio group/item, field, field error, OTP.
- `references/layout-display-feedback.md` — card (+ parts), separator, badge, alert, skeleton, spinner.
- `references/overlays.md` — dialog, sheet, drawer, dropdown, tooltip, popover, tabs, accordion.
- `references/advanced.md` — combobox, command, calendar, date picker, table, sidebar, context menu, chart.

If a component is missing from those files, it is not shipped: check `php artisan ui:components` before inventing markup.
