# laravel-ui-overlays

Phase 3: Dialog, Dropdown Menu, Tooltip, Popover, Tabs, Accordion, Sheet and Drawer with platform-native semantics and Livewire-owned Alpine

## Verification evidence

`composer test` (Larastan level 7, Pint, 100% type coverage, Pest) exited 0 on Laravel 13 + Testbench 11 **and** Laravel 12 + Testbench 10, with **290 tests / 3155 assertions** and no skipped tests.

| Component | Spec | Proving tests |
| --- | --- | --- |
| Dialog | `overlay-dialog` (12) | `tests/Feature/DialogTest.php` — native `dialog` with no server `open`, dialog role + accessible name, header/body/footer order, five sizes, `escapable`/`dismissible` config, `closable` control, trigger/close dispatch payloads, name-matched opening, one widget registration, destroy releases the lock |
| Sheet, Drawer | `overlay-dialog` | `tests/Feature/SheetDrawerTest.php` — four edges, default right, sizes, shared dismissal contract, drawer handle on/off, no drag gesture |
| Dropdown | `overlay-menu` (13) | `tests/Feature/DropdownTest.php` — menu-button attributes, panel role, item roles, roving tabindex, disabled skip, non-focusable separator, link vs action, decorative icon, placements, wrapper containment, trigger rendered as-is with the button variant set, no dead `gap`/`offset` |
| Tooltip | `overlay-floating` (11) | `tests/Feature/TooltipTest.php` — `aria-describedby` wiring, tooltip role, text-only panel, disabled renders nothing, twelve placements, delay reaching the widget, no `.focus()` in the runtime |
| Popover | `overlay-floating` | `tests/Feature/PopoverTest.php` — no modal semantics, escape/outside dismissal config, `dismissible=false`, focusable inner controls, trigger rendered as-is, panel id bound to the trigger |
| Tabs | `disclosure` (13) | `tests/Feature/TabsTest.php` — tablist/tab/tabpanel roles, single selection, roving tabindex, disabled skip, panel focusability, vertical orientation, server-selection event |
| Accordion | `disclosure` | `tests/Feature/AccordionTest.php` — native details/summary, expansion state, initial expansion, exclusive vs multiple via `name`, scoped `group`, disabled item |
| Runtime | `client-runtime` (8) | `tests/Feature/ClientAssetsTest.php` — one `livewire:init` listener, no Alpine import/start anywhere, one tag per script with the runtime first, publish tag; `tests/ArchTest.php` — every `x-data` widget name is registered by a shipped script, no server-rendered `open` on a dialog |

### Browser-only behavior, stated rather than claimed

These are asserted as markup plus runtime source contract. **No PHP test executes them**, and this change does not claim otherwise:

- focus trapping, background inertness, top-layer stacking, Escape ordering and focus return (the browser owns them for `showModal()`);
- actual hover/focus timing for the tooltip and the real dismissal on outside click;
- keyboard focus movement (arrows, Home/End, wrap), Space/Enter toggling a disclosure;
- the effect of `ui-scroll-locked` on the rendered page and nested-modal counting.

### Deviations from the plan, with reasons

- Popover and Dropdown expose a dedicated `trigger` component instead of wrapping the slot in a `<button>`: the wrapper produced nested interactive elements whenever the trigger was a `<ui:button>`, which is the natural usage.
- `aria-expanded`/`aria-controls` on those triggers are bound at runtime, so without Alpine the trigger renders collapsed and without a controls reference. Documented in the README.
- `ui:tabs` takes its panels in a `panels` slot because ARIA forbids tabpanels inside a tablist.
- Accordion exposes `group` (default `ui-accordion`): a child component cannot read a parent's runtime value, so two exclusive accordions on one page need distinct groups.
- Tooltip has no CSS-hover fallback: it stays hidden without the runtime, which is documented rather than faked.
