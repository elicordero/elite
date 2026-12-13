# Spec Delta

## ADDED Requirements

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
