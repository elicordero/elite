# Tasks

## 1. Motion scale

- [x] 1.1 Extend `animations.css` with the entrance/exit easings, the keyframe set (fade, zoom-95, slide from four edges, chart draw) and the utility classes (`ui-animate-in`, `ui-animate-out`, `ui-slide-*`, `ui-collapse`); verify a stylesheet test asserts every duration resolves from a token and the slowest step is 300 ms.
- [x] 1.2 Add the reduced-motion contract in both places — token collapse and `motion-reduce` neutralization on the keyframe utilities — and verify a test proves no duration survives reduced motion.
- [x] 1.3 Verify declared keyframes are prefixed `ui-` and that no literal duration or easing appears in a shipped stylesheet.

## 2. Static components

- [x] 2.1 Add transition classes to the base strings in `config/ui.php` for button, input, textarea, select, checkbox, switch, radio, table row and badge, using the base duration and colour/border/ring/shadow properties only.
- [x] 2.2 Add hover/selection motion in `components.css` for table rows, sidebar items and tabs, with no movement of text and no layout shift; verify each rule is neutralized under reduced motion.
- [x] 2.3 Extend the motion tests: a rendered button declares a colour/background/border/shadow transition; a table row declares a background transition; the switching controls declare a transform or colour transition.

## 3. Overlays

- [x] 3.1 Convert `dialog`, `sheet` and `drawer` to discrete CSS transitions (`transition-behavior: allow-discrete`, `@starting-style`, backdrop opacity), with the sheet and drawer sliding from their configured edge; verify the markup carries the direction and the backdrop transition.
- [x] 3.2 Add placement-derived entrance and exit classes to the dropdown, popover and tooltip panels through their Alpine widgets, including the reduced-motion collapse; verify the classes appear in the widget source and in the rendered panel.
- [x] 3.3 Animate the tabs panel and the accordion content (the latter behind `@supports` for details content), and verify the unsupported path still renders usable content.

## 4. Chart

- [x] 4.1 Add a CSS-only entrance to chart marks (line draw via dash offset, bars fading up) wired to the motion tokens and neutralized under reduced motion; verify the markup carries the animation class and no script.

## 5. Verification

- [x] 5.1 Run the full gate on Laravel 13 + Testbench 11 and Laravel 12 + Testbench 10; verify exit 0, no skipped tests, Pint, Larastan and 100% type coverage green.
- [x] 5.2 Confirm no animation changes layout flow: render a page with overlays and panels open and assert the surrounding markup is unchanged.
- [x] 5.3 Document the motion scale and the reduced-motion behaviour in `docs/theming.md` and the agent skill, and verify the documentation test still compiles.
