@props([
    'name',
    'size' => null,
    'handle' => true,
    'dismissible' => true,
    'escapable' => true,
    'closable' => true,
])

@php
    $handle = filter_var($handle, FILTER_VALIDATE_BOOLEAN);
    $dismissible = filter_var($dismissible, FILTER_VALIDATE_BOOLEAN);
    $escapable = filter_var($escapable, FILTER_VALIDATE_BOOLEAN);
    $closable = filter_var($closable, FILTER_VALIDATE_BOOLEAN);

    $caller = $attributes->get('class');
    $extra = is_string($caller) && $caller !== '' ? [$caller] : [];
    $extra[] = 'relative';

    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes('drawer', null, $size, $extra));
    $titleId = 'ui-drawer-'.\Illuminate\Support\Str::random(8);
@endphp

<div x-data="uiDialog({ name: {{ \Illuminate\Support\Js::from($name) }}, dismissible: {{ \Illuminate\Support\Js::from($dismissible) }}, escapable: {{ \Illuminate\Support\Js::from($escapable) }} })">
    <dialog
        x-ref="dialog"
        wire:ignore
        aria-modal="true"
        data-position="bottom"
        @if (isset($header)) aria-labelledby="{{ $titleId }}" @else aria-label="{{ $name }}" @endif
        x-on:cancel="onCancel($event)"
        x-on:close="onClose()"
        x-on:click="onClickBackdrop($event)"
        {{ $attributes->except(['class', 'aria-modal', 'aria-labelledby', 'aria-label'])->class($classes) }}
    >
        @if ($handle)
            <div class="ui-drawer-handle {{ config('ui.variants.drawer.handle') }}" aria-hidden="true"></div>
        @endif

        @if ($closable)
            <button
                type="button"
                x-on:click="hide()"
                aria-label="{{ __('ui::messages.close') }}"
                class="ui-drawer-close absolute end-4 top-4 inline-flex size-8 items-center justify-center rounded-[var(--ui-radius-sm)] text-ui-muted-foreground hover:bg-ui-accent hover:text-ui-accent-foreground focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none"
            >
                <ui:icon name="x" size="sm" />
            </button>
        @endif

        @isset($header)
            <div id="{{ $titleId }}" class="ui-drawer-header">{{ $header }}</div>
        @endisset

        <div class="ui-drawer-body">{{ $slot }}</div>

        @isset($footer)
            <div class="ui-drawer-footer">{{ $footer }}</div>
        @endisset
    </dialog>
</div>
