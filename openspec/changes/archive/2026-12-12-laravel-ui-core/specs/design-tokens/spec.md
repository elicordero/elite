# Spec Delta

## Purpose

Defines the visual token layer the package ships: the namespaced `--ui-*` token contract, the five selectable themes, the radius scale derived from one base value, and light/dark/system appearance resolution that never imposes itself on the host.

## ADDED Requirements

### Requirement: The token contract is complete and stable

The package SHALL define the full token set — background, foreground, card, card-foreground, popover, popover-foreground, primary, primary-foreground, secondary, secondary-foreground, muted, muted-foreground, accent, accent-foreground, destructive, border, input, ring and radius — for both light and dark appearance. No token in this set may be absent in either appearance.

#### Scenario: Light appearance exposes every token

- **WHEN** the package stylesheet is loaded in light appearance
- **THEN** every token in the contract resolves to a value

#### Scenario: Dark appearance exposes every token

- **WHEN** dark appearance is active
- **THEN** every token in the contract resolves to a dark value

### Requirement: Token values are authored in OKLCH

Every color token SHALL resolve to an OKLCH color value. No color token may resolve to hex, `rgb()`, `hsl()` or a named color.

#### Scenario: Color tokens are OKLCH

- **WHEN** any color token value is read in either appearance
- **THEN** it parses as an OKLCH color

### Requirement: Tokens are host-safe by construction

Every custom property the package defines SHALL carry the `ui` prefix, and the package CSS SHALL define no unprefixed global custom property and no element-level base reset. Loading the package must leave a host's own theme declarations untouched.

#### Scenario: Host theme survives package load

- **WHEN** a host defines its own `--primary` and then loads the package CSS
- **THEN** the host's `--primary` still holds its own value

#### Scenario: No base reset is injected

- **WHEN** the package CSS is loaded
- **THEN** it applies no element-level base reset to the host document

### Requirement: Themes select a coherent palette

The `theme` setting SHALL accept exactly neutral, zinc, slate, stone and gray. Each value MUST produce a distinct palette while every theme keeps the identical token names.

#### Scenario: Distinct themes keep token names

- **WHEN** the theme is switched from neutral to slate
- **THEN** the palette values change and the token names remain identical

#### Scenario: Every supported theme resolves

- **WHEN** any of the five supported theme values is selected
- **THEN** the full token contract resolves for that theme

### Requirement: Selecting an unknown theme is rejected loudly

An unsupported `theme` value MUST raise an error that names the allowed theme values.

#### Scenario: Unknown theme fails with allowed values

- **WHEN** an unknown theme such as `purple` is configured
- **THEN** an error is raised naming neutral, zinc, slate, stone and gray

### Requirement: Dark appearance flips token values only

Under the dark selector every token SHALL be redefined so dark appearance is achieved by token values alone. No light value may leak and no per-component dark override may be required.

#### Scenario: Dark redefines all tokens

- **WHEN** the dark selector is active
- **THEN** every token carries its dark value with no light value remaining

#### Scenario: Components need no dark-specific rules

- **WHEN** a component renders in dark appearance
- **THEN** its styling follows the flipped tokens without any dark-specific component rule

### Requirement: Appearance can follow the host or the system preference

The package SHALL NOT force an appearance and SHALL NOT toggle the dark class itself. Both a class-driven and a media-query-driven host MUST work.

#### Scenario: Class-driven host controls appearance

- **WHEN** a host toggles the dark class on its own element
- **THEN** the package follows the host's choice without changing the class

#### Scenario: Media-driven host controls appearance

- **WHEN** a host relies on the system color-scheme media query with no class toggling
- **THEN** the package follows the system preference without requiring the dark class

### Requirement: Radius derives a consistent scale

One base radius value SHALL produce the small, medium, large and extra-large steps used by components, so changing the base changes all of them proportionally.

#### Scenario: Default radius yields the standard scale

- **WHEN** the default base radius is in effect
- **THEN** the small, medium, large and extra-large steps resolve to the documented default values

#### Scenario: Custom base radius rescales every step

- **WHEN** the base radius is changed
- **THEN** all four radius steps change proportionally to the new base

### Requirement: Tokens are consumable as Tailwind utilities when the host opts in

When the host's Tailwind build processes the package CSS, namespaced utilities such as `bg-ui-primary` and `text-ui-foreground` SHALL resolve to the active token values.

#### Scenario: Namespaced utility maps to the active token

- **WHEN** the host build processes the package CSS and renders `bg-ui-primary`
- **THEN** the element receives the active `--ui-primary` value
