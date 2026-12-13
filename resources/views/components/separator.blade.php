@props([
    'orientation' => 'horizontal',
    'variant' => 'default',
])

@php
    $vertical = $orientation === 'vertical';
    $hasLabel = ! $vertical && isset($label) && filled($label);

    $ui = app(\EliCordero\Ui\Ui::class);
    $line = $ui->classes('separator', $variant);

    $caller = $attributes->get('class');
    $extra = [];

    if ($vertical) {
        $extra[] = 'h-full w-px self-stretch';
    } elseif (! $hasLabel) {
        $extra[] = 'h-px w-full';
    }

    if (is_string($caller) && $caller !== '') {
        $extra[] = $caller;
    }

    $classes = $ui->classes('separator', $variant, null, $extra);

    $attributes = $attributes->except('class');
@endphp

{{-- One separator role for both orientations: role="separator" + aria-orientation. --}}
@if ($vertical)
    <div role="separator" aria-orientation="vertical" class="{{ $classes }}" {{ $attributes }}></div>
@elseif ($hasLabel)
    <div role="separator" aria-orientation="horizontal" class="flex w-full items-center gap-3" {{ $attributes }}>
        <span class="h-px flex-1 {{ $line }}"></span>
        <span class="text-xs text-ui-muted-foreground">{{ $label }}</span>
        <span class="h-px flex-1 {{ $line }}"></span>
    </div>
@else
    <div role="separator" aria-orientation="horizontal" class="{{ $classes }}" {{ $attributes }}></div>
@endif
