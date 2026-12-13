@props([
    'target',
])

{{-- Decoration only: the control's own value change is the feedback that matters. --}}
@if (filled($target))
    <span {{ $attributes->class('ui-field-loading') }} wire:loading.delay.shorter wire:target="{{ $target }}" aria-hidden="true"></span>
@endif
