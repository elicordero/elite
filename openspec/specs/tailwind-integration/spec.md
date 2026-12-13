# tailwind-integration Specification

## Purpose
Defines how the package stylesheet reaches a Tailwind 4 host build through a single vendor import, with explicit class detection, layer discipline and no duplicated Preflight.

## Requirements

### Requirement: One CSS entrypoint serves the whole package

A single package stylesheet SHALL import the token layer, the component rules and the animations, so the host needs exactly one import for the package.

#### Scenario: Host imports the package once

- **WHEN** the host adds the single package stylesheet import
- **THEN** tokens, component rules and animations are all available

### Requirement: The package never re-imports Tailwind or Preflight

The package stylesheet SHALL contain no Tailwind core import and no Preflight import, so a host that imports Tailwind once receives one Preflight.

#### Scenario: Host with Preflight disabled gets none from the package

- **WHEN** a host imports Tailwind with Preflight disabled and then imports the package stylesheet
- **THEN** no Preflight reset rules are added by the package

### Requirement: Class detection is declared, not assumed

The documented integration, including what `ui:install` reports, SHALL include a source-scanning directive pointing at the package views, because a Composer vendor directory is normally excluded from automatic scanning.

#### Scenario: Integration includes a source directive

- **WHEN** a host follows the documented integration or the `ui:install` output
- **THEN** a source-scanning directive pointing at the package views is part of the setup

#### Scenario: Missing directive only drops package-view utilities

- **WHEN** the source-scanning directive is absent
- **THEN** utilities authored in package views are not generated, and no other behavior changes

### Requirement: Components render correctly even when their utilities are not generated

Component visual correctness SHALL come from token-driven declarations rather than from utility classes, so a host with a misconfigured scanner still sees correctly styled components and only loses host-authored utilities.

#### Scenario: Styling survives a missing scan

- **WHEN** the host's scanner does not see the package views
- **THEN** package components render with correct visual styling

### Requirement: Package rules are layered so host utilities win

Package component rules SHALL live in the components layer, letting a host override them with utilities without `!important`.

#### Scenario: Host utility overrides package rule

- **WHEN** a host applies a utility that conflicts with a package component rule
- **THEN** the host utility wins without `!important`

### Requirement: The package CSS is consumed from vendor, not copied

Importing the installed package stylesheet SHALL be the supported path; publishing or copying it MUST be optional and never required for normal operation.

#### Scenario: Upgrade reaches the host without copying

- **WHEN** the package is upgraded and the host still imports the installed stylesheet
- **THEN** the host receives the updated styles without any manual copy step

### Requirement: Theme-level customization works without forking

A host SHALL be able to override a token by redefining its `--ui-*` custom property after the package import, and all package components MUST follow the override.

#### Scenario: Host token override propagates

- **WHEN** a host redefines `--ui-primary` after the package import
- **THEN** every package component using primary reflects the new value
