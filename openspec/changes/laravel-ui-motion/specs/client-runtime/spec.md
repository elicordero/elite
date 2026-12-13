# Spec Delta

## ADDED Requirements

### Requirement: Panels animate through their runtime transitions

A panel shown or hidden by the client runtime MUST apply entrance and exit transition classes, so it appears and disappears with the motion contract rather than toggling instantly.

#### Scenario: A dropdown panel animates both ways

- **WHEN** a dropdown opens and then closes
- **THEN** the panel receives entrance classes on open and exit classes on close

#### Scenario: Reduced motion collapses panel transitions

- **WHEN** the user prefers reduced motion
- **THEN** the panel opens and closes without a visible transition
