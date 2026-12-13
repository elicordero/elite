# Design

## Context

See proposal.md. The constraint that decides the shape: packaged components reference each other by tag (`<ui:icon>`, `<ui:dialog.close>`, `<ui:field.error>`), and Blade cannot interpolate a prefix into a tag at compile time.

## Goals / Non-Goals

**Goals:** `<eli:…>` as the public syntax with zero behavioural change elsewhere; one place that knows which prefixes resolve.

**Non-Goals:** renaming internal identifiers (`@uiScripts`, `ui.php`, `ui-config`, `ui::messages`, `EliCordero\Ui`), which are not user-facing tags.

## Decisions

### D1 — `ui` is a reserved alias, not a removed prefix

`ComponentRegistry::aliases()` returns `['ui']` when the configured prefix is not `ui`; the provider registers the component path for the prefix and every alias, and `TagPreprocessor` rewrites any of them.

- **Why:** packaged views keep using `<ui:…>` internally, so a custom prefix cannot break the library's own composition. It also means existing templates survive the default change.
- **Alternative rejected:** rewriting every packaged view to `<eli:…>` — it would hardcode one prefix into the vendor files and break the moment a host picks another.
- **Consequence:** a host can no longer make `ui:` stop resolving; that is now a documented alias rather than a bug.

### D2 — The override directory follows the prefix

`resource_path('views/'.$prefix)` replaces the hardcoded `views/ui`.

- **Why:** a host writing `<eli:card>` should override it in `resources/views/eli/card.blade.php`, not in a directory named after an alias.
- **Consequence:** an existing `resources/views/ui` override stops being read; the README states the path.

## Risks / Trade-offs

- **Alias surface**: two prefixes resolve, so a component could be written two ways → documented; the default is `eli`, and the alias exists for compatibility and internal composition.
- **Override path moved** → a host that already used `views/ui` must move the directory; pre-1.0 and documented.
- **Tests pinned to the old default** → updated to `eli`, with a new test asserting the alias still resolves.
