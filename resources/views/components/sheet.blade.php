@props([
    'name',
    'position' => 'right',
    'size' => null,
    'dismissible' => true,
    'escapable' => true,
    'closable' => true,
])

@php
    $dismissible = filter_var($dismissible, FILTER_VALIDATE_BOOLEAN);
    $escapable = filter_var($escapable, FILTER_VALIDATE_BOOLEAN);
    $closable = filter_var($closable, FILTER_VALIDATE_BOOLEAN);

    $positionClass = config('ui.variants.sheet.positions.'.$position);

    if (! is_string($positionClass)) {
        throw new \InvalidArgumentException(sprintf(
            'UI component [sheet] does not support position [%s]. Allowed position: %s.',
            $position,
            implode(', ', array_keys((array) config('ui.variants.sheet.positions', []))),
        ));
    }

    $caller = $attributes->get('class');
    $extra = is_string($caller) && $caller !== '' ? [$caller] : [];
    $extra[] = $positionClass;
    $extra[] = 'relative';

    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes('sheet', null, $size, $extra));
    $titleId = 'ui-sheet-'.\Illuminate\Support\Str::random(8);
@endphp

<div x-data="uiDialog({ name: {{ \Illuminate\Support\Js::from($name) }}, dismissible: {{ \Illuminate\Support\Js::from($dismissible) }}, escapable: {{ \Illuminate\Support\Js::from($escapable) }} })">
    <dialog
        x-ref="dialog"
        wire:ignore
        aria-modal="true"
        data-position="{{ $position }}"
        @if (isset($header)) aria-labelledby="{{ $titleId }}" @else aria-label="{{ $name }}" @endif
        x-on:cancel="onCancel($event)"
        x-on:close="onClose()"
        x-on:click="onClickBackdrop($event)"
        {{ $attributes->except(['class', 'aria-modal', 'aria-labelledby', 'aria-label'])->class($classes) }}
    >
        @if ($closable)
            <button
                type="button"
                x-on:click="hide()"
                aria-label="{{ __('ui::messages.close') }}"
                class="ui-sheet-close absolute end-4 top-4 inline-flex size-8 items-center justify-center rounded-[var(--ui-radius-sm)] text-ui-muted-foreground hover:bg-ui-accent hover:text-ui-accent-foreground focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none"
            >
                <ui:icon name="x" size="sm" />
            </button>
        @endif

        @isset($header)
            <div id="{{ $titleId }}" class="ui-sheet-header">{{ $header }}</div>
        @endisset

        <div class="ui-sheet-body">{{ $slot }}</div>

        @isset($footer)
            <div class="ui-sheet-footer">{{ $footer }}</div>
        @endisset
    </dialog>
</div>
