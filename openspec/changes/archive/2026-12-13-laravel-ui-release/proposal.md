# Proposal

## Why

The package works and is documented, but it is not shippable: the repository has never been initialised as Git, the metadata points at a repository that does not exist (`github.com/eli-cordero/laravel-ui`), the Composer vendor (`eli-cordero`) does not match the GitHub account (`elicordero`), the workbench route renders a view that was never created, and there is no task-oriented documentation beyond the README and the agent skill.

## What Changes

- Renames the Composer package to **`elicordero/laravel-ui`** and points every URL at **`github.com/elicordero/elite`** — the actual remote the owner provided. The PHP namespace and the `eli:` prefix are unchanged.
- Initialises Git, adds the remote, ignores generated directories, and makes the first commit. **Pushing is the owner's call** and is not part of this change.
- Replaces the broken workbench route with a real showcase page that renders every component family, so `composer serve` demonstrates the package and gives copy-pasteable examples.
- Adds `docs/` pages written for a human doing a task: installation, theming, Livewire, customisation, releasing.
- Fills `CHANGELOG.md` with an honest `v0.1.0` entry for the four shipped phases and fixes its compare links.
- Verifies the CI that came with the skeleton still matches the project (test matrix, changelog automation, release categories) and documents the tag/Packagist steps.

## Capabilities

### New Capabilities

None — packaging, metadata, examples and docs. No behaviour changes.

### Modified Capabilities

None.

## Impact

- `composer.json` identity, `README.md`, `CHANGELOG.md`, `.github/*` copy, the boost skill's vendor paths.
- New `docs/` tree, new workbench views and a showcase route, new `tests/Feature/WorkbenchShowcaseTest.php`.
- `.gitignore` gains the generated skill-cache directories.
- **Risk:** a rename is annoying later and cheap now (nothing published); the vendor change must be consistent in every install command, asset path and badge, which is why it is verified by grep rather than by eye.
