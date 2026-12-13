# Layout, display and feedback

Read this file when you need the exact props, variants, sizes, slots and accessibility contract of the `card`, `separator`, `badge`, `alert`, `skeleton` and `spinner` components.

## card

Container surface for grouped content, with optional header, heading, description and footer parts.

```blade
<eli:card variant="raised" size="md">
    <eli:card.header>
        <eli:card.heading level="2" size="lg">Deployment</eli:card.heading>
        <eli:card.description>Last run 4 minutes ago.</eli:card.description>
    </eli:card.header>

    <p>All checks passed.</p>

    <eli:card.footer>
        <eli:button size="sm">View logs</eli:button>
    </eli:card.footer>
</eli:card>
```

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `raised`, `muted`, `soft`, `outline`, `filled` | `null` → `raised` |
| `size` | `xs`, `sm`, `md`, `lg` | `null` → `md` |

Variants: `raised` (border + card bg + shadow), `muted` (no border, muted bg), `soft` (translucent border + card bg), `outline` (border, transparent bg), `filled` (no border, secondary bg). Default `raised`.

Sizes: `xs` (`p-3 text-xs`), `sm` (`p-4 text-sm`), `md` (`p-6 text-sm`), `lg` (`p-8 text-base`). Default `md`. Size changes padding **and** text scale.

Slots: `header`, default `$slot`, `footer`. Parts render in that fixed order; omitted parts emit nothing.

Parts:

| Part | Props | Default |
| --- | --- | --- |
| `eli:card.header` | none | — |
| `eli:card.heading` | `level` (1-6), `size` (text scale string) | `3`, `base` |
| `eli:card.description` | none | — |
| `eli:card.footer` | none | — |

Accessibility: the surface is a plain `div` with no role; only `eli:card.heading` carries document structure, through its `<h{level}>` element.

Gotchas: `level` outside 1-6 silently falls back to 3. `heading` `size` is interpolated as `text-{size}` without validation, so a wrong value yields a dead class instead of an error.

## separator

Thin divider between regions, horizontal or vertical, with an optional centered label.

```blade
<eli:separator />

<eli:separator variant="subtle">
    or continue with email
</eli:separator>

<eli:separator orientation="vertical" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `orientation` | `horizontal`, `vertical` | `horizontal` |
| `variant` | `default`, `subtle` | `default` |

Variants: `default` (`bg-ui-border`), `subtle` (`bg-ui-border/60`). Default `default`.

Slots: default slot renders as the label.

Accessibility: every branch renders `role="separator"`, horizontal or vertical distinguished only by `aria-orientation`. One role value for both orientations.

Gotchas: the label is ignored when `orientation="vertical"` (label branch requires horizontal). A vertical separator is `w-px h-full self-stretch`, so it needs a parent with a real height or it collapses.

## badge

Compact inline label for status, counts and categories.

```blade
<eli:badge color="success" variant="soft" size="sm" rounded>Active</eli:badge>

<eli:badge as="a" href="/inbox" color="info">3 unread</eli:badge>
```

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `solid`, `soft`, `outline` | `null` → `solid` |
| `color` | `neutral`, `primary`, `success`, `warning`, `danger`, `info` | `null` → `neutral` |
| `size` | `sm`, `default`, `lg` | `null` → `default` |
| `rounded` | boolean | `false` |
| `as` | `span`, `a`, `button` | `span` |

Variants: `solid`, `soft`, `outline`. Default `solid`. Color picks the semantic token pair (`neutral`, `primary`, `success`, `warning`, `danger`, `info`). Default `neutral`.

Sizes: `sm` (`h-5 text-[11px]`), `default` (`h-6 text-xs`), `lg` (`h-7 text-sm`). Default `default`.

Slots: default slot (label), `icon`.

Accessibility: the label is the badge text; `icon` wraps in `aria-hidden="true"`. With `as="a"` supply `href`; with `as="button"` the view merges `type="button"`.

Gotchas: an unknown `color`, `size`, `variant` or `as` throws `InvalidArgumentException` naming the allowed values. `rounded` strips the size radius token first, because the concat merger would otherwise keep both.

## alert

Inline message block for status, warning or error feedback.

```blade
<eli:alert variant="danger" :icon="true" heading="Payment failed">
    The card was declined by the issuer.
    <x-slot:actions>
        <eli:button size="sm" variant="ghost">Retry</eli:button>
    </x-slot:actions>
</eli:alert>
```

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `secondary`, `success`, `warning`, `danger`, `info` | `null` → `secondary` |
| `icon` | `false`, `true`, or an icon name string | `false` |
| `heading` | string | `null` |
| `inline` | boolean | `false` |

Variants: `secondary`, `success`, `warning`, `danger`, `info`. Default `secondary`. `icon=true` resolves the configured per-variant icon (`info`, `circle-check`, `triangle-alert`, `octagon-alert`).

Slots: default slot (body), `actions`.

Accessibility: `danger` renders `role="alert"`; every other variant renders `role="status"`. Both are named through `aria-labelledby` pointing at the heading, or at the body when there is no heading.

Gotchas: no built-in dismiss and no internal visibility state — put any dismiss button in the `actions` slot and remove the alert yourself. Caller `role` and `aria-labelledby` attributes are stripped. `inline` removes `flex`, the radius, `px-4`, `py-3` and every `border*` token, then appends `inline-flex`.

## skeleton

Placeholder shape shown while content loads.

```blade
<eli:skeleton class="h-40 w-full" />

<eli:skeleton animate="pulse" class="w-64">
    <eli:skeleton.line class="w-3/4" />
    <eli:skeleton.line size="lg" class="w-1/2" />
</eli:skeleton>
```

| Prop | Values | Default |
| --- | --- | --- |
| `animate` | `shimmer`, `pulse` | `shimmer` |

Variants: `shimmer` (gradient sweep) and `pulse`. Default `shimmer`.

Slots: default slot (nested shapes, e.g. `eli:skeleton.line`).

Accessibility: always `aria-hidden="true"`; it announces nothing. Any loading announcement is the caller's job. Both components append `motion-reduce:animate-none`, and `shimmer` also carries it in its own class set, so reduced motion stops the animation.

Gotchas: caller `aria-hidden` and `class` are stripped before `class()` re-adds the merged set, so `aria-hidden` cannot be overridden. `eli:skeleton.line` takes `size` `base` (`h-4`) or `lg` (`h-6`), default `base`, and renders an empty `div` — it ignores slot content.

## spinner

Small rotating indicator for in-progress work.

```blade
<eli:spinner />

<eli:spinner size="lg" label="Uploading files" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `size` | `xs`, `sm`, `base`, `lg` | `null` → `base` |
| `label` | string | `null` → `__('ui::messages.loading')` |

Sizes: `xs` (`size-3`), `sm` (`size-4`), `base` (`size-5`), `lg` (`size-6`). Default `base`.

Accessibility: root is `role="status"` with `aria-live="polite"`; the visible ring is `aria-hidden="true"` and the label sits in an `sr-only` span, translated by default.

Gotchas: caller `role` and `aria-live` are stripped, so the status contract cannot be weakened. Reduced motion adds `motion-reduce:animate-none` to the ring only; the status text stays.
