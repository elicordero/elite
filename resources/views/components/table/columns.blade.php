<thead {{ $attributes->class((string) config('ui.variants.table.head', '')) }}>
    <tr>
        {{ $slot }}
    </tr>
</thead>
