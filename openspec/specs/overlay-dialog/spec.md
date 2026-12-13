# overlay-dialog Specification

## Purpose
Defines the modal surface contract for Dialog, Sheet and Drawer: native modal rendering, exposed semantics, client-owned open state driven by events, dismissal rules, focus return, edge placement, scroll containment and composition.

## Requirements

### Requirement: A dialog is a native modal element

The surface MUST render as a native `dialog` element and open it through the modal top layer, so content behind it becomes inert. The contract asserts the element is a `dialog`; the browser, not the package, owns focus trapping.

#### Scenario: Opening uses the native modal surface

- **WHEN** a dialog is opened
- **THEN** the rendered surface is a `dialog` element shown in the modal top layer

#### Scenario: Background content is inert

- **WHEN** a dialog is open
- **THEN** content behind it renders inert rather than interactive

### Requirement: Modal semantics are exposed

A modal surface MUST expose a dialog role with an accessible name taken from its header, and a modal surface MUST carry `aria-modal`.

#### Scenario: Header names the dialog

- **WHEN** a dialog renders with header content
- **THEN** the surface exposes a dialog role whose accessible name comes from that header

#### Scenario: Modal marks itself modal

- **WHEN** a modal surface is open
- **THEN** it carries `aria-modal`

### Requirement: Open state is client-owned

The server MUST open a dialog by dispatching an event that carries the dialog name, and MUST NOT rely on a server-rendered open attribute. Only the dialog whose name matches the event opens.

#### Scenario: Event opens the matching dialog

- **WHEN** the server dispatches the open event with a dialog name
- **THEN** the dialog with that name opens

#### Scenario: Other dialogs are untouched

- **WHEN** the server dispatches the open event with one name
- **THEN** dialogs with a different name stay closed

### Requirement: Escape closes only when escapable

The `escapable` prop defaults to true. When true, Escape MUST close the dialog; when false, Escape MUST NOT close it.

#### Scenario: Escapable dialog closes on Escape

- **WHEN** an escapable dialog is open and Escape is pressed
- **THEN** the dialog closes

#### Scenario: Non-escapable dialog ignores Escape

- **WHEN** a dialog with `escapable` false is open and Escape is pressed
- **THEN** the dialog stays open

### Requirement: Backdrop dismissal is enabled by default

The `dismissible` prop defaults to true. When true, clicking outside the surface MUST close the dialog; when false, an outside click MUST leave it open.

#### Scenario: Dismissible dialog closes on outside click

- **WHEN** a dismissible dialog is open and the backdrop is clicked
- **THEN** the dialog closes

#### Scenario: Non-dismissible dialog stays open

- **WHEN** a dialog with `dismissible` false is open and the backdrop is clicked
- **THEN** the dialog stays open

### Requirement: A close control is optional

The `closable` prop defaults to true. When true the surface MUST render a labelled close control; when false it MUST render none.

#### Scenario: Closable dialog shows a close control

- **WHEN** a dialog with `closable` true renders
- **THEN** a close control with an accessible label is present

#### Scenario: Non-closable dialog has no close control

- **WHEN** a dialog with `closable` false renders
- **THEN** no close control is present

### Requirement: Closing returns focus

After a dialog closes, focus MUST return to the element that was focused before it opened — normally its trigger. The native modal surface provides this; the contract states the expectation.

#### Scenario: Trigger regains focus

- **WHEN** a dialog opened from a trigger is closed
- **THEN** that trigger is focused again

### Requirement: Sheet placement is a property of the surface

The `position` prop MUST accept `right`, `left`, `top` and `bottom`, defaulting to `right`, and each value MUST render its own edge treatment.

#### Scenario: Each position anchors to its edge

- **WHEN** sheets render with `right`, `left`, `top` and `bottom`
- **THEN** each surface attaches to its own edge

#### Scenario: Default position is right

- **WHEN** a sheet renders without a position
- **THEN** the right edge treatment is applied

### Requirement: Drawer is the bottom surface with a handle

A Drawer MUST be anchored to the bottom edge and MUST show a handle affordance by default; `handle` set to false MUST remove it. No drag gesture is provided.

#### Scenario: Drawer shows a handle by default

- **WHEN** a drawer renders without configuring the handle
- **THEN** it sits at the bottom edge with a handle affordance

#### Scenario: Handle can be removed

- **WHEN** a drawer renders with `handle` false
- **THEN** it sits at the bottom edge without a handle affordance

### Requirement: Sizes change the surface dimensions

The `size` prop MUST accept `sm`, `default`, `lg`, `xl` and `full`, and each value MUST produce a distinct width.

#### Scenario: Each size has its own width

- **WHEN** dialogs render with `sm`, `default`, `lg`, `xl` and `full`
- **THEN** the five rendered widths are pairwise different

### Requirement: Scroll is locked while open

Opening a modal MUST lock document scrolling and closing MUST release it, including after Escape. Two stacked dialogs MUST keep the lock until both close.

#### Scenario: Close releases the lock

- **WHEN** the last open dialog closes, whether by control, backdrop or Escape
- **THEN** document scrolling is released

#### Scenario: Stacked dialogs share one lock

- **WHEN** two dialogs are open and one closes
- **THEN** scrolling stays locked until the second closes

### Requirement: Header, body and footer compose in order

When `header`, the default body and `footer` slots are provided they MUST render in that order; an absent part MUST render nothing.

#### Scenario: Provided parts render in order

- **WHEN** a dialog renders with header, body and footer content
- **THEN** header comes first, body next and footer last

#### Scenario: Absent parts render nothing

- **WHEN** a dialog renders without a header or footer
- **THEN** neither region is rendered
