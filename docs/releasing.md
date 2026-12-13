# Releasing

Run the test gate, tag a version, let the changelog automation update the release notes, and let Packagist pick up the tag.

## Version constraints

The package requires PHP ^8.3, `illuminate/support` ^12.0 or ^13.0, `livewire/livewire` ^4.0, `blade-ui-kit/blade-icons` ^1.11, and `mallardduck/blade-lucide-icons` ^2.0. The test suite uses Orchestra Testbench ^10 or ^11 to cover the Laravel 12 and 13 legs.

`composer.json` carries no `version` field. Composer derives the package version from the Git tag, so the tag is the release.

## Run the gate

```bash
composer test
```

That script runs, in order: PHPStan analysis, the Pint style check, type coverage, and Pest. To run the test suite alone or a single file:

```bash
vendor/bin/pest
vendor/bin/pest tests/Feature/ButtonTest.php
```

The CI matrix in `.github/workflows/tests.yml` covers PHP 8.3, 8.4, and 8.5 against Laravel 12 and 13, with both `prefer-lowest` and `prefer-stable` dependency sets, on Ubuntu and Windows. Type coverage and the main test step run on non-Windows runners; Windows runs `vendor/bin/pest` directly.

Before tagging, also confirm the package metadata still validates:

```bash
composer validate --strict
```

## Tag the release

Commit the release state on `main`, then create an annotated tag and push it:

```bash
git tag -a v0.1.0 -m "v0.1.0"
git push origin v0.1.0
```

Use the `vX.Y.Z` form. The tag is public and installs resolve against it, so treat a pushed tag as immutable; deleting and re-tagging breaks anyone who already installed that version.

## Create the GitHub release

Create a GitHub release from the tag and publish it. Name the release with the same version string as the tag, for example `v0.1.0`; the changelog workflow uses the release name as the version heading.

The release automation that already exists:

- `.github/workflows/update-changelog.yml` runs when a release is published (`release: released`), updates `CHANGELOG.md` on `main` with the release body, and commits the change.
- `.github/release.yml` configures the auto-generated release notes. It groups pull requests by label into Breaking Changes, Enhancements, Bug Fixes, Documentation, Dependencies, Maintenance, and Other Changes, and excludes `skip-changelog` and `duplicate`.

Label pull requests accurately before release; the categories in `.github/release.yml` are the only input to the generated notes. A draft release does not trigger the changelog workflow.

## Connect Packagist once

Packagist does not publish from a workflow. Connect the public repository to Packagist once:

1. Submit `https://github.com/elicordero/elite` at Packagist.
2. Packagist reads the name `elicordero/laravel-ui` from `composer.json`; that is the name consumers require. Let Packagist read the tags.
3. Configure the GitHub webhook Packagist offers, or trigger a manual update after the first tag.

After that, each pushed `vX.Y.Z` tag appears as a new version; no asset upload or release workflow is involved. Packagist reads `composer.json` on the tagged commit, so the constraints above must pass on that commit before the tag is pushed.

See [Installation](installation.md) for the consumer side and the [documentation index](README.md) for the rest of the pages.
