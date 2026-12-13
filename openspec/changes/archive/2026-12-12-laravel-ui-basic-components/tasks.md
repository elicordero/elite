# Tasks

## 1. Foundations: dependencies, tokens, variant data

- [x] 1.1 Add `blade-ui-kit/blade-icons` and `mallardduck/blade-lucide-icons` to `require`, run `composer update`, and verify `<x-dynamic-component :component="'lucide-settings'" />` and `svg('lucide-settings')` both produce inline SVG on Laravel 13 and Laravel 12; record the installed versions.
- [x] 1.2 Add `--ui-success`, `--ui-success-foreground`, `--ui-warning`, `--ui-warning-foreground`, `--ui-info`, `--ui-info-foreground` to `resources/css/tokens.css` (light and dark) and to all five files in `resources/css/themes/`, in OKLCH; verify the extended `tests/Unit/StylesheetTest.php` asserts the six new tokens exist in every theme and appearance, and that each semantic pair is attributable to a distinct hue.
- [x] 1.3 Extend `resources/css/components.css` with the primitives the new components share (field/control focus ring reuse, invalid ring using the destructive token, surface elevation for cards); verify `tests/Unit/StylesheetTest.php` still proves no unprefixed custom property and no element-level reset was introduced.
- [x] 1.4 Rewrite the `variants` block in `config/ui.php` for `button` (Flux vocabulary `primary|filled|outline|ghost|subtle|danger|link`, default `outline`, sizes `xs|sm|base|lg`, `square`, plus the `default|secondary|destructive` aliases as identical class strings) and add entries for `input`, `textarea`, `select`, `badge`, `alert`, `card`, `checkbox`, `switch`, `radio`, `separator`, `skeleton`, `spinner`; verify a test asserts every shipped component has a definition and that each alias resolves to exactly the same class string as its canonical variant.
- [x] 1.5 Document the new tokens and the icon dependency in `README.md` (tokens table, palette note, `icons:cache` recommendation) and verify `tests/Feature/DocumentationTest.php` still passes with the added snippets.

## 2. Icon and Button

- [x] 2.1 Implement `resources/views/components/icon.blade.php` (`name`, `set`, `size` 16/20/24/28, `label`, class merge) resolving through the Blade Icons factory; verify tests cover every size step, decorative `aria-hidden`, labelled `role="img"`, set selection, class merge, and an unknown name raising an error that names the icon and set.
- [x] 2.2 Implement `resources/views/components/button.blade.php` (`as`, `href`, `type`, `variant`, `size`, `square`, `loading`, `disabled`, `align`, `icon`, `icon:trailing`, default slot) delegating classes to the variant system; verify the `actions` spec scenarios: variants, aliases, sizes, `square`, slot order, busy state while loading, anchor mode, inert disabled anchor, attribute/directive passthrough, and submit behavior inside a form.
- [x] 2.3 Verify Livewire interaction on the real button: `wire:click` fires, `wire:loading.attr="disabled"` toggles the attribute, and `wire:target` scoping works; assert in a Livewire test, not by inspection.
- [x] 2.4 Document Button and Icon in `README.md` (props, variants, sizes, slots, loading, link mode, accessibility) and verify `tests/Feature/DocumentationTest.php` compiles every new snippet.

## 3. Field composition and validation binding

- [x] 3.1 Implement `resources/views/components/field.blade.php` (`variant`, `label`, `description`, `badge`, `required`, `name`, default slot) and `field/error.blade.php` (`name`, `message`, `bag`, `deep`, `icon`), sharing one id convention so a control can reference the message; verify the `form-fields` spec scenarios: composition, block vs inline, label association, error by name, dotted paths with and without `deep`, message override, invalid derivation, both-describedby then description-only, required announcement, alternate bag, and no empty nodes when there is no error.
- [x] 3.2 Verify the control-to-field inheritance contract (`name` and `invalid` flowing from field to control without repetition) with tests covering both the composed and the standalone control usage.
- [x] 3.3 Document Field and Field Error in `README.md` (props, error binding, dotted paths, bags, required) and verify the documented snippets compile.

## 4. Form controls

- [x] 4.1 Implement `label.blade.php` (`for`, `badge`, `required`, `trailing` slot) and verify label-to-control association and the required indicator.
- [x] 4.2 Implement `input.blade.php` (`type`, `size`, `placeholder`, `label`, `description`, `badge`, `invalid`, `disabled`, `readonly`, `name`, icon slots) with shorthand field composition; verify size steps, derived vs explicit invalid, disabled vs readonly, shorthand versus bare rendering, and `wire:model` landing on the input.
- [x] 4.3 Implement `textarea.blade.php` (`rows`, `resize`, plus the input contract minus icons) and verify default rows, each resize value, and validation state.
- [x] 4.4 Implement `select.blade.php` as a native `<select>` (`multiple`, `placeholder`, `size`, label/description/badge, `invalid`, `disabled`) and verify: native element, placeholder is a disabled non-selectable option, `multiple` yields an array, and `variant="listbox"`/`variant="combobox"` raise an error naming the allowed values.
- [x] 4.5 Implement `checkbox.blade.php` (`label`, `description`, `value`, `checked`, `indeterminate`, `disabled`, `invalid`) and verify the tri-state including `aria-checked="mixed"` and label association.
- [x] 4.6 Implement `switch.blade.php` (checkbox input with `role="switch"`, `align`, `label`, `description`, `disabled`, `invalid`) and verify switch semantics, keyboard toggle and the checked state exposed to assistive tech.
- [x] 4.7 Implement `radio/group.blade.php` and `radio/item.blade.php` (`value`, `label`, `description`, `disabled`, `icon`) and verify single-choice behavior, shared name, and `wire:model` reading the selected value.
- [x] 4.8 Verify every control binds through Livewire in a real component test: `wire:model`, `.live`, `.blur`, and a server-side update reflected in the rendered control, with no wrapper carrying the directive.
- [x] 4.9 Document the seven controls in `README.md` (props table, states, Livewire usage, the missing-from-phase-2 list: searchable/multi-select chips/clearable/copyable/viewable/mask) and verify the documented snippets compile.

## 5. Display and layout

- [x] 5.1 Implement `badge.blade.php` (`variant`, `color`, `size`, `rounded`, `as`, `icon` slot) and verify emphasis variants, the six semantic colors, size steps, pill toggle, anchor/button modes, and an unknown color error naming the allowed values.
- [x] 5.2 Implement `card.blade.php` and its parts (`card/header`, `card/heading`, `card/description`, `card/footer`) with `variant` and `size`, and verify part ordering, conditional rendering, heading level, and that surfaces follow the active tokens.
- [x] 5.3 Implement `separator.blade.php` (`orientation`, `variant`, label slot) and verify horizontal default, vertical in a sized parent, labelled versus continuous line, and a single consistent role across both orientations.
- [x] 5.4 Document Badge, Card and Separator in `README.md` with composition examples and verify the documented snippets compile.

## 6. Feedback

- [x] 6.1 Implement `alert.blade.php` (`variant`, `icon`, `heading`, `inline`, `actions` slot) and verify variant tokens, status versus alert role, heading composition, caller-owned actions, inline mode, and decorative icon handling.
- [x] 6.2 Implement `skeleton.blade.php` and `skeleton/line.blade.php` (`animate`, `size`) and verify shimmer versus pulse, reduced-motion neutralization, fixed line heights, and that placeholders are hidden from assistive tech.
- [x] 6.3 Implement `spinner.blade.php` (`size`, `label` defaulting to the translated loading string) and verify the status role with a polite live region, the translated default label, size steps, and reduced-motion neutralization.
- [x] 6.4 Document Alert, Skeleton and Spinner in `README.md` and verify the documented snippets compile.

## 7. Integration verification

- [x] 7.1 Add an architecture test asserting every view in the package component directory has a variant definition when it accepts variants, and that no component view hardcodes a color literal instead of a `--ui-*` token.
- [x] 7.2 Run the full gate (`composer test`) on Laravel 13 + Testbench 11 and on Laravel 12 + Testbench 10 via temporary composer constraints; verify both exit 0 with no skipped tests and with Pint, Larastan and 100% type coverage green.
- [x] 7.3 Walk the 16 components against their spec scenarios and record, in the change README, the test that proves each one, plus any scenario that could not be automated and why.
- [x] 7.4 Confirm nothing regressed in Phase 1 behavior: the full Phase 1 suite still passes unchanged, and `<ui:card>`-style host overrides still win over a packaged component of the same name.

## Workflow follow-up

- Archive `laravel-ui-core` **before** archiving this change: the `design-tokens` delta is MODIFIED and `openspec archive` refuses it while the main spec does not exist (`openspec validate` already reports this at info level).
- After this change is archived, re-run `openspec validate --specs` to confirm the merged `design-tokens` spec carries the expanded token contract.
