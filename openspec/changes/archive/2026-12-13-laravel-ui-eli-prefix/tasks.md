# Tasks

## 1. Prefix change

- [x] 1.1 Default `prefix` to `eli` in `config/ui.php` and document the alias in the same block; verify a test asserts the default value.
- [x] 1.2 Add `ComponentRegistry::aliases()` returning `ui` when the configured prefix differs, and register every prefix in the provider; verify `<eli:…>` and `<x-eli::…>` resolve.
- [x] 1.3 Make `TagPreprocessor` rewrite the configured prefix and every alias in one pass; verify a foreign prefix is left as literal markup.
- [x] 1.4 Point the override directory at `resources/views/{prefix}`; verify the override test uses `views/eli` and still wins over the packaged component.
- [x] 1.5 Keep internal `<ui:…>` references in packaged views unchanged and prove they still resolve through the alias.

## 2. Documentation and regression

- [x] 2.1 Move every documented snippet to `eli:` and document `ui:` once as the historical alias; verify `tests/Feature/DocumentationTest.php` compiles them all.
- [x] 2.2 Update the tests pinned to the old default (`ConfigurationTest`, `CommandsTest`) and replace the "old prefix stops working" case with alias and foreign-prefix cases; verify the prefixed suite passes.
- [x] 2.3 Run the full gate (`composer test`); verify exit 0 with no skipped tests.
