@props([
    'size' => 'base',
])

@php
    $extra = ['motion-reduce:animate-none'];
    $callerClass = $attributes->get('class');

    if (is_string($callerClass) && $callerClass !== '') {
        $extra[] = $callerClass;
    }

    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes('skeleton', null, $size, $extra));
@endphp

<div {{ $attributes->except(['class', 'aria-hidden'])->class($classes) }} aria-hidden="true"></div>
