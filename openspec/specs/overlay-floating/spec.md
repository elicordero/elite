# overlay-floating Specification

## Purpose
Defines the anchored surface contract for Tooltip and Popover: the description-versus-content distinction, delay and dismissal behavior, placement props, non-modal popover semantics and markup-anchored positioning.

## Requirements

### Requirement: A tooltip is a description, not content

The trigger MUST reference the tooltip through `aria-describedby`. The tooltip MUST carry the tooltip role and MUST never receive focus.

#### Scenario: Trigger describes with the tooltip

- **WHEN** a tooltip renders for a trigger
- **THEN** the trigger's `aria-describedby` points at the tooltip, which carries the tooltip role

#### Scenario: Tooltip is never a focus target

- **WHEN** a tooltip is visible
- **THEN** it is not reachable by keyboard focus

### Requirement: Tooltips appear on hover and focus after a delay

Hovering or focusing the trigger MUST show the tooltip after the `delay`, defaulting to 300; leaving or blurring MUST hide it.

#### Scenario: Hover and focus both show it

- **WHEN** the trigger is hovered and, separately, focused, and the delay elapses
- **THEN** the tooltip is visible in both cases

#### Scenario: Leaving or blurring hides it

- **WHEN** the pointer leaves or the trigger blurs
- **THEN** the tooltip is hidden

### Requirement: Escape dismisses a tooltip

Pressing Escape while a tooltip is visible MUST hide it without moving focus.

#### Scenario: Escape hides without focus change

- **WHEN** a tooltip is visible and Escape is pressed
- **THEN** the tooltip is hidden and focus stays where it was

### Requirement: A disabled tooltip renders nothing

When `disabled` is set the tooltip MUST render no panel and MUST NOT add a description reference to the trigger.

#### Scenario: Disabled renders no panel or reference

- **WHEN** a disabled tooltip renders for a trigger
- **THEN** no panel renders and the trigger has no description reference

### Requirement: Placement props change the panel side

The `position` prop MUST accept `top`, `right`, `bottom` and `left`, defaulting to `top`; `align` MUST accept `center`, `start` and `end`, defaulting to `center`. Each position and align combination MUST map to a distinct placement.

#### Scenario: Each combination is distinct

- **WHEN** panels render for every position and align combination
- **THEN** each combination yields its own placement

#### Scenario: Default is top and center

- **WHEN** a surface renders without position or align
- **THEN** the top-center placement is applied

### Requirement: A tooltip never contains interactive content

A tooltip MUST render its content as plain text, not as focusable elements. Interactive content belongs to the popover; the tooltip contract excludes it.

#### Scenario: Tooltip content is not interactive

- **WHEN** a tooltip renders
- **THEN** its content renders as text with no focusable elements inside

### Requirement: A popover is non-modal

A popover MUST NOT expose modal semantics, MUST NOT make the background inert and MUST NOT trap focus.

#### Scenario: Background stays interactive

- **WHEN** a popover is open
- **THEN** content behind it is still interactive and focus is not trapped

### Requirement: A popover dismisses on Escape and outside click

Pressing Escape MUST close an open popover, and an outside click MUST close it when `dismissible` is true, its default. With `dismissible` false, an outside click MUST leave it open while Escape still closes it.

#### Scenario: Escape and outside click close it

- **WHEN** a dismissible popover is open and Escape or the backdrop is triggered
- **THEN** the popover closes

#### Scenario: Escape still closes a non-dismissible popover

- **WHEN** a popover with `dismissible` false is open and the outside is clicked, then Escape is pressed
- **THEN** the click keeps it open and Escape closes it

### Requirement: A popover panel is interactive

A popover MUST allow the controls inside it to be focusable and operable while it is open.

#### Scenario: Inner controls work

- **WHEN** a popover renders buttons and links
- **THEN** those controls are focusable and operable

### Requirement: The trigger reports expansion

The trigger MUST carry the expanded state and MUST reference the panel it controls.

#### Scenario: Trigger exposes state and target

- **WHEN** a surface renders for a trigger
- **THEN** the trigger carries its expanded state and references the panel it controls

### Requirement: Both surfaces are anchored to their trigger

The panel MUST render inside the trigger's relative container and MUST be positioned by placement classes rather than viewport coordinates.

#### Scenario: Panel lives inside the trigger's container

- **WHEN** a tooltip or popover renders
- **THEN** its panel appears within the trigger's relative container and is placed by placement classes
