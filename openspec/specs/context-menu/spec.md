# context-menu Specification

## Purpose
Defines the Context Menu: a trigger area that opens a pointer-anchored menu. The menu itself reuses the established menu contract — roles, keyboard movement, dismissal and item semantics — so only the anchor and the opening gesture differ.

## Requirements

### Requirement: Right click opens the menu at the pointer

A right click inside the trigger area MUST open the menu positioned at the pointer coordinates, not at the trigger element's origin.

#### Scenario: The panel appears where the pointer is

- **WHEN** the user right-clicks at a point inside the trigger area
- **THEN** the menu opens with its origin at those pointer coordinates rather than at the element's corner

### Requirement: The menu is placed in the top layer

The menu panel MUST be a popover element, so an ancestor's overflow clipping MUST NOT cut it off.

#### Scenario: A clipped ancestor does not clip the menu

- **WHEN** the trigger area sits inside an ancestor that hides overflow and the menu opens
- **THEN** the full panel is visible, escaping the ancestor's clipping

### Requirement: The menu is clamped to the viewport

When the pointer is near an edge, the panel MUST be shifted so that it stays fully inside the viewport.

#### Scenario: A right-click near the edge stays visible

- **WHEN** the user right-clicks near the right or bottom edge of the viewport
- **THEN** the panel is repositioned to remain entirely visible instead of overflowing the edge

### Requirement: Keyboard opens the menu

The context-menu key and Shift+F10 MUST open the menu for the focused trigger area, anchored to the element rather than to a pointer position.

#### Scenario: The keyboard opens it at the element

- **WHEN** the trigger area has focus and the user presses the context-menu key or Shift+F10
- **THEN** the menu opens anchored to the element and the first item receives focus

### Requirement: The menu behaves like a menu

The panel MUST carry the menu role and its items the menuitem role.

#### Scenario: Roles follow the menu contract

- **WHEN** the menu opens
- **THEN** the panel is a menu and each item is a menuitem

### Requirement: Focus enters the menu on open

Opening the menu MUST move focus to its first item.

#### Scenario: The first item receives focus

- **WHEN** the menu opens
- **THEN** focus is on the first menuitem

### Requirement: Keyboard navigation follows the menu contract

Arrows MUST move between items with wrap at the ends, and Home and End MUST jump to the first and last item.

#### Scenario: Arrows and Home/End move focus

- **WHEN** the menu is open and the user presses an arrow, Home or End
- **THEN** focus moves to the next, previous, first or last item, wrapping at the ends

### Requirement: Escape closes and restores focus

Escape MUST close the menu and return focus to the trigger area.

#### Scenario: Escape returns focus to the area

- **WHEN** the menu is open and the user presses Escape
- **THEN** the menu closes and the trigger area regains focus

### Requirement: Outside click and scroll dismiss

A click outside the panel MUST close the menu, and scrolling the page MUST also close it.

#### Scenario: An outside click dismisses

- **WHEN** the menu is open and the user clicks outside the panel
- **THEN** the menu closes

#### Scenario: Scrolling dismisses

- **WHEN** the menu is open and the page scrolls
- **THEN** the menu closes rather than drifting away from its point

### Requirement: Items are links or actions

An item with a destination MUST render as a link; an item without one MUST render as an action that runs the caller's handler.

#### Scenario: A destination renders a link

- **WHEN** an item is rendered with a destination
- **THEN** it renders as a link to that destination

#### Scenario: No destination renders an action

- **WHEN** an item is rendered without a destination
- **THEN** it renders as an element that triggers the caller's handler

### Requirement: The panel survives a server re-render

The panel's content MUST be excluded from DOM morphing, so an open menu is not overwritten by a server re-render.

#### Scenario: A re-render leaves the open menu intact

- **WHEN** the server re-renders the trigger area while the menu is open
- **THEN** the open panel keeps its content and its pointer position
