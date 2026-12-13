# laravel-ui-basic-components

Phase 2: the 16 core components (action, form, layout, display, feedback, icon) with a Flux-inspired API built on the Phase 1 Core

## Verification evidence

Recorded during the apply phase. `composer test` (Larastan level 7, Pint, 100% type coverage, Pest) exited 0 on Laravel 13 + Testbench 11 **and** on Laravel 12 + Testbench 10, with **207 tests / 2781 assertions** and no skipped tests.

| Component | Spec | Proving tests |
| --- | --- | --- |
| Button | `actions` (11 requirements) | `tests/Feature/ButtonTest.php` — variants, Flux default `outline`, aliases byte-identical to canonical, unknown variant/size, sizes, `square`, slot order, loading busy state, anchor mode, inert disabled anchor, passthrough, submit semantics, Livewire `wire:click` + `wire:loading.attr` |
| Icon | `icons` (8) | `tests/Feature/IconComponentTest.php`, `tests/Feature/IconSourceTest.php` — resolution, 16/20/24/28, `aria-hidden` vs `role="img"`, class merge, set selection, unknown name/set, `currentColor` |
| Input, Textarea, Label | `form-controls` | `tests/Feature/FormInputTest.php`, `tests/Feature/LabelTest.php` — native elements, `wire:model` on the control, sizes, derived vs explicit invalid, disabled vs readonly, shorthand vs bare, association, rows/resize, `aria-required`, Livewire round-trip |
| Select, Checkbox, Switch, Radio Group | `form-controls` | `tests/Feature/FormSelectionTest.php` — native `select`, listbox/combobox rejected, `multiple` array round-trip, placeholder, tri-state `aria-checked="mixed"`, `role="switch"`, single-choice group |
| Field, Field Error | `form-fields` (11) | `tests/Feature/FieldTest.php` — composition, block/inline, association, error by name, dotted `deep`, message override, invalid derivation, both-then-one `aria-describedby`, alternate bag, no empty nodes, real Livewire validation |
| Badge, Card, Separator | `display` (8), `layout` (10) | `tests/Feature/BadgeTest.php`, `CardTest.php`, `SeparatorTest.php` — emphasis variants, six semantic colors, unknown color, sizes, pill, anchor/button, card variants/sizes/parts/heading level, separator orientations and label |
| Alert, Skeleton, Spinner | `feedback` (12) | `tests/Feature/AlertTest.php`, `SkeletonTest.php`, `SpinnerTest.php` — variant tokens, status vs alert role, heading naming, caller-owned actions, inline, shimmer vs pulse, reduced motion, translated spinner label |
| Tokens | `design-tokens` (MODIFIED + 2) | `tests/Unit/StylesheetTest.php` — six semantic tokens in five themes and both appearances, pairwise distinct hues, WCAG contrast per pair |

Cross-cutting: `tests/Feature/DocumentationTest.php` compiles every documented usage snippet; `tests/ArchTest.php` asserts no component class per view, no hardcoded color literal, and variant data for every component that resolves classes.

### Scenarios that are not automated, and why

- **Keyboard timing** for `.blur`/`.change` and Space-to-toggle on the switch: asserted as attribute/native-element behavior; real timing needs a browser harness, deferred with the overlay phase.
- **Visual contrast of components** (not token pairs): tokens are contrast-tested; component composition is not measured.
- **`prefers-reduced-motion`**: asserted through the emitted `motion-reduce:animate-none` class plus the stylesheet rule, not through a rendering engine.

### Deviations from the plan, with reasons

- `livewire/livewire`-independent icon source was resolved through `blade-ui-kit/blade-icons` + `mallardduck/blade-lucide-icons` (D1), adding ≈1.5 MB of SVGs; `icons:cache` is recommended.
- Application overrides needed a separate implicit prefix (`{prefix}app`) because Blade's anonymous-path namespace is keyed by prefix and Laravel 12/13 disagree on precedence (design D9).
- Compiled views survive a prefix or override change, so the suite clears them once per process and the README documents `view:clear`.
- `ui:switch` carries `role="switch"` with the native checked state instead of a rendered `aria-checked`, which would go stale between renders; the spec wording was updated to match.
- `ui:alert` is named per the requested catalog and takes `callout`-style props; Flux has no alert, spinner or loading component.
