# Spec Delta

## ADDED Requirements

### Requirement: Every interactive widget is registered by name once

The combobox, calendar, sidebar and context-menu widgets MUST follow the existing single-registration rule, each registering under its own name, and a duplicate inclusion of the runtime MUST register nothing new for them.

#### Scenario: New widgets register under their names

- **WHEN** the runtime initialises
- **THEN** the combobox, calendar, sidebar and context-menu widgets are each registered once under their own name

#### Scenario: Duplicate inclusion adds nothing

- **WHEN** the runtime is included a second time
- **THEN** no duplicate registration is created for any of the new widgets

### Requirement: The runtime keeps owning no Alpine

No shipped script MUST import or start Alpine; the new widgets MUST only register factories against the host's existing instance.

#### Scenario: New widgets register factories only

- **WHEN** the shipped runtime is inspected
- **THEN** it contains no Alpine import or start, and the new widgets exist only as registered factories

### Requirement: Pointer-positioned surfaces survive re-rendering

A surface positioned from a pointer event MUST be ignored by DOM morphing, so an open menu keeps its coordinates and stays open across a server update.

#### Scenario: Server update leaves the open menu alone

- **WHEN** an open pointer-positioned menu is on screen and the server re-renders the page
- **THEN** the morphing skips that surface, leaving its position and open state intact

### Requirement: Teardown covers the new widgets

Removing a widget's element MUST remove its listeners, including any document-level listeners added for dismissal.

#### Scenario: Dismissal listeners leave with the widget

- **WHEN** a new widget's element is removed from the page
- **THEN** its listeners are removed, including the document-level listeners it added for dismissal
