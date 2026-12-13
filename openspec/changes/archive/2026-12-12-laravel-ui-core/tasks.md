# Tasks

## 1. Identity and dependency baseline

- [x] 1.1 Run the skeleton bootstrap non-interactively with the real package metadata (`eli-cordero/laravel-ui`, namespace `EliCordero\Ui`, class `Ui`), skipping GitHub repository creation; verify `composer.json` carries the new name/namespace/provider, `configure.php` is gone, and no placeholder token remains (`:package_slug`, `VendorName`, `Skeleton`).
- [x] 1.2 Delete the skeleton artifacts the package does not need (`routes/`, the placeholder migration, `src/Facades/`, the placeholder console command, `resources/views/placeholder.blade.php`, `resources/boost/skills/`) and their provider blocks; verify `composer dump-autoload` succeeds and `composer analyse` reports no missing-class reference.
- [x] 1.3 Update `composer.json`: require `php ^8.3`, `illuminate/support ^12.0 || ^13.0`, `livewire/livewire ^4.0`; dev-require `orchestra/testbench ^10.0 || ^11.0`, `pestphp/pest ^4.7`, `larastan/larastan ^3.16`; verify `composer validate --strict` passes and `composer update --dry-run` resolves on the current Laravel major.
- [x] 1.4 Replace the CI workflow with a Testbench 10 / Testbench 11 matrix job (Laravel 12 and 13 respectively) running Pint, Larastan, type coverage and Pest; verify the workflow file is valid YAML and the local equivalent of both jobs passes.

## 2. Tag syntax and component registration

- [x] 2.1 Prove the syntax: add the anonymous component path registration plus the prefix-rewrite callback, a throwaway `card` view, and a workbench view rendering `<ui:card>`; verify a render test asserts `<ui:card>body</ui:card>` output is identical to `<x-ui::card>body</x-ui::card>`.
- [x] 2.2 Extract the rewrite into its own class driven by `config('ui.prefix')` (regex-escaped, matching `<prefix:` and `</prefix:` only, registration idempotent); verify tests cover a custom `foo` prefix rendering, the previous `ui` prefix failing as unknown, double provider boot rendering once, and `<div>`/`</div>`/`<br/>`/bare `ui:button` text passing through byte-identical.
- [x] 2.3 Implement `ComponentRegistry` (component name → view path, category, metadata, enabled state; `components.only` / `components.except` filtering); verify tests assert an excluded component fails as unknown and an `only` list admits listed components while rejecting others.
- [x] 2.4 Add fixture components covering self-closing tags, default + named slots, dot-notation sub-components, and full attribute passthrough (`id`, `data-*`, `aria-*`, `type`, boolean `disabled`); verify one render test per behavior asserts the expected markup.
- [x] 2.5 Document the tag syntax, the `@verbatim` limitation and the `<x-ui::…>` escape hatch in `README.md`; verify every Blade snippet in that section renders under a test that compiles the documented string.

## 3. Variant and class composition

- [x] 3.1 Implement the class-merger contract and the default concatenating implementation using `Arr::toCssClasses`, bound through `merge.driver`; verify unit tests assert precedence (base → variant → size → caller), caller class always present, byte-identical output across repeated resolution, and that an alternate driver changes the result.
- [x] 3.2 Implement `VariantManager` reading per-component variant/size definitions from config, with defaults and loud rejection of unknown values; verify tests assert per-component isolation (a variant valid for one component rejected on another), default application, and both unknown-variant and unknown-size error messages naming the component and allowed values.
- [x] 3.3 Ship the shipped-default `variants` map in `config/ui.php` for the fixture components, including a base-only entry; verify a test adds a host variant through published config at runtime and renders it without touching package files.
- [x] 3.4 Document the variant/size contract and the `merge.driver` upgrade path in `README.md`; verify the documented config keys exist in `config/ui.php`.

## 4. Tokens, themes and CSS distribution

- [x] 4.1 Author `resources/css/tokens.css` (base contract + radius scale) and one palette file per theme under `resources/css/themes/` (`neutral`, `zinc`, `slate`, `stone`, `gray`), each in OKLCH for light and dark; verify a Pest test parses them and asserts every contract token is defined in all five themes and both appearances, and that color values are OKLCH.
- [x] 4.2 Author `components.css` (in the components layer, consuming `var(--ui-*)` directly) and `animations.css`, and make `ui.css` import the three layers plus the `@theme inline` mapping to `--color-ui-*`; verify a Pest test asserts `ui.css` imports all three files, contains no `@import "tailwindcss"` and no Preflight, and that no unprefixed custom property is declared.
- [x] 4.3 Add a Tailwind 4 CLI smoke check (npm dev dependency only): build a fixture stylesheet that imports `tailwindcss`, then `ui.css`, then `@source`s the package views, and assert `bg-ui-primary` is emitted; verify a second build without the `@source` line still yields correct component rules from `ui.css`.
- [x] 4.4 Configure `theme` (neutral default, loud rejection of unknown values) and `dark_mode` as validated defaults that `ui:install` and `ui:about` report — palette switching itself happens through the theme import, which is the only mechanism a static stylesheet supports; verify tests assert unknown theme rejection and that each accepted value maps to an existing theme file.
- [x] 4.5 Document the two-line host integration (`@import` + `@source`), token overriding and the dark-appearance strategy in `README.md`; verify the documented snippet matches the strings used by the Tailwind smoke check.

## 5. Livewire integration

- [x] 5.1 Add livewire-enabled fixtures (input, select-wrapper case) that forward `wire:*` to the real control; verify tests assert `wire:model.live.blur`, `wire:key`, `wire:ignore` and `wire:transition` appear verbatim on the control element and not on the wrapper.
- [x] 5.2 Implement the client-behavior entrypoint `resources/js/ui.js` (Livewire-init listener, `ui`-prefixed Alpine registrations only, no Alpine import), the `@uiScripts` directive and the `ui-assets` publish tag; verify a test asserts the emitted script tag is single, points at the published asset, and that `ui.js` contains no Alpine import and no Alpine start call.
- [x] 5.3 Implement the validation-error rendering contract on the form-control fixture (invalid state, associated message, accessible relationship) driven by Livewire's error bag; verify Livewire tests assert all three appear on a validation failure and disappear when the error clears.
- [x] 5.4 Verify Livewire lifecycle behavior with a fixture component: initial render, property update re-render, and DOM patch without duplicated listeners; verify the tests fail if a second listener registration is introduced.
- [x] 5.5 Document Livewire usage (binding, loading, errors, Alpine ownership, `@uiScripts` vs Livewire's own script mechanism) in `README.md`; verify each documented directive appears in a passing test.

## 6. Package surface: config, provider, commands, translations

- [x] 6.1 Author the complete `config/ui.php` (`prefix`, `theme`, `dark_mode`, `merge.driver`, `variants`, `components.only`/`except`) with coherent defaults and no unused keys; verify a test asserts defaults apply with no published config file and that a published value changes behavior.
- [x] 6.2 Assemble `UiServiceProvider` (config merge, view namespace, translations, anonymous component path, rewrite registration, commands, publish groups `ui-config` / `ui-assets` / `ui-lang`); verify a test boots the provider twice without duplicated components and asserts each publish group is registered with its tag.
- [x] 6.3 Implement `ui:install` (versions of Laravel/PHP/Livewire/Tailwind state, CSS snippet, `--publish` style flag), `ui:publish`, `ui:components` and `ui:about`; verify Artisan tests assert the expected output for each and that running `ui:install` without a publish flag leaves the application directory unchanged.
- [x] 6.4 Add `lang/en/ui.php` and `lang/es/ui.php` with the shared UI strings (labels, states, navigation, accessibility) and verify tests assert resolution in both locales and that an application override wins.
- [x] 6.5 Verify publishing behavior end-to-end: publish by tag writes only that group, and an existing target file is not replaced without explicit overwrite consent.

## 7. Integration verification

- [x] 7.1 Add architecture tests asserting `src/` contains no Livewire component class, no component class per view, no route/middleware registration, and no Alpine import anywhere in shipped assets.
- [x] 7.2 Run the full quality gate (`composer test`: Larastan level 7, Pint check, 100% type coverage, Pest) on both matrix jobs; verify it is green with no skipped tests.
- [x] 7.3 Walk the 14 acceptance criteria from the request against observed output (install, autodiscovery, publish, render, syntax, variants, tokens, dark mode, Tailwind detection, Livewire coexistence, `wire:*` preservation, tests, non-destructive install, initial docs) and record the evidence for each.
- [x] 7.4 Confirm removal cleanliness: after deleting the package from a workbench copy, the application still boots and no leftover route, migration, middleware or required published file is referenced.

## Workflow follow-up

- Archive the change after review via the OpenSpec archive workflow.
