@props([
    'name',
    'set' => config('ui.icons.set'),
    'size' => 'base',
    'label' => null,
])

@php
    $sizes = (array) config('ui.icons.sizes', []);

    if (! array_key_exists($size, $sizes)) {
        throw new \InvalidArgumentException(sprintf(
            'UI component [icon] does not support size [%s]. Allowed size: %s.',
            $size,
            implode(', ', array_keys($sizes)),
        ));
    }

    $class = trim($sizes[$size].' '.$attributes->get('class'));

    $svgAttributes = $label
        ? ['role' => 'img', 'aria-label' => $label]
        : ['aria-hidden' => 'true'];

    $svg = svg($set.'-'.$name, $class, $svgAttributes);
@endphp

{!! $svg->toHtml() !!}
