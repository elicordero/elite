# navigation Specification

## Purpose
Defines the Sidebar — a layout region with collapsible and responsive states, active-item marking and nested navigation lists, guaranteed never to trap focus or lock page scroll.

## Requirements

### Requirement: The sidebar is a landmark region

The sidebar MUST render as an aside region and MUST NOT take the dialog or modal role.

#### Scenario: Sidebar is a landmark, not a dialog

- **WHEN** a sidebar is rendered
- **THEN** it is an aside region and carries neither the dialog nor the modal role

### Requirement: It never traps focus or locks scroll

Opening or collapsing the sidebar MUST leave the rest of the page interactive and scrollable.

#### Scenario: The page stays interactive

- **WHEN** the sidebar is opened or collapsed
- **THEN** the rest of the page remains interactive

#### Scenario: The page stays scrollable

- **WHEN** the sidebar is open
- **THEN** page scroll remains available

### Requirement: Collapsing is a client state

With `collapsible` enabled, a control MUST toggle a collapsed presentation and the state MUST be reflected on the element for styling.

#### Scenario: The control toggles collapse

- **WHEN** `collapsible` is enabled and the control is activated
- **THEN** the sidebar switches to a collapsed presentation and the state is reflected on the element

### Requirement: Mobile mode changes presentation at the breakpoint

With `collapsible="mobile"` the sidebar MUST render expanded above the breakpoint and collapsed below it.

#### Scenario: Mobile mode follows the breakpoint

- **WHEN** `collapsible` is set to mobile
- **THEN** the sidebar renders expanded above the breakpoint and collapsed below it

### Requirement: The active item is marked

The current item MUST carry `aria-current="page"` and no other item MAY carry it.

#### Scenario: The current item is marked

- **WHEN** an item is the current one
- **THEN** that item carries `aria-current` set to page

#### Scenario: No other item is marked

- **WHEN** an item is the current one
- **THEN** no other item carries `aria-current` set to page

### Requirement: Items are links

An item with a destination MUST render an anchor with an href.

#### Scenario: Destination items are anchors

- **WHEN** an item has a destination
- **THEN** it renders as an anchor carrying an href

### Requirement: Persisting the collapsed state is the host's choice

The component MUST NOT write cookies or local storage.

#### Scenario: Nothing is persisted

- **WHEN** the collapsed state changes
- **THEN** the component writes no cookie and no local storage

### Requirement: Sticky keeps the sidebar in view

With `sticky` set, the region MUST remain visible while the content scrolls.

#### Scenario: Sticky sidebar stays in view

- **WHEN** `sticky` is set and the content scrolls
- **THEN** the sidebar region remains visible

### Requirement: Nested navigation is a list

The nav MUST render its items as a list, and a group MUST render as a nested list with its own label.

#### Scenario: Items and groups form lists

- **WHEN** navigation is rendered
- **THEN** items form a list and a group renders as a nested list with its own label
