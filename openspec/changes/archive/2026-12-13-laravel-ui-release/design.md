# Design

## Context

See proposal.md. Constraints: the repository is not initialised as Git; the owner provided `https://github.com/elicordero/elite` as the remote; the skeleton already ships a test matrix, changelog automation and release-category config; the workbench route points at a missing view.

## Goals / Non-Goals

**Goals:** an installable, publishable package whose metadata matches its real home; a demo that proves the components render together; documentation a human can follow without reading the source.

**Non-Goals:** pushing to the remote (the owner's action), publishing to Packagist (needs credentials and a tag), a static-site build (see D3).

## Decisions

### D1 — Vendor rename to `elicordero/laravel-ui`

The Composer name becomes `elicordero/laravel-ui`; `homepage`, `support`, badges, changelog compare links and the Tailwind `@import`/`@source` vendor paths follow.

- **Why:** the vendor of a public package should be the account that owns the repository, otherwise Packagist shows a package whose vendor owns nothing. The original proposal already called the identifier provisional, and with no published release the rename costs nothing.
- **Alternative rejected:** keeping `eli-cordero` and pointing the URLs at `elicordero` — it would leave two identities in every install command.
- **Consequence:** the repository is named `elite` while the package is `laravel-ui`; that is normal (repository name and package name are independent).

### D2 — The workbench showcase is the visual documentation

`workbench/routes/web.php` serves a single page rendering every family, and a test asserts each landmark (dialog, menu, tablist, table, chart svg, sidebar) is present.

- **Why:** the previous route rendered a `welcome` view that does not exist, so `composer serve` was broken; and a demo that is executed by tests cannot silently rot, unlike a screenshot.
- **Consequence:** examples live in `workbench/`, not in the package, so hosts never download demo code.

### D3 — Documentation is Markdown in `docs/`, not a generated site

Five task-oriented pages; prop-level reference stays in the boost skill, and the README stays the quick start.

- **Why:** a docs site needs a Node toolchain and a deploy target for a PHP library whose audience already reads the repository. The phases' own guidance was to avoid a full site before the core was stable; now the core is stable, but the cost/benefit is still wrong for a pre-1.0 package.
- **Escape hatch:** if a site is wanted later, the five pages are the content and only presentation is missing.
- **Consequence:** `docs/releasing.md` carries the maintainer flow that a site would otherwise hold.

### D4 — Git is initialised and committed, but not pushed

`.gitignore` gains `/.atl` and `/.claude` (both regenerated from `.agents`), while `.agents`, `AGENTS.md`, `CLAUDE.md` and `openspec/` are committed.

- **Why:** the spec history is part of the repository's value; skill caches are not. Pushing publishes the code under the owner's account, which is their decision.

### D5 — CI is verified, not reinvented

The skeleton's `tests.yml` (Laravel 12/13 × PHP 8.3–8.5 × lowest/stable), `update-changelog.yml` and `.github/release.yml` already fit. This change checks them against the project and documents the tag flow instead of adding parallel workflows.

## Risks / Trade-offs

- **Rename churn** → verified by grep for the old vendor string outside `vendor/`, `node_modules/` and archived changes.
- **Workbench demo drifts** → the showcase test renders it through the package and asserts one landmark per family.
- **Docs drift** → `docs/` links to the skill references rather than copying prop tables; the prop-level source of truth stays single.
- **A release needs a tag and a Packagist hook** → documented, not automated; a wrong tag is the one irreversible step, so it stays manual.
