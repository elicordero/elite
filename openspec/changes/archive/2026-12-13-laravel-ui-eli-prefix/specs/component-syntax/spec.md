# Spec Delta

## REMOVED Requirements

### Requirement: The tag prefix is configurable

**Reason**: The `ui` prefix is now a reserved alias and can no longer stop resolving, so the "previous prefix no longer resolves" scenario is no longer true. The requirement is replaced by one that describes alias resolution and a prefix-following override directory.

**Migration**: No host action required — `<ui:…>` and `<x-ui::…>` keep working. A host that wants to assert a foreign prefix is not compiled should use a prefix that is neither configured nor aliased.

## ADDED Requirements

### Requirement: The tag prefix is configurable and aliased

The tag prefix MUST be read from the `prefix` configuration value and MUST apply to both the prefixed and the namespaced tag forms. The historical `ui` prefix MUST keep resolving as an alias for both forms, and the application override directory MUST follow the configured prefix.

#### Scenario: Custom prefix resolves

- **WHEN** `prefix` is set to `foo` and a view renders `<foo:input />`
- **THEN** the component renders

#### Scenario: The historical prefix keeps resolving

- **WHEN** `prefix` is set to `foo` and a view renders `<ui:input />` or `<x-ui::input />`
- **THEN** the component still renders through the alias rather than being emitted as literal markup

#### Scenario: A foreign prefix is not compiled

- **WHEN** a view renders a tag whose prefix is neither the configured one nor the alias
- **THEN** the tag is left as literal markup and no component is rendered

#### Scenario: The override directory follows the prefix

- **WHEN** `prefix` is set to `foo` and the application ships `resources/views/foo/card.blade.php`
- **THEN** that view overrides the packaged component for both tag forms
