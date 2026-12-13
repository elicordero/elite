@props([
    'type' => 'text',
    'size' => null,
    'placeholder' => null,
    'label' => null,
    'description' => null,
    'badge' => null,
    'invalid' => null,
    'disabled' => false,
    'readonly' => false,
    'name' => null,
    'viewable' => false,
])

@aware([
    'name' => $name,
    'invalid' => $invalid,
    'required' => false,
])

@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;

    $liveTarget = null;

    foreach ($attributes->getAttributes() as $key => $value) {
        if (! str_starts_with($key, 'wire:model') || ! is_string($value) || $value === '') {
            continue;
        }

        if (preg_match('/\.(live|blur|change)(\.|$)/', $key) === 1) {
            $liveTarget = $value;

            break;
        }
    }

    $id = $attributes->get('id') ?? $name;
    $isInvalid = $invalid ?? ($name !== null && $errors->has($name));
    $isRequired = (bool) $required;

    $hasDescription = $description !== null
        || $__env->getConsumableComponentData('description') !== null;

    $describedBy = [];

    if ($hasDescription && $id !== null) {
        $describedBy[] = $id.'-description';
    }

    if ($isInvalid && $name !== null) {
        $describedBy[] = $name.'-error';
    }

    $caller = $attributes->get('class');
    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'input', null, $size, is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $attributes = $attributes->except('class')->class($classes)->merge(array_filter([
        'type' => $type,
        'name' => $name,
        'id' => $id,
        'placeholder' => $placeholder,
        'disabled' => $disabled ?: null,
        'readonly' => $readonly ?: null,
        'aria-invalid' => $isInvalid ? 'true' : null,
        'aria-required' => $isRequired ? 'true' : null,
        'aria-describedby' => $describedBy === [] ? null : implode(' ', $describedBy),
    ], fn ($value) => $value !== null));

    $shorthand = $label !== null || $description !== null || $badge !== null;
    $trailing = $__laravel_slots['icon:trailing'] ?? null;
    $viewable = (bool) $viewable && $type === 'password';
    $wrapped = $liveTarget !== null || $viewable;
@endphp

@if (! $shorthand)
    @if ($wrapped)
        <span class="relative inline-flex w-full items-center" @if ($viewable) x-data="uiPassword()" @endif>
    @endif

    <input
        {{ $attributes }}
        @if ($viewable) x-bind:type="shown ? 'text' : 'password'" @endif
    >

    @if ($liveTarget !== null)
        <ui:field.loading target="{{ $liveTarget }}" class="absolute right-9 top-1/2 -translate-y-1/2" />
    @endif

    @if ($viewable)
        <span class="absolute right-1 top-1/2 -translate-y-1/2">
            @include('ui::components.input.password-toggle')
        </span>
    @endif

    @if ($wrapped)
        </span>
    @endif
@else
    <div class="ui-input-field flex flex-col gap-1.5">
        @if ($label !== null)
            <label @if ($id !== null) for="{{ $id }}" @endif class="ui-field-label flex items-center gap-1.5 text-sm font-medium text-ui-foreground">
                <span>{{ $label }}</span>

                @if ($badge !== null)
                    <span class="ui-field-badge rounded-[var(--ui-radius-sm)] bg-ui-secondary px-1.5 text-xs font-normal text-ui-secondary-foreground">{{ $badge }}</span>
                @endif
            </label>
        @elseif ($badge !== null)
            <span class="ui-field-badge rounded-[var(--ui-radius-sm)] bg-ui-secondary px-1.5 text-xs font-normal text-ui-secondary-foreground">{{ $badge }}</span>
        @endif

        @if ($description !== null)
            <p @if ($id !== null) id="{{ $id }}-description" @endif class="ui-field-description text-sm text-ui-muted-foreground">{{ $description }}</p>
        @endif

        <div class="ui-input-control flex items-center gap-2" @if ($viewable) x-data="uiPassword()" @endif>
            @isset($icon)
                <span class="ui-input-icon shrink-0 text-ui-muted-foreground">{{ $icon }}</span>
            @endisset

            <input
                {{ $attributes }}
                @if ($viewable) x-bind:type="shown ? 'text' : 'password'" @endif
            >

            {{-- Inline on purpose: an absolute indicator would sit under a trailing icon. --}}
            <ui:field.loading target="{{ $liveTarget }}" />

            @if ($viewable)
                @include('ui::components.input.password-toggle')
            @endif

            @isset($trailing)
                <span class="ui-input-icon shrink-0 text-ui-muted-foreground">{{ $trailing }}</span>
            @endisset
        </div>
    </div>
@endif
