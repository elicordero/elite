# variant-system Specification

## Purpose
Defines the per-component variant and size contract and the deterministic class composition applied when a component renders, including validation failures and a replaceable merge strategy.

## Requirements

### Requirement: Each component declares its supported variants and sizes explicitly

Every component MUST declare the variants and sizes it supports, and a value declared for one component MUST NOT become valid for another.

#### Scenario: Variant supported by one component is not valid for another

- **WHEN** a variant is declared for component A but not for component B
- **THEN** requesting that variant on component B is rejected
- **THEN** the same value requested on component A is accepted

### Requirement: Variant and size resolve to a class set

Selecting a variant and size MUST yield exactly the classes declared for that combination.

#### Scenario: Declared classes are applied

- **WHEN** a declared variant and a declared size are selected for a component
- **THEN** the rendered class list contains every class declared for that variant and size combination

### Requirement: Defaults apply when none is given

When no variant or size is supplied, the declared default variant and default size MUST be used.

#### Scenario: Defaults are used silently

- **WHEN** a component renders with no variant and no size specified
- **THEN** its declared default variant classes are applied
- **THEN** its declared default size classes are applied

### Requirement: Unknown variant or size is rejected loudly

An undeclared variant or size MUST raise an error that names the component and lists the allowed values, instead of rendering unstyled output.

#### Scenario: Unknown variant is rejected

- **WHEN** an undeclared variant is requested for a component
- **THEN** rendering raises an error naming the component and its allowed variants

#### Scenario: Unknown size is rejected

- **WHEN** an undeclared size is requested for a component
- **THEN** rendering raises an error naming the component and its allowed sizes

### Requirement: Class precedence is fixed

Class composition MUST follow the order base, then variant, then size, then caller-supplied `class`, and a caller class MUST never be dropped.

#### Scenario: Caller class is preserved last

- **WHEN** a caller supplies a `class` attribute on a component that also has base, variant, and size classes
- **THEN** the caller class appears after the base, variant, and size classes in the output

### Requirement: Composition is deterministic

Identical inputs MUST produce byte-identical class output on every render, with no ordering variation and no duplicates introduced by repeated resolution.

#### Scenario: Repeated renders match exactly

- **WHEN** the same component renders twice with the same variant, size, and caller class
- **THEN** both outputs are byte-identical
- **THEN** no class appears more than once due to repeated resolution

### Requirement: The merge strategy is replaceable by configuration

The class merge behavior MUST be selectable through `merge.driver`, while leaving default behavior unchanged when the key is not set.

#### Scenario: Alternative driver changes merging

- **WHEN** `merge.driver` selects an alternative strategy
- **THEN** class output follows that strategy
- **WHEN** `merge.driver` is not set
- **THEN** the default concatenating behavior applies

### Requirement: Variant definitions are extensible without editing installed package files

A host MUST be able to add or override a component variant through published configuration and use it immediately, without modifying installed package files.

#### Scenario: Host-added variant is usable at once

- **WHEN** a host adds a new variant for a component in its published configuration
- **THEN** that variant is accepted and its classes render
- **THEN** no installed package file needs to change

### Requirement: Components without variants render without variant classes

A component that declares no variants MUST still render its base classes and accept a caller-supplied class.

#### Scenario: Base-only component still accepts a caller class

- **WHEN** a component with no declared variants renders with a caller `class`
- **THEN** its base classes render
- **THEN** the caller class renders alongside them
