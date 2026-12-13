# Design

## Context

See proposal.md — Why. Constraints that shape every decision:

- The repo is a provisioned Laravel package skeleton (`configure.php` placeholders, Testbench workbench, Pest, Pint, Larastan already wired). Identity, provider class names, and namespaces are still placeholders.
- Verified against current releases: Laravel 13.x stable (PHP floor 8.3), Livewire 4.x stable (bundles Alpine, requires Laravel 10–13), Tailwind CSS 4.3.x, `orchestra/testbench ^11` for Laravel 13 (`^10` for 12), Pest 4.7 (PHP 8.3) vs Pest 5 (PHP 8.4), `larastan/larastan ^3.16`.
- Blade's core component-tag regex is `x[-\:]([\w\-\:\.]*)`. `<ui:button>` is **not** compilable by core Blade under any registration API. `componentNamespace`/`anonymousComponentPath`/`anonymousComponentNamespace` all yield `<x-ui::button>`.
- Two public extension points exist: `Blade::prepareStringsForCompilationUsing()` (runs *before* core component-tag compilation) and `Blade::precompiler()` (runs *after* it, so it must emit PHP/directives itself). Livewire uses the second one for `<livewire:...>`.
- Livewire owns Alpine. A package that ships Alpine breaks the host's Livewire instance.
- No maintained PHP port of `tailwind-merge` targets Tailwind 4 with a healthy bus factor.

## Goals / Non-Goals

**Goals:**
- `<ui:...>` works identically to `<x-ui::...>` in attributes, named slots, self-closing tags, and dot-notation sub-components.
- Prefix, theme, enabled components, and merge strategy are data (config), not code edits.
- Package CSS is one import; package components never depend on Tailwind utilities being generated for them to render correctly.
- Zero shipped catalog components in this phase; the pipeline is proven with fixtures.

**Non-Goals:**
- Any `src/Components/**` class or view, icon catalog, chart, or browser-test harness.
- Runtime theme switching (a `.dark` toggler widget) — later phase.
- Publishing component views into the host app as the primary mechanism.
- Providing a Tailwind build for hosts; hosts own their pipeline.

## Decisions

### D1 — Tag syntax: rewrite to native syntax before compilation

Register `Blade::anonymousComponentPath(resources/views/components, config('ui.prefix'))` and additionally register a `prepareStringsForCompilationUsing` callback that rewrites `<ui:` → `<x-ui::` and `</ui:` → `</x-ui::` (prefix interpolated, regex escaped).

- **Why:** after the rewrite, Laravel's own `ComponentTagCompiler` does the whole job — attribute parsing, `:`-prefixed props, `::` namespace resolution, slots, self-closing tags, `x-ui::card.header` paths. We keep ~30 lines instead of a compiler subclass and never track Laravel internals.
- **Alternatives rejected:** (a) Flux-style `precompiler` + `ComponentTagCompiler` subclass — duplicates compilation logic and couples us to internal method signatures across majors; (b) `Blade::componentNamespace('...\Components', 'ui')` alone — produces `<x-ui::button>`, does not satisfy the API; (c) changing the public API to `<x-ui::button>` — contradicts the stated contract.
- **Consequence accepted:** the callback runs before `@verbatim`/token parsing, so `<ui:` inside a `@verbatim` block is rewritten. Documented limitation; `<x-ui::` remains available as the escape hatch. Also, the "component not found" error message names the rewritten tag.

### D2 — Anonymous components only

Every component is a plain Blade file under `resources/views/components/`. No PHP class per component; no Livewire component class. Logic-bearing components (Phase 3+) will get a `src/Components/**` class only when they need server state — decided per component then, not now.

- **Why:** matches the repo convention already in `AGENTS.md` (smallest package-specific change) and avoids a registry of empty classes.
- `ComponentRegistry` therefore resolves *names and metadata* (existence, category, variants allowed, enabled state), not class names.

### D3 — Variants are config data, validated at render time

`config/ui.php` holds `variants.<component>.{base,variants,sizes,defaults}`. `VariantManager::classes($component, $variant, $size, $extra)` resolves and validates.

- Unknown variant or size throws `InvalidArgumentException` naming the component and allowed values — a loud dev-time failure instead of a silently unstyled button.
- **Why config over per-component PHP constants:** a host can add a variant without editing `vendor`, and `ui:publish` gives them a starting point. **Why config over a Blade `@php` block:** keeps logic out of views.
- Disabled components (`components.only` / `components.except`) are removed at registration time so their tags fail fast as unknown components.

### D4 — Class merging: concatenation by default, driver-swappable

Default `ConcatenationMerger` uses `Arr::toCssClasses` with fixed precedence: base → variant → size → caller `class`. A `ui.merge.driver` config key binds an alternative implementation of the `ClassMerger` contract.

- **Why:** no maintained Tailwind-4-capable PHP `tailwind-merge` exists (`gehrisandro` stops at TW3.4; the TW4 forks have weak bus factor). Flux itself only uses `Arr::toCssClasses`.
- **Honest limitation:** conflicting utilities are **not** deduplicated; later classes win only where CSS specificity allows. Components are authored so base/variant classes never conflict with each other, so the only realistic conflict is a caller overriding intent — which the driver hook exists for.
- Documented upgrade path: install `tales-from-a-dev/tailwind-merge-php` and set `ui.merge.driver`, pinned by a conflict-resolution test.

### D5 — Tokens are namespaced `--ui-*`, mapped to utilities via `@theme inline`

`:root` and `.dark` define `--ui-background`, `--ui-primary`, … ; package CSS consumes `var(--ui-*)` directly; `@theme inline` maps `--color-ui-<token>: var(--ui-<token>)` so hosts who want utilities get `bg-ui-primary`, `text-ui-foreground`.

- **Why the `ui-` prefix:** shadcn/ui and many host apps already define `--background`, `--primary`, `--ring`. Emitting those names would silently retheme the host — a direct violation of "no imposing global styles". Tailwind default color names are likewise untouched.
- **Why direct `var()` in component rules:** component appearance then works even when the host's Tailwind build does not generate our utilities (wrong `@source`, partial import), and there is no `@apply`-ordering dependency.
- **Alternative rejected:** unprefixed shadcn-compatible names for drop-in familiarity — collision risk outweighs the copy-paste benefit; a compat mapping can be added later as opt-in CSS.
- Dark mode flips token values under `.dark`; no `dark:` utilities are used internally, so the host's dark strategy (class vs media) does not affect us. `ui.dark_mode` only documents/selects the snippet `ui:install` prints.

### D6 — CSS entrypoint is imported from `vendor`, never published, never re-imports Tailwind

`resources/css/ui.css` = `@layer`-scoped imports of `tokens.css`, `components.css`, `animations.css`, plus the `@theme inline` block. It contains **no** `@import "tailwindcss"` and no Preflight.

Host contract (documented, printed by `ui:install`):
```css
@import "tailwindcss";
@import "../../vendor/eli-cordero/laravel-ui/resources/css/ui.css";
@source "../../vendor/eli-cordero/laravel-ui/resources/views";
@source "../../vendor/eli-cordero/laravel-ui/config/ui.php";
```

- **Why `@source`:** Tailwind 4 does not scan `vendor` (normally gitignored), and utilities are generated only from scanned sources. Package views contribute component markup; `config/ui.php` contributes the variant class strings — both must be scanned or those utilities never exist. The base stylesheet alone emits tokens and primitives, not utilities.
- `ui:install` cannot verify the host stylesheet, so it prints the snippet and warns; it never edits host files without consent.

### D7 — JavaScript is additive and Alpine-safe

`resources/js/ui.js` is loaded by the host (or via the package's `@assets` usage) and only runs `document.addEventListener('livewire:init', …)`, registering `Alpine.data`/`Alpine.directive` names under a `ui` prefix. It imports nothing from Alpine or Livewire and asserts nothing about `window.Alpine` beyond the `__fromLivewire` guard.

- **Why `@assets` and not `@script`:** `@script` requires a Livewire component instance; Blade-only components must work too. `@script` stays available inside Livewire hosts.
- Phase 1 ships the entrypoint with the guard and no behavior; a test asserts the file contains no Alpine import, so the rule is enforced, not just documented.

### D8 — Config surface is closed and small

`prefix`, `theme`, `dark_mode`, `merge.driver`, `variants` (per component), `components.{only,except}`. No icon, animation-toggle, or CDN keys until a capability consumes them.

### D9 — Commands stay thin

`ui:install` (diagnostics: Laravel/PHP/Livewire/Tailwind presence, prints CSS snippet, publishes config only on flag), `ui:publish --tag=…`, `ui:components` (table from `ComponentRegistry`), `ui:about` (versions + resolved config). None of them edit host files; publishing goes through Laravel's `vendor:publish` tags.

### D10 — Icons deferred, license recorded

Lucide is ISC and ships no official PHP distribution; bundling SVGs obliges shipping the ISC notice, and `blade-lucide-icons` drags ~1.5 MB of SVGs into `vendor`. The `ui:icon` component, `IconManager`, and icon config keys move to Phase 2 with that constraint already decided.

### D11 — Identity bootstrap is one-way

Implementation runs the skeleton's own `configure.php` with the real values (`eli-cordero/laravel-ui`, namespace `EliCordero\Ui`, class `Ui`), which rewrites placeholders and removes itself. The provisional Composer name stays configurable only through this one-time bootstrap; after it, the name is data in `composer.json`.

## Risks / Trade-offs

- **Tag rewrite leaks into `@verbatim`** → documented limitation, `<x-ui::` documented as the escape hatch, single test pinning the behavior so a future compiler change surfaces loudly.
- **Prefix is configurable but the rewrite and the component path must agree** → both derive from one `ComponentRegistry::prefix()` read; a Feature test boots with a non-default prefix and asserts both `<foo:…>` and `<x-foo::…>` resolve.
- **Provider boots twice in Testbench / Octane** → registration is idempotent (path registered by name, callbacks keyed by a static flag); tested.
- **Class conflicts are not merged** → merge contract + driver key + documented `tailwind-merge` upgrade; components authored to avoid internal conflicts.
- **Tailwind `@source` missing in host** → utilities used *by the host* on our components disappear while component styling still works (direct `var()`), so the failure is cosmetic and diagnosable; `ui:install` warns.
- **Livewire as hard requirement** → excludes Blade-only hosts. Accepted for parity with the product scope; the specs are written as "when Livewire is present" so relaxing to `suggest` later does not change behavior contracts.
- **Dual Laravel 12/13 support doubles the matrix** → Testbench `^10` and `^11` run as separate CI jobs; specs assert version-agnostic behavior only.
- **PHP 8.3 floor** → `illuminate/support ^12.0 || ^13.0` with `php ^8.3` (Laravel 12 also allows 8.2, deliberately not supported to keep one floor).
- **`@theme inline` emits `--color-ui-*` into the host's theme** → namespaced, so it cannot collide; documented.

## Migration Plan

1. Run `php configure.php` with the real package metadata (removes skeleton identity, generating `README.md`, `AGENTS.md`, and the `.claude` link).
2. Delete skeleton artifacts that the new package does not need (routes, migration, facade, placeholder command/view, boost skill) and add the Core files.
3. Update CI to the Testbench 10/11 matrix.
4. Rollback: pre-release repository, no published artifact and no host data — revert the commit; publishing a broken tag is the only irreversible step, so no tag is created in this change.

## Open Questions

- Whether `eli-cordero/laravel-ui` is available on Packagist — checked at publication time; does not affect code, specs, or tasks.
