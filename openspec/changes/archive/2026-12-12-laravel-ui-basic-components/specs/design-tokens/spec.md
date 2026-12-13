# Spec Delta

## MODIFIED Requirements

### Requirement: The token contract is complete and stable

The package SHALL define the full token set — background, foreground, card, card-foreground, popover, popover-foreground, primary, primary-foreground, secondary, secondary-foreground, muted, muted-foreground, accent, accent-foreground, destructive, success, success-foreground, warning, warning-foreground, info, info-foreground, border, input, ring and radius — for both light and dark appearance. No token in this set may be absent in either appearance.

#### Scenario: Light appearance exposes every token

- **WHEN** the package stylesheet is loaded in light appearance
- **THEN** every token in the contract resolves to a value

#### Scenario: Dark appearance exposes every token

- **WHEN** dark appearance is active
- **THEN** every token in the contract resolves to a dark value

#### Scenario: Semantic tokens resolve in every theme and appearance

- **WHEN** each of the five themes is loaded in light and in dark appearance
- **THEN** the success, warning and info tokens and their foreground tokens all resolve to values

## ADDED Requirements

### Requirement: Semantic colors are distinguishable from each other

The success, warning, danger and info colors MUST resolve to visually distinct hues in every theme, and each MUST remain named for the meaning it carries.

#### Scenario: Themes keep the semantic hues apart

- **WHEN** the theme is switched between any of the five themes
- **THEN** success, warning, danger and info remain visually distinct from each other
- **THEN** each still carries its own semantic name rather than another's value

### Requirement: Semantic pairs keep text readable

Each semantic color MUST be paired with a foreground token that meets the contrast expectation of that pair, and the pair MUST exist for every semantic color in both appearances.

#### Scenario: Every semantic color has a readable pair

- **WHEN** the semantic color tokens are inspected in light and in dark appearance
- **THEN** each semantic color has its foreground token defined
- **THEN** each color and foreground pair meets the contrast expectation of the pair
