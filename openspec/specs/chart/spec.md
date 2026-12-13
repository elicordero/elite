# chart Specification

## Purpose
Defines the chart component: server-rendered vector charts built from parts, with an accessible table alternative and no client dependency. Line and bar are the only marks in this phase.

## Requirements

### Requirement: The chart is server-rendered vector markup

The chart MUST render an svg element in the HTML response; no canvas element and no client charting library MUST be required to see it.

#### Scenario: Chart arrives with the response

- **WHEN** a page containing a chart is requested
- **THEN** the response contains the chart's svg markup, with no canvas element and no charting script

### Requirement: Marks are parts, not options

A line part MUST render a path and a bar part MUST render one rectangle per value, and both MUST position their geometry from the same normalized scale derived from the supplied values.

#### Scenario: Line part draws a path

- **WHEN** a line part is rendered for a series
- **THEN** it outputs a path whose points follow the normalized scale

#### Scenario: Bar part draws rectangles

- **WHEN** a bar part is rendered for a series
- **THEN** it outputs one rectangle per value, positioned on the same normalized scale

### Requirement: Axes can be drawn

An axis part MUST render tick labels for the given axis, honouring the requested tick count and applying the requested label format to each value.

#### Scenario: Axis renders formatted ticks

- **WHEN** an axis part is rendered for the y axis with a tick count and a format
- **THEN** it renders that many tick labels, each formatted by the format

### Requirement: The chart is a labelled image

The svg MUST carry an image role and MUST take its accessible name from the chart's label prop.

#### Scenario: Image role and accessible name

- **WHEN** a chart is rendered with a label
- **THEN** its svg exposes an image role and that label as its accessible name

### Requirement: The data is available as a table

Every chart MUST also render a visually hidden table of the same labels and values, and the svg MUST reference that table through its described-by relationship.

#### Scenario: Hidden table is referenced

- **WHEN** a chart is rendered
- **THEN** a visually hidden table of its data is present and the svg points to it through its described-by relationship

### Requirement: The hidden table matches the marks

The hidden table MUST carry exactly the numbers plotted, in the same order as the marks, for both mark types.

#### Scenario: Line chart table matches the plot

- **WHEN** a line chart is rendered
- **THEN** the hidden table lists the same values, in the same order, as the plotted path

#### Scenario: Bar chart table matches the plot

- **WHEN** a bar chart is rendered
- **THEN** the hidden table lists the same values, in the same order, as the plotted rectangles

### Requirement: A chart without data renders an empty state

A chart with no values MUST render no marks, and MUST still expose an accessible name describing it.

#### Scenario: Empty chart has no marks

- **WHEN** a chart is rendered without data
- **THEN** no line or bar marks are rendered and the accessible name is still present

### Requirement: Height is controllable

The rendered chart height MUST follow the height prop without changing the aspect ratio of the plotted area.

#### Scenario: Height prop is honoured

- **WHEN** a chart is rendered with a height value
- **THEN** the rendered height matches that value and the plotted area keeps its proportions

### Requirement: No interaction is implied

A chart MUST NOT implement hovering, zooming, brushing or tooltips, and its markup MUST contain no event handlers for them.

#### Scenario: Markup carries no interaction handlers

- **WHEN** a chart is rendered
- **THEN** its markup contains no hover, click or pointer handlers and no tooltip, zoom or brush behaviour

### Requirement: Chart marks may play a CSS-only entrance

Chart marks MAY animate on first paint using the motion scale, with no script involved, and the animation MUST be suppressed when the user prefers reduced motion.

#### Scenario: Marks draw in without script

- **WHEN** a chart is rendered on a platform with motion enabled
- **THEN** its marks animate using a shipped keyframe and no inline script

#### Scenario: Reduced motion renders marks immediately

- **WHEN** the user prefers reduced motion
- **THEN** the marks appear at their final state with no animation
