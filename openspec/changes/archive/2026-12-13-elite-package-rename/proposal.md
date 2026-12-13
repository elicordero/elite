# Proposal

## Why

The repository, the working directory and the GitHub account all say `elite`, but the Composer package says `laravel-ui`. One name is the product, the other is a description of it — and the mismatch shows up in every install command, every badge and every vendor path. Nothing has been installed anywhere yet (the only tag predates the package being usable), so this is the last cheap moment to make the identifier match the project.

## What Changes

- Composer name becomes **`elicordero/elite`**; `homepage`, `support`, badges, install commands, docs, changelog links, agent skill and tests follow.
- The **published client-asset path** moves from `public/vendor/laravel-ui` to `public/vendor/elite`, and `@uiScripts` emits the new URL. A host that already published the old path must re-publish.
- Unchanged on purpose: the PHP namespace `EliCordero\Ui`, the `eli:` tag prefix, `config/ui.php`, the `ui:*` Artisan commands, the `ui::messages` translations and `@uiScripts`. Those name the library's internals, not the Composer package, and renaming them would break every documented snippet for cosmetic gain.

## Capabilities

### New Capabilities

None — identity and packaging only.

### Modified Capabilities

None.

## Impact

- 24 files carrying the old identifier: `composer.json`, `package.json`, README, AGENTS/CLAUDE, CHANGELOG, `docs/`, boost guideline and skill, two Artisan commands, `Ui`, the provider, five tests and the workbench showcase.
- **Risk:** a rename is a broad, shallow change where one missed string is a broken install command. Verified by grep over the scoped files plus the full test suite, not by review.
- **Migration:** pre-1.0 identifier change; a host that installed the previous name must `composer remove` and require the new one, and re-publish assets.
