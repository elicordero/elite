# Theming

Change the palette, appearance, corners, and semantic colors through the package's `--ui-*` custom properties.

## The token contract

Every token is a CSS custom property namespaced with `ui`, declared under `:root` for light and redefined under `.dark` for dark. The package defines no unprefixed custom property, so loading it does not rewrite your own `--primary`, `--background`, or `--ring`.

- Surfaces: `--ui-background`, `--ui-foreground`, `--ui-card`, `--ui-card-foreground`, `--ui-popover`, `--ui-popover-foreground`
- Fills: `--ui-primary`, `--ui-primary-foreground`, `--ui-secondary`, `--ui-secondary-foreground`, `--ui-muted`, `--ui-muted-foreground`, `--ui-accent`, `--ui-accent-foreground`
- States: `--ui-destructive`, `--ui-success`, `--ui-success-foreground`, `--ui-warning`, `--ui-warning-foreground`, `--ui-info`, `--ui-info-foreground`
- Boundaries: `--ui-border`, `--ui-input`, `--ui-ring`
- Radius: `--ui-radius` and the derived `--ui-radius-sm`, `-md`, `-lg`, `-xl`, `-2xl`, `-3xl`, `-4xl`

Color values are authored in OKLCH. The `-foreground` tokens carry the text color for the fill or state they pair with.

When your Tailwind build processes the package stylesheet, the tokens are also exposed as utilities through the Tailwind bridge: `bg-ui-primary`, `text-ui-foreground`, `border-ui-border`, and so on. The bridge uses `@theme inline`, so utilities follow a token you redefine later.

## Palettes

Five palettes ship as separate stylesheets: `neutral` (the default, already present in the base token file), `zinc`, `slate`, `stone`, and `gray`. A static stylesheet cannot switch palettes at runtime, so switch by importing the theme file after the package stylesheet:

```css
@import "../../vendor/elicordero/laravel-ui/resources/css/ui.css";
@import "../../vendor/elicordero/laravel-ui/resources/css/themes/slate.css";
```

The theme file redefines the same token names, so component markup does not change. Keep `ui.theme` in `config/ui.php` set to the palette you imported; `ui:about` reports that value, but the import is what actually changes the colors.

## Light, dark, and system

Light values live in `:root` and dark values under `.dark`. The package never toggles appearance and never adds or removes the class itself.

- **Light**: the default `:root` values.
- **Dark by class**: toggle `.dark` on your own element; the package follows it. This is the default `ui.dark_mode` value, `class`.
- **Dark by system preference**: copy the `.dark` block from the imported theme file into a media query, so the same tokens respond to `prefers-color-scheme` without a class. The neutral values are shown here; replace them with the dark block from the theme you imported.

```css
@media (prefers-color-scheme: dark) {
    :root {
        --ui-background: oklch(0.145 0.003 264);
        --ui-foreground: oklch(0.985 0.001 264);
        --ui-card: oklch(0.205 0.003 264);
        --ui-card-foreground: oklch(0.985 0.001 264);
        --ui-popover: oklch(0.205 0.003 264);
        --ui-popover-foreground: oklch(0.985 0.001 264);
        --ui-primary: oklch(0.922 0.003 264);
        --ui-primary-foreground: oklch(0.205 0.003 264);
        --ui-secondary: oklch(0.269 0.004 264);
        --ui-secondary-foreground: oklch(0.985 0.001 264);
        --ui-muted: oklch(0.269 0.004 264);
        --ui-muted-foreground: oklch(0.708 0.005 264);
        --ui-accent: oklch(0.269 0.004 264);
        --ui-accent-foreground: oklch(0.985 0.001 264);
        --ui-destructive: oklch(0.704 0.191 22.216);
        --ui-success: oklch(0.72 0.16 150);
        --ui-success-foreground: oklch(0.145 0 0);
        --ui-warning: oklch(0.85 0.16 90);
        --ui-warning-foreground: oklch(0.145 0 0);
        --ui-info: oklch(0.66 0.15 245);
        --ui-info-foreground: oklch(0.145 0 0);
        --ui-border: oklch(0.269 0.004 264);
        --ui-input: oklch(0.269 0.004 264);
        --ui-ring: oklch(0.556 0.006 264);
    }
}
```

`ui.dark_mode` accepts `class` or `media` and is reported by `ui:about`, but it does not rewrite the stylesheet. The CSS strategy above decides what renders.

## Radius

One base value drives the whole scale. The default is `0.625rem`; the small, medium, large, and extra-large steps are derived from it with multipliers, so changing the base rescales all of them.

```css
:root {
    --ui-radius: 0.75rem;
}
```

Components use `var(--ui-radius-md)` and its siblings rather than hardcoded corner values.

## The three semantic tokens

Beyond `--ui-destructive` for danger, the package defines three semantic triples: success, warning, and info, each with a foreground partner. Badge colors and Alert variants use the semantic tokens, and the chart palette uses primary, success, warning, info, and destructive.

```css
:root {
    --ui-success: oklch(0.55 0.15 150);
    --ui-success-foreground: oklch(0.985 0 0);
}
```

Keep the pair together: a lighter or darker fill needs a foreground that stays readable on it.

## Override a token

Redefine the token after the package import and every component follows, including the generated utilities:

```css
:root {
    --ui-primary: oklch(0.55 0.2 264);
    --ui-primary-foreground: oklch(0.985 0 0);
}
```

For a dark-only override, put the same declarations under `.dark`.

## Motion

Motion is part of the token layer, so it is retuned the same way as colour:

```css
:root {
    --ui-duration-fast: 150ms;   /* micro-interactions: hover, focus, press */
    --ui-duration-base: 200ms;   /* surfaces: panels, tabs, disclosure */
    --ui-duration-slow: 300ms;   /* overlays: dialog, sheet, drawer */
    --ui-duration-ambient: 1500ms; /* looping: shimmer, spinner */

    --ui-ease-standard: cubic-bezier(0.4, 0, 0.2, 1);
    --ui-ease-entrance: cubic-bezier(0.16, 1, 0.3, 1);
    --ui-ease-exit: cubic-bezier(0.4, 0, 1, 1);
}
```

Every interactive element shares `.ui-transition`; overlays animate through discrete CSS transitions (`@starting-style`, `allow-discrete`), and a sheet or drawer slides from the edge it belongs to. Anchored panels enter from their placement side.

**Reduced motion is guaranteed twice**: the duration tokens collapse to `0ms`, and each animation utility also carries its own neutralization. Nothing in the package depends on motion to be visible, usable or announced.

Nothing animates longer than 300 ms except the looping ambient animations. If you add your own component, reuse these tokens — a literal `250ms` in a stylesheet breaks the one-place-retune promise, and the test suite fails on it.

## What the package deliberately does not do

- It ships no global reset and no Preflight. The host imports `tailwindcss` once and owns base styles.
- It never toggles appearance, adds `.dark`, or persists a preference. That belongs to the host.
- It cannot switch palettes at runtime; a palette is chosen by which theme file is imported at build time.
- It defines no unprefixed custom properties, so it never replaces your own theme names.
- It does not set `color-scheme`; declare that yourself if you want native form controls and scrollbars to follow the appearance.

See [Installation](installation.md) for the import lines, [Customizing](customizing.md) for component-level changes, and the [documentation index](README.md) for the other pages.
