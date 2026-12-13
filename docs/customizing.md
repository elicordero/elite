# Customizing

Replace a packaged component, change the tag prefix, narrow the registered component set, and adjust how classes are merged.

## Override a component

Application overrides win. Create a view at `resources/views/eli/{name}.blade.php` and it takes precedence over the packaged component with the same name. Dot notation maps to directories, so `resources/views/eli/card/header.blade.php` overrides `<eli:card.header>`.

The override replaces the component; there is no parent call. Declare the props the override expects and render the markup yourself:

```blade
{{-- resources/views/eli/card.blade.php --}}
@props(['padding' => 'p-6'])

<div {{ $attributes->class(['rounded-[var(--ui-radius-md)] border border-ui-border bg-ui-card text-ui-card-foreground', $padding]) }}>
    {{ $slot }}
</div>
```

```blade
<eli:card class="max-w-sm">
    Saved.
</eli:card>
```

Run `php artisan view:clear` after adding or changing an override. Compiled views are keyed by component name, not by the resolved path, so stale markup otherwise persists.

## Change the prefix

Publish the configuration, then change `prefix`:

```bash
php artisan ui:publish --tag=ui-config
```

```php
'prefix' => 'acme',
```

Tags become `<acme:card>` and the native form `<x-acme::card>`. Two consequences matter:

- The historical `ui:` prefix keeps resolving as an alias, but the old `eli:` prefix stops resolving once the configured prefix is no longer `eli`.
- The override directory follows the configured prefix, so application overrides move to `resources/views/acme/`.

Run `php artisan view:clear` after changing the prefix; the compiled tag names are cached.

## Limit the registered components

The `components` block narrows which component tags the package accepts:

```php
'components' => [
    'only' => ['button', 'input', 'textarea', 'select', 'field', 'field.error'],
    'except' => [],
],
```

- `only => null` accepts every component. A non-empty list restricts accepted names to those entries.
- `except => []` rejects the listed names. A rejected `eli:` tag throws an `InvalidArgumentException` when it compiles, rather than rendering nothing.
- Names are the registered view names, including dotted parts. Enabling `card` does not enable `card.header`; list it separately if you use it.
- Packaged components compose each other through the `ui:` alias, so keep the dependencies of any component you enable. For example, `dialog` renders `ui:icon`, and `date-picker` renders `ui:popover` and `ui:calendar`.
- The filter runs while an `eli:` tag is compiled. The native `<x-eli::...>` form is resolved by Blade directly and is not filtered.

Disabling a component is a supported way to fail loudly on markup you do not want in an application; it is not a tree-shaking mechanism for CSS. After changing the filter, run `php artisan view:clear` so already-compiled views are checked again.

## Change variants and sizes

Variant and size class strings live in `ui.variants`, one entry per component. A component resolves only the values declared for it, and an undeclared value raises an error naming the allowed ones. The common keys are:

| Key | Meaning |
| --- | --- |
| `base` | Classes always applied before the variant, size, and caller classes. |
| `defaults.variant` | Variant used when the tag omits `variant`. |
| `defaults.size` | Size used when the tag omits `size`. |
| `variants` | Map of variant name to class string. |
| `sizes` | Map of size name to class string. |

Some components add their own maps, such as positions, alignments, icons, or the chart palette. All of them are declared in `config/ui.php`.

Publish the configuration and edit the shipped entry in place; do not replace the whole `variants` array with a fragment, or the other components lose their definitions. Adding a variant means adding a key and a class string to that component's `variants` map:

```blade
<eli:button variant="primary" size="lg">Publish</eli:button>
```

The resolution order is base, variant, size, then caller classes.

## Change the class merge driver

The default driver, `concat`, keeps every class in precedence order and removes only exact duplicates. Conflicting utilities are not resolved, so a later class does not cancel an earlier one.

To resolve conflicts, bind a class-string that implements `EliCordero\Ui\Support\ClassMerger`, for example a Tailwind Merge port:

```php
'merge' => [
    'driver' => \App\Support\TailwindMergeMerger::class,
],
```

The provider resolves the class through the container. If the class does not exist, it falls back to the concatenation driver, so verify the class name before relying on conflict resolution.

## Clear compiled views

After changing an override or the prefix, run:

```bash
php artisan view:clear
```

If you cache configuration, clear that cache after publishing or editing `config/ui.php` as well.

See [Installation](installation.md) for the initial setup, [Theming](theming.md) for token-level changes, and the [documentation index](README.md) for the other pages.
