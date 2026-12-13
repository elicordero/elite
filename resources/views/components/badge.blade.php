@props([
    'variant' => null,
    'color' => null,
    'size' => null,
    'rounded' => false,
    'as' => 'span',
])

@php
    $definition = (array) config('ui.variants.badge', []);
    $sizes = (array) ($definition['sizes'] ?? []);
    $colors = (array) ($definition['colors'] ?? []);

    $size ??= $definition['defaults']['size'] ?? 'default';
    $color ??= $definition['defaults']['color'] ?? 'neutral';
    $variant ??= $definition['defaults']['variant'] ?? 'solid';

    if (! array_key_exists($size, $sizes)) {
        throw new \InvalidArgumentException(sprintf(
            'UI component [badge] does not support size [%s]. Allowed size: %s.',
            $size,
            implode(', ', array_keys($sizes)),
        ));
    }

    if (! array_key_exists($color, $colors)) {
        throw new \InvalidArgumentException(sprintf(
            'UI component [badge] does not support color [%s]. Allowed colors: %s.',
            $color,
            implode(', ', array_keys($colors)),
        ));
    }

    $tones = (array) $colors[$color];

    if (! array_key_exists($variant, $tones)) {
        throw new \InvalidArgumentException(sprintf(
            'UI component [badge] does not support variant [%s]. Allowed variant: %s.',
            $variant,
            implode(', ', array_keys($tones)),
        ));
    }

    if (! in_array($as, ['span', 'a', 'button'], true)) {
        throw new \InvalidArgumentException(sprintf(
            'UI component [badge] does not support as [%s]. Allowed as: span, a, button.',
            $as,
        ));
    }

    $caller = $attributes->get('class');

    $sizeClasses = $sizes[$size];

    if ($rounded) {
        // The concat merger keeps both radius utilities; drop the size radius
        // so the pill radius is the only one applied.
        $sizeClasses = trim((string) preg_replace('/\S*rounded-\S*/', '', $sizeClasses));
    }

    // Badge colors live under colors.<color>.<variant>, not under variants,
    // so base, size and tone are merged directly from the same config entry.
    $classes = app(\EliCordero\Ui\Support\ClassMerger::class)->merge(array_filter([
        $definition['base'] ?? '',
        $sizeClasses,
        $tones[$variant],
        $rounded ? 'rounded-full' : null,
        is_string($caller) ? $caller : null,
    ]));

    $attributes = $attributes->except('class')->class($classes);
@endphp

@if ($as === 'a')
    <a {{ $attributes }}>@isset($icon)<span aria-hidden="true">{{ $icon }}</span>@endisset{{ $slot }}</a>
@elseif ($as === 'button')
    <button {{ $attributes->merge(['type' => 'button']) }}>@isset($icon)<span aria-hidden="true">{{ $icon }}</span>@endisset{{ $slot }}</button>
@else
    <span {{ $attributes }}>@isset($icon)<span aria-hidden="true">{{ $icon }}</span>@endisset{{ $slot }}</span>
@endif
