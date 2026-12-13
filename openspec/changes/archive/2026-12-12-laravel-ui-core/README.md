# laravel-ui-core

Phase 1 Core of a Composer-distributed Laravel + Livewire Blade UI component package with ui: tag syntax, variants, tokens, and Tailwind 4 integration

## Verification evidence

Written during the apply phase. Each row cites the artifact that demonstrates it; all commands below were run locally and exited 0 unless stated.

| Acceptance criterion | Evidence |
| --- | --- |
| 1. Installable via Composer | `composer validate --strict` passes; `require` declares `php ^8.3`, `illuminate/support ^12.0||^13.0`, `livewire/livewire ^4.0`; a Testbench host boots the provider with no manual registration |
| 2. Laravel detects the provider | `vendor/bin/testbench package:discover` reports `eli-cordero/laravel-ui ... DONE`; `bootstrap/cache/packages.php` contains `EliCordero\Ui\UiServiceProvider` |
| 3. Configuration is publishable | `tests/Feature/PublishingTest.php` (single tag, all groups, no silent overwrite) and `tests/Feature/ConfigurationTest.php` (published value takes effect) |
| 4. Components register and render | `tests/Feature/ComponentSyntaxTest.php`; `tests/Feature/ConfigurationTest.php` proves an application view at `resources/views/ui` overrides the packaged component |
| 5. `ui:component` syntax validated | Same suite: `<ui:card>` output is identical to `<x-ui::card>`; custom prefix case in `tests/Feature/Prefixed/PrefixedSyntaxTest.php` |
| 6. Variant system works | `tests/Feature/VariantSystemTest.php`, `tests/Unit/VariantManagerTest.php`, `tests/Unit/ClassMergerTest.php` |
| 7. CSS tokens work | `tests/Unit/StylesheetTest.php`: every contract token defined in `:root` and `.dark` across five themes, all OKLCH |
| 8. Light and dark work | Same test asserts dark redefines every token; `resources/css/components.css` contains no dark-specific override |
| 9. Tailwind 4 detects package styles | `npm run css:check` (Tailwind 4.3.5 CLI): `bg-ui-primary` emitted with `@source` = true, without it = false, while `ui-focus-ring` is emitted either way |
| 10. Livewire 4 works without conflicts | `tests/Feature/LivewireIntegrationTest.php` (binding round-trip, validation state, single control across re-renders) |
| 11. `wire:*` preserved | Same suite asserts `wire:model.live.blur`, `wire:key`, `wire:ignore`, `wire:transition` verbatim on the control, never the wrapper |
| 12. Automated tests exist | `composer test` = Larastan, Pint, 100% type coverage, 82 tests / 1417 assertions — green on Laravel 13 + Testbench 11 and on Laravel 12 + Testbench 10 |
| 13. Install modifies nothing without consent | `tests/Feature/CommandsTest.php`: `ui:install` writes no application file; `--publish` publishes config only; `PublishingTest` never overwrites |
| 14. Docs allow installing and using the Core | `README.md`; `tests/Feature/DocumentationTest.php` compiles every documented usage snippet and asserts stale tags are absent |

Removal cleanliness (task 7.4): the provider registers no routes, middleware or migrations (`tests/ArchTest.php`), and the package renders with nothing published — every suite runs after deleting `config/ui.php`, `lang/vendor/ui` and `public/vendor/laravel-ui`.

Known limitations recorded in `design.md`: `@verbatim` content is not rewritten; class merging does not resolve conflicting utilities; `livewire/livewire` is a hard requirement; changing the prefix leaves old-prefix tags as literal markup rather than throwing (asserted in `PrefixedSyntaxTest`).
