# package-lifecycle Specification

## Purpose
Defines installation, configuration, publishing, diagnostics, translation, upgrade, and removal behavior for a Composer-only distribution that never edits host application files without consent.

## Requirements

### Requirement: Composer installation is sufficient

After `composer require`, the package MUST be discovered automatically and its components MUST render with no application-side provider registration and no copied files.

#### Scenario: Zero-registration install

- **WHEN** a host app runs `composer require` for the package and renders a package component tag
- **THEN** the component renders correctly without the application registering a provider or copying files

### Requirement: Configuration works unpublished and can be published

Package defaults MUST apply when no configuration file exists, and publishing MUST write the configuration into the application where the published values take effect.

#### Scenario: Defaults without a config file

- **WHEN** the application has no published configuration file
- **THEN** the package operates on its shipped defaults

#### Scenario: Published values take effect

- **WHEN** the configuration is published and a value is changed
- **THEN** the package behavior reflects the published value

### Requirement: Publishing is opt-in and never overwrites silently

Each publishable group (configuration, assets, translations) MUST be selectable independently by tag, and an existing target file MUST require explicit overwrite consent before being replaced.

#### Scenario: Group selection by tag

- **WHEN** the operator publishes a single group by tag
- **THEN** only that group's files are written and other groups remain untouched

#### Scenario: Existing file needs consent

- **WHEN** the publish target already exists and overwrite was not explicitly requested
- **THEN** the existing file is left unchanged and no silent replacement occurs

### Requirement: Translations ship in English and Spanish and are overridable

Shared UI strings MUST resolve in both `en` and `es`, and an application translation override MUST take precedence over the package default for the same key.

#### Scenario: Both locales resolve

- **WHEN** the application locale is English or Spanish and a shared UI string is rendered
- **THEN** the string resolves in the active locale

#### Scenario: Application override wins

- **WHEN** the application defines its own translation for a key the package also ships
- **THEN** the application's value is used instead of the package default

### Requirement: Installation diagnostics are informative and non-destructive

`ui:install` MUST report detected Laravel, PHP, Livewire, and Tailwind state plus the required CSS integration snippet, and MUST modify no application file unless that action was explicitly requested.

#### Scenario: Report only by default

- **WHEN** `ui:install` runs without an explicit publish flag
- **THEN** it prints detected versions and the CSS snippet and writes no application file

#### Scenario: Explicit request publishes config

- **WHEN** `ui:install` runs with an explicit config-publish flag
- **THEN** the configuration file is published and no other application file is modified

### Requirement: The component inventory is discoverable

`ui:components` MUST list the registered components with their enabled or disabled state, and `ui:about` MUST report the package version together with the effective configuration.

#### Scenario: Inventory listing

- **WHEN** `ui:components` runs
- **THEN** it lists each registered component with its enabled or disabled state

#### Scenario: About report

- **WHEN** `ui:about` runs
- **THEN** it reports the package version and the effective resolved configuration values

### Requirement: Removal is clean

Uninstalling the package MUST leave no required application-side code behind: no route, migration, middleware, or published file may be required for the package to have worked.

#### Scenario: Uninstall leaves nothing required

- **WHEN** the package is removed after normal use
- **THEN** no leftover route, migration, middleware, or required published file prevents the application from booting

### Requirement: Installed files are the single source of truth

Upgrading the package MUST update component behavior without the application re-copying views, styles, or scripts.

#### Scenario: Upgrade applies automatically

- **WHEN** the package is upgraded to a new version that changes component behavior
- **THEN** the application receives the updated behavior without re-publishing views, styles, or scripts
