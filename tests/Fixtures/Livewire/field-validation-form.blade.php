<div>
    <ui:field name="email" label="Email" description="Your work address" required>
        <ui:field-probe type="email" wire:model.live="email" />
    </ui:field>

    <ui:field.error name="email" />

    <button type="button" wire:click="save">Save</button>
</div>
