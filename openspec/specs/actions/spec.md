# actions Specification

## Purpose
Defines the Button contract: variant and size class sets, Phase 1 aliases, icon slots, loading and disabled states, link mode through `href`, and form submission semantics.

## Requirements

### Requirement: Every variant renders its declared classes

The Button MUST apply the class set declared for its selected `variant`, and MUST default to `outline` when no variant is supplied. The supported variants are `primary`, `filled`, `outline`, `ghost`, `subtle`, `danger` and `link`.

#### Scenario: Variant selection changes classes

- **WHEN** two buttons render with different declared variants
- **THEN** each rendered class list contains the classes declared for its own variant, and the two lists differ

#### Scenario: The default variant is outline

- **WHEN** a button renders with no variant supplied
- **THEN** the classes declared for `outline` are applied

### Requirement: Phase 1 variant names keep working as aliases

The names `default`, `secondary` and `destructive` MUST resolve to the same classes as `primary`, `subtle` and `danger` respectively, and `link` MUST remain a distinct variant.

#### Scenario: Aliases match their canonical variant

- **WHEN** a button renders with `default`, `secondary` or `destructive`
- **THEN** its class list is identical to the same button rendered with `primary`, `subtle` or `danger`
- **THEN** a `link` button produces classes distinct from all of them

### Requirement: Undeclared variants and sizes are rejected loudly

An undeclared variant or size MUST raise an error that names the component and lists the allowed values, and MUST NOT fall back to unstyled or partial output.

#### Scenario: Unknown variant is rejected

- **WHEN** a button renders with an undeclared variant
- **THEN** rendering raises an error naming the button and its allowed variants

#### Scenario: Unknown size is rejected

- **WHEN** a button renders with an undeclared size
- **THEN** rendering raises an error naming the button and its allowed sizes

### Requirement: Sizes yield their declared class sets

The Button MUST support sizes `xs`, `sm`, `base` and `lg`, each applying its declared class set, and MUST default to `base`.

#### Scenario: Each size applies its declared classes

- **WHEN** buttons render with sizes `xs`, `sm`, `base` and `lg`
- **THEN** each class list contains the classes declared for that size
- **THEN** the class lists for different sizes differ

#### Scenario: The default size is base

- **WHEN** a button renders with no size supplied
- **THEN** the classes declared for `base` are applied

### Requirement: Square renders an icon-only button

The `square` prop MUST produce a button with equal width and height, and icon slots MUST still render inside it.

#### Scenario: Square keeps icons visible

- **WHEN** a button renders with `square` and an `icon` slot
- **THEN** the rendered control has equal width and height
- **THEN** the icon slot content is present in the output

### Requirement: Icon slots render without disturbing other slots

The `icon` slot MUST render before the label and the `icon:trailing` slot MUST render after it, with the default slot content preserved between them.

#### Scenario: Leading and trailing icons bracket the label

- **WHEN** a button renders with `icon`, a default slot, and `icon:trailing`
- **THEN** the `icon` content appears before the label text
- **THEN** the label text appears before the `icon:trailing` content

### Requirement: Loading communicates busy state

When `loading` is true the Button MUST be non-interactive and MUST expose a busy state to assistive technology, returning to a normal interactive state when `loading` is false.

#### Scenario: Loading marks the control busy

- **WHEN** a button renders with `loading` set to true
- **THEN** the control cannot be activated by the user
- **THEN** the rendered control exposes a busy state to assistive technology

#### Scenario: Clearing loading restores interaction

- **WHEN** the same button renders with `loading` set to false
- **THEN** it becomes activatable again and no longer reports a busy state

### Requirement: A button with href renders a link

Supplying `href` MUST render an anchor instead of a button element, and `type` MUST have no effect on the anchor.

#### Scenario: Href produces anchor behavior

- **WHEN** a button renders with `href="/dashboard"`
- **THEN** the output element is an anchor whose target is `/dashboard`
- **THEN** it carries no `type` attribute regardless of the `type` prop

### Requirement: A disabled link does not navigate

A link-mode button rendered with `disabled` MUST carry disabled semantics and MUST NOT be activatable.

#### Scenario: Disabled anchor is inert

- **WHEN** a button with `href` renders with `disabled`
- **THEN** the anchor exposes a disabled state to assistive technology
- **THEN** it cannot be followed by the user

### Requirement: Attribute and directive passthrough

Attributes such as `wire:click`, `wire:loading.attr`, `id` and `class` MUST reach the rendered control, and a caller-supplied `class` MUST be appended last in the class list.

#### Scenario: Directives and identifier reach the control

- **WHEN** a button renders with `wire:click`, `wire:loading.attr` and `id`
- **THEN** the rendered control carries those same attributes and values

#### Scenario: Caller class is appended last

- **WHEN** a button renders with a caller-supplied `class`
- **THEN** the caller class appears after the base, variant and size classes in the output

### Requirement: Submit buttons participate in form submission

A button rendered with `type="submit"` inside a form MUST trigger that form's submission, and the default `type` MUST NOT be submit.

#### Scenario: Submit button submits the form

- **WHEN** a button with `type="submit"` renders inside a form and is activated
- **THEN** the form is submitted

#### Scenario: Default type does not submit

- **WHEN** a button renders with no `type` inside a form and is activated
- **THEN** the form is not submitted
