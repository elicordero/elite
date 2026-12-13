# component-syntax Specification

## Purpose
Defines the public prefixed tag syntax used to render package components, how tags resolve to views, how attributes and slots pass through, and how unknown or disabled components fail.

## Requirements

### Requirement: Prefixed tag syntax renders package components

A host view MUST be able to render a package component using the prefixed tag form `ui:card`, and the native namespaced form `x-ui::card` MUST produce equivalent output for the same input.

#### Scenario: Both tag forms render the same component

- **WHEN** a host view renders `<ui:card>content</ui:card>`
- **THEN** its output is identical to rendering `<x-ui::card>content</x-ui::card>`

### Requirement: Self-closing and paired tags are both supported

A component tag MUST render correctly whether written as a self-closing tag or as a paired opening and closing tag.

#### Scenario: Self-closing and paired forms render

- **WHEN** a view renders `<ui:input />`
- **THEN** the component renders with no slot content
- **WHEN** a view renders `<ui:card>body</ui:card>`
- **THEN** the text `body` renders as the default slot content

### Requirement: Arbitrary HTML attributes pass through unchanged

Attributes supplied on a component tag MUST reach the rendered component unchanged, including `id`, `data-*`, `aria-*`, `type`, and boolean attributes such as `disabled`.

#### Scenario: Attributes render verbatim

- **WHEN** a view renders `<ui:input id="email" data-test="mail" aria-label="Email" type="email" disabled />`
- **THEN** the rendered markup contains each of those attributes with the same values
- **THEN** the boolean `disabled` attribute is present

### Requirement: Default and named slots render

Slot content MUST be delivered to the component, with body content available as the default slot and a named slot landing in its intended region.

#### Scenario: Body and named slot render in place

- **WHEN** a view renders `<ui:card><x-slot:header>Title</x-slot:header>Body</ui:card>`
- **THEN** the text `Title` renders inside the header region
- **THEN** the text `Body` renders as the default slot content

### Requirement: Dot notation addresses sub-components

A tag using dot notation MUST resolve to the nested sub-component view rather than the parent component.

#### Scenario: Dotted tag resolves the nested view

- **WHEN** a view renders `<ui:card.header />`
- **THEN** the nested header sub-component renders
- **THEN** the parent `card` component is not rendered in its place

### Requirement: Unknown components fail loudly

Rendering a tag that has no matching component MUST raise an error that identifies the component, and MUST NOT silently produce empty output.

#### Scenario: Missing component raises an identifying error

- **WHEN** a view renders a tag for which no component exists
- **THEN** rendering raises an error whose message names the missing component
- **THEN** no empty string is returned as output

### Requirement: Tag rewriting is limited to the configured prefix

Only tag sequences that begin with the configured prefix MUST be rewritten; ordinary markup and bare text MUST be left untouched.

#### Scenario: Unrelated markup is untouched

- **WHEN** a view contains `<div>`, `</div>`, `<br/>`, and the bare text `ui:button` without a leading `<`
- **THEN** all of those remain byte-identical in the compiled output
- **THEN** only `<ui:` and `</ui:` sequences are rewritten

### Requirement: Registration is idempotent

Component registration MUST be safe to run more than once, so that a provider booting twice still resolves each component once and renders once.

#### Scenario: Repeated boot does not duplicate output

- **WHEN** the service provider boots twice in the same process
- **THEN** each component still resolves
- **THEN** each component renders exactly once with no duplicated output

### Requirement: Disabled components are not registered

Component availability MUST honor the `components.only` and `components.except` configuration values, which narrow the set of registered components.

#### Scenario: Excluded component is unknown

- **WHEN** a component is listed in `components.except`
- **THEN** rendering its tag fails as an unknown component

#### Scenario: Only list restricts registration

- **WHEN** `components.only` lists a subset of components
- **THEN** a listed component renders
- **THEN** a component outside the list fails as an unknown component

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
