@props([
    'variant' => null,
    'icon' => false,
    'heading' => null,
    'inline' => false,
])

@php
    $variant = $variant ?? 'secondary';
    $ui = app(\EliCordero\Ui\Ui::class);

    $extra = [];
    $callerClass = $attributes->get('class');

    if (is_string($callerClass) && $callerClass !== '') {
        $extra[] = $callerClass;
    }

    $classes = trim($ui->classes('alert', $variant, null, $extra));

    if ($inline) {
        // Strip the block framing so the alert flows within surrounding text.
        $classes = trim(implode(' ', array_filter(
            preg_split('/\s+/', $classes) ?: [],
            fn (string $token): bool => ! in_array($token, ['flex', 'rounded-[var(--ui-radius-md)]', 'px-4', 'py-3', 'border'], true)
                && ! str_starts_with($token, 'border-'),
        ))).' inline-flex';
    }

    $labelId = 'ui-alert-'.\Illuminate\Support\Str::random(8);
    $role = $variant === 'danger' ? 'alert' : 'status';
    $iconName = $icon === true ? (string) config('ui.variants.alert.icons.'.$variant, 'info') : $icon;
@endphp

<div {{ $attributes->except(['class', 'role', 'aria-labelledby'])->class($classes) }} role="{{ $role }}" aria-labelledby="{{ $labelId }}">
    @if (is_string($iconName) && $iconName !== '')
        <ui:icon :name="$iconName" class="mt-0.5 shrink-0" />
    @endif

    <div class="ui-alert-content min-w-0 flex-1">
        @if ($heading !== null)
            <p id="{{ $labelId }}" class="ui-alert-heading mb-1 font-medium">{{ $heading }}</p>
        @endif

        <div @if ($heading === null) id="{{ $labelId }}" @endif class="ui-alert-body">{{ $slot }}</div>

        @isset($actions)
            <div class="ui-alert-actions mt-3 flex flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</div>
