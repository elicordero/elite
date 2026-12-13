@props([
    'level' => 3,
    'size' => 'base',
])

@php
    $level = (int) $level;
    $level = $level >= 1 && $level <= 6 ? $level : 3;
@endphp

<h{{ $level }} {{ $attributes->class('ui-card-heading font-semibold text-ui-card-foreground text-'.$size) }}>{{ $slot }}</h{{ $level }}>
