# icons Specification

## Purpose
Defines the Icon contract: name resolution from a registered set, fixed size steps, class passthrough, and accessible defaults for decorative and labelled icons.

## Requirements

### Requirement: A name renders the matching icon

An Icon MUST resolve the supplied `name` against its set and render that icon as inline SVG, and the default set MUST be `lucide`.

#### Scenario: A known name renders its icon

- **WHEN** an icon renders with `name="settings"`
- **THEN** the output contains inline SVG for the settings icon

#### Scenario: The default set is lucide

- **WHEN** an icon renders with no `set` supplied
- **THEN** the icon is resolved from the `lucide` set

### Requirement: Sizes map to fixed pixel steps

The Icon MUST support sizes `xs`, `sm`, `base` and `lg` mapping to 16, 20, 24 and 28 pixels respectively, defaulting to `base`.

#### Scenario: Each size renders its pixel step

- **WHEN** icons render with sizes `xs`, `sm`, `base` and `lg`
- **THEN** their rendered dimensions are 16, 20, 24 and 28 pixels respectively
- **THEN** an icon with no size renders at 24 pixels

### Requirement: Decorative icons are hidden from assistive tech

An Icon rendered without a `label` MUST be treated as decorative: it MUST carry `aria-hidden` and MUST expose no accessible name.

#### Scenario: Unlabelled icon is hidden

- **WHEN** an icon renders with no `label`
- **THEN** the element carries `aria-hidden`
- **THEN** it contributes no accessible name to assistive technology

### Requirement: A labelled icon is an image

An Icon rendered with a `label` MUST expose `role="img"` and the label as its accessible name, and MUST NOT carry `aria-hidden`.

#### Scenario: Labelled icon announces its name

- **WHEN** an icon renders with `label="Settings"`
- **THEN** the element exposes `role="img"` with the accessible name `Settings`
- **THEN** `aria-hidden` is absent from the element

### Requirement: Caller classes merge without dropping the size

A caller-supplied `class` MUST be appended to the rendered icon, and the classes that encode its size MUST remain present.

#### Scenario: Caller class joins size classes

- **WHEN** an icon renders with a `class` prop
- **THEN** the caller class appears in the output
- **THEN** the size classes for the selected size remain in the output

### Requirement: Another registered set can be selected

Passing `set` MUST resolve the name from that registered set instead of the default set.

#### Scenario: A named set supplies the icon

- **WHEN** an icon renders with `set="acme"` and a name registered in that set
- **THEN** the rendered SVG is the one registered in the `acme` set, not the Lucide icon of that name

### Requirement: An unknown icon fails loudly

An Icon whose name is absent from its set MUST raise an error naming the icon and the set, and MUST NOT render an empty SVG.

#### Scenario: Unknown name raises an identifying error

- **WHEN** an icon renders with a name that its set does not provide
- **THEN** rendering raises an error naming the icon and the set
- **THEN** no empty SVG element is returned as output

### Requirement: Icons inherit the surrounding text color

The rendered SVG MUST NOT declare a hardcoded fill or stroke color, so the icon inherits the surrounding text color.

#### Scenario: No color is baked into the markup

- **WHEN** an icon renders
- **THEN** the output SVG contains no fill or stroke color declaration
