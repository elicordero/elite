<div>
    <ui:field name="email">
        <ui:input
            id="email"
            type="email"
            value="{{ $email }}"
            wire:model.live.blur="email"
            wire:key="email-control"
            wire:ignore
            wire:transition
        />
    </ui:field>

    <ui:field.error name="email" />

    <button type="button" wire:click="save">Save</button>
</div>
