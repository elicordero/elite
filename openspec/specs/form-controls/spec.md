# form-controls Specification

## Purpose
Defines the controls that hold a value — input, textarea, select, checkbox, switch and radio group — and how each one binds to Livewire and exposes its state to the browser and assistive tech.

## Requirements

### Requirement: Each control is a native element

Input, textarea, select, checkbox, switch and radio group MUST render their real native element, so keyboard handling, form submission and assistive semantics come from the platform rather than a re-implementation. A switch renders a checkbox input, never a styled container.

#### Scenario: Value controls render their element

- **WHEN** an input, textarea or select control is rendered
- **THEN** the output is a real `<input>`, `<textarea>` or `<select>` element, never a styled stand-in

#### Scenario: Toggle controls render checkbox and radio inputs

- **WHEN** a checkbox, switch or radio item is rendered
- **THEN** each renders a real `<input type="checkbox">` or `<input type="radio">` element

### Requirement: Model binding targets the control

The `wire:model` attribute MUST appear verbatim on the real control element for every control, never on a surrounding wrapper, so binding targets the element the user interacts with.

#### Scenario: Binding sits on the element

- **WHEN** a control is rendered with `wire:model="email"`
- **THEN** `wire:model="email"` appears on the `<input>`, `<textarea>`, `<select>` or checkbox element itself

#### Scenario: No wrapper carries the binding

- **WHEN** a control is rendered with a label or description wrapper
- **THEN** no wrapper element carries the `wire:model` attribute

### Requirement: Size steps apply where declared

Input and Select accept `size` values `xs`, `sm` and `base`; when omitted the control renders at `base`. Controls that do not declare a size dimension MUST NOT accept `size`.

#### Scenario: Declared sizes map to their step

- **WHEN** an input or select is rendered with `size="xs"`, `sm` or `base`
- **THEN** the control receives the class step for that size

#### Scenario: Default is base

- **WHEN** an input or select is rendered without `size`
- **THEN** the control renders at the `base` step

### Requirement: Invalid state is derived, not only passed

When the bound property has a validation error, the control MUST be invalid even if `invalid` is not passed; an explicit `invalid` value MUST override the derived state. Invalid controls expose `aria-invalid`.

#### Scenario: Validation error marks the control invalid

- **GIVEN** a control bound to a property that failed server-side validation
- **WHEN** the control is rendered without an explicit `invalid` prop
- **THEN** the control is invalid and carries `aria-invalid="true"`

#### Scenario: Explicit invalid wins

- **GIVEN** a control whose bound property has no validation error
- **WHEN** the control is rendered with `invalid`
- **THEN** the control is invalid and carries `aria-invalid="true"`

### Requirement: Disabled and readonly are distinct

`disabled` MUST prevent interaction and exclude the control's value from submission; `readonly` MUST prevent editing while keeping the value submitted. The two states MUST NOT be interchangeable.

#### Scenario: Disabled blocks interaction and submission

- **WHEN** a control is rendered with `disabled`
- **THEN** it cannot be focused or edited and its value is not submitted with the form

#### Scenario: Readonly blocks editing but keeps the value

- **WHEN** a control is rendered with `readonly`
- **THEN** its value cannot be edited but is still submitted with the form

### Requirement: Shorthand label and description compose a field

Passing `label` or `description` MUST make the control render its own label and description wired to the control by id. When neither is passed, the control renders no wrapper and the caller composes the field.

#### Scenario: Shorthand renders a wired field

- **WHEN** a control is rendered with `label` and/or `description`
- **THEN** the control renders its own label and description associated to the control by id

#### Scenario: No shorthand means no wrapper

- **WHEN** a control is rendered without `label` or `description`
- **THEN** no label or description wrapper is rendered and the caller composes the field

### Requirement: The label associates with the control

A control's label MUST associate with the control through the control's id, so clicking the label focuses a text control or toggles a checkbox, switch or radio.

#### Scenario: Label targets the control id

- **WHEN** the label of a control is clicked
- **THEN** focus moves to the control, or a checkbox, switch or radio is toggled, using an association that matches the control's id

### Requirement: Checkbox indeterminate is a distinct tri-state

`indeterminate` MUST render a third visual state distinct from checked and unchecked, exposed to assistive tech as a mixed state.

#### Scenario: Indeterminate is visually distinct

- **GIVEN** a checkbox rendered with `indeterminate`
- **WHEN** the checkbox is displayed
- **THEN** it shows a state distinct from both checked and unchecked and exposes that mixed state to assistive tech

### Requirement: Switch exposes switch semantics

A switch MUST be a checkbox input with `role="switch"`, its checked state carried by the native control instead of a rendered `aria-checked` that could go stale, and MUST toggle on Space like a checkbox.

#### Scenario: Switch announces its state

- **WHEN** a switch is rendered in a given checked state
- **THEN** it carries `role="switch"` and the checked state assistive tech reads matches that state

#### Scenario: Keyboard toggles the switch

- **WHEN** the switch has focus and the user presses Space
- **THEN** its checked state toggles and assistive tech reflects the new state

### Requirement: Radio group is a single-choice set

Radio group items MUST share one name, selecting one MUST deselect the others, and the group MUST report the selected value through the bound property. Exactly one item can be selected.

#### Scenario: Selecting one deselects the rest

- **WHEN** one radio item in a group is selected
- **THEN** every other item in that group is deselected

#### Scenario: Selected value binds the group

- **GIVEN** a group bound with `wire:model`
- **WHEN** the user selects an item
- **THEN** the bound property receives that item's `value`

### Requirement: Select rejects custom-widget variants

Select MUST accept only the native element; `variant="listbox"` and `variant="combobox"` MUST raise an error naming the allowed values instead of degrading.

#### Scenario: Custom-widget variants fail loudly

- **WHEN** a select is rendered with `variant="listbox"` or `variant="combobox"`
- **THEN** an error is raised naming the allowed values and no control is rendered

### Requirement: Select supports multiple

`multiple` MUST render a multi-select whose bound value is an array of the selected option values.

#### Scenario: Multiple binds an array

- **WHEN** a select is rendered with `multiple`
- **THEN** it renders a multi-select and its bound value is an array

#### Scenario: Every selected option is submitted

- **WHEN** two options in a multiple select are selected
- **THEN** both values are present in the bound array

### Requirement: Select placeholder is not a value

`placeholder` MUST render as a disabled, non-selectable empty option that the browser stops showing once a value is selected.

#### Scenario: Placeholder is a disabled option

- **WHEN** a select is rendered with `placeholder` and no value
- **THEN** the placeholder appears as a disabled, non-selectable empty option

#### Scenario: Placeholder disappears after selection

- **GIVEN** a select with a placeholder
- **WHEN** a value is selected
- **THEN** the selected value is displayed instead of the placeholder

### Requirement: Textarea resize is controllable

`resize` MUST map to `vertical`, `horizontal`, `both` or `none` on the textarea, defaulting to `vertical`.

#### Scenario: Each resize value maps to its direction

- **WHEN** a textarea is rendered with `resize="vertical"`, `horizontal`, `both` or `none`
- **THEN** the textarea is resizable in exactly that direction

#### Scenario: Default is vertical

- **WHEN** a textarea is rendered without `resize`
- **THEN** it is resizable vertically only

### Requirement: Required is announced

A required control or a label marked `required` MUST expose `aria-required` and a visible required indicator that does not rely on color alone.

#### Scenario: Required is announced to assistive tech

- **WHEN** a control is required or its label is rendered with `required`
- **THEN** the control carries `aria-required` and shows a visible required indicator

### Requirement: A password control can be revealed

A password input that opts in MUST render a control that switches the field between masked and visible text in the browser, without submitting the form or issuing a request.

#### Scenario: Revealing keeps the value and the binding

- **WHEN** the user activates the toggle on a password input bound with `wire:model`
- **THEN** the text becomes visible, the value is unchanged and no request is sent

#### Scenario: The toggle never submits

- **WHEN** the toggle is activated inside a form
- **THEN** the form is not submitted, because the control is a non-submitting button

### Requirement: The toggle is named and stateful

The toggle MUST expose its pressed state to assistive tech and MUST carry a label that describes the action in the active locale.

#### Scenario: The label reflects the state

- **WHEN** the field is masked and then revealed
- **THEN** the toggle's label switches from the "show" string to the "hide" string and its pressed state flips

#### Scenario: Labels exist in both locales

- **WHEN** the locale is English or Spanish
- **THEN** both the show and hide strings resolve in that locale

### Requirement: The toggle only appears where it applies

The control MUST render only for a password input that opts in, and MUST NOT appear for other input types or when the opt-in is absent.

#### Scenario: A non-password input has no toggle

- **WHEN** an input of another type opts in
- **THEN** no toggle is rendered

#### Scenario: A password input without the opt-in has no toggle

- **WHEN** a password input is rendered without opting in
- **THEN** no toggle is rendered
