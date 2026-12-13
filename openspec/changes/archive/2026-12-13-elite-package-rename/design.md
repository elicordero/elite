# Design

## Context

See proposal.md. The old identifier appears in three distinct roles that must not be conflated: the Composer package name, the Tailwind vendor path (derived from the package name), and the library's internal namespace (`ui` config, commands, translations, `eli:` tags).

## Goals / Non-Goals

**Goals:** one identifier for the product; every install command, badge and vendor path consistent; no behaviour change.

**Non-Goals:** renaming `EliCordero\Ui`, the `eli:` prefix, `config/ui.php`, `ui:*` commands, `ui::messages`, `@uiScripts`, or the boost skill slug.

## Decisions

### D1 — Rename the Composer identifier and the vendor path, keep the internal namespace

- **Why:** `elicordero/elite` is the product and matches the repository; `ui` is the component namespace and is load-bearing in every documented snippet, config key and command. Renaming it would break hosts for zero functional gain.
- **Consequence:** `composer require elicordero/elite` + `config/ui.php` + `php artisan ui:install` live side by side. That is normal for packages whose namespace predates a product rename, and the README states which is which.

### D2 — The published asset directory follows the package name

`public/vendor/elite/ui.js`, emitted by `@uiScripts` and produced by `ui:publish --tag=ui-assets`.

- **Why:** leaving `vendor/laravel-ui` after renaming the package is exactly the kind of half-rename that makes a library feel abandoned.
- **Migration:** a host that published assets must re-publish; the README says so.

### D3 — The CHANGELOG records the rename, not a silent break

An `Unreleased` bullet states the new identifier and the asset-path move.

- **Why:** the only thing worse than a rename is an undocumented one, and the package has a published tag pointing at the old name.
