# layout Specification

## Purpose
Defines the composition primitives: the Card surface with its variants, sizes and header, heading, description and footer parts, and the Separator with orientation and an optional label.

## Requirements

### Requirement: Card renders its default slot inside a surface

The Card MUST render its default slot inside a single surface element whose border, radius and background come from the package tokens.

#### Scenario: Content renders inside the surface

- **WHEN** a card is rendered with default slot content
- **THEN** that content appears inside one surface element carrying token-derived border, radius and background

### Requirement: Card variants differ in surface treatment

The `variant` prop MUST accept `raised`, `muted`, `soft`, `outline` and `filled`, each applying a distinct surface class set, and MUST default to `raised`.

#### Scenario: Each variant applies distinct classes

- **WHEN** cards render with different declared variants
- **THEN** each class list contains the classes for its own variant, and the lists differ

#### Scenario: The default variant is raised

- **WHEN** a card renders with no variant supplied
- **THEN** the classes for `raised` are applied

### Requirement: Card sizes change internal spacing

The `size` prop MUST accept `xs`, `sm`, `md` and `lg`, each producing different internal spacing for the same content, and MUST default to `md`.

#### Scenario: Sizes differ in spacing

- **WHEN** the same content renders at `xs`, `sm`, `md` and `lg`
- **THEN** each size applies its own spacing classes, and the class lists differ

### Requirement: Card parts compose without markup duplication

The header, heading, description and footer parts MUST render in the documented order and MUST render only when provided, adding no duplicate wrapper around the surface.

#### Scenario: All parts render in order

- **WHEN** a card provides header, heading, description and footer
- **THEN** they appear in that order within the card's surface

#### Scenario: Only provided parts render

- **WHEN** a card omits the footer
- **THEN** no footer element or empty wrapper appears in the output

### Requirement: Card heading level is configurable

The `level` prop MUST render the matching heading element for its numeric value and MUST default to 3, so `level="2"` renders a second-level heading.

#### Scenario: Level selects the heading element

- **WHEN** a card heading renders with `level="2"` and another with no level supplied
- **THEN** the first renders a second-level heading and the second a third-level heading

### Requirement: Card surfaces follow the active theme

Card surface colors MUST derive from the active tokens, so changing a token changes the surface and no color is hardcoded in the output.

#### Scenario: Token change updates the surface

- **WHEN** the active token set changes
- **THEN** the card surface follows the new values without any hardcoded color in the output

### Requirement: Separator is horizontal by default

With no `orientation` supplied the Separator MUST render a horizontal line and MUST carry separator semantics using one consistent role value across orientations.

#### Scenario: Default separator is horizontal

- **WHEN** a separator renders with no `orientation`
- **THEN** it renders horizontally and exposes the documented separator role

### Requirement: Vertical separator requires a sized parent

`orientation="vertical"` MUST render the vertical treatment and MUST stretch to the height of its container.

#### Scenario: Vertical separator fills the container height

- **WHEN** a separator renders with `orientation="vertical"` inside a sized container
- **THEN** it renders vertically and spans the container's height

### Requirement: Separator can carry a label

A label slot MUST render centered with the line split around it, and without a label the line MUST run continuous.

#### Scenario: Label splits the line

- **WHEN** a separator renders with label slot content
- **THEN** the label appears centered between two line segments

#### Scenario: No label keeps the line continuous

- **WHEN** a separator renders without label content
- **THEN** the line renders unbroken with no empty label node

### Requirement: No intrusive global styles

The Card and Separator MUST NOT declare element-level resets and MUST compose with the package token and Tailwind contracts without restating them.

#### Scenario: Host document is left untouched

- **WHEN** a page renders cards and separators alongside host content
- **THEN** no element-level reset or global style is injected by either component
