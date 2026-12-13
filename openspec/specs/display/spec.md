# display Specification

## Purpose
Defines the Badge contract: variant emphasis, semantic color selection, size steps, optional pill rounding, optional interactive rendering, theme-driven colors, and an optional decorative icon.

## Requirements

### Requirement: Badge renders its label

A Badge MUST render the default slot as its label inside an inline element, and MUST default to `variant` `solid`, `color` `neutral`, `size` `default`, `rounded` false and `as` `span`.

#### Scenario: Label renders inline

- **WHEN** a badge renders with label text in the default slot
- **THEN** the label text appears inside an inline element in the output

#### Scenario: Defaults need no props

- **WHEN** a badge renders with only a label
- **THEN** it uses the solid treatment, the neutral color, the default size, square corners and a span element

### Requirement: Variants differ in emphasis

The `variant` prop MUST accept `solid`, `soft` and `outline`, each producing a distinct emphasis treatment, and `solid` MUST be the default.

#### Scenario: Each variant is visually distinct

- **WHEN** badges render with `solid`, `soft` and `outline`
- **THEN** the three rendered class lists are pairwise different

#### Scenario: The default variant is solid

- **WHEN** a badge renders with no variant supplied
- **THEN** the classes of the solid treatment are applied

### Requirement: Color selects a semantic token pair

The `color` prop MUST accept `neutral`, `primary`, `success`, `warning`, `danger` and `info`, defaulting to `neutral`, and each value MUST map to that semantics' background and foreground token pair.

#### Scenario: Each color uses its semantic pair

- **WHEN** badges render with each supported color
- **THEN** each badge references the background and foreground tokens of its own semantics

#### Scenario: Unknown color is rejected

- **WHEN** a badge renders with a color outside the supported set
- **THEN** rendering raises an error naming the allowed color values

### Requirement: Sizes change padding and text size

The `size` prop MUST accept `sm`, `default` and `lg`, each producing a distinct padding and text size, and `default` MUST be the default.

#### Scenario: Sizes are distinct

- **WHEN** badges render with `sm`, `default` and `lg`
- **THEN** the rendered padding and text size classes differ between them

#### Scenario: The default size applies when omitted

- **WHEN** a badge renders with no size supplied
- **THEN** the classes of the default size are applied

### Requirement: Rounded toggles the pill shape

With `rounded` set the Badge MUST render fully rounded corners; without it the corners MUST use the theme radius token.

#### Scenario: Rounded renders a pill

- **WHEN** a badge renders with `rounded`
- **THEN** its corners are fully rounded

#### Scenario: Without rounded the radius token applies

- **WHEN** a badge renders without `rounded`
- **THEN** its corner radius comes from the theme radius token

### Requirement: Badges can be interactive

The `as` prop MUST accept `span`, `a` and `button`: `span` renders static text, `a` renders an anchor that accepts `href`, and `button` renders an activating button.

#### Scenario: Anchor mode renders a link

- **WHEN** a badge renders with `as` set to `a` and an `href`
- **THEN** the output is an anchor carrying that destination

#### Scenario: Button mode renders a control

- **WHEN** a badge renders with `as` set to `button`
- **THEN** the output is a button element

### Requirement: Colors follow the active theme

The rendered Badge MUST NOT contain a hardcoded color value; every color it applies MUST come from the active token set, so changing a token changes the badge.

#### Scenario: Tokens drive the badge colors

- **WHEN** the token backing a badge color is changed
- **THEN** the rendered badge reflects the new token value without a component change

### Requirement: An icon does not disturb the label

When the optional `icon` slot is provided it MUST render before the label and MUST be hidden from assistive technology, leaving the label as the badge's text content.

#### Scenario: Icon precedes the label

- **WHEN** a badge renders with an icon slot and a label
- **THEN** the icon content appears before the label text
- **THEN** the icon is hidden from assistive technology
