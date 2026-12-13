# Design

## Context

See proposal.md. Constraints that shape the deliverable: Boost discovers package skills only from `resources/boost/skills/<slug>/SKILL.md` (front matter: `name` and `description`, only those two are parsed), copies the whole skill directory (so `references/` travel), and does it on `boost:install` / `boost:update` — not on `composer require`. An always-on channel exists too: `resources/boost/guidelines/core.blade.php` is injected into the host's `AGENTS.md`.

## Goals / Non-Goals

**Goals:** an agent that has never seen this package can write correct markup after reading one file; per-component detail is available without loading everything; the docs cannot drift from the views.

**Non-Goals:** duplicating the README into `docs/`; documenting sub-parts as if they were root components; translating the docs.

## Decisions

### D1 — Two channels: a short always-on guideline plus an on-demand skill

`resources/boost/guidelines/core.blade.php` carries five lines (prefix, integration, dialog-open rule, table-sort rule, pointer to the skill). The skill body carries the integration snippet, twelve rules, and an index of references.

- **Why:** the guideline is what makes an agent aware *before* it decides to look for a skill; the skill is what it reads when it does. Only the guideline costs context on every turn, so it stays tiny.
- **Alternative rejected:** everything in the guideline — it would inject a page of text into every host's `AGENTS.md`.

### D2 — References are grouped by family, not one file per component

Four files: forms, layout/display/feedback, overlays, advanced. Each documents every prop of every component in that family, plus variants, sizes, slots, keyboard/Livewire contract and traps.

- **Why:** an agent building a form loads ~13 KB instead of ~40 KB, and the grouping matches how a task usually arrives.
- **Consequence:** a component must be placed in the family a reader would look in; the coverage test only proves it exists somewhere.

### D3 — Documentation is generated from the views, then guarded by tests

Reference content was written by reading `@props` blocks, `config/ui.php` and the specs — never from memory — and two tests keep it true: every registered component must have a `## <name>` section, and every documented heading must be a component that exists.

- **Why:** the first draft of this documentation already surfaced three real bugs (indeterminate checkbox without the DOM property, dead month arrows in the date picker, `combobox`/`otp` without a default size). Review alone would not have found them.
- **Consequence:** adding a component without documenting it fails CI; documenting a component that was removed fails too.

### D4 — The SKILL.md front matter is minimal

Only `name` and `description`, with `license` under `metadata`. Boost parses nothing else, and the directory name must equal `name`.

## Risks / Trade-offs

- **Skill discovery needs a host command** → `boost:install`/`boost:update`; the README states it, and the package cannot force it.
- **Slug collisions** across packages: Boost has no documented cross-package precedence → the slug is the package's own name.
- **Doc drift in details** (a prop renamed) → the coverage test catches missing sections, not wrong prop names; the fix is a review habit plus the fact that props were read from views.
- **Reference files are plain Markdown under `resources/`, not compressed** → ~40 KB in `vendor`; acceptable next to 1.5 MB of icons.
