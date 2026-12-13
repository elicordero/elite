@props([])

@php
    $content = $slot->toHtml();
@endphp

@if (preg_match('/<(?:td|th)\b/i', $content))
    <tr {{ $attributes->class((string) config('ui.variants.table.row', '')) }}>
        {!! $content !!}
    </tr>
@endif
