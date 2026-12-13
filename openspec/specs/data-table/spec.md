# data-table Specification

## Purpose
Defines the server-driven Data Table — a native table whose column definitions, alignment, stickiness, sort state, empty and loading states come from the host, with sorting expressed as an event rather than a client-side reorder.

## Requirements

### Requirement: The table uses native semantics

The table MUST render as a native table element with header cells and body rows, and MUST NOT take the grid role.

#### Scenario: Native table structure

- **WHEN** a table is rendered
- **THEN** it is a native table element with header cells and body rows, and the grid role is not assigned

### Requirement: Sortable headers expose sort state

A sortable column MUST render a button inside its header cell and the header MUST carry `aria-sort` set to ascending, descending or none; at most one header MAY carry an ordering at a time.

#### Scenario: Sortable header renders a sort control

- **WHEN** a sortable column is rendered
- **THEN** its header cell holds a button and carries `aria-sort` set to ascending, descending or none

#### Scenario: Only one header reports an ordering

- **WHEN** a table is sorted
- **THEN** exactly one header carries ascending or descending and every other header reports none

### Requirement: Sorting is a server event

Activating a sortable header MUST dispatch a sort event carrying the column and the next direction, and the component MUST NOT reorder rows itself.

#### Scenario: Activating a header dispatches a sort event

- **WHEN** a sortable header is activated
- **THEN** a sort event carrying the column and the next direction is dispatched and no client-side reordering occurs

### Requirement: Direction toggles

Activating the same column again MUST flip its direction, and activating a different column MUST start it ascending.

#### Scenario: Direction follows the activated column

- **WHEN** a sortable header is activated
- **THEN** the same column flips direction and a different column starts ascending

### Requirement: Columns declare their alignment and stickiness

A column's declared alignment MUST apply to its header and its cells, and a sticky column MUST remain visible when the body scrolls horizontally.

#### Scenario: Alignment applies to the whole column

- **WHEN** a column declares an alignment
- **THEN** its header and its cells share that alignment

#### Scenario: Sticky column stays visible

- **WHEN** the body scrolls horizontally
- **THEN** a sticky column remains visible

### Requirement: Rows and cells compose

Rows MUST render in the order given and cells MUST render in column order, and a row without cells MUST render nothing.

#### Scenario: Rows and cells keep their order

- **WHEN** rows and cells are given to the table
- **THEN** rows render in order, cells render in column order, and a row without cells renders nothing

### Requirement: Empty state is explicit

When there are no rows, the empty slot MUST render inside the table body area and the header MUST remain.

#### Scenario: Empty table keeps its header

- **WHEN** the table has no rows
- **THEN** the empty slot renders inside the table body area and the header remains

### Requirement: Loading state is announced

While `loading` is set the table MUST expose a busy state and MUST NOT remove existing rows.

#### Scenario: Loading marks the table busy

- **WHEN** the table is loading
- **THEN** it exposes a busy state and its existing rows remain

### Requirement: Pagination is the host's concern

The table MUST render only the rows it is given and MUST NOT render pagination controls.

#### Scenario: The table renders only its rows

- **WHEN** the table is rendered
- **THEN** it renders only the rows it is given and no pagination controls
