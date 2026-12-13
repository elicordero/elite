# feedback Specification

## Purpose
Defines the feedback component contract: Alert (variant tokens, announcement semantics, heading/body composition, caller-owned actions, inline flow, decorative icon), Skeleton (animation modes, line sizes, hidden from assistive tech) and Spinner (status announcement, fixed sizes, reduced-motion behavior).

## Requirements

### Requirement: Alert variants map to semantic tokens

The `variant` prop MUST accept `secondary`, `success`, `warning`, `danger` and `info`, defaulting to `secondary`, and each value MUST apply that semantics' background and foreground token pair.

#### Scenario: Each variant uses its pair

- **WHEN** alerts render with each supported variant
- **THEN** each alert references the background and foreground tokens of its own variant

#### Scenario: The default variant is secondary

- **WHEN** an alert renders with no variant supplied
- **THEN** the secondary token pair is applied

### Requirement: Alert announces itself appropriately

Non-urgent alerts MUST expose a status role; a `danger` alert MUST expose an alert role. The alert region MUST have an accessible name taken from its heading or its content.

#### Scenario: Danger is urgent

- **WHEN** an alert renders with variant `danger`
- **THEN** the region exposes an alert role with an accessible name

#### Scenario: Other variants are non-urgent

- **WHEN** an alert renders with any variant other than `danger`
- **THEN** the region exposes a status role with an accessible name

### Requirement: Alert heading and body compose

When `heading` is supplied it MUST render before the body; without a heading only the body renders.

#### Scenario: Heading precedes the body

- **WHEN** an alert renders with a heading and default slot content
- **THEN** the heading appears before the body text

#### Scenario: No heading renders body only

- **WHEN** an alert renders without a heading
- **THEN** only the body content renders

### Requirement: Alert actions are caller-owned

The `actions` slot MUST render inside the alert region, and the alert MUST NOT hold dismissal state of its own: any dismiss control is the caller's markup and the caller removes the alert.

#### Scenario: Actions render inside the alert

- **WHEN** an alert renders with content in the `actions` slot
- **THEN** that content appears within the alert region

#### Scenario: No built-in dismissal

- **WHEN** an alert renders without a supplied dismiss control
- **THEN** no dismiss control and no internal visibility state exists

### Requirement: Inline alert flows with text

Setting `inline` MUST remove the block framing so the alert flows within surrounding text.

#### Scenario: Inline removes block framing

- **WHEN** an alert renders with `inline`
- **THEN** the block framing of the default rendering is absent

### Requirement: Alert icon is decorative

A provided icon MUST be hidden from assistive technology unless the caller labels it themselves.

#### Scenario: Unlabelled icon is hidden

- **WHEN** an alert renders with an icon and no caller label on it
- **THEN** the icon carries no accessible name and is hidden from assistive technology

### Requirement: Skeleton animates without breaking reduced motion

The `animate` prop MUST accept `shimmer` and `pulse`, defaulting to `shimmer`, producing distinct effects; when the user requests reduced motion the animation MUST NOT run.

#### Scenario: Animation modes differ

- **WHEN** skeletons render with `shimmer` and with `pulse`
- **THEN** the two rendered animations are distinct

#### Scenario: Reduced motion stops the animation

- **WHEN** the user requests reduced motion
- **THEN** the skeleton renders without a running animation

### Requirement: Skeleton line sizes are fixed

The line sub-shape MUST accept `size` values `base` and `lg`, defaulting to `base`, and each MUST produce a different height.

#### Scenario: Line heights differ

- **WHEN** skeleton lines render with `base` and with `lg`
- **THEN** their rendered heights differ, and an omitted size matches `base`

### Requirement: Skeleton is invisible to assistive tech

Skeleton placeholders MUST be hidden from assistive technology, and the component MUST NOT announce loading status itself; any announcement is the caller's responsibility.

#### Scenario: Placeholder is not announced

- **WHEN** a skeleton renders
- **THEN** it is hidden from assistive technology and announces no status

### Requirement: Spinner exposes a status

A Spinner MUST render a status role with a polite live region, and when no `label` is supplied it MUST use the package's translated loading string as the accessible label.

#### Scenario: Default label is translated

- **WHEN** a spinner renders without a label
- **THEN** it exposes a status role with the package's translated loading string as its accessible name

#### Scenario: Caller label replaces the default

- **WHEN** a spinner renders with a label
- **THEN** that label is its accessible name inside a polite live region

### Requirement: Spinner sizes are fixed

The `size` prop MUST accept `xs`, `sm`, `base` and `lg`, each mapping to a distinct dimension.

#### Scenario: Each size has its own dimension

- **WHEN** spinners render with `xs`, `sm`, `base` and `lg`
- **THEN** the four rendered dimensions are pairwise different

### Requirement: Spinner respects reduced motion

When the user requests reduced motion the spinner's rotation MUST NOT run, while the status announcement remains available.

#### Scenario: Reduced motion stops the rotation

- **WHEN** the user requests reduced motion
- **THEN** the spinner renders without a running rotation
- **THEN** its status label is still exposed
