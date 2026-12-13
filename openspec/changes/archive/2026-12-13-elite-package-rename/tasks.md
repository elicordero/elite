# Tasks

## 1. Identifier

- [x] 1.1 Rename the Composer package to `elicordero/elite` and update `homepage`/`support`; verify `composer validate --strict` passes.
- [x] 1.2 Update every install command, badge, changelog link, doc page and agent-skill reference; verify a scoped grep finds no stale `laravel-ui`.
- [x] 1.3 Move the published asset path to `vendor/elite` in `Ui`, the provider's `ui-assets` publish target and the tests; verify `@uiScripts` emits the new URL.

## 2. Consistency

- [x] 2.1 Add an `Unreleased` CHANGELOG entry stating the identifier change and the asset-path move.
- [x] 2.2 Verify the internal namespace is untouched (`config/ui.php`, `ui:*` commands, `ui::messages`, `@uiScripts`, `eli:` tags) and that `AboutCommand`/`InstallCommand` print the new package name.
- [x] 2.3 Run the affected feature tests and confirm they assert the new paths rather than the old ones.

## 3. Verification

- [x] 3.1 Run the full gate on Laravel 13 + Testbench 11 and Laravel 12 + Testbench 10; verify exit 0 and no skipped tests.
- [x] 3.2 Confirm no `laravel-ui` reference remains outside `vendor/`, `node_modules/`, `build/` and archived changes, and report any intentional leftover with its reason.
