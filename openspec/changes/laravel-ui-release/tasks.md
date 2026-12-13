# Tasks

## 1. Identity

- [x] 1.1 Rename the Composer package to `elicordero/laravel-ui`, point `homepage`/`support` at `https://github.com/elicordero/elite`, and verify `composer validate --strict` passes.
- [x] 1.2 Update every install command, badge, changelog link, vendor asset path and agent-skill path from the old vendor to the new one; verify a grep finds no stale `eli-cordero` reference outside `vendor/`, `node_modules/` and archived changes.
- [x] 1.3 Fill `CHANGELOG.md` with a real `v0.1.0` entry covering the four shipped phases and state that nothing has been published; verify the compare links resolve to the new repository.

## 2. Examples

- [x] 2.1 Build the workbench showcase rendering every component family with `eli:` markup and inline data, and route `/` to it; verify `composer serve` renders it.
- [x] 2.2 Add `tests/Feature/WorkbenchShowcaseTest.php` asserting the page responds and contains one landmark per family; verify it fails if the route is broken again.

## 3. Documentation

- [x] 3.1 Write `docs/README.md` (index and requirements), `docs/installation.md`, `docs/theming.md`, `docs/livewire.md`, `docs/customizing.md`, `docs/releasing.md`; verify every command and snippet matches the repository.
- [x] 3.2 Link the docs from the README and confirm no prop table is duplicated — the reference stays in the boost skill.

## 4. Repository and release readiness

- [x] 4.1 Initialise Git on `main`, add the `origin` remote, ignore the regenerated skill caches, and make the first commit.
- [x] 4.2 Verify the CI workflows against the project (matrix, changelog automation, release categories) and document the tag → Packagist flow in `docs/releasing.md`.
- [x] 4.3 Run the full gate on both Laravel matrix legs; verify exit 0 and no skipped tests.
- [x] 4.4 Report the exact push command and what it publishes, leaving the push to the owner.
