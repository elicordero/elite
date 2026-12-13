# Proposal

## Why

The package identifies itself as `eli-cordero/laravel-ui`, but its public tags are `<ui:button>` — a prefix that reads as a generic namespace and collides conceptually with every other library using `ui`. The owner asked for `<eli:button>`.

The prefix is already configurable, but two things blocked a simple default change: packaged components reference each other (`<ui:icon>` inside alert, dialog close, dropdown trigger…), and the application override directory was hardcoded to `resources/views/ui`.

## What Changes

- The default `prefix` becomes `eli`, so the public syntax is `<eli:button>` and `<x-eli::button>`.
- `ui` stays a **resolving alias** for both tag forms, so packaged components keep referencing each other and existing templates keep compiling.
- The application override directory follows the prefix: `resources/views/eli/{name}.blade.php`.
- Documentation uses `eli:` everywhere; `ui:` is documented once as the historical alias.
- **Not included:** renaming `@uiScripts`, the `ui` config file, publish tags, translation namespace, class names or the Composer package. Those are internal identifiers; changing them would be churn without user benefit.

## Capabilities

### New Capabilities

None.

### Modified Capabilities

- `component-syntax`: the configurable-prefix requirement gains the alias rule and the prefix-following override directory; the "previous prefix no longer resolves" scenario is replaced because `ui` is now reserved as an alias.

## Impact

- `config/ui.php` default, `ComponentRegistry::aliases()`, `TagPreprocessor` (multi-prefix rewrite), provider registration (both prefixes) and the override path.
- Every documented snippet moves to `eli:`; the doc-compile test keeps them honest.
- Existing tests keep passing through the alias, except the ones asserting the old default and the "old prefix stops working" rule.
