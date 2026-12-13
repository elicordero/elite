{{--
    Workbench showcase for elicordero/laravel-ui.

    This page renders with no build step: the workbench has no Vite/Tailwind
    pipeline, so the markup below is unstyled until a host imports the package
    stylesheet in its own Tailwind entrypoint, after `tailwindcss`:

        @import "tailwindcss";
        @import "../../vendor/elicordero/laravel-ui/resources/css/ui.css";
        @source "../../vendor/elicordero/laravel-ui/resources/views";
        @source "../../vendor/elicordero/laravel-ui/config/ui.php";

    Interactive components (dialog, dropdown, popover, tabs, combobox, calendar)
    need the Alpine runtime that Livewire owns; a real host loads it with the
    @uiScripts Blade directive. Without it the static markup still renders, but
    overlays stay closed.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel UI · workbench showcase</title>
    @uiScripts
</head>
<body class="bg-ui-background text-ui-foreground">
    <header class="border-b border-ui-border bg-ui-card">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-6 py-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-ui-muted-foreground">elicordero/laravel-ui</p>
                <h1 class="text-xl font-semibold text-ui-card-foreground">Component showcase</h1>
            </div>

            <nav aria-label="Showcase sections" class="flex flex-wrap gap-3 text-sm">
                <a class="text-ui-primary underline-offset-4 hover:underline" href="#actions">Actions</a>
                <a class="text-ui-primary underline-offset-4 hover:underline" href="#forms">Forms</a>
                <a class="text-ui-primary underline-offset-4 hover:underline" href="#display">Display</a>
                <a class="text-ui-primary underline-offset-4 hover:underline" href="#overlays">Overlays</a>
                <a class="text-ui-primary underline-offset-4 hover:underline" href="#advanced">Advanced</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto flex max-w-5xl flex-col gap-16 px-6 py-10">

        {{-- Actions -------------------------------------------------------- --}}
        <section id="actions" class="flex flex-col gap-4">
            <div>
                <h2 class="text-lg font-semibold">Actions</h2>
                <p class="text-sm text-ui-muted-foreground">Button variants, sizes, icon slots, loading state and link mode.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <eli:button variant="primary">Primary</eli:button>
                <eli:button variant="filled">Filled</eli:button>
                <eli:button variant="outline">Outline</eli:button>
                <eli:button variant="ghost">Ghost</eli:button>
                <eli:button variant="subtle">Subtle</eli:button>
                <eli:button variant="danger">Danger</eli:button>
                <eli:button variant="link">Link</eli:button>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <eli:button size="xs">Extra small</eli:button>
                <eli:button size="sm">Small</eli:button>
                <eli:button size="base">Base</eli:button>
                <eli:button size="lg">Large</eli:button>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <eli:button variant="primary">
                    <x-slot:icon><eli:icon name="check" /></x-slot:icon>
                    Save changes
                </eli:button>

                <eli:button variant="outline">
                    Continue
                    <x-slot name="icon:trailing"><eli:icon name="arrow-right" /></x-slot>
                </eli:button>

                <eli:button loading>Saving…</eli:button>

                <eli:button variant="ghost" href="#actions" size="sm">Link mode</eli:button>

                <eli:button square variant="ghost" aria-label="Close"><eli:icon name="x" /></eli:button>
            </div>
        </section>

        {{-- Forms ---------------------------------------------------------- --}}
        <section id="forms" class="flex flex-col gap-6">
            <div>
                <h2 class="text-lg font-semibold">Forms</h2>
                <p class="text-sm text-ui-muted-foreground">Field composition, native controls and the shared error binding.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <eli:field name="email" label="Email" description="We never share it." required>
                    <eli:input type="email" placeholder="you@example.com" wire:model.blur="email" invalid />
                    <eli:field.error name="email" message="Enter a valid email address." />
                </eli:field>

                <eli:field name="country" label="Country">
                    <eli:select name="country" placeholder="Choose a country" wire:model="country">
                        <option value="cr">Costa Rica</option>
                        <option value="mx">Mexico</option>
                        <option value="es">Spain</option>
                    </eli:select>
                    <eli:field.error name="country" />
                </eli:field>
            </div>

            <eli:field name="notes" label="Notes" description="Markdown supported.">
                <eli:textarea name="notes" rows="4" resize="none" wire:model="notes">Ship the workbench showcase.</eli:textarea>
            </eli:field>

            <div class="flex flex-col gap-3">
                <div>
                    <eli:checkbox name="terms" value="accepted" label="I accept the terms" wire:model="terms" />
                </div>
                <eli:switch name="notifications" label="Email notifications" wire:model="notifications" />
                <eli:switch name="compact" label="Compact rows" align="end" wire:model="compact" />
            </div>

            <eli:radio.group name="plan" label="Plan" description="Pick the plan that fits.">
                <eli:radio.item value="free" label="Free" wire:model="plan" />
                <eli:radio.item value="pro" label="Pro" description="Everything in Free, plus reports." wire:model="plan" />
            </eli:radio.group>

            <div class="flex max-w-xs flex-col gap-1.5">
                <eli:label for="code" required>One-time code</eli:label>
                <eli:otp name="code" :length="6" wire:model="code" />
                <eli:field.error name="code" />
            </div>
        </section>

        {{-- Layout, display and feedback ---------------------------------- --}}
        <section id="display" class="flex flex-col gap-6">
            <div>
                <h2 class="text-lg font-semibold">Layout, display and feedback</h2>
                <p class="text-sm text-ui-muted-foreground">Card parts, separators, badges, alerts, skeletons and spinners.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <eli:card>
                    <eli:card.header>
                        <eli:card.heading level="3" size="lg">Monthly usage</eli:card.heading>
                        <eli:card.description>Updated hourly.</eli:card.description>
                    </eli:card.header>

                    <p class="text-sm">12,480 requests</p>

                    <eli:card.footer>
                        <eli:button size="sm" variant="ghost">Details</eli:button>
                    </eli:card.footer>
                </eli:card>

                <eli:card variant="outline" size="sm">
                    <eli:card.heading level="4" size="base">Outline card</eli:card.heading>
                    <p class="text-sm text-ui-muted-foreground">A quieter surface for secondary content.</p>
                </eli:card>
            </div>

            <div class="flex flex-col gap-4">
                <eli:separator />
                <eli:separator variant="subtle">or continue with email</eli:separator>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <eli:badge color="neutral">Neutral</eli:badge>
                <eli:badge color="primary" variant="soft">Primary</eli:badge>
                <eli:badge color="success" variant="soft">Active</eli:badge>
                <eli:badge color="warning" variant="outline">Pending</eli:badge>
                <eli:badge color="danger" rounded>3</eli:badge>
                <eli:badge color="info" variant="outline">Info</eli:badge>
            </div>

            <div class="flex flex-col gap-3">
                <eli:alert variant="info" heading="Heads up" :icon="true">
                    The workbench renders this page without a build step.
                </eli:alert>

                <eli:alert variant="warning" heading="Unsaved changes" :icon="true">
                    Your edits are only stored locally.
                    <x-slot:actions>
                        <eli:button size="sm" variant="ghost">Discard</eli:button>
                    </x-slot:actions>
                </eli:alert>

                <eli:alert variant="danger" heading="Payment failed" :icon="true">
                    The card was declined by the issuer.
                </eli:alert>

                <eli:alert variant="success" :icon="true">
                    Deployment finished successfully.
                </eli:alert>
            </div>

            <div class="flex flex-col gap-6 md:flex-row md:items-start">
                <div class="flex-1 space-y-2">
                    <eli:skeleton class="h-6 w-1/3" />
                    <eli:skeleton.line class="w-full" />
                    <eli:skeleton.line size="lg" class="w-2/3" />
                </div>

                <div class="flex items-center gap-4">
                    <eli:spinner size="xs" />
                    <eli:spinner size="sm" />
                    <eli:spinner size="base" />
                    <eli:spinner size="lg" label="Uploading files" />
                </div>
            </div>
        </section>

        {{-- Overlays ------------------------------------------------------- --}}
        <section id="overlays" class="flex flex-col gap-6">
            <div>
                <h2 class="text-lg font-semibold">Overlays</h2>
                <p class="text-sm text-ui-muted-foreground">Dialog, dropdown, tooltip, popover, tabs and accordion.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <eli:dialog.trigger for="showcase-dialog" class="rounded-[var(--ui-radius-md)] border border-ui-border bg-ui-background px-4 py-2 text-sm font-medium hover:bg-ui-accent">Open dialog</eli:dialog.trigger>

                <eli:tooltip content="Copy to clipboard">
                    <eli:button variant="ghost" size="sm">Copy</eli:button>
                </eli:tooltip>

                <eli:dropdown align="end">
                    <x-slot:trigger>
                        <eli:dropdown.trigger variant="ghost">Actions</eli:dropdown.trigger>
                    </x-slot:trigger>

                    <eli:dropdown.item href="#overlays" icon="settings">Settings</eli:dropdown.item>
                    <eli:dropdown.item href="#overlays" icon="download">Export</eli:dropdown.item>
                    <eli:dropdown.separator />
                    <eli:dropdown.item disabled icon="archive">Archive</eli:dropdown.item>
                </eli:dropdown>

                <eli:popover>
                    <x-slot:trigger>
                        <eli:popover.trigger variant="outline">Filters</eli:popover.trigger>
                    </x-slot:trigger>

                    <div class="flex flex-col gap-3">
                        <p class="text-sm font-medium">Refine the list</p>
                        <eli:switch name="archived" label="Show archived" wire:model="archived" />
                    </div>
                </eli:popover>
            </div>

            <eli:dialog name="showcase-dialog" size="sm">
                <x-slot:header>Delete project</x-slot:header>

                This action cannot be undone. The dialog opens from a client event and the
                open state is never rendered on the server.

                <x-slot:footer>
                    <eli:dialog.close for="showcase-dialog" class="rounded-[var(--ui-radius-md)] px-4 py-2 text-sm font-medium hover:bg-ui-accent">Cancel</eli:dialog.close>
                    <eli:dialog.close for="showcase-dialog" class="rounded-[var(--ui-radius-md)] bg-ui-destructive px-4 py-2 text-sm font-medium text-ui-destructive-foreground">Delete</eli:dialog.close>
                </x-slot:footer>
            </eli:dialog>

            <eli:tabs default="general">
                <eli:tab name="general" label="General" />
                <eli:tab name="billing" label="Billing" icon="settings" />
                <eli:tab name="disabled" label="Disabled" disabled />

                <x-slot:panels>
                    <eli:tab.panel name="general">General settings and project details.</eli:tab.panel>
                    <eli:tab.panel name="billing">Invoices and payment methods.</eli:tab.panel>
                    <eli:tab.panel name="disabled">This panel cannot be reached.</eli:tab.panel>
                </x-slot:panels>
            </eli:tabs>

            <eli:accordion exclusive group="showcase-faq">
                <eli:accordion.item heading="How do I install it?" expanded>
                    With Composer, then import the package stylesheet in your Tailwind entrypoint.
                </eli:accordion.item>
                <eli:accordion.item heading="Is Livewire required?">
                    Yes, for the interactive components. The static markup renders without it.
                </eli:accordion.item>
                <eli:accordion.item heading="Can I override a component?" disabled>
                    Yes, with a view at resources/views/eli/{name}.blade.php.
                </eli:accordion.item>
            </eli:accordion>
        </section>

        {{-- Advanced ------------------------------------------------------- --}}
        <section id="advanced" class="flex flex-col gap-8">
            <div>
                <h2 class="text-lg font-semibold">Advanced</h2>
                <p class="text-sm text-ui-muted-foreground">Combobox, calendar, date picker, table, sidebar, charts and context menu.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <span class="text-sm font-medium">Country</span>
                    <eli:combobox name="combobox-country" wire:model="comboboxCountry" placeholder="Pick a country">
                        <eli:combobox.option value="cr" label="Costa Rica" />
                        <eli:combobox.option value="mx" label="Mexico" keywords="mex" />
                        <eli:combobox.option value="es" label="Spain" />
                    </eli:combobox>
                </div>

                <eli:date-picker name="due" value="2026-12-13" label="Due date" min="2026-01-01" max="2026-12-31" />
            </div>

            <div class="flex flex-col gap-3">
                <span class="text-sm font-medium">Calendar</span>
                <eli:calendar value="2026-12-13" month="2026-12" start-day="1" min="2026-01-01" max="2026-12-31" :unavailable="['2026-12-25']" with-today />
            </div>

            <eli:table>
                <eli:table.columns>
                    <eli:table.column key="name" sortable :sorted="true" direction="asc">Project</eli:table.column>
                    <eli:table.column key="owner">Owner</eli:table.column>
                    <eli:table.column key="usage" align="right">Requests</eli:table.column>
                </eli:table.columns>

                <eli:table.rows>
                    <eli:table.row>
                        <eli:table.cell>Apollo</eli:table.cell>
                        <eli:table.cell>Ada</eli:table.cell>
                        <eli:table.cell align="right">12,480</eli:table.cell>
                    </eli:table.row>
                    <eli:table.row>
                        <eli:table.cell>Borealis</eli:table.cell>
                        <eli:table.cell>Grace</eli:table.cell>
                        <eli:table.cell align="right">8,920</eli:table.cell>
                    </eli:table.row>
                    <eli:table.row>
                        <eli:table.cell>Cygnus</eli:table.cell>
                        <eli:table.cell>Linus</eli:table.cell>
                        <eli:table.cell align="right">3,204</eli:table.cell>
                    </eli:table.row>
                </eli:table.rows>

                <x-slot:empty>No projects yet.</x-slot:empty>
            </eli:table>

            <div class="flex flex-col gap-3">
                <span class="text-sm font-medium">Sidebar</span>
                <div class="flex overflow-hidden rounded-[var(--ui-radius-md)] border border-ui-border">
                    <eli:sidebar collapsible="mobile">
                        <eli:sidebar.header>
                            <eli:sidebar.brand href="#advanced">Acme</eli:sidebar.brand>
                            <eli:sidebar.collapse />
                        </eli:sidebar.header>

                        <eli:sidebar.nav label="Main">
                            <eli:sidebar.item href="#advanced" active icon="home">Dashboard</eli:sidebar.item>
                            <eli:sidebar.group label="Workspace">
                                <eli:sidebar.item href="#advanced" icon="folder">Projects</eli:sidebar.item>
                                <eli:sidebar.item href="#advanced" icon="user">Members</eli:sidebar.item>
                            </eli:sidebar.group>
                        </eli:sidebar.nav>
                    </eli:sidebar>

                    <div class="flex-1 p-6 text-sm text-ui-muted-foreground">
                        The sidebar is a layout region, never a modal overlay.
                    </div>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <span class="text-sm font-medium">Line chart</span>
                    <eli:chart label="Requests per day" :labels="['Mon', 'Tue', 'Wed', 'Thu', 'Fri']" :series="[['name' => 'Requests', 'values' => [120, 180, 90, 210, 160]]]">
                        <eli:chart.line />
                        <eli:chart.axis axis="y" />
                        <eli:chart.axis axis="x" />
                    </eli:chart>
                </div>

                <div class="flex flex-col gap-2">
                    <span class="text-sm font-medium">Bar chart</span>
                    <eli:chart label="Revenue by month" :labels="['Jan', 'Feb', 'Mar', 'Apr']" :series="[['name' => 'Revenue', 'values' => [12, 18, 9, 21]]]">
                        <eli:chart.bar />
                        <eli:chart.axis axis="y" />
                        <eli:chart.axis axis="x" />
                    </eli:chart>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-sm font-medium">Context menu</span>
                <eli:context-menu>
                    <div class="rounded-[var(--ui-radius-md)] border border-dashed border-ui-border p-8 text-center text-sm text-ui-muted-foreground">
                        Right-click inside this area
                    </div>

                    <x-slot:menu>
                        <eli:context-menu.item href="#advanced" icon="copy">Duplicate</eli:context-menu.item>
                        <eli:context-menu.separator />
                        <eli:context-menu.item disabled icon="trash-2">Delete</eli:context-menu.item>
                    </x-slot:menu>
                </eli:context-menu>
            </div>
        </section>
    </main>

    <footer class="border-t border-ui-border px-6 py-6 text-center text-xs text-ui-muted-foreground">
        Every example renders the shipped components with the <code>eli:</code> prefix.
    </footer>
</body>
</html>
