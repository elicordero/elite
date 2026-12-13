# Forms, actions and icons

Read this file when you compose a form, an action button or an icon and need the exact props, variants, slots and binding rules of the `eli:` components.

## button

Actionable control that renders a native `<button>` or, with `href`, a native `<a>`.

```blade
<eli:button variant="primary" type="submit" wire:click="save">Save</eli:button>

<eli:button href="{{ route('dashboard') }}" variant="ghost" size="sm">Backup</eli:button>

<eli:button square aria-label="Close"><eli:icon name="x" /></eli:button>
```

| Prop | Values | Default |
| --- | --- | --- |
| `as` | `button`, `a` | `button` |
| `href` | string \| null | `null` |
| `type` | any button type (`button`, `submit`, `reset`) | `button` |
| `variant` | see Variants | `outline` (config `ui.variants.button.defaults.variant`) |
| `size` | see Sizes | `base` (config `ui.variants.button.defaults.size`) |
| `square` | bool | `false` |
| `loading` | bool | `false` |
| `disabled` | bool | `false` |
| `align` | `start`, `center`, `end` | `center` |

Variants: `primary`, `filled`, `outline` (default), `ghost`, `subtle`, `danger`, `link`, plus aliases `default` (= `primary`), `secondary` (= `subtle`), `destructive` (= `danger`).

Sizes: `xs`, `sm`, `base` (default), `lg`.

Slots: `default`, `icon` (before the label), `icon:trailing` (after the label).

Livewire: `wire:click`, `wire:loading.attr`, `wire:target` and `id` pass through to the rendered control; `wire:model` does not apply here.

Gotchas: supplying `href` (or `as="a"`) renders an anchor, ignores `type` and, when `disabled` or `loading`, drops `href` and adds `aria-disabled="true"` + `tabindex="-1"`; `loading` also adds `aria-busy="true"`.

## icon

Inline SVG resolved from a registered icon set, sized in fixed steps.

```blade
<eli:icon name="settings" />
<eli:icon name="circle-check" size="sm" label="Saved" />
<eli:icon name="trash-2" class="text-ui-destructive" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `name` | icon name inside the set | required |
| `set` | any registered Blade Icons set | `lucide` (config `ui.icons.set`) |
| `size` | see Sizes | `base` |
| `label` | string \| null | `null` |

Sizes: `xs` (16px), `sm` (20px), `base` (24px, default), `lg` (28px).

Livewire: no binding; it is a presentation element.

Gotchas: an unknown `size` throws an `InvalidArgumentException` listing the allowed steps, and an unknown `name` throws naming the icon and set — neither degrades to an empty SVG; a caller `class` is appended next to the size class, and without `label` the SVG is `aria-hidden="true"`.

## label

Standalone `<label>` for cases where the control is not composed by `eli:field`.

```blade
<eli:label for="email" required>Email</eli:label>
<eli:label for="plan" badge="Pro">Plan</eli:label>
```

| Prop | Values | Default |
| --- | --- | --- |
| `for` | string \| null | `null` |
| `badge` | string \| null | `null` |
| `required` | bool | `false` |

Slots: `default` (label text), `trailing` (rendered after the badge/required marker).

Livewire: no binding; `for` must match the control's `id`.

Gotchas: `badge` and `required` are mutually exclusive — `badge` wins and the required marker is never rendered alongside it.

## input

Native `<input>`, with or without the built-in label/description wrapper.

```blade
<eli:input name="email" type="email" size="sm" wire:model="email"
    label="Email" description="We never share it." placeholder="you@example.com" />

<eli:input name="search" wire:model.live.debounce.300ms="search">
    <x-slot:icon><eli:icon name="search" size="xs" /></x-slot:icon>
</eli:input>
```

| Prop | Values | Default |
| --- | --- | --- |
| `type` | any input type | `text` |
| `size` | see Sizes | `base` (config `ui.variants.input.defaults.size`) |
| `placeholder` | string \| null | `null` |
| `label` | string \| null | `null` |
| `description` | string \| null | `null` |
| `badge` | string \| null | `null` |
| `invalid` | bool \| null | `null` (derived from `$errors->has($name)`) |
| `disabled` | bool | `false` |
| `readonly` | bool | `false` |
| `name` | string \| null | `null` |

Sizes: `xs`, `sm`, `base` (default).

Slots: `icon`, `icon:trailing`.

Livewire: `wire:model` lands on the `<input>` itself, never on the wrapper; `id` defaults to `name`.

Gotchas: `icon` and `icon:trailing` render only when the shorthand wrapper is active, i.e. when `label`, `description` or `badge` is present; `required` is not a prop — a bare attribute only renders the HTML attribute, wrap the input in `<eli:field required>` to get `aria-required="true"`; `aria-describedby` always contains `{id}-description` before `{name}-error`.

Slots: `icon`, `icon:trailing`. `viewable` adds an eye toggle for `type="password"`: a non-submitting button that flips the field's type in the browser, exposes `aria-pressed` and a translated label, and leaves the value and the model binding untouched.

## textarea

Native `<textarea>` with rows, resize direction and the same optional field wrapper.

```blade
<eli:textarea name="notes" rows="6" resize="both" wire:model="notes"
    label="Notes" description="Markdown supported." />
```

| Prop | Values | Default |
| --- | --- | --- |
| `rows` | int | `4` |
| `resize` | `vertical`, `horizontal`, `both`, `none` | `vertical` |
| `label` | string \| null | `null` |
| `description` | string \| null | `null` |
| `badge` | string \| null | `null` |
| `invalid` | bool \| null | `null` (derived from `$errors->has($name)`) |
| `disabled` | bool | `false` |
| `readonly` | bool | `false` |
| `name` | string \| null | `null` |

Slots: `default` (initial content).

Livewire: `wire:model` lands on the `<textarea>`; content is read from the slot.

Gotchas: there is no `size` dimension — passing `size` reaches the element as a stray attribute; the slot is the initial value, so do not also pass `value`.

## select

Native `<select>`; the only supported variant is the native element.

```blade
<eli:select name="country" label="Country" placeholder="Pick one" wire:model="country">
    <option value="us">United States</option>
    <option value="ca">Canada</option>
</eli:select>
```

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `native` | `native` |
| `size` | see Sizes | `base` (config `ui.variants.select.defaults.size`) |
| `label` | string \| null | `null` |
| `badge` | string \| null | `null` |
| `placeholder` | string \| null | `null` |
| `multiple` | bool | `false` |
| `disabled` | bool | `false` |

Variants: `native` (only allowed value, default).

Sizes: `xs`, `sm`, `base` (default).

Slots: `default` (`<option>` elements).

Livewire: `wire:model` lands on the `<select>`; with `multiple` the bound property must be an array.

Gotchas: `variant="listbox"` or `"combobox"` throws an `InvalidArgumentException` naming the allowed value and renders no control; `placeholder` is a disabled empty option, not a value; `description` and `invalid` are accepted but read from attributes, so they never appear in the output.

The open list is drawn by the operating system: options accept background and colour only. For a list that matches the design, use `eli:combobox`.

## checkbox

Native `<input type="checkbox">` followed by an optional sibling label and description.

```blade
<eli:checkbox name="terms" value="accepted" label="I accept the terms" wire:model="terms" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `label` | string \| null | `null` |
| `value` | string \| null | `null` |
| `checked` | bool | `false` |
| `indeterminate` | bool | `false` |
| `disabled` | bool | `false` |

Livewire: `wire:model` lands on the checkbox input; pass `value` when the property holds an array of selected values.

Gotchas: it renders a bare input plus sibling `<label>`/`<p>` nodes, so wrap it yourself for layout; `indeterminate` emits the attribute and `aria-checked="mixed"`, but browsers do not derive the visual dash from that attribute — set the DOM property for the native look.

## switch

Checkbox input with `role="switch"` and a CSS track/thumb; toggles on Space like a checkbox.

```blade
<eli:switch name="notifications" label="Notifications" wire:model="notifications" />
<eli:switch name="compact" label="Compact rows" align="end" wire:model="compact" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `label` | string \| null | `null` |
| `align` | `start`, `end` | `start` |
| `checked` | bool | `false` |
| `disabled` | bool | `false` |

Livewire: `wire:model` lands on the hidden checkbox input, not on the visible track.

Gotchas: the input is `peer sr-only` and the track/thumb classes come straight from `ui.variants.switch`, so the rendered `<label>` is the hit area — do not wrap it in another label; `align="end"` reverses the row so the label comes before the switch; any value other than `end` behaves like `start`.

## radio.group

Container that groups radio items under one shared name.

```blade
<eli:radio.group name="role" label="Role" required>
    <eli:radio.item value="admin" label="Admin" wire:model="role" />
    <eli:radio.item value="editor" label="Editor" wire:model="role" />
</eli:radio.group>
```

| Prop | Values | Default |
| --- | --- | --- |
| `label` | string \| null | `null` |

Slots: `default` (`eli:radio.item` children).

Livewire: the group takes no binding; it strips `name` from its own attributes and each item inherits it, so `wire:model` goes on every item.

Gotchas: it renders a `<fieldset>` only when `label` or `description` is present, otherwise a `<div>`; `required` shows the indicator and is inherited by the items, but the group itself has no control.

## radio.item

One native `<input type="radio">` inside an `eli:radio.group`.

```blade
<eli:radio.group name="plan" label="Plan">
    <eli:radio.item value="pro" label="Pro" description="Unlimited projects" icon="<svg …</svg>" />
</eli:radio.group>
```

| Prop | Values | Default |
| --- | --- | --- |
| `value` | string \| null | `null` |
| `label` | string \| null | `null` |
| `description` | string \| null | `null` |
| `disabled` | bool | `false` |
| `icon` | string \| null (raw HTML) | `null` |

Livewire: `wire:model` lands on each item's radio input; `checked` is not a prop, so pass `:checked` synced with the group property if you also set it server-side.

Gotchas: `icon` is printed unescaped, so it must be trusted markup (an `<eli:icon>` can only be passed as a slot, which this component does not expose); `id` defaults to `{name}-{value}` and must stay unique per item.

## field

Composer that lays out a label, a description and the control slot with one shared id.

```blade
<eli:field name="email" label="Email" description="Work address preferred" required>
    <eli:input name="email" type="email" wire:model="email" />
</eli:field>

<eli:field variant="inline" name="active" label="Active">
    <eli:switch name="active" wire:model="active" />
</eli:field>
```

| Prop | Values | Default |
| --- | --- | --- |
| `variant` | `block`, `inline` | `block` |
| `label` | string \| null | `null` |
| `description` | string \| null | `null` |
| `badge` | string \| null | `null` |
| `required` | bool | `false` |
| `name` | string \| null | `null` |

Variants: `block` (default, stacked), `inline` (label beside the control).

Slots: `default` (the control).

Livewire: nothing binds here; the inner control binds and `name` reaches it through component awareness.

Gotchas: the label's `for` is the field `id` (or `name`), which only matches a child whose id is its own name — set `id` on neither; `variant` is not validated, so any other value renders as `block`; the field forwards `name` and `required` but not `invalid`.

## field.error

Validation message for one property, read from the shared error bag.

```blade
<eli:field name="email" label="Email">
    <eli:input name="email" wire:model="email" />
    <eli:field.error name="email" />
</eli:field>

<eli:field.error name="password" bag="registration" :icon="false" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `name` | error key | required |
| `message` | string \| null | `null` |
| `bag` | error bag name | `default` |
| `deep` | bool | `true` |
| `icon` | bool | `true` |

Livewire: no binding; it reads `$errors` and re-renders with the validation cycle.

Gotchas: with no matching message it renders nothing at all — no element and no `{name}-error` id, which is exactly the id the controls put in `aria-describedby`; `deep` resolves dotted paths like `fields.email`, and with `deep` off that same name must exist literally; `message` overrides the bag.

## otp

One-time-code field: a single text input whose segments are drawn by CSS.

```blade
<eli:otp name="code" :length="6" wire:model="code" submit />

<eli:otp name="pin" mode="numeric" :length="4" private wire:model="pin" />
```

| Prop | Values | Default |
| --- | --- | --- |
| `length` | int (minimum 1) | `6` |
| `mode` | `numeric`, `alpha`, `alphanumeric` | `numeric` |
| `private` | bool | `false` |
| `autocomplete` | string | `one-time-code` |
| `submit` | bool | `false` |
| `name` | string \| null | `null` |
| `disabled` | bool | `false` |
| `invalid` | bool | `false` |
| `size` | see Sizes | none applied when omitted |

Sizes: `sm`, `base`; omitted means no size class (config `ui.variants.otp` declares no default size).

Livewire: `wire:model` lands on the single input; the widget sanitizes the value and re-emits a native `input` event so the bound property receives the cleaned code.

Gotchas: it is one input, not N inputs, so paste, autofill and screen readers work — never split it into per-digit fields; completion arrives as the browser event `ui-otp-complete` with `{ value }`, dispatched once per completed value (editing back does not re-fire it), listen with `#[On('ui-otp-complete')]` or `x-on:ui-otp-complete`; `submit` calls `requestSubmit()` on the parent form on completion; an unknown `mode` silently falls back to `numeric`.
