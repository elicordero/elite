# Proposal

## Why

The package now ships 30 root components and 70 views, but its only documentation is a single README. Two problems follow:

- An AI agent working in a host application has no way to learn the vocabulary — prefix, prop names, which components are server-driven, where `wire:model` does *not* work. It will guess, and its guesses will be wrong (the two most expensive traps are already known: `wire:model` on a dialog's open state, and the combobox value living on a hidden input).
- A human choosing between `variant="subtle"` and `variant="ghost"` has to read the config file.

## What Changes

- Ships a **Boost skill** inside the package (`resources/boost/skills/laravel-ui/`), so an agent discovers the package's usage rules after `composer require` without being told.
- Adds **per-component reference files** under the skill's `references/` directory, grouped by family (forms, layout/display/feedback, overlays, advanced). Each documents the tag, every real prop with its default, variants and sizes with their allowed values, slots, Livewire behaviour, accessibility contract and the traps specific to that component.
- Adds a **drift guard test**: every registered component must have a heading in the references, and the skill must state the real prefix. Documentation that omits a component fails the suite.
- Points the README at the reference for details, keeping the README as quick start rather than the only source.

## Capabilities

### New Capabilities

None — documentation only.

### Modified Capabilities

None.

## Impact

- **New files:** `resources/boost/skills/laravel-ui/SKILL.md` plus four `references/*.md` files.
- **Docs only:** no runtime, config or component behaviour changes; the existing gate must stay green.
- **Risk:** documentation drift. Mitigated by generating the reference from the actual views and by the component-coverage test, not by review alone.
