@props([
    'size' => null,
    'label' => null,
])

@php
    $label = $label ?? __('ui::messages.loading');
    $visual = trim(app(\EliCordero\Ui\Ui::class)->classes('spinner', null, $size, ['motion-reduce:animate-none']));

    $root = 'inline-flex items-center';
    $callerClass = $attributes->get('class');

    if (is_string($callerClass) && $callerClass !== '') {
        $root .= ' '.$callerClass;
    }
@endphp

<span {{ $attributes->except(['class', 'role', 'aria-live'])->class($root) }} role="status" aria-live="polite">
    <span aria-hidden="true" class="{{ $visual }}"></span>
    <span class="sr-only">{{ $label }}</span>
</span>
