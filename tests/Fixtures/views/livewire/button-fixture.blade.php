<div>
    <span id="outside">Outside</span>

    <ui:button
        id="counter"
        variant="primary"
        wire:click="increment"
        wire:loading.attr="disabled"
        wire:target="increment"
    >
        Count: {{ $count }}
    </ui:button>
</div>
