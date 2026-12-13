# client-runtime Specification

## Purpose
Defines the shared browser contract every interactive component relies on: registration, teardown, scroll lock, motion preference and graceful degradation.

## Requirements

### Requirement: The package never starts or ships Alpine

The package MUST NOT import or start Alpine; it MUST only add widget registrations against the host's existing instance.

#### Scenario: Runtime adds registrations only

- **WHEN** the runtime loads
- **THEN** it registers widgets without importing or starting Alpine

### Requirement: Registrations happen once, at init

Every widget registration MUST occur inside the init hook, and a second inclusion of the runtime MUST register nothing new.

#### Scenario: One registration pass

- **WHEN** the runtime initialises
- **THEN** every widget registers inside the init hook

#### Scenario: Second inclusion is a no-op

- **WHEN** the runtime is included a second time
- **THEN** no new registrations occur

### Requirement: Widgets clean up after themselves

When a widget's element is replaced, its listeners MUST be removed and MUST NOT leave duplicate handlers behind.

#### Scenario: Teardown removes listeners

- **WHEN** a widget's element is replaced
- **THEN** its listeners are removed and no duplicate handlers remain

### Requirement: No global listeners leak

Document-level listeners MUST be added and removed with the lifecycle of the widget that owns them.

#### Scenario: Global listeners follow the widget

- **WHEN** a widget that binds a document-level listener is destroyed
- **THEN** that listener is removed

### Requirement: Modal scrolling is locked while any modal is open

Opening a modal MUST lock page scrolling, and nested opens MUST keep the lock until the last modal closes.

#### Scenario: Nested modals count

- **WHEN** two modals open and then one closes
- **THEN** the page remains locked until the last modal closes

### Requirement: Motion respects the user's preference

Overlay transitions MUST be disabled when the user prefers reduced motion.

#### Scenario: Reduced motion drops transitions

- **WHEN** the user prefers reduced motion
- **THEN** overlay transitions are disabled

### Requirement: Without the runtime, components degrade predictably

The documentation MUST name which components work without the runtime (native disclosure and hover tooltip) and which do not (modal and tabs), and no component MUST render broken markup without it.

#### Scenario: Degradation is documented

- **WHEN** a component is documented
- **THEN** it states whether it works without the runtime or not

#### Scenario: Missing runtime leaves valid markup

- **WHEN** a component renders without the runtime present
- **THEN** its markup stays valid and does not break in the runtime's absence

### Requirement: Runtime behavior is not asserted in PHP

The suite MUST prove the runtime's source contract (no Alpine import or start, init-scoped registration) and the rendered markup wiring; browser-only behaviour MUST be documented as a limitation rather than asserted in PHP.

#### Scenario: Suite proves the source contract

- **WHEN** the suite runs
- **THEN** it asserts the runtime never imports or starts Alpine and registers only inside the init hook

#### Scenario: Browser-only behaviour is named

- **WHEN** a behaviour can only be proven in a real browser
- **THEN** it is documented as a limitation instead of being claimed as tested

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

### Requirement: Panels animate through their runtime transitions

A panel shown or hidden by the client runtime MUST apply entrance and exit transition classes, so it appears and disappears with the motion contract rather than toggling instantly.

#### Scenario: A dropdown panel animates both ways

- **WHEN** a dropdown opens and then closes
- **THEN** the panel receives entrance classes on open and exit classes on close

#### Scenario: Reduced motion collapses panel transitions

- **WHEN** the user prefers reduced motion
- **THEN** the panel opens and closes without a visible transition
