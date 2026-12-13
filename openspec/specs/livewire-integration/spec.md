# livewire-integration Specification

## Purpose
Defines how package components coexist with Livewire 4: directive passthrough, binding targets, validation and loading state, Alpine ownership, and DOM lifecycle safety.

## Requirements

### Requirement: Livewire attributes are forwarded verbatim

Every `wire:*` attribute written on a package component tag MUST appear unchanged on the rendered control element, with no renaming, stripping, or value normalization.

#### Scenario: Modifiers are preserved

- **WHEN** a component is rendered with `wire:model.live.blur="email"`
- **THEN** the control element carries `wire:model.live.blur="email"` exactly, with modifiers intact

#### Scenario: Lifecycle attributes are preserved

- **WHEN** a component is rendered with `wire:key`, `wire:ignore`, or `wire:transition`
- **THEN** each appears on the control element with the same value, unmodified

### Requirement: Model binding lands on the actual form control

The model-binding attribute MUST be emitted on the real `input`, `select`, or `textarea` element, never on a surrounding wrapper, so two-way binding targets the control the user interacts with.

#### Scenario: Bindings stay in sync both ways

- **WHEN** a user types into the control and later the server changes the bound property
- **THEN** the Livewire property reflects the typed value, and the control displays the server-updated value

### Requirement: Element-level modifiers behave as in native Livewire

Binding modifiers such as `.live`, `.blur`, and `.change` MUST trigger property updates at the same moments they do on a native Livewire element, because the attribute reaches the control untouched.

#### Scenario: Update timing matches native behavior

- **WHEN** the control is bound with `.live`, `.blur`, or `.change` and the user types or blurs
- **THEN** the update fires on input, on blur, or on change respectively, matching native Livewire timing

### Requirement: Loading state is never stripped

`wire:loading` and `wire:target` MUST be forwarded to the control element, and the element MUST receive Livewire's loading markers while a matching request is in flight.

#### Scenario: Loading markers appear during a request

- **WHEN** a request matching the declared target is in flight
- **THEN** the control element carries Livewire's loading state attribute for its duration and loses it on completion

### Requirement: Validation state participates in Livewire errors

When the bound property has a validation error, the control MUST expose an invalid state, render the associated error message, and declare an accessible relationship to that message. Clearing the error MUST remove the invalid state, the message, and the relationship.

#### Scenario: Error state is exposed

- **WHEN** the bound property fails server-side validation
- **THEN** the control is marked invalid, its message is visible, and the control references that message accessibly

#### Scenario: Error state is cleared

- **WHEN** the bound property's validation error clears
- **THEN** the invalid state, the message, and the accessible relationship are all removed

### Requirement: The package never initializes Alpine

The package MUST NOT bundle, import, or start Alpine itself. It MAY only add registrations under a `ui` prefix during the `livewire:init` event, so the host's single Livewire-owned Alpine instance remains the only one.

#### Scenario: No duplicate Alpine in a Livewire host

- **WHEN** a host app with Livewire loaded renders package content
- **THEN** no duplicate-Alpine warning appears and only the host's Alpine instance is active

#### Scenario: Registrations happen at init only

- **WHEN** the `livewire:init` event fires
- **THEN** the package registers its `ui`-prefixed data and directives additively and performs no other startup action

### Requirement: Client behavior also works outside Livewire components

Package client behavior MUST load through a mechanism that works in plain Blade views, and the Livewire-only script mechanism MUST be used only inside Livewire components.

#### Scenario: Plain Blade view works

- **WHEN** a package component is rendered in a plain Blade view with no Livewire component on the page
- **THEN** its client behavior loads and initializes normally

#### Scenario: Livewire component view works

- **WHEN** a package component is rendered inside a Livewire component
- **THEN** the Livewire script mechanism is used and the behavior initializes once, without duplication

### Requirement: Components survive Livewire's DOM lifecycle

Components MUST render on first mount, re-render when their bound state changes, and re-initialize their client behavior after a DOM patch without adding duplicate listeners.

#### Scenario: Initial render

- **WHEN** a page containing package components is first mounted
- **THEN** each component renders with its correct markup and client behavior is attached exactly once

#### Scenario: After a DOM patch

- **WHEN** Livewire patches the DOM following a property change
- **THEN** the component reflects the new state and its client behavior is re-attached without duplicated listeners

### Requirement: Server validation remains the source of truth

Visual validation states MUST only reflect server-side validation results. A client state MUST NOT replace, skip, or short-circuit server-side validation rules.

#### Scenario: Client state cannot bypass validation

- **WHEN** the client shows a field as valid or invalid without a server response
- **THEN** the submitted value is still validated on the server and server errors override the client rendering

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
