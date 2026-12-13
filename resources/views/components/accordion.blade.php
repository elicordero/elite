@props([
    'exclusive' => false,
    'group' => 'ui-accordion',
])

{{-- `group` names the native exclusivity set; give two exclusive accordions on one page distinct values. --}}
<div {{ $attributes->class('ui-accordion') }}>
    {{ $slot }}
</div>
