# combobox Specification

## Purpose
Defines filtered selection: a Combobox that narrows options as the user types, and the Command palette built on the same filtered-list contract.

## Requirements

### Requirement: The input is a combobox

The text input MUST carry the combobox role, an expanded state, controls referencing the listbox, and an autocomplete hint reflecting filtering.

#### Scenario: Input exposes combobox attributes

- **WHEN** the component renders
- **THEN** the input has the combobox role, an expanded state, controls pointing at the listbox, and an autocomplete hint that reflects the filtering behavior

### Requirement: Focus stays in the input

The active option MUST be indicated by an active-descendant reference pointing at its id, and DOM focus MUST remain in the input.

#### Scenario: Open with an active option

- **WHEN** the list is open and an option is active
- **THEN** the active-descendant reference points at that option's id and the input keeps DOM focus

#### Scenario: No active option

- **WHEN** the list is open without an active option
- **THEN** no active-descendant reference is set and the input keeps DOM focus

### Requirement: Options are listbox options

The popup MUST be a listbox, and each option MUST carry the option role, a stable id, and a selected state on the active one.

#### Scenario: Popup lists options

- **WHEN** the popup renders
- **THEN** it has the listbox role and each option has the option role, a stable id, and a selected state that is true only for the active option

### Requirement: Typing filters the options

The visible options MUST narrow to those matching the query by label or keywords, and the active option MUST reset to the first match.

#### Scenario: Query narrows and resets

- **WHEN** the user types a query into the input
- **THEN** only options whose label or keywords match remain visible and the active option resets to the first match

### Requirement: An empty result is announced

When nothing matches, the empty text MUST render and no option MUST be active.

#### Scenario: No match shows the empty text

- **WHEN** the query matches no option
- **THEN** the empty text renders (default "No results found") and no option is active

### Requirement: Keyboard drives selection

Down and Up MUST move the active option with wrap, Enter MUST select the active option, Escape MUST close and clear the active option, and Tab MUST close without trapping focus.

#### Scenario: Arrows move and wrap

- **WHEN** the list is open and the user presses Down or Up
- **THEN** the active option moves forward or backward and wraps at the ends

#### Scenario: Enter selects and Escape or Tab closes

- **WHEN** the user presses Enter, Escape, or Tab while the list is open
- **THEN** Enter selects the active option, Escape closes and clears the active option, and Tab closes without trapping focus

### Requirement: Selecting an option updates the value

Selecting an option MUST write its value to the bound property and the input MUST show its label.

#### Scenario: Selection writes the value and label

- **WHEN** the user selects an option
- **THEN** the option's value reaches the bound property and the input displays the option's label

### Requirement: Disabled options are skipped

A disabled option MUST NOT become active and MUST be announced as disabled.

#### Scenario: Disabled option is inert

- **WHEN** an option is disabled
- **THEN** it cannot become active and is announced as disabled

### Requirement: Server search is opt-in, never automatic

Filtering MUST run client-side over the rendered options, and the component MUST issue no requests itself.

#### Scenario: Filtering is local

- **WHEN** the user types a query
- **THEN** filtering applies to the rendered options only and the component issues no request, though a host may re-render options from the server

### Requirement: Command is a combobox over actions

The command input MUST filter items and Enter MUST activate the active item; an item with a destination MUST render as a link and one without MUST render as a button.

#### Scenario: Input filters and Enter activates

- **WHEN** the user types into the command input and presses Enter
- **THEN** the items narrow to matches and the active item is activated

#### Scenario: Items are links or buttons

- **WHEN** an item is rendered with or without a destination
- **THEN** it renders as a link when it has a destination and as a button otherwise

### Requirement: Command reports its selection

Activating an item MUST run the caller's action and close the palette.

#### Scenario: Activation runs and closes

- **WHEN** the user activates a command item
- **THEN** the caller's action runs and the palette closes
