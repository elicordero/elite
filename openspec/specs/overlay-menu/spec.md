# overlay-menu Specification

## Purpose
Defines the Dropdown Menu: a trigger that opens a menu of actions, with menu semantics, roving focus, keyboard navigation, selection and dismissal.

## Requirements

### Requirement: The trigger is a menu button

The trigger MUST carry the menu popup hint and an expanded state that flips between true and false as the menu opens and closes.

#### Scenario: Trigger announces a menu popup

- **WHEN** the trigger is rendered
- **THEN** it carries the menu popup hint that tells assistive tech it opens a menu

#### Scenario: Expanded state follows the menu

- **WHEN** the menu opens or closes
- **THEN** the trigger's expanded state is true while open and false while closed

### Requirement: The panel is a menu

The panel MUST carry the menu role and contain menuitem items.

#### Scenario: Panel is a menu of menuitems

- **WHEN** the menu is open
- **THEN** the panel has the menu role and each item has the menuitem role

### Requirement: Opening moves focus into the menu

On open, focus MUST move to the first item; when the menu opens upwards, focus MUST move to the last item.

#### Scenario: Focus lands on the first item

- **WHEN** the menu opens below its trigger
- **THEN** the first item receives focus

#### Scenario: Upward opening focuses the last item

- **WHEN** the menu opens with its panel above the trigger
- **THEN** the last item receives focus

### Requirement: Arrow keys move between items

Down and Up MUST move focus forward and backward and wrap at the ends; Home and End MUST jump to the first and last item.

#### Scenario: Vertical arrows move and wrap

- **WHEN** a menu item has focus and the user presses Down or Up
- **THEN** focus moves to the next or previous item and wraps around the ends

#### Scenario: Home and End jump to the ends

- **WHEN** a menu item has focus and the user presses Home or End
- **THEN** focus jumps to the first or last item

### Requirement: Escape closes and restores focus

Escape MUST close the menu and return focus to the trigger.

#### Scenario: Escape returns focus to the trigger

- **WHEN** the menu is open and the user presses Escape
- **THEN** the menu closes and the trigger regains focus

### Requirement: Tab leaves the menu

Tab MUST close the menu rather than trapping focus.

#### Scenario: Tab dismisses without trapping

- **WHEN** the menu is open and the user presses Tab
- **THEN** the menu closes and focus moves on to the next tabbable element

### Requirement: Disabled items are skipped

A disabled item MUST be announced as disabled and MUST NOT be activatable or reachable by arrow navigation.

#### Scenario: Disabled item is inert

- **WHEN** a menu item is disabled
- **THEN** it is announced as disabled, cannot be activated, and arrow navigation skips it

### Requirement: Items can be links or actions

An item with `href` MUST render as a link; an item without `href` MUST render as a button-like element that runs an action.

#### Scenario: An item with href is a link

- **WHEN** an item is rendered with `href`
- **THEN** it renders as a link to that destination

#### Scenario: An item without href is an action

- **WHEN** an item is rendered without `href`
- **THEN** it renders as a button-like element that triggers the caller's action

### Requirement: Selecting an item closes the menu

Activating an item MUST close the panel and run the caller's handler.

#### Scenario: Activation closes and runs the action

- **WHEN** the user activates a menu item
- **THEN** the menu closes and the caller's handler runs

### Requirement: Placement is a property of the panel

`position` and `align` MUST map each combination to a distinct placement of the panel relative to the trigger, defaulting to bottom with start alignment.

#### Scenario: Each position and align maps to a placement

- **WHEN** the menu is rendered with any `position` and `align` value
- **THEN** the panel receives the distinct placement for that combination

#### Scenario: Default is bottom start

- **WHEN** the menu is rendered without `position` or `align`
- **THEN** the panel is placed below the trigger, aligned to its start

### Requirement: Outside click closes the menu

A click outside the menu MUST dismiss it.

#### Scenario: Clicking outside dismisses

- **WHEN** the menu is open and the user clicks outside the panel and trigger
- **THEN** the menu closes

### Requirement: The menu is anchored to its trigger

The panel MUST render inside the trigger's relative container so it stays anchored to the trigger without portal coordinates.

#### Scenario: Panel sits within the trigger container

- **WHEN** the menu is rendered
- **THEN** the panel is a descendant of the same relative container that holds the trigger

### Requirement: Items can carry an icon and be grouped

A menu item MUST accept an optional leading icon that is hidden from assistive tech, and the menu MUST support a separator element that divides groups of items without being focusable.

#### Scenario: Item icon renders before the label

- **WHEN** a menu item declares an icon
- **THEN** the icon renders before the item label and is hidden from assistive tech

#### Scenario: Separators are not focusable

- **WHEN** the menu contains a separator between items
- **THEN** the separator renders a divider and arrow navigation skips it
