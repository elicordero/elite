# Design

## Context

See proposal.md — Why. Constraints carried in from Phase 1 and from verified Flux documentation:

- The Phase 1 pipeline is fixed: `<ui:x>` compiles to `<x-ui::x>`, components are anonymous Blade views resolved from `resources/views/components` (with the host path winning), variants come from `config/ui.php` and are resolved by `VariantManager`, and `ClassMerger` composes classes in the order base → variant → size → caller.
- Verified Flux API facts used below: `flux:select` is **native** by default (`variant="listbox"|"combobox"` are the custom ones); Flux has **no** alert, spinner or loading component (it has `callout`, `skeleton` and button `loading`); `flux:icon` renders 24/20/16px steps and marks custom icons `aria-hidden`; `flux:button` defaults to `variant="outline"`, `size="base"`, and auto-loads on `wire:click`/`submit`; `flux:label` has no `for` prop (association is automatic inside `flux:field`).
- Icon sets: `blade-ui-kit/blade-icons` registers sets through `Factory::add(prefix, ['path' => …])`; runtime name lookup is `svg('prefix-'.$name)` / `<x-dynamic-component>`; there is no dynamic Blade tag and no `@icon` directive. `mallardduck/blade-lucide-icons` is only a set registration on top of it.

## Goals / Non-Goals

**Goals:**
- A developer who knows Flux can guess our props correctly for 14 of the 16 components.
- Every control binds `wire:model` on the real element with no wrapper indirection.
- Every interactive state (invalid, disabled, required, checked) is expressed in both ARIA and tokens, not just color.

**Non-Goals:**
- Any client-side widget that would need custom ARIA (listbox, combobox, menu, dialog) — Phase 3/4.
- JS-driven conveniences from Flux: `clearable`, `copyable`, `viewable`, `mask`, `tooltip`, `kbd`.
- Flux Pro features (`variant="cards|pills|buttons"` on checkbox/radio groups).
- Visual parity with Flux. Structural composition only; the look is ours.

## Decisions

### D1 — Icons: depend on the Blade Icons factory plus the Lucide set

Add `blade-ui-kit/blade-icons` and `mallardduck/blade-lucide-icons` as hard requirements. `ui:icon` resolves `svg('lucide-'.$name)`, falling back to a host-registered set when `set` is passed.

- **Why:** runtime-variable icon names have no Dynamic Blade tag; the factory helper is the documented path. Maintaining a curated SVG subset by hand is not viable for an open catalog, and the 1.5 MB is the honest cost of "any Lucide name works".
- **Alternatives rejected:** vendoring SVGs (unmaintainable catalog, attribution burden); resolving `<x-dynamic-component :component="'lucide-'.$name">` (creates a component per icon and is slower than `svg()`); requiring the host to install an icon package (breaks `ui:icon` out of the box).
- **Consequence:** unknown icon names produce a factory error naming the icon and set; `ui:icon` documents `set="lucide|acme"`.
- Lucide is outline-only, so Flux's `variant="solid|mini|micro"` has no equivalent: our `size` steps (16/20/24/28 px) replace it and `icon:variant` is not implemented.

### D2 — Adopt Flux's vocabulary, keep Phase 1 names as aliases

Canonical Button: `variant="primary|filled|outline|ghost|subtle|danger"` (**default `outline`**, matching Flux), `size="xs|sm|base|lg"`, `square`, `loading`, `href`/`as`, `type`, `icon`/`icon:trailing` slots. Aliases map `default→primary`, `secondary→subtle`, `destructive→danger`; `link` stays as an extra variant with no Flux counterpart.

- **Why:** the request was Flux parity, and defaults matter most for transfer — a dev writing `<ui:button>` expects Flux's outline look.
- **Aliases, not duplicates:** they are config entries pointing at the same class strings, so there is one source of truth and no second code path.
- **Breaking-ish:** Phase 1 shipped `icon`/`icon-sm`/`icon-lg` sizes. They are replaced by `square` (Flux's mechanism). No component shipped used them, so only published config data could reference them; the alias keys remain valid.
- **Dropped for now:** `tooltip`/`tooltip:position`/`kbd` (need overlay components, Phase 3). They are documented as not implemented rather than silently accepted.

### D3 — `ui:select` ships native only

`ui:select` renders a real `<select>`: `wire:model`, keyboard navigation, screen-reader semantics and `multiple` come from the browser. `variant="listbox|combobox"` is **not** accepted; an unknown variant must fail loudly rather than degrade to something broken.

- **Why:** a custom listbox means re-implementing ARIA, focus management, type-ahead and Livewire hydration — the largest risk item in the whole phase, for a component almost always used natively.
- **Phase 4 path:** combobox/listbox arrive with `command` and share one keyboard layer there, not here.
- **Consequence:** search, multi-select chips and Clearable are absent in Phase 2 and are listed as such in the README.

### D4 — Semantic color tokens instead of component-local colors

Add `--ui-success`, `--ui-warning`, `--ui-info` (plus `-foreground` variants) to the token contract, in all five themes and both appearances. Alert and Badge consume them; no component hardcodes a hue.

- **Why:** an alert that is "kind of green" while the badge uses a different green is the exact failure the token layer exists to prevent.
- **Modified capability:** `design-tokens` gets a delta restating the expanded contract.
- **Alternative rejected:** Tailwind's palette names (`green-600`) — they ignore dark mode and the theme system.

### D5 — One shared form-control contract, expressed in views

Each control view does the same four things in the same order: resolve classes through `Ui::classes()`, forward `$attributes` to the real element, derive `invalid` from `$errors` when not explicitly passed, and emit `aria-invalid` + `aria-describedby` pointing at the id owned by `field.error`.

- **Why:** four independent implementations drift. The order and the id convention (`{name}-error`) are the contract `field.error` already established in Phase 1.
- **No PHP component class per control:** props are Blade `@props`, defaults live in the view, variants live in config. Escalate to a class only if a control needs server state — none do.
- **`@aware` is used for `name`/`invalid`** so a control nested in `ui:field` inherits them without the caller repeating them.

### D6 — Prop validation is centralized, not per component

`VariantManager` already rejects undeclared variants and sizes with a message naming the component and allowed values. Components must not add their own validation for those two dimensions; anything else (e.g. `as`) is validated in the view with `@props` defaults.

- **Why:** one error format, one place to test. Phase 1 tests already pin the message shape.

### D7 — Skeleton and Spinner are ours, not Flux clones

Flux has no spinner and its "alert" is `callout`. We ship `ui:alert` (the user's requested name) with `callout`'s props (`variant=secondary|success|warning|danger`, `icon`, `heading`, `inline`) and **no** built-in dismiss state; `ui:skeleton` (`animate=shimmer|pulse`, plus a `line` sub-component) follows the same idea.

- **Why:** renaming our component to `callout` to match Flux would contradict the requested catalog; copying Flux's naming where the concept differs buys nothing.
- **Dismissal** is a composition: a `controls`/`actions` slot with the host's own button, exactly like `callout`. No hidden Alpine state, no `wire:` assumptions.

### D8 — Accessibility is specified per component, not globally

Every component carries: a native element wherever one exists, a visible focus ring from `--ui-ring`, a label association (`for`/`id`), `aria-invalid` + `aria-describedby` for errors, `aria-hidden` on decorative icons, and `role="status"`/`aria-live` only where a state changes (Spinner's label). Switch uses `role="switch"` on a checkbox input.

- **Why:** "we pass an a11y audit" is not testable; these lines are, and each has a scenario in its spec.

### D9 — Application overrides use a distinct implicit prefix

The package registers `resources/views/components` under the configured prefix and, when `resources/views/ui` exists, registers that directory under `{prefix}app`. The tag preprocessor checks whether the application ships a view for the component name and emits `x-uiapp::name` or `x-ui::name` accordingly.

- **Why:** `Blade::anonymousComponentPath()` derives its view namespace from a hash of the prefix, so two directories registered under one prefix do not resolve deterministically — Laravel 12 replaces the hint, Laravel 13 merges it, and the winner flips. A distinct prefix makes precedence explicit and version-independent.
- **Alternative rejected:** registering the application path first and relying on hint order — behaviour differs across the two supported Laravel majors, which is exactly the class of bug this package exists to avoid.
- **Consequence:** compiled views are keyed by the component name, not the resolved path, so adding an override (or changing `prefix`) after views were compiled needs `php artisan view:clear`. Documented in the README and cleared once per test process.

## Risks / Trade-offs

- **Icon dependency weight (≈1.5 MB SVGs)** → documented; `icons:cache` recommended in the README for production. Mitigation if it becomes a complaint: expose an opt-out config that registers only a curated subset.
- **Flux vocabulary drift** (our `Alert` vs their `Callout`, no `icon:variant`) → README states the mapping table explicitly; design records why.
- **Button default `outline` breaks Phase 1 expectations** → Phase 1 shipped no components, and `default` remains an alias, so nothing silently restyles.
- **Native select cannot match listbox UX** → stated as a Phase 2 limitation; tests assert that `variant="listbox"` throws instead of degrading.
- **`@aware` inheritance is implicit** → a control used outside `ui:field` must pass `name` explicitly; tested both ways.
- **Prop explosion on Button** (`as`, `href`, `type`, `square`, `loading`) → each is a documented Flux prop; no local inventions beyond `link`.
- **Stale compiled views after an override or prefix change** → `view:clear` documented in troubleshooting and cleared once per test process; the failure mode is stale markup, never wrong content.

## Migration Plan

1. Add the icon dependencies and bump `composer.json`.
2. Add the three token triples to `tokens.css` and all five theme files.
3. Extend `config/ui.php` variant data, then add component views.
4. Update README with the component reference and the Flux mapping table.
5. Rollback: pre-1.0, no published release — revert the commit.

## Open Questions

- Whether `ui:avatar` (needed by `select.option` in Flux, but not in our list) belongs to the next phase — deferred, does not affect these specs.
