# form-fields Specification

## Purpose
Defines field composition and the association between a control, its label, its description and its validation error: layout variants, label association, error binding by name, and accessible announcement.

## Requirements

### Requirement: Field composes label, description and control

The Field MUST render the `label`, the `description` and the default slot in that order when each is provided, and MUST render no extra node for any that is absent.

#### Scenario: All three render in order

- **WHEN** a field is rendered with `label`, `description` and default slot content
- **THEN** the label appears before the description, and the description before the control

#### Scenario: Absent parts add nothing

- **WHEN** a field is rendered without `label` and without `description`
- **THEN** no empty label or description node appears in the output

### Requirement: Field layout variant controls arrangement

The `variant` prop MUST default to `block`, stacking the label above the control, and `inline` MUST place the label beside the control on one line.

#### Scenario: Block and inline differ in arrangement

- **WHEN** the same field renders as `block` and as `inline`
- **THEN** `block` stacks label above control, while `inline` places the label beside the control

### Requirement: The label associates with the control it wraps

The Field MUST generate one identifier shared between the label's `for` and the control's `id`, so activating the label focuses the control.

#### Scenario: Label click focuses the control

- **WHEN** a user clicks the field's label
- **THEN** focus moves to the control inside that field

### Requirement: The error binds to a Livewire property by name

The Field Error MUST read the error for its required `name` from the selected error bag, and MUST NOT render an error belonging to a different property.

#### Scenario: Matching error renders

- **WHEN** an error exists for `email` and the error is rendered with `name="email"`
- **THEN** that error message appears in the output

#### Scenario: Unrelated error is ignored

- **WHEN** an error exists for `email` and the error is rendered with a different `name`
- **THEN** no message is rendered

### Requirement: The error supports dotted field paths

With `deep` enabled, which is the default, the error MUST resolve dotted `name` paths such as nested keys; with `deep` disabled it MUST treat the name literally.

#### Scenario: Deep resolution finds the nested key

- **WHEN** an error exists for `fields.email` and the error renders with `name="fields.email"` and `deep` enabled
- **THEN** that message appears in the output

#### Scenario: Deep disabled treats the name literally

- **WHEN** an error exists for `fields.email` and the error renders with `name="fields.email"` and `deep` disabled
- **THEN** no message is rendered

### Requirement: An explicit message overrides the bag

When `message` is provided, the error MUST render that value instead of the value read from the error bag for `name`.

#### Scenario: Explicit message wins

- **WHEN** the bag holds one message for `email` and the error is rendered with `message="Use a work address"`
- **THEN** the rendered text is `Use a work address`

### Requirement: The control is marked invalid by the field's error

A control nested in a Field whose error is present MUST carry the invalid state and MUST point at the message identifier through `aria-describedby`.

#### Scenario: Invalid control references the message

- **WHEN** a control nested in a field whose `name` has an error is rendered
- **THEN** the control is marked invalid and its `aria-describedby` includes the message identifier

### Requirement: Description and error are both announced

The control MUST reference both the description identifier and the error identifier when both exist, and MUST keep only the description identifier once the error clears.

#### Scenario: Both identifiers are referenced

- **WHEN** a field has both a description and an error present
- **THEN** the control's `aria-describedby` contains the description and error identifiers

#### Scenario: Clearing the error leaves the description

- **WHEN** the error clears while the description remains
- **THEN** the control's `aria-describedby` contains only the description identifier

### Requirement: Required is visible and announced

When `required` is set, the field MUST render a visible required indicator and MUST expose `aria-required` on the control.

#### Scenario: Required is both seen and spoken

- **WHEN** a field renders with `required`
- **THEN** a visible required indicator appears and the control carries `aria-required`

### Requirement: A non-default error bag can be targeted

The `bag` prop MUST select which error bag is read, defaulting to `default`, so `bag="registration"` reads that bag instead of the default one.

#### Scenario: Named bag is read instead of the default

- **WHEN** an error exists in the `registration` bag for `email` and the error renders with `bag="registration"`
- **THEN** that message appears even though the default bag holds no error for `email`

### Requirement: No error, no empty nodes

With no matching error the error view MUST render nothing: no empty element and no stray identifier.

#### Scenario: Clean state emits nothing

- **WHEN** no error exists for the error's `name`
- **THEN** the error view produces no element and no identifier that a control could reference
