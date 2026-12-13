@props([
    'name',
    'message' => null,
    'bag' => 'default',
    'deep' => true,
    'icon' => true,
])

@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;

    $errorBag = match (true) {
        $errors instanceof \Illuminate\Support\ViewErrorBag => $errors->getBag($bag),
        $errors instanceof \Illuminate\Contracts\Support\MessageBag => $errors,
        default => new \Illuminate\Support\MessageBag,
    };

    $resolved = $message;

    if ($resolved === null) {
        $messages = $errorBag->getMessages();

        $found = $deep
            ? (data_get($messages, $name) ?? ($messages[$name] ?? null))
            : ($messages[$name] ?? null);

        $resolved = is_array($found)
            ? \Illuminate\Support\Arr::first(\Illuminate\Support\Arr::flatten($found))
            : $found;
    }
@endphp

@if (filled($resolved))
    <p id="{{ $name }}-error" role="alert" {{ $attributes->class('ui-field-error flex items-center gap-1.5 text-sm text-ui-destructive') }}>
        @if ($icon)
            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 8v4" />
                <path d="M12 16h.01" />
            </svg>
        @endif

        <span>{{ $resolved }}</span>
    </p>
@endif
