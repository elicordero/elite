# calendar Specification

## Purpose
Defines the date surfaces: the Calendar month grid and the Date Picker composed from it. The month, its weekday names, its locale labels and its disabled states are rendered on the server; the client only moves between days and months. Values are date-only strings, with no time or timezone conversion.

## Requirements

### Requirement: The grid is rendered on the server

A month MUST be rendered as a table of weeks with weekday headers, so that a complete month is visible without any client-side date computation.

#### Scenario: A month arrives complete from the server

- **WHEN** the calendar is rendered for a month
- **THEN** the response contains the rows for that month's weeks and the weekday header row, with no client work needed to see the dates

### Requirement: Weekday headers follow the start day

The first column MUST be the day named by `start-day`, and `start-day` MUST default to Monday when not provided.

#### Scenario: Sunday start moves the first column

- **WHEN** the calendar is rendered with `start-day` set to Sunday
- **THEN** the first column of the grid is Sunday and the week begins there

#### Scenario: Monday is the default start

- **WHEN** the calendar is rendered without `start-day`
- **THEN** the first column of the grid is Monday

### Requirement: Month and weekday names follow the locale

Month names and weekday header labels MUST be rendered in the language of `locale`.

#### Scenario: The same month renders localized names

- **WHEN** the calendar is rendered for the same month under two different locales
- **THEN** the month name and the weekday headers appear in each locale's language

### Requirement: Navigation moves between months

Previous and next controls MUST change the rendered month and its year when the month crosses a year boundary.

#### Scenario: Next moves one month forward

- **WHEN** `navigation` is enabled and the user activates the next control
- **THEN** the grid renders the following month, and the year advances when the month was December

### Requirement: Out-of-range dates are not selectable

A date before `min` or after `max` MUST be marked unavailable and MUST NOT become the selected value.

#### Scenario: Dates before the minimum are unavailable

- **WHEN** the calendar is rendered with `min` and the grid includes days earlier than it
- **THEN** those days are marked unavailable and cannot be selected

#### Scenario: Dates after the maximum are unavailable

- **WHEN** the calendar is rendered with `max` and the grid includes days later than it
- **THEN** those days are marked unavailable and cannot be selected

### Requirement: Explicitly unavailable dates are not selectable

A date listed in `unavailable` MUST be marked unavailable and MUST NOT become the selected value.

#### Scenario: A listed date cannot be chosen

- **WHEN** the calendar is rendered with `unavailable` containing a day visible in the grid
- **THEN** that day is marked unavailable and selecting it leaves the value unchanged

### Requirement: Selecting a day yields a date-only value

Selecting a day MUST produce a `Y-m-d` string, with no time component and no timezone conversion.

#### Scenario: The value has no time

- **WHEN** the user selects a day
- **THEN** the bound value is the date formatted as `Y-m-d`, identical regardless of the viewer's timezone

### Requirement: Today can be marked

When `with-today` is enabled, the current day MUST be visually distinguished from the other days in the grid.

#### Scenario: Today is distinguished

- **WHEN** the calendar is rendered with `with-today` and the current day is visible in the month
- **THEN** the current day's cell carries a distinct marker that no other day receives

### Requirement: The grid is keyboard navigable

Arrow keys MUST move focus between days, Home and End MUST move within the current week, PageUp and PageDown MUST change the month, and only the focused day MUST be a tab stop.

#### Scenario: The grid behaves as a single tab stop

- **WHEN** keyboard focus enters the grid
- **THEN** only the focused day is in the tab order, arrows move between days, Home and End move within the week, and PageUp/PageDown change the month

### Requirement: The picker composes the calendar

The Date Picker MUST render an input reflecting the value, a trigger that opens the calendar in a non-modal popover, and MUST close that popover when a day is selected.

#### Scenario: The trigger opens the calendar without trapping focus

- **WHEN** the user activates the picker's trigger
- **THEN** the calendar opens in a non-modal popover and focus is not trapped inside it

#### Scenario: Choosing a day closes the calendar

- **WHEN** the user selects a day in the open calendar
- **THEN** the value updates, the input reflects it, and the popover closes

### Requirement: The picker input is not free text

The picker's input MUST be read-only, so the value changes only through the calendar.

#### Scenario: Typing cannot invent a value

- **WHEN** the user types into the picker's input
- **THEN** the input is read-only and the value stays as last chosen through the calendar
