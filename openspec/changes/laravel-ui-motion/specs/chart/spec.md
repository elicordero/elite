# Spec Delta

## REMOVED Requirements

### Requirement: No interactivity is implied

**Reason**: The requirement forbids animation outright, which conflicts with the package's motion contract: a chart may draw its marks on first paint as long as it stays non-interactive. Interaction (hover, zoom, tooltip) remains out of scope; motion joins the component.

**Migration**: None for hosts — charts remain static and non-interactive; the entrance animation is CSS-only and disabled under reduced motion.

## ADDED Requirements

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
