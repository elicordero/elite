# Design

## Context

See proposal.md. Existing motion: duration tokens (`instant/fast/base/slow`, 0/150/200/300 ms), two easings, keyframes for fade, scale, shimmer and overlay in/out, and one `.ui-transition` utility. Components use them unevenly: buttons transition colours, overlays fade in but not out, panels toggle instantly, sheets have no directional motion, accordions snap.

## Goals / Non-Goals

**Goals:** one scale, symmetric in/out, directional motion that explains where a surface came from, and zero animation for users who ask for none.

**Non-Goals:** physics/springs, scroll-driven animation, layout (FLIP) animation, an animation library.

## Decisions

### D1 — CSS-first, no animation dependency

Keyframes and utilities live in `animations.css`; components opt in by class or by a rule in `components.css`.

- **Why:** `tw-animate-css` (what shadcn uses) is a dependency whose value is generated utilities we can declare in ~60 lines; the package already ships its own tokens and keyframes.
- **Alternative rejected:** depending on `tw-animate-css` — it would add a build-time dependency and another version to keep aligned with Tailwind.
- **Consequence:** `ui-animate-in`, `ui-animate-out`, `ui-slide-*` and `ui-collapse` are ours; hosts cannot rely on shadcn's class names.

### D2 — Durations stay short; easing carries the elegance

Entrance uses `cubic-bezier(0.16, 1, 0.3, 1)` (decelerating, "settles"), exit uses `cubic-bezier(0.4, 0, 1, 1)` (accelerating away), and everything stays within 150–300 ms.

- **Why:** long durations read as sluggish on repeat use; the perceived smoothness comes from the curve, not from time.
- **Consequence:** the slow step is reserved for overlays; micro-interactions use `fast`.

### D3 — Native modals use discrete transitions, not JS timing

`<dialog>` transitions `opacity` and `translate` with `transition-behavior: allow-discrete` and `@starting-style`; `::backdrop` transitions opacity the same way.

- **Why:** the browser owns the open state (Phase 3 decision), so close timing must also be the browser's. Scripted timers would race with `close()`.
- **Alternative rejected:** Alpine `x-transition` on the dialog — it animates a wrapper, not the top-layer element, and the backdrop would still snap.
- **Consequence:** on browsers without discrete transitions the dialog appears instantly; acceptable and invisible as a defect.

### D4 — Alpine panels animate with transition classes

Dropdown, popover and tooltip panels get `x-transition`-style classes computed from their placement, because those panels are shown/hidden by Alpine and cannot use CSS-only entrance.

- **Why:** `x-show` toggles display; without transition hooks the exit would be instant.
- **Consequence:** the runtime gains a small, testable contract: entrance and exit classes exist and reduced motion collapses them.

### D5 — Directional motion is derived from placement

Sheet and drawer use `ui-slide-{top,right,bottom,left}` chosen from their `position`; anchored panels slide from the opposite edge of their side (a bottom panel grows from its top edge).

- **Why:** motion that ignores placement feels arbitrary; this is the single detail that makes overlays feel designed.
- **Consequence:** the sheet's transform origin must not conflict with the placement classes already emitted.

### D6 — Disclosure animates only where the platform allows it

Accordion content uses `::details-content` with `interpolate-size` behind `@supports`; elsewhere it opens instantly.

- **Why:** faking height animation with JS in a package that avoids JS for layout is not worth it, and a broken half-animation is worse than an instant open.
- **Consequence:** motion quality varies by browser for this one component, documented.

### D7 — Reduced motion is enforced at the token level

Every duration token becomes `0ms` under `prefers-reduced-motion`, and the keyframe-driven utilities carry their own `motion-reduce` neutralization.

- **Why:** one place to change, plus a belt-and-braces rule for keyframes that are not duration-driven (shimmer, spin, draw).
- **Consequence:** a test asserts both the token collapse and the neutralization classes.

## Risks / Trade-offs

- **Over-animation** → fixed scale, no text movement, no layout shift; the target is "you notice it only when it is missing".
- **Conflict with placement utilities** → transforms belong to the animation, positioning to inset classes; verified per component.
- **Discrete transitions vary by browser** → the fallback is an instant open, never a stuck state.
- **Chart animation vs. the old spec** → the requirement is replaced explicitly (REMOVED + ADDED) rather than quietly ignored.
