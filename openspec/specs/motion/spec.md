# motion Specification

## Purpose
Defines the package's motion contract: a small duration and easing scale, symmetric entrance and exit for surfaces, restrained transitions on interactive elements, and a guarantee that every animation is disabled for users who ask for reduced motion.

## Requirements

### Requirement: Motion uses a closed token scale

Every animation and transition in the package MUST use the shipped duration and easing custom properties rather than a literal time value.

#### Scenario: Durations come from tokens

- **WHEN** any shipped stylesheet declares an animation or transition
- **THEN** its duration resolves from a `--ui-duration-*` property

#### Scenario: Easings come from tokens

- **WHEN** any shipped stylesheet declares a timing function
- **THEN** it resolves from a `--ui-ease-*` property

### Requirement: Transition durations stay in the quiet range

The scale MUST offer fast, base and slow transition steps between 150 ms and 300 ms, and no transition may exceed the slow step. Looping ambient animations (shimmer, spinner, chart draw) are exempt and use their own token.

#### Scenario: Slowest transition step is 300 ms

- **WHEN** the transition duration tokens are inspected
- **THEN** the largest transition value is 300 ms and there is no step below 150 ms other than the instant one

#### Scenario: Ambient animations declare their own pacing

- **WHEN** a looping animation is declared

- **THEN** it uses the ambient duration token rather than a transition step

### Requirement: Surfaces animate in and out symmetrically

A surface that animates on enter MUST animate on exit with the same duration and a matching easing, so it never disappears abruptly.

#### Scenario: Panels leave as they arrive

- **WHEN** a panel, dialog, sheet, drawer or dropdown opens and then closes
- **THEN** both transitions use the same duration token and an entrance or exit easing respectively

### Requirement: Interactive elements transition their state

Buttons, inputs, selects, textareas, checkboxes, switches, radio items, table rows, navigation items and badges MUST transition the properties that change on hover, focus or selection.

#### Scenario: A button transitions its colours

- **WHEN** a button is rendered
- **THEN** its classes declare a colour, background, border and shadow transition using the base duration

#### Scenario: A table row transitions its background

- **WHEN** a table row is rendered
- **THEN** its classes declare a background transition

### Requirement: Overlays use discrete CSS transitions

Modal surfaces and their backdrop MUST animate with CSS discrete transitions, so no script has to time the close.

#### Scenario: A dialog closes with its backdrop

- **WHEN** a dialog is closed
- **THEN** the surface and the backdrop both transition out through CSS rather than disappearing immediately

### Requirement: Edge surfaces enter from their edge

A sheet or drawer MUST animate from the edge it is attached to, not from the centre.

#### Scenario: A right sheet slides in from the right

- **WHEN** a sheet with right placement opens
- **THEN** it animates from the right edge with the entrance easing

### Requirement: Anchored panels animate from their placement

Dropdown, popover and tooltip panels MUST animate from the side they are placed on, so the motion explains where the panel came from.

#### Scenario: A bottom dropdown grows downward

- **WHEN** a dropdown with bottom placement opens
- **THEN** it animates from its top edge toward the placement

### Requirement: Disclosure expands rather than snapping

An accordion item MUST animate its content height on expansion where the platform supports it, and MUST expand instantly where it does not.

#### Scenario: Supported platforms animate expansion

- **WHEN** an accordion item is expanded on a platform that supports animatable details content
- **THEN** its content height animates with the base duration

#### Scenario: Unsupported platforms still work

- **WHEN** the platform does not support animating details content
- **THEN** the item expands immediately with no broken layout

### Requirement: Reduced motion disables every animation

When the user requests reduced motion, every duration MUST resolve to zero and no component may rely on an animation to appear, to become usable, or to be announced.

#### Scenario: Tokens collapse under reduced motion

- **WHEN** the user prefers reduced motion
- **THEN** every duration token resolves to zero milliseconds

#### Scenario: Nothing depends on motion to function

- **WHEN** animations are disabled
- **THEN** every component is still visible, interactive and announced

### Requirement: Motion never shifts layout

Entrance and exit animations MUST NOT change the document's layout flow, and no animation may move the surrounding content.

#### Scenario: Opening a panel does not push content

- **WHEN** a dropdown, popover, tooltip or overlay opens
- **THEN** the surrounding layout does not move
