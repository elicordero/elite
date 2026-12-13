@props([
    'loading' => false,
])

@php
    $wrapperClass = (string) config('ui.variants.table.wrapper', '');
    $tableClass = (string) config('ui.variants.table.table', '');
    $emptyClass = (string) config('ui.variants.table.empty', '');

    $slotHtml = $slot->toHtml();

    $bodyRows = '';
    $hasRows = false;

    if (preg_match('/<tbody\b[^>]*>(.*?)<\/tbody>/is', $slotHtml, $body)) {
        $bodyRows = $body[1];
        $hasRows = (bool) preg_match('/<tr\b/i', $bodyRows);
    }

    $emptyHtml = isset($empty) ? trim($empty->toHtml()) : '';

    if ($emptyHtml !== '' && ! $hasRows) {
        $colspan = 1;

        if (preg_match('/<thead\b[^>]*>(.*?)<\/thead>/is', $slotHtml, $head)) {
            $colspan = max(1, preg_match_all('/<th\b/i', $head[1]));
        }

        $emptyRow = '<tr><td colspan="'.$colspan.'" class="'.$emptyClass.'">'.$emptyHtml.'</td></tr>';

        if (str_contains($slotHtml, '</tbody>')) {
            $slotHtml = preg_replace('/<\/tbody>/i', $emptyRow.'</tbody>', $slotHtml, 1);
        } else {
            $slotHtml .= '<tbody>'.$emptyRow.'</tbody>';
        }
    }
@endphp

<div {{ $attributes->class($wrapperClass) }}>
    <table @if ($loading) aria-busy="true" @endif class="{{ $tableClass }}">
        {!! $slotHtml !!}
    </table>
</div>
