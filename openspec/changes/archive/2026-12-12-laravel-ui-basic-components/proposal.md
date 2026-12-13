# Proposal

## Why

Phase 1 shipped the Core: tag compilation, variant contracts, tokens, Tailwind delivery, Livewire passthrough and the Artisan surface — verified by 82 tests across Laravel 12 and 13. It ships **zero components**, so today `<ui:button>` does not exist and a team cannot adopt the package without writing every view itself.

Phase 2 turns the Core into an actual library: the 16 components that cover the everyday surface of a Laravel + Livewire app, with an API that mirrors Flux UI closely enough that Flux documentation and muscle memory transfer, without copying Flux's proprietary source or markup.

## What Changes

- Adds 16 components as anonymous Blade views: **Button, Icon, Input, Label, Textarea, Card, Badge, Separator, Checkbox, Switch, Radio Group, Select, Field (+ Field Error), Alert, Skeleton, Spinner.**
- Adopts Flux's public vocabulary as canonical where it exists — `variant="primary|filled|outline|ghost|subtle|danger"`, `size="xs|sm|base"`, `icon`/`icon:trailing` slots, `invalid`, `loading` — while keeping the Phase 1 shadcn names (`default`, `secondary`, `destructive`, `link`) as aliases so existing published config keeps working.
- Ships a Lucide-backed `ui:icon` with a runtime-variable name lookup, fixed size steps, custom class support and an accessible default (`aria-hidden` unless labelled).
- Extends `config/ui.php` variant data from 2 reference entries to the real per-component definitions (7 form controls, 1 action, separators/cards where sizes apply).
- Keeps `ui:select` a **native** `<select>` in this phase: `wire:model`, keyboard behavior and screen-reader semantics come free. The custom listbox/combobox is Phase 4 work and is deliberately not faked here.
- Adds component documentation sections to `README.md` (props, variants, sizes, slots, states, Livewire usage, accessibility) guarded by the existing doc-compile test.
- **Not included:** Button Group, Toggle, Toggle Group, Overlays (Dialog/Dropdown/Tooltip/Popover/Modal), Tabs, Accordion, Combobox, Command, Calendar, Date Picker, OTP, Data Table, Sidebar, Context Menu, Chart, Editor, Navbar, Pagination, Breadcrumb, Avatar, Table, Progress, Toast.

## Capabilities

### New Capabilities

- `actions`: Button behavior — visual variants, sizes, icon slots, loading and disabled states, link mode via `href`, and form-button semantics.
- `form-controls`: The controls that hold a value — Input, Textarea, Select, Checkbox, Switch, Radio Group, Label — including native element choice, `wire:model` targets, and per-control invalid/disabled/readonly states.
- `form-fields`: Field composition and validation binding — Field, Field Error, required indicator, description, and the association between a control, its label, its description and its error message.
- `layout`: Card (header/title/description/body/footer composition) and Separator (orientation, optional label).
- `display`: Badge — variants, sizes, optional icon, and the static-versus-link distinction.
- `feedback`: Alert (color, icon, heading, dismissal, actions), Skeleton (shape/size loading placeholders) and Spinner (size, label, reduced-motion behavior).
- `icons`: Icon resolution — Lucide name lookup at render time, size steps, class merging, custom icon registration, and accessibility defaults.

### Modified Capabilities

- `design-tokens`: the token contract grows three semantic triples — success, warning and info, each with a foreground — because Alert and Badge need them and inventing component-local colors would fork the palette. Every theme and both appearances must define them.

## Impact

- **New files:** `resources/views/components/{button,icon,input,label,textarea,card,badge,separator,checkbox,switch,select,alert,skeleton,spinner}.blade.php` plus the composed sub-views (`card/header`, `card/title`, `card/description`, `card/footer`, `field/error`, `radio.group`, `radio/item`, `alert/*` as needed).
- **Dependency:** a Lucide icon source. If dynamic name lookup requires the `mallardduck/blade-lucide-icons` wrapper, it adds ~1.5 MB of SVGs to `vendor`; the alternative is vendoring a curated subset with attribution. Decision recorded in `design.md`.
- **Config:** `config/ui.php` grows real variant/size data for the shipped components; the `button` entry gains Flux aliases.
- **Docs:** `README.md` gains a component reference; `tests/Feature/DocumentationTest.php` keeps every documented snippet compiling.
- **Risk:** API drift from Flux where Flux has no equivalent (`Alert` vs `Callout`, `Skeleton`, `Spinner`); a custom `ui:select` would regress Livewire compatibility, so it stays native; per-component prop validation can multiply error paths if not centralized.
