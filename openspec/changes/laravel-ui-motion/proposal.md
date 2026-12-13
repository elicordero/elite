# Proposal

## Why

The package has motion tokens and a few ad-hoc animations (overlay fade, skeleton shimmer, spinner), but nothing systematic: buttons transition only colours, panels appear instantly, sheets slide from nowhere, accordions snap open. That is the difference between "styled markup" and a component library that feels like shadcn — the motion is consistent, short and quiet.

## What Changes

- Extends the motion scale: entrance/exit easings, a `slower` step, and keyframes for fade, zoom, four slide directions and disclosure expansion — all prefixed `ui-` so they cannot collide with a host.
- Adds motion utilities that components opt into by class: `ui-animate-in`/`ui-animate-out`, `ui-slide-{top,right,bottom,left}`, `ui-collapse`, and the existing `.ui-transition` reused everywhere interactive.
- Wires motion into every family: buttons and form controls transition colour/border/ring; table rows and nav items transition background; overlays animate in *and* out; sheets and the drawer slide from their edge; dropdown/popover/tooltip panels transition from their placement side; tabs and accordion animate their state; chart marks draw in.
- Uses CSS discrete transitions for `<dialog>` and `::backdrop`, so native modals animate without JS timing.
- Guarantees reduced motion at the token level plus per-rule neutralization, and states that no component depends on motion to function.
- **Not included:** scroll-linked animation, layout animation, spring physics, an animation library dependency.

## Capabilities

### New Capabilities

- `motion`: the motion contract — token scale, utilities, per-family behaviour, entrance/exit symmetry, reduced-motion guarantee, and the rule that motion never carries meaning or blocks interaction.

### Modified Capabilities

- `chart`: its "no interactivity" requirement forbids animation outright; it becomes "no interaction" (no hover, no zoom, no tooltip) while allowing a CSS-only entrance that respects reduced motion.
- `client-runtime`: panels driven by Alpine need transition classes on open and close, which is runtime behaviour rather than markup.

## Impact

- `resources/css/animations.css` (tokens, keyframes, utilities), `components.css` (per-family rules), `config/ui.php` (transition classes in base strings), overlay and panel views, `resources/js/ui-*.js` (transition classes for panels).
- Tests: class/keyframe presence per family, reduced-motion neutralization, and a guard that every animated element has a neutralized counterpart.
- Risk: animation is the easiest thing to overdo. The contract fixes durations (150–300 ms), easing, and forbids movement on text-only surfaces; the review question is "does this still feel quiet at 300 ms?".
