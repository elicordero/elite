# disclosure Specification

## Purpose
Defines Tabs and Accordion — the state-toggling content components — covering selection, roving focus, panel wiring and single-versus-multiple expansion.

## Requirements

### Requirement: Tabs expose the tab pattern

Tabs MUST render a tablist holding tabs and tabpanels, with every tab labelled and every panel labelled by its tab.

#### Scenario: Tabs and panels are wired

- **WHEN** a set of tabs is rendered
- **THEN** a tablist holds the tabs and tabpanels, each tab carries a label, and each panel is labelled by its tab

### Requirement: Exactly one tab is selected

Exactly one tab MUST carry the selected state; every other tab MUST NOT.

#### Scenario: Only the selected tab is selected

- **WHEN** the tabs are rendered
- **THEN** exactly one tab carries the selected state and the others do not

### Requirement: Only the selected tab is tabbable

The selected tab MUST be in the tab order with a tab index of 0; every other tab MUST be removed with a tab index of -1.

#### Scenario: Roving tabindex marks one tab

- **WHEN** the tabs are rendered
- **THEN** the selected tab has a tab index of 0 and every other tab has a tab index of -1

### Requirement: Arrow keys move and activate

Left and Right MUST move and activate tabs in horizontal mode; Up and Down MUST do the same when vertical, wrapping at the ends.

#### Scenario: Horizontal arrows move and activate

- **WHEN** focus is in a horizontal tablist and the user presses Left or Right
- **THEN** focus moves to the previous or next tab, wrapping at the ends, and that tab becomes selected

#### Scenario: Vertical arrows move and activate

- **WHEN** focus is in a vertical tablist and the user presses Up or Down
- **THEN** focus moves to the previous or next tab, wrapping at the ends, and that tab becomes selected

### Requirement: Home and End jump to the ends

Home MUST move to the first tab and End to the last, activating it.

#### Scenario: Home and End jump to the ends

- **WHEN** focus is in a tablist and the user presses Home or End
- **THEN** focus moves to the first or last tab and it becomes selected

### Requirement: Disabled tabs are skipped

A disabled tab MUST be announced as disabled and MUST NOT be activatable by keyboard navigation.

#### Scenario: Disabled tabs are inert

- **WHEN** a tab is disabled
- **THEN** it is announced as disabled and keyboard navigation does not activate it

### Requirement: The panel is focusable when it has no focusable content

A tabpanel MUST carry a tab index of 0 when it holds no focusable content, and MUST NOT otherwise.

#### Scenario: Empty panel is focusable

- **WHEN** a tabpanel has no focusable content
- **THEN** the panel carries a tab index of 0

#### Scenario: Panel with content is not a tab stop

- **WHEN** a tabpanel contains focusable content
- **THEN** the panel does not carry a tab index of 0

### Requirement: The selected tab can be set by the server

An event carrying a tab name MUST select the tab with that name, without model binding on the selection.

#### Scenario: An event selects a tab

- **WHEN** an event carrying a tab name is received
- **THEN** the tab with that name becomes selected

### Requirement: Accordion items are native disclosures

Each accordion item MUST be a details element whose summary carries the heading.

#### Scenario: Items are details and summaries

- **WHEN** an accordion is rendered
- **THEN** each item is a details element with a summary heading

### Requirement: Expansion state is exposed

Each summary MUST report its expanded or collapsed state, and the item MUST toggle on Enter and Space through native disclosure behaviour, asserted on the markup.

#### Scenario: Summary exposes expansion

- **WHEN** an accordion item is rendered
- **THEN** its summary reports the expanded or collapsed state in the markup

#### Scenario: Keyboard toggles disclosure

- **WHEN** a summary has focus and the user presses Enter or Space
- **THEN** the item toggles between expanded and collapsed

### Requirement: Exclusive mode keeps one item open

With `exclusive`, opening one item MUST close the others; without it, several items MUST be able to stay open.

#### Scenario: Exclusive keeps one open

- **GIVEN** an accordion rendered with `exclusive`
- **WHEN** an item is opened
- **THEN** every other open item closes

#### Scenario: Non-exclusive allows several

- **GIVEN** an accordion rendered without `exclusive`
- **WHEN** an item is opened
- **THEN** other open items stay open

### Requirement: Disabled items cannot be expanded

A disabled item MUST render as non-interactive and MUST NOT be expandable.

#### Scenario: Disabled item is non-interactive

- **WHEN** an accordion item is disabled
- **THEN** it renders as non-interactive and cannot be expanded

### Requirement: Initial expansion is honoured

An item rendered with `expanded` MUST start open.

#### Scenario: Expanded item starts open

- **WHEN** an accordion item is rendered with `expanded`
- **THEN** it starts open
