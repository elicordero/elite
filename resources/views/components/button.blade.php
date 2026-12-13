@props([
    'as' => 'button',
    'href' => null,
    'type' => 'button',
    'variant' => null,
    'size' => null,
    'square' => false,
    'loading' => false,
    'disabled' => false,
    'align' => 'center',
])

@php
    $isAnchor = $as === 'a' || $href !== null;
    $inert = $disabled || $loading;

    $caller = $attributes->get('class');
    $extra = [];

    if ($square) {
        $extra[] = match ($size ?? 'base') {
            'xs' => 'size-6',
            'sm' => 'size-8',
            'lg' => 'size-10',
            default => 'size-9',
        };
    }

    if ($isAnchor && $inert) {
        $extra[] = 'pointer-events-none opacity-70';
    }

    if ($loading) {
        $extra[] = 'pointer-events-none opacity-70';
    }

    $extra[] = match ($align) {
        'start' => 'justify-start',
        'end' => 'justify-end',
        default => 'justify-center',
    };

    if (is_string($caller) && $caller !== '') {
        $extra[] = $caller;
    }

    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes('button', $variant, $size, $extra));

    $attributes = $attributes->except('class')->class($classes);

    if (! $isAnchor && $inert) {
        $attributes = $attributes->merge(['disabled' => true]);
    }

    if ($isAnchor && $inert) {
        $attributes = $attributes->merge(['aria-disabled' => 'true', 'tabindex' => '-1']);
    }

    if ($loading) {
        $attributes = $attributes->merge(['aria-busy' => 'true']);
    }

    $trailing = $iconTrailing ?? ($__laravel_slots['icon:trailing'] ?? null);
@endphp

@if ($isAnchor)
    <a @if ($href !== null && ! $inert) href="{{ $href }}" @endif {{ $attributes }}>@isset($icon){{ $icon }}@endisset{{ $slot }}@isset($trailing){{ $trailing }}@endisset</a>
@else
    <button type="{{ $type }}" {{ $attributes }}>@isset($icon){{ $icon }}@endisset{{ $slot }}@isset($trailing){{ $trailing }}@endisset</button>
@endif
