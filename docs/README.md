# Laravel UI documentation

Task-oriented pages for installing, theming, and wiring the `eli:` Blade components into a Laravel application.

## What the package is

`elicordero/laravel-ui` ships Blade components as anonymous views, distributed with Composer. There are no component classes, routes, migrations, or middleware to register: installing the package and compiling the stylesheet is the integration. Components are written with the `eli:` prefix, such as `<eli:button>` or `<eli:card.header>`, and the native Blade form `<x-eli::button>` stays available as an escape hatch. The historical `ui:` prefix keeps resolving as an alias.

The component families cover forms and actions, layout and feedback, overlays and disclosure, and advanced data and navigation components. The exact props, variants, sizes, slots, and Livewire contracts are documented in the boost reference, not repeated here.

## Requirements

- PHP 8.3 or newer
- Laravel 12 or 13
- Livewire 4
- Tailwind CSS 4

Livewire supplies the Alpine instance the package widgets register into. A page that never loads Livewire still renders static markup, but the interactive components stay inert. See [Livewire](livewire.md).

## Documentation pages

| Page | Use it for |
| --- | --- |
| [Installation](installation.md) | Composer install, the Tailwind import and sources, the client runtime, and the first component render. |
| [Theming](theming.md) | The `--ui-*` token contract, palettes, light and dark appearance, radius, and token overrides. |
| [Livewire](livewire.md) | Where `wire:model` lands per component family, event-driven sorting and dialogs, runtime requirements, and validation. |
| [Customizing](customizing.md) | Replacing a packaged component, changing the prefix, narrowing the component set, and the class merge driver. |
| [Releasing](releasing.md) | The maintainer flow for tests, tags, changelog automation, and Packagist. |

## Where the details live

- The quick start remains the repository [README](../README.md).
- The prop-level reference lives in `resources/boost/skills/laravel-ui/references/`: [forms](../resources/boost/skills/laravel-ui/references/forms.md), [layout, display and feedback](../resources/boost/skills/laravel-ui/references/layout-display-feedback.md), [overlays](../resources/boost/skills/laravel-ui/references/overlays.md), and [advanced](../resources/boost/skills/laravel-ui/references/advanced.md). Those files document every prop, variant, size, slot, and trap taken from the shipped views.
- The agent-facing skill is `resources/boost/skills/laravel-ui/SKILL.md`. These pages are for a person doing a task and deliberately do not duplicate its prop tables.

Start with [Installation](installation.md).
