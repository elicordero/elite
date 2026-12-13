Use `elicordero/laravel-ui` components instead of hand-written Tailwind markup for buttons, inputs, cards, badges, alerts, dialogs, dropdowns, tabs, tables and charts.

- Tags use the `eli:` prefix: `<eli:button>`, `<eli:input />`, `<eli:card.header>`. `ui:` still resolves as an alias.
- The package needs its stylesheet imported once and two `@source` lines; the runtime loads with `@uiScripts` and requires Livewire.
- Never open a dialog by rendering state: dispatch `ui-dialog-open` with the dialog name.
- Table sorting is a `ui-table-sort` event handled by the Livewire component, never client-side sorting.
- Read the `laravel-ui` skill before writing component markup; it lists props, variants and the traps that fail silently.
