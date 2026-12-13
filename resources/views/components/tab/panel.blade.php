@props([
    'name',
])

@aware([
    'default' => null,
])

@php
    $selected = (string) $default === (string) $name;
    $key = \Illuminate\Support\Str::slug($name);

    // APG: the panel is a tab stop only when it does not already contain one.
    $focusable = (bool) preg_match('/<(?:a\s|button\b|input\b|select\b|textarea\b)/i', $slot->toHtml());

    // The widget toggles these state classes; `ui-transition` animates opacity
    // and transform, and its reduced-motion rule (plus the Tailwind variant)
    // neutralizes the fade when the user asks for no motion.
    $state = $selected ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-0.5';
@endphp

<div
    id="ui-tab-{{ $key }}-panel"
    role="tabpanel"
    data-ui-tab-panel="{{ $name }}"
    aria-labelledby="ui-tab-{{ $key }}"
    @if (! $selected) hidden @endif
    @if (! $focusable) tabindex="0" @endif
    {{ $attributes->class(trim('ui-transition motion-reduce:transition-none '.$state.' '.(string) config('ui.variants.tabs.panel', ''))) }}
>
    {{ $slot }}
</div>
