# Proposal

## Why

Laravel and Livewire teams have no vendor-installed, composer-distributed UI component library with a bare namespaced tag syntax (`<ui:button>`) and a neutral design language. Flux UI proves the developer experience is desirable, but it is proprietary and its tag mechanism is undocumented public API. Packages that do exist either require publishing component files into the host app (copy-in model, which drifts on upgrade) or sit on Tailwind 3 assumptions.

This change establishes the Phase 1 **Core** of `eli-cordero/laravel-ui`: the packaging, registration, variant, token, and integration layer that every later component category builds on. Its success criterion is that a host app can `composer require` the package and render `<ui:...>` components from `vendor` with Livewire directives intact — without copying files and without the library imposing global styles.

## What Changes

- Establishes the package identity `eli-cordero/laravel-ui` (namespace `EliCordero\Ui`) through the skeleton's one-time bootstrap, and targets PHP `^8.3`, `illuminate/support ^12.0 || ^13.0`, `livewire/livewire ^4.0`.
- Adds `UiServiceProvider` autodiscovered via Composer: view namespace, anonymous component path, tag preprocessor, config merge, translations, and publish groups.
- Implements the public `<ui:component>` tag syntax by rewriting `<ui:` / `</ui:` to Blade's native `<x-ui::` form through `Blade::prepareStringsForCompilationUsing()`, so Laravel's own tag compiler handles attributes, slots, and self-closing tags. The prefix is configurable.
- Adds `ComponentRegistry`, `VariantManager`, and `ClassMerger` support classes with explicit contracts: per-component allowed variants/sizes, deterministic class precedence, and a swappable merge strategy.
- Adds a CSS-first Tailwind 4 distribution: `resources/css/ui.css` exposing OKLCH design tokens, five themes, light/dark/system resolution, and component rules — importable from `vendor` with no `@import "tailwindcss"` and therefore no duplicated Preflight.
- Adds a JavaScript strategy that never initializes Alpine itself: additive registration through `@assets` and the `livewire:init` hook only.
- Adds `config/ui.php` and four Artisan commands: `ui:install`, `ui:publish`, `ui:components`, `ui:about`.
- Adds `en` and `es` translation files for shared UI strings.
- **Not included:** any shipped catalog component (Button, Input, Card, Icon, etc.), icon assets, documentation site, or browser tests. Phase 1 validates the pipeline with test-only fixtures under `tests/` and `workbench/`.

## Capabilities

### New Capabilities

- `component-syntax`: The public `<ui:...>` tag syntax — registration, configurable prefix, opening/closing/self-closing compilation, attribute and slot passthrough, resolution rules, and the failure mode for unknown components.
- `variant-system`: Centralized variant and size contracts — allowed values per component, deterministic class precedence, custom class injection, and the pluggable merge strategy.
- `design-tokens`: The token layer — required token names, OKLCH values, the five themes, radius derivation, and light/dark/system resolution without interfering with host appearance settings.
- `tailwind-integration`: How package CSS reaches the host build — import contract, class detection via `@source`, layer discipline, and Preflight non-duplication.
- `livewire-integration`: Coexistence with Livewire 4 — `wire:*` attribute preservation, model binding on the real form control, validation/loading state rendering, Alpine ownership, and DOM-update safety.
- `package-lifecycle`: Installation and configuration behavior — Composer autodiscovery, config/asset publishing, install diagnostics, translation loading, and the no-consent-no-edit rule.

### Modified Capabilities

None. This repository has no existing capabilities (`openspec/specs/` is empty).

## Impact

- **Replaces** skeleton artifacts: `src/Ui*.php`, `src/Facades/`, `src/Console/Commands/UiCommand.php`, `config/laravel-ui.php`, `routes/laravel-ui.php`, `lang/en/messages.php`, `resources/views/placeholder.blade.php`, the placeholder migration, and `resources/boost/skills/laravel-ui/`.
- **Rewrites** `composer.json` identity, constraints, autoload namespace, and `extra.laravel` provider.
- **New dev dependencies:** `livewire/livewire ^4.0` (hard require, matching the product scope), `orchestra/testbench ^10.0 || ^11.0`, `pestphp/pest ^4.7`, `larastan/larastan ^3.16`, Tailwind CSS `^4.3` as an npm dev tool for CSS smoke checks only.
- **Host app impact:** one CSS `@import`, one `@source` line, and an optional service-provider config publish. No route, middleware, migration, or global stylesheet changes.
- **Risk surfaces:** the tag rewrite runs before `@verbatim` handling, so `<ui:` inside verbatim blocks is not supported; the class-merge default does not deduplicate conflicting Tailwind utilities; `livewire/livewire` being a hard requirement excludes non-Livewire hosts.
