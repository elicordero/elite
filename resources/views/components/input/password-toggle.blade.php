<button
    type="button"
    class="ui-transition inline-flex size-7 shrink-0 items-center justify-center rounded-[var(--ui-radius-sm)] text-ui-muted-foreground hover:text-ui-foreground focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none"
    x-on:click="toggle()"
    aria-pressed="false"
    aria-label="{{ __('ui::messages.show_password') }}"
    title="{{ __('ui::messages.show_password') }}"
    x-bind:aria-pressed="shown ? 'true' : 'false'"
    x-bind:aria-label="shown
        ? @js(__('ui::messages.hide_password'))
        : @js(__('ui::messages.show_password'))"
    x-bind:title="shown
        ? @js(__('ui::messages.hide_password'))
        : @js(__('ui::messages.show_password'))"
>
    <ui:icon name="eye" size="sm" x-show="!shown" />
    <ui:icon name="eye-off" size="sm" x-show="shown" />
</button>
