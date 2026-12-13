# Spec Delta

## ADDED Requirements

### Requirement: Live-bound controls report their own loading state

A control carrying a live model binding (`wire:model.live`, `.blur` or `.change`) MUST render an indicator while that property's request is in flight, scoped to the bound property so it appears only for its own round-trip.

#### Scenario: A live binding shows an indicator

- **WHEN** an input is rendered with `wire:model.live="email"`
- **THEN** the field contains an element that listens for the loading state of the `email` property

#### Scenario: A deferred binding shows nothing

- **WHEN** an input is rendered with `wire:model="email"` and no live modifier
- **THEN** no indicator is rendered

#### Scenario: Dotted properties are targeted exactly

- **WHEN** an input is rendered with `wire:model.live="form.email"`
- **THEN** the indicator targets `form.email` rather than the first segment

### Requirement: The indicator is decoration, not an announcement

The loading indicator MUST be hidden from assistive tech, and it MUST NOT change the control's accessible name, description or validation state.

#### Scenario: Screen readers ignore the spinner

- **WHEN** the indicator is rendered
- **THEN** it is hidden from assistive tech and the control's label, description and error wiring are unchanged

### Requirement: The indicator never alters markup for other controls

A control without a live binding MUST render exactly the markup it rendered before this feature; the positioning wrapper exists only when an indicator is present.

#### Scenario: Non-live controls are byte-identical

- **WHEN** the same control is rendered with a deferred binding and with no binding
- **THEN** neither render includes the loading wrapper or the indicator element
