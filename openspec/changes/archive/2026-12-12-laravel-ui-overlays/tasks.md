# Tasks

## 1. Client runtime foundation

- [x] 1.1 Extend `resources/js/ui.js` into the shared runtime: keep the single `livewire:init` listener and boot guard, add the scroll-lock counter, the reduced-motion check, and a `register()` helper that every widget uses; verify a Pest test asserts the file contains no Alpine import, no `Alpine.start`, exactly one `livewire:init` registration, and no document-level listener outside the widgets.
- [x] 1.2 Add the overlay animation and placement defaults to `config/ui.php` (`overlay.duration`, `overlay.ease`, `overlay.gap`, `overlay.offset`) reusing the `--ui-duration-*` / `--ui-ease-*` tokens; verify a test asserts the keys exist and that the CSS custom properties they name are defined in `animations.css`.
- [x] 1.3 Add the overlay primitives to `resources/css/components.css` (backdrop, surface, enter/exit keyframes, reduced-motion neutralization) using `var(--ui-*)` only; verify `tests/Unit/StylesheetTest.php` still proves no unprefixed custom property and no element-level reset.

## 2. Dialog, Sheet and Drawer

- [x] 2.1 Implement `dialog.blade.php` with a native `dialog` element marked `wire:ignore`, header/body/footer slots, `closable` control, `size`, and Alpine state calling the modal show/close APIs; verify the `overlay-dialog` scenarios: native element, dialog role with an accessible name, header/body/footer order, sizes, and no server-rendered open attribute.
- [x] 2.2 Implement dismissal: `escapable`, `dismissible`, backdrop click, close control, and focus return to the trigger; verify each flag's two scenarios and that a non-escapable dialog stays open on Escape.
- [x] 2.3 Implement `dialog.trigger` and `dialog.close` companions plus the event contract (`ui-dialog-open` / `ui-dialog-close` carrying the dialog name); verify tests assert the dispatch payload and that a differently named dialog is unaffected.
- [x] 2.4 Implement `sheet.blade.php` (edge placement right/left/top/bottom, sizes) and `drawer.blade.php` (bottom placement, handle on/off, no drag gesture); verify each position renders its edge treatment, the handle is optional, and both reuse the dialog dismissal contract.
- [x] 2.5 Verify the scroll-lock contract: opening locks document scrolling, closing releases it, Escape releases it, and two stacked dialogs keep the lock until both close; assert through the runtime's public behavior (class on the document element) and state in the test name that the browser enforces inertness.
- [x] 2.6 Document Dialog, Sheet and Drawer in `README.md` — props, slots, the event API instead of `wire:model`, and the browser-owned focus behavior — and verify `tests/Feature/DocumentationTest.php` compiles every snippet.

## 3. Dropdown Menu

- [x] 3.1 Implement `dropdown.blade.php` with a relative wrapper, `trigger` slot, menu panel, placement props, and Alpine open state; verify the menu-button contract: popup hint, expanded state, panel role, containment in the wrapper.
- [x] 3.2 Implement `dropdown/item.blade.php` (link or action, disabled, icon) and the separator; verify items render as menu items, disabled items are skipped, separators are not focusable, and the icon is hidden from assistive tech.
- [x] 3.3 Implement keyboard behavior: focus the first item on open (last when opening upwards), arrow keys with wrap, Home/End, Escape closing with focus restored to the trigger, and Tab leaving the menu; verify each scenario and assert that focus order is expressed in the markup (tabindex) plus the runtime contract.
- [x] 3.4 Verify selection and dismissal: activating an item closes the menu, outside click closes it, and placement props map to distinct classes.
- [x] 3.5 Document Dropdown in `README.md` (menu semantics, keyboard table, when to use Popover instead) and verify the documented snippets compile.

## 4. Tooltip and Popover

- [x] 4.1 Implement `tooltip.blade.php` (content, position, align, gap, delay, disabled) with `role="tooltip"` and `aria-describedby` on the trigger; verify description wiring, no focusable content, disabled rendering nothing, and placement classes.
- [x] 4.2 Implement tooltip timing and dismissal (hover and focus after the delay, blur and mouse leave hide it, Escape hides it without moving focus) in the runtime; verify the markup contract and assert the delay value reaches the widget configuration.
- [x] 4.3 Implement `popover.blade.php` (position, align, gap, dismissible) as non-modal content with no modal semantics; verify background stays interactive, Escape and outside click close it, `dismissible=false` keeps it open on outside click, and inner controls are focusable.
- [x] 4.4 Verify the trigger reports expansion and references the panel it controls for both components, and that a tooltip never renders interactive content.
- [x] 4.5 Document Tooltip and Popover in `README.md` with the description-versus-content distinction and verify the snippets compile.

## 5. Tabs and Accordion

- [x] 5.1 Implement `tabs.blade.php`, `tab.blade.php` and `tab/panel.blade.php` with the tablist/tab/tabpanel roles, `aria-selected`, `aria-controls` and `aria-labelledby`; verify the tab pattern scenarios and that exactly one tab is selected.
- [x] 5.2 Implement roving tabindex and keyboard navigation (arrows with wrap, Home/End, disabled tabs skipped, vertical mode switching the axis) in the runtime; verify the tabindex contract in markup and the runtime's axis handling.
- [x] 5.3 Implement panel focusability (tabindex only when the panel holds no focusable content) and server-driven selection through an event carrying the tab name; verify both.
- [x] 5.4 Implement `accordion.blade.php` and `accordion/item.blade.php` on native `details`/`summary`, with `exclusive` mapping to the platform's single-expansion attribute, `expanded` initial state and `disabled`; verify expansion state, exclusive versus multiple, disabled items, and initial expansion.
- [x] 5.5 Document Tabs and Accordion in `README.md` (keyboard table, native disclosure behavior, the accordion arrow-key limitation) and verify the snippets compile.

## 6. Integration verification

- [x] 6.1 Extend the architecture test: every overlay view that declares an interactive state must reference the runtime, no component view may call the modal API outside the dialog family, and no view may import Alpine.
- [x] 6.2 Run the full gate (`composer test`) on Laravel 13 + Testbench 11 and on Laravel 12 + Testbench 10; verify both exit 0, no skipped tests, Pint, Larastan and 100% type coverage green.
- [x] 6.3 Record in the change README which behaviors are browser-only (focus trapping, inertness, Escape ordering, top layer, outside-click) and therefore asserted only as markup plus runtime contract, so no scenario is claimed as verified when it is not.
- [x] 6.4 Confirm no regression in Phases 1 and 2: the archived suites still pass unchanged, and a component that was static in Phase 2 gains no runtime requirement.

## Workflow follow-up

- Archive this change after review, then run `openspec validate --specs` to confirm the five new capabilities landed.
