# otp Specification

## Purpose
Defines the one-time-code input: a single field that bounds, constrains and reports a short code across autofill, paste and completion.

## Requirements

### Requirement: One field, one value

A single input element MUST hold the whole code, and its value MUST be the concatenated characters.

#### Scenario: The code lives in one field

- **WHEN** the component renders
- **THEN** one input element holds the entire code and its value is the concatenated characters

### Requirement: Autofill is enabled

The input MUST advertise one-time-code autocomplete, and the numeric mode MUST advertise a numeric input mode.

#### Scenario: Autofill hints are present

- **WHEN** the component renders
- **THEN** the input advertises one-time-code autocomplete and, in numeric mode, a numeric input mode

### Requirement: Input is constrained by mode

Numeric mode MUST accept digits only, alpha mode letters only, and alphanumeric mode both; rejected characters MUST be ignored without breaking the field.

#### Scenario: Rejected characters are ignored

- **WHEN** the user types a character outside the current mode
- **THEN** the character is rejected and the existing value is unchanged

#### Scenario: Accepted characters are kept

- **WHEN** the user types a character allowed by the current mode
- **THEN** the character is kept and the value grows by it

### Requirement: Length bounds the value

The field MUST accept at most the configured length in characters and MUST report completion only at exactly that length.

#### Scenario: Length is bounded

- **WHEN** the value already holds the configured number of characters
- **THEN** further characters are rejected and completion is reported only at exactly that length

### Requirement: Paste fills the field

Pasting a full code MUST set the value in one step.

#### Scenario: Paste sets the whole value

- **WHEN** the user pastes a code into the field
- **THEN** the value is replaced in one step with the pasted characters allowed by the mode and length

### Requirement: Completion is reported

A completion event MUST fire once the value reaches the full length, and the submit option MUST submit the surrounding form when enabled.

#### Scenario: Completion fires at full length

- **WHEN** the value reaches the configured length
- **THEN** a completion event fires once

#### Scenario: Submit submits the form

- **WHEN** the value reaches the configured length and submit is enabled
- **THEN** the surrounding form is submitted

### Requirement: Private mode masks the characters

When private mode is set, the field MUST render as a password-style input.

#### Scenario: Private masks input

- **WHEN** the component renders with private mode enabled
- **THEN** the field renders as a password-style input that masks its characters

### Requirement: Invalid and disabled are announced

Invalid state and disabled state MUST reach assistive tech.

#### Scenario: States are exposed

- **WHEN** the component is invalid or disabled
- **THEN** the invalid state and the disabled state are announced to assistive tech
