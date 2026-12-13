# Livewire

Bind component properties, drive the event-based components from the server, and wire validation messages into the shipped error component.

## Runtime requirement

Load the package runtime with `@uiScripts` after publishing the assets, as described in [Installation](installation.md). The package never bundles or starts Alpine: it registers its widgets during Livewire's `livewire:init` event, using the Alpine instance Livewire owns.

A page that never loads Livewire still renders the markup, but the widgets never register and the interactive components degrade to static markup:

- Dialogs, sheets, and drawers never open; the triggers do nothing and focus management does not run.
- Dropdown, popover, tooltip, and context menu panels stay hidden and their triggers never report expansion.
- Tabs do not switch; only the server-rendered selection is visible.
- Combobox and command do not filter, navigate, or select, so the bound value never changes.
- Calendar month navigation and day selection dispatch no events; the date picker's popover does not open.
- Table sort buttons dispatch nothing.
- Sidebar collapse does not work.
- OTP still accepts typing, but sanitization, the completion event, and automatic submit do not run.

These families keep working without the runtime because they are plain markup or native disclosure: buttons, inputs, textareas, selects, checkboxes, switches, radios, labels, fields, badges, alerts, cards, separators, skeletons, spinners, accordion (native `<details>`), charts (server-rendered SVG with a hidden table), and the table markup itself.

## Where `wire:model` goes

| Family | Where the binding goes |
| --- | --- |
| `input`, `textarea`, `select` | On the component tag; it is forwarded to the native control. A `multiple` select binds an array. |
| `checkbox`, `switch` | On the component tag; it reaches the checkbox input. For `switch`, that is the hidden input, not the visible track. |
| `radio.item` | On every item. `radio.group` takes no binding and passes the shared `name` down. |
| `otp` | On the component tag; it lands on the single text input, and the widget re-emits the cleaned value. |
| `combobox` | On the component tag; it moves to the hidden value input, so the property receives the option value. |
| `date-picker` | On the wrapper, not the input. The input is read-only; listen for `ui-calendar-select` to receive the chosen date. |
| `button` | No model. `wire:click`, `wire:loading`, and `wire:target` pass through to the rendered control. |
| `field`, `field.error` | No binding. The inner control binds; the field only forwards `name` and `required`. |
| `dialog`, `sheet`, `drawer` | No model for the open state. Dispatch `ui-dialog-open` and `ui-dialog-close` instead. |
| `tabs`, `table`, `calendar` | Server-driven by events: `ui-tabs-select`, `ui-table-sort`, `ui-calendar-select`, and `ui-calendar-month`. |
| `chart` | No binding. Pass `labels` and `series` arrays; a Livewire update replaces the whole SVG. |

For the full prop list of each component, read the reference linked from the [documentation index](README.md#where-the-details-live).

## Combobox and the hidden-input rule

Put `wire:model` on the combobox itself:

```blade
<eli:combobox name="country" wire:model="country" placeholder="Country">
    <eli:combobox.option value="cr" label="Costa Rica" />
    <eli:combobox.option value="mx" label="Mexico" keywords="mex" />
</eli:combobox>
```

The visible input holds only the typed query. The component renders a hidden value input, and that is where `wire:model` and `wire:change` are forwarded, so the bound property receives the option **value**, never its label. The hidden input exists only when `name`, a `wire:model` attribute, or `wire:change` is present; a bare `<eli:combobox>` submits nothing.

Filtering is client-side over the options already rendered. There is no remote search and no server request, so the options must come from the server render.

## Table sorting is a server event

A sortable header dispatches `ui-table-sort` with the column key and the next direction. Render the current state back into the column:

```blade
<eli:table>
    <eli:table.columns>
        <eli:table.column
            key="name"
            sortable
            :sorted="$sortColumn === 'name'"
            :direction="$sortDirection"
        >Name</eli:table.column>
    </eli:table.columns>

    <eli:table.rows>
        @foreach ($projects as $project)
            <eli:table.row>
                <eli:table.cell>{{ $project->name }}</eli:table.cell>
            </eli:table.row>
        @endforeach
    </eli:table.rows>
</eli:table>
```

Handle the event in the Livewire component and re-query with the new values:

```php
use Livewire\Attributes\On;

public string $sortColumn = 'name';

public string $sortDirection = 'asc';

#[On('ui-table-sort')]
public function sortBy(string $column, string $direction): void
{
    $this->sortColumn = $column;
    $this->sortDirection = $direction;
}
```

The component ships no client-side sorting. Sort rows in the query, not in Blade or JavaScript.

## Opening a dialog from the server

The open state belongs to the browser; `wire:model` on it is not supported because the DOM morph strips the `open` attribute. Dispatch the event instead:

```blade
<eli:button wire:click="openDialog">Edit project</eli:button>

<eli:dialog name="edit" size="sm">
    <x-slot:header>Edit project</x-slot:header>
    Rename the project and save.
    <x-slot:footer>
        <eli:dialog.close for="edit" class="text-sm underline">Cancel</eli:dialog.close>
    </x-slot:footer>
</eli:dialog>
```

```php
public function openDialog(): void
{
    $this->dispatch('ui-dialog-open', name: 'edit');
}

public function closeDialog(): void
{
    $this->dispatch('ui-dialog-close', name: 'edit');
}
```

The same events open and close sheets and drawers. The dialog subtree carries `wire:ignore`, so a Livewire re-render does not update its content; keep server state outside the dialog or render the body through a nested component.

## Validation and error wiring

Validation stays server-side. The control derives its invalid state from the error bag, and `eli:field.error` renders the message and the `{name}-error` id that the control references through `aria-describedby`. When the error clears, the invalid state, the message, and the reference all disappear.

```blade
<form wire:submit="save">
    <eli:field name="email" label="Email" required>
        <eli:input name="email" type="email" wire:model.live.blur="email" />
        <eli:field.error name="email" />
    </eli:field>

    <eli:button type="submit" variant="primary">Save</eli:button>
</form>
```

```php
public string $email = '';

public function save(): void
{
    $this->validate([
        'email' => ['required', 'email'],
    ]);
}
```

Wrap the control in `eli:field` with the same `name` so the field can associate the label and forward `required`. The input component has no `required` prop of its own; a bare `required` attribute only renders the HTML attribute. `eli:field.error` accepts `message`, `bag`, `deep`, and `icon` when you need an override; see the forms reference for those prop details.

The package never replaces server validation with client state: a valid-looking field is still validated on submit, and server errors win.

See [Theming](theming.md) for the tokens these components use, [Customizing](customizing.md) for replacing a component, and the [documentation index](README.md) for the other pages.

## Loading state on a live field

A control carrying `wire:model.live`, `wire:model.blur` or `wire:model.change` renders a small, decorative indicator inside the field while its own request is in flight. The package derives the target from the binding, so `wire:model.live="form.email"` scopes to `form.email` rather than to the whole form.

It is `aria-hidden`: a live region firing on every keystroke is noise for screen-reader users, and the value change is the feedback that matters. Nothing is disabled while the request runs.

A deferred `wire:model` shows nothing, because it only submits with the form — a spinner there would be untrue.
