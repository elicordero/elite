<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Tag Prefix
    |--------------------------------------------------------------------------
    |
    | Components are written as <eli:button> and also resolve natively as
    | <x-eli::button>. Change this value to avoid collisions with another
    | component library registered under the same prefix. The historical ui
    | prefix keeps resolving as an alias.
    |
    */

    'prefix' => 'eli',

    /*
    |--------------------------------------------------------------------------
    | Theme
    |--------------------------------------------------------------------------
    |
    | The palette to document as active. A static stylesheet cannot switch
    | palettes, so the effective theme is whichever file under
    | resources/css/themes is imported after the base stylesheet.
    |
    */

    'theme' => 'neutral',

    /*
    |--------------------------------------------------------------------------
    | Appearance
    |--------------------------------------------------------------------------
    |
    | How the host resolves light and dark. The package never toggles
    | appearance itself; "class" follows a `.dark` class, "media" follows
    | prefers-color-scheme.
    |
    */

    'dark_mode' => 'class',

    /*
    |--------------------------------------------------------------------------
    | Class Merge Driver
    |--------------------------------------------------------------------------
    |
    | "concat" keeps every class in precedence order (base, variant, size,
    | caller). Bind a ClassMerger implementation, such as a tailwind-merge
    | port, to resolve conflicting utilities instead.
    |
    */

    'merge' => [
        'driver' => 'concat',
    ],

    /*
    |--------------------------------------------------------------------------
    | Components
    |--------------------------------------------------------------------------
    |
    | Narrow the registered component set. A component outside "only" or
    | inside "except" fails loudly when its tag is compiled.
    |
    */

    'components' => [
        'only' => null,
        'except' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Icons
    |--------------------------------------------------------------------------
    |
    | The default icon set registered through Blade Icons, and the size steps
    | exposed by the icon component.
    |
    */

    'icons' => [
        'set' => 'lucide',
        'sizes' => [
            'xs' => 'size-4',
            'sm' => 'size-5',
            'base' => 'size-6',
            'lg' => 'size-7',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Overlays
    |--------------------------------------------------------------------------
    |
    | Shared timing and placement defaults for dialogs, menus and anchored
    | surfaces. The durations and easings name the CSS custom properties
    | declared in resources/css/animations.css.
    |
    */

    'overlay' => [
        'duration' => '--ui-duration-base',
        'ease' => '--ui-ease-standard',
        'gap' => 4,
        'offset' => 0,
    ],

    /*
    |--------------------------------------------------------------------------
    | Variants
    |--------------------------------------------------------------------------
    |
    | Per component variant and size definitions. A component resolves only
    | the values declared here; an undeclared value raises an error naming
    | the allowed ones.
    |
    | Names follow Flux UI where an equivalent exists. The Phase 1 names
    | `default`, `secondary` and `destructive` are aliases pointing at the
    | same class strings as `primary`, `subtle` and `danger`.
    |
    */

    'variants' => [

        'combobox' => [
            'base' => 'flex w-full items-center rounded-[var(--ui-radius-md)] border border-ui-input bg-ui-background px-3 text-sm text-ui-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ui-ring disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-ui-destructive',
            'defaults' => ['size' => 'base'],
            'sizes' => ['sm' => 'h-8 text-sm', 'base' => 'h-9 text-sm'],
            'panel' => 'ui-surface absolute z-50 mt-1 max-h-64 w-full overflow-auto p-1',
            'option' => 'flex cursor-pointer items-center gap-2 rounded-[var(--ui-radius-sm)] px-2 py-1.5 text-sm hover:bg-ui-accent hover:text-ui-accent-foreground',
            'option-active' => 'bg-ui-accent text-ui-accent-foreground',
            'empty' => 'px-2 py-1.5 text-sm text-ui-muted-foreground',
        ],

        'command' => [
            'panel' => 'flex flex-col',
            'input' => 'flex h-11 w-full items-center gap-2 border-b border-ui-border bg-transparent px-3 text-sm outline-none placeholder:text-ui-muted-foreground',
            'list' => 'max-h-80 overflow-auto p-1',
            'item' => 'ui-transition flex cursor-pointer items-center gap-2 rounded-[var(--ui-radius-sm)] px-2 py-2 text-sm hover:bg-ui-accent hover:text-ui-accent-foreground',
            'item-active' => 'bg-ui-accent text-ui-accent-foreground',
            'empty' => 'px-2 py-6 text-center text-sm text-ui-muted-foreground',
        ],

        'otp' => [
            'base' => 'w-full rounded-[var(--ui-radius-md)] border border-ui-input bg-ui-background py-2 text-center font-mono text-lg tracking-[0.5em] text-ui-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ui-ring aria-invalid:border-ui-destructive',
            'defaults' => ['size' => 'base'],
            'sizes' => ['sm' => 'h-8 text-base', 'base' => 'h-10 text-lg'],
        ],

        'calendar' => [
            'base' => 'ui-surface w-fit p-3',
            'header' => 'mb-2 flex items-center justify-between gap-2',
            'nav' => 'inline-flex size-7 items-center justify-center rounded-[var(--ui-radius-sm)] hover:bg-ui-accent focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none',
            'grid' => 'w-full border-collapse text-sm',
            'weekday' => 'px-1 pb-1 text-xs font-normal text-ui-muted-foreground',
            'day' => 'size-8 rounded-[var(--ui-radius-sm)] text-center hover:bg-ui-accent focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none',
            'day-selected' => 'bg-ui-primary text-ui-primary-foreground',
            'day-today' => 'ring-1 ring-ui-ring',
            'day-disabled' => 'cursor-not-allowed text-ui-muted-foreground opacity-50',
            'outside' => 'text-ui-muted-foreground opacity-50',
        ],

        'date-picker' => [
            'input' => 'flex h-9 w-full rounded-[var(--ui-radius-md)] border border-ui-input bg-ui-background px-3 text-sm read-only:cursor-pointer',
            'trigger' => 'inline-flex size-9 items-center justify-center rounded-[var(--ui-radius-md)] border border-ui-input hover:bg-ui-accent',
        ],

        'table' => [
            'wrapper' => 'w-full overflow-auto rounded-[var(--ui-radius-md)] border border-ui-border',
            'table' => 'w-full caption-bottom text-sm',
            'head' => 'border-b border-ui-border bg-ui-muted/50',
            'header' => 'px-3 py-2 text-left text-xs font-medium text-ui-muted-foreground',
            'sort' => 'inline-flex items-center gap-1 hover:text-ui-foreground focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none',
            'row' => 'ui-transition border-b border-ui-border last:border-0',
            'cell' => 'px-3 py-2 align-middle',
            'sticky' => 'sticky left-0 bg-ui-card',
            'empty' => 'px-3 py-8 text-center text-sm text-ui-muted-foreground',
        ],

        'sidebar' => [
            'base' => 'flex w-64 shrink-0 flex-col gap-4 border-r border-ui-border ui-transition bg-ui-card p-3',
            'collapsed' => 'w-14',
            'header' => 'flex items-center justify-between gap-2',
            'nav' => 'flex flex-col gap-1',
            'item' => 'ui-transition flex items-center gap-2 rounded-[var(--ui-radius-sm)] px-2 py-1.5 text-sm text-ui-muted-foreground hover:bg-ui-accent hover:text-ui-accent-foreground',
            'item-active' => 'bg-ui-accent text-ui-accent-foreground font-medium',
            'group' => 'mt-2 flex flex-col gap-1',
            'group-label' => 'px-2 text-xs font-medium uppercase tracking-wide text-ui-muted-foreground',
        ],

        'context-menu' => [
            'panel' => 'ui-surface fixed z-50 min-w-48 p-1',
            'item' => 'ui-transition flex w-full items-center gap-2 rounded-[var(--ui-radius-sm)] px-2 py-1.5 text-left text-sm hover:bg-ui-accent focus:bg-ui-accent focus:outline-none disabled:pointer-events-none disabled:opacity-50',
            'separator' => 'my-1 h-px bg-ui-border',
        ],

        'chart' => [
            'base' => 'w-full text-ui-foreground',
            'axis' => 'stroke-ui-border',
            'grid' => 'stroke-ui-border/40',
            'line' => 'fill-none stroke-2',
            'bar' => 'stroke-none',
            'tick' => 'fill-ui-muted-foreground text-[10px]',
            'palette' => ['var(--ui-primary)', 'var(--ui-success)', 'var(--ui-warning)', 'var(--ui-info)', 'var(--ui-destructive)'],
            'table' => 'sr-only',
        ],

        'dialog' => [
            'base' => 'ui-surface m-auto w-full p-0 text-left',
            'defaults' => ['size' => 'default'],
            'sizes' => [
                'sm' => 'max-w-sm',
                'default' => 'max-w-lg',
                'lg' => 'max-w-2xl',
                'xl' => 'max-w-4xl',
                'full' => 'h-screen max-w-none',
            ],
            'header' => 'flex items-start justify-between gap-4 px-6 pt-6',
            'body' => 'px-6 py-4',
            'footer' => 'flex justify-end gap-2 px-6 pb-6',
        ],

        'sheet' => [
            'base' => 'ui-surface m-0 h-full p-0',
            'defaults' => ['size' => 'default'],
            'sizes' => [
                'sm' => 'max-w-sm',
                'default' => 'max-w-md',
                'lg' => 'max-w-xl',
                'full' => 'max-w-none',
            ],
            'positions' => [
                'right' => 'ml-auto',
                'left' => 'mr-auto',
                'top' => 'mx-auto mb-auto h-auto w-full max-w-none',
                'bottom' => 'mx-auto mt-auto h-auto w-full max-w-none',
            ],
        ],

        'drawer' => [
            'base' => 'ui-surface mx-auto mt-auto w-full max-w-none rounded-b-none p-0',
            'defaults' => ['size' => 'default'],
            'sizes' => [
                'sm' => 'max-h-[40vh]',
                'default' => 'max-h-[60vh]',
                'lg' => 'max-h-[85vh]',
            ],
            'handle' => 'mx-auto my-2 h-1.5 w-10 rounded-full bg-ui-border',
        ],

        'dropdown' => [
            'wrapper' => 'relative inline-block',
            'panel' => 'ui-surface absolute z-50 min-w-48 p-1',
            'positions' => [
                'bottom' => 'top-full mt-1',
                'top' => 'bottom-full mb-1',
                'right' => 'left-full top-0 ml-1',
                'left' => 'right-full top-0 mr-1',
            ],
            'aligns' => [
                'start' => 'left-0',
                'center' => 'left-1/2 -translate-x-1/2',
                'end' => 'right-0',
            ],
            'item' => 'ui-transition flex w-full items-center gap-2 rounded-[var(--ui-radius-sm)] px-2 py-1.5 text-left text-sm hover:bg-ui-accent focus:bg-ui-accent focus:outline-none disabled:pointer-events-none disabled:opacity-50',
            'separator' => 'my-1 h-px bg-ui-border',
        ],

        'tooltip' => [
            'panel' => 'ui-surface absolute z-50 max-w-xs px-2 py-1 text-xs',
            'positions' => [
                'top' => 'bottom-full mb-1',
                'bottom' => 'top-full mt-1',
                'left' => 'right-full top-1/2 mr-1 -translate-y-1/2',
                'right' => 'left-full top-1/2 ml-1 -translate-y-1/2',
            ],
            'aligns' => [
                'start' => 'left-0',
                'center' => 'left-1/2 -translate-x-1/2',
                'end' => 'right-0',
            ],
        ],

        'popover' => [
            'panel' => 'ui-surface absolute z-50 w-72 p-4',
            'positions' => [
                'top' => 'bottom-full mb-1',
                'bottom' => 'top-full mt-1',
                'left' => 'right-full top-0 mr-1',
                'right' => 'left-full top-0 ml-1',
            ],
            'aligns' => [
                'start' => 'left-0',
                'center' => 'left-1/2 -translate-x-1/2',
                'end' => 'right-0',
            ],
        ],

        'tabs' => [
            'list' => 'flex items-center gap-1 border-b border-ui-border',
            'list-vertical' => 'flex flex-col items-stretch gap-1 border-r border-ui-border',
            'tab' => 'ui-transition inline-flex items-center gap-2 border-b-2 border-transparent px-3 py-2 text-sm text-ui-muted-foreground hover:text-ui-foreground focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none',
            'tab-active' => 'border-ui-primary text-ui-foreground',
            'panel' => 'pt-4 focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none',
        ],

        'accordion' => [
            'item' => 'border-b border-ui-border',
            'summary' => 'flex cursor-pointer items-center justify-between gap-2 py-3 text-sm font-medium text-ui-foreground focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none',
            'content' => 'pb-3 text-sm text-ui-muted-foreground',
        ],

        'button' => [
            'base' => 'ui-transition inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-[var(--ui-radius-md)] text-sm font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:ring-offset-2 focus-visible:ring-offset-ui-background disabled:pointer-events-none disabled:opacity-50 [&_svg]:size-4 [&_svg]:shrink-0',
            'defaults' => ['variant' => 'outline', 'size' => 'base'],
            'variants' => [
                'primary' => 'bg-ui-primary text-ui-primary-foreground hover:bg-ui-primary/90',
                'filled' => 'bg-ui-muted text-ui-foreground hover:bg-ui-muted/80',
                'outline' => 'border border-ui-border bg-ui-background text-ui-foreground hover:bg-ui-accent hover:text-ui-accent-foreground',
                'ghost' => 'text-ui-foreground hover:bg-ui-accent hover:text-ui-accent-foreground',
                'subtle' => 'bg-ui-secondary text-ui-secondary-foreground hover:bg-ui-secondary/80',
                'danger' => 'bg-ui-destructive text-white hover:bg-ui-destructive/90',
                'link' => 'text-ui-primary underline-offset-4 hover:underline',
                'default' => 'bg-ui-primary text-ui-primary-foreground hover:bg-ui-primary/90',
                'secondary' => 'bg-ui-secondary text-ui-secondary-foreground hover:bg-ui-secondary/80',
                'destructive' => 'bg-ui-destructive text-white hover:bg-ui-destructive/90',
            ],
            'sizes' => [
                'xs' => 'h-6 gap-1 rounded-[var(--ui-radius-sm)] px-2 text-xs',
                'sm' => 'h-8 gap-1.5 px-3',
                'base' => 'h-9 px-4 py-2',
                'lg' => 'h-10 px-6',
            ],
        ],

        'input' => [
            'base' => 'ui-transition flex w-full rounded-[var(--ui-radius-md)] border border-ui-input bg-ui-background px-3 text-sm text-ui-foreground shadow-xs transition-colors placeholder:text-ui-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ui-ring disabled:cursor-not-allowed disabled:opacity-50 read-only:bg-ui-muted aria-invalid:border-ui-destructive aria-invalid:ring-ui-destructive',
            'defaults' => ['size' => 'base'],
            'sizes' => [
                'xs' => 'h-7 text-xs',
                'sm' => 'h-8 text-sm',
                'base' => 'h-9 text-sm',
            ],
        ],

        'textarea' => [
            'base' => 'ui-transition flex min-h-16 w-full rounded-[var(--ui-radius-md)] border border-ui-input bg-ui-background px-3 py-2 text-sm text-ui-foreground shadow-xs transition-colors placeholder:text-ui-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ui-ring disabled:cursor-not-allowed disabled:opacity-50 read-only:bg-ui-muted aria-invalid:border-ui-destructive aria-invalid:ring-ui-destructive',
        ],

        'select' => [
            'base' => 'ui-transition ui-select flex w-full appearance-none rounded-[var(--ui-radius-md)] border border-ui-input bg-ui-background pr-8 pl-3 text-sm text-ui-foreground shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ui-ring disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-ui-destructive aria-invalid:ring-ui-destructive',
            'defaults' => ['size' => 'base'],
            'sizes' => [
                'xs' => 'h-7 text-xs',
                'sm' => 'h-8 text-sm',
                'base' => 'h-9 text-sm',
            ],
        ],

        'label' => [
            'base' => 'flex items-center gap-1.5 text-sm font-medium text-ui-foreground',
        ],

        'checkbox' => [
            'base' => 'ui-transition size-4 shrink-0 rounded-[var(--ui-radius-sm)] border border-ui-input accent-ui-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ui-ring disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-ui-destructive',
        ],

        'switch' => [
            'base' => 'peer sr-only',
            'track' => 'ui-transition absolute inset-0 rounded-full bg-ui-muted peer-checked:bg-ui-primary peer-focus-visible:ring-2 peer-focus-visible:ring-ui-ring peer-disabled:cursor-not-allowed peer-disabled:opacity-50',
            'thumb' => 'ui-transition pointer-events-none absolute top-0.5 left-0.5 size-4 rounded-full bg-ui-background shadow-xs peer-checked:translate-x-4',
        ],

        'radio' => [
            'group' => 'grid gap-2',
            'item' => 'ui-transition size-4 shrink-0 border border-ui-input accent-ui-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ui-ring disabled:cursor-not-allowed disabled:opacity-50',
        ],

        'badge' => [
            'base' => 'ui-transition inline-flex items-center gap-1 whitespace-nowrap font-medium',
            'defaults' => ['variant' => 'solid', 'size' => 'default', 'color' => 'neutral'],
            'variants' => [
                // The emphasis is expressed by the color map below; these keys exist so
                // VariantManager can resolve the declared variants.
                'solid' => '',
                'soft' => '',
                'outline' => '',
            ],
            'sizes' => [
                'sm' => 'h-5 rounded-[var(--ui-radius-sm)] px-2 text-[11px]',
                'default' => 'h-6 rounded-[var(--ui-radius-sm)] px-2.5 text-xs',
                'lg' => 'h-7 rounded-[var(--ui-radius-md)] px-3 text-sm',
            ],
            'colors' => [
                'neutral' => [
                    'solid' => 'bg-ui-secondary text-ui-secondary-foreground',
                    'soft' => 'bg-ui-muted text-ui-muted-foreground',
                    'outline' => 'border border-ui-border text-ui-foreground',
                ],
                'primary' => [
                    'solid' => 'bg-ui-primary text-ui-primary-foreground',
                    'soft' => 'bg-ui-primary/10 text-ui-primary',
                    'outline' => 'border border-ui-primary/40 text-ui-primary',
                ],
                'success' => [
                    'solid' => 'bg-ui-success text-ui-success-foreground',
                    'soft' => 'bg-ui-success/10 text-ui-success',
                    'outline' => 'border border-ui-success/40 text-ui-success',
                ],
                'warning' => [
                    'solid' => 'bg-ui-warning text-ui-warning-foreground',
                    'soft' => 'bg-ui-warning/10 text-ui-warning',
                    'outline' => 'border border-ui-warning/40 text-ui-warning',
                ],
                'danger' => [
                    'solid' => 'bg-ui-destructive text-white',
                    'soft' => 'bg-ui-destructive/10 text-ui-destructive',
                    'outline' => 'border border-ui-destructive/40 text-ui-destructive',
                ],
                'info' => [
                    'solid' => 'bg-ui-info text-ui-info-foreground',
                    'soft' => 'bg-ui-info/10 text-ui-info',
                    'outline' => 'border border-ui-info/40 text-ui-info',
                ],
            ],
        ],

        'alert' => [
            'base' => 'flex gap-3 rounded-[var(--ui-radius-md)] border px-4 py-3 text-sm',
            'defaults' => ['variant' => 'secondary'],
            'icons' => [
                'secondary' => 'info',
                'success' => 'circle-check',
                'warning' => 'triangle-alert',
                'danger' => 'octagon-alert',
                'info' => 'info',
            ],
            'variants' => [
                'secondary' => 'border-ui-border bg-ui-muted text-ui-foreground',
                'success' => 'border-ui-success/40 bg-ui-success/10 text-ui-foreground',
                'warning' => 'border-ui-warning/40 bg-ui-warning/10 text-ui-foreground',
                'danger' => 'border-ui-destructive/40 bg-ui-destructive/10 text-ui-foreground',
                'info' => 'border-ui-info/40 bg-ui-info/10 text-ui-foreground',
            ],
        ],

        'card' => [
            'base' => 'flex flex-col overflow-hidden rounded-[var(--ui-radius-lg)] border text-ui-card-foreground',
            'defaults' => ['variant' => 'raised', 'size' => 'md'],
            'variants' => [
                'raised' => 'border-ui-border bg-ui-card shadow-sm',
                'muted' => 'border-transparent bg-ui-muted',
                'soft' => 'border-ui-border/60 bg-ui-card/60',
                'outline' => 'border-ui-border bg-transparent',
                'filled' => 'border-transparent bg-ui-secondary',
            ],
            'sizes' => [
                'xs' => 'p-3 text-xs',
                'sm' => 'p-4 text-sm',
                'md' => 'p-6 text-sm',
                'lg' => 'p-8 text-base',
            ],
        ],

        'separator' => [
            'base' => 'bg-ui-border',
            'variants' => [
                'default' => 'bg-ui-border',
                'subtle' => 'bg-ui-border/60',
            ],
        ],

        'skeleton' => [
            'base' => 'animate-pulse rounded-[var(--ui-radius-md)] bg-ui-muted',
            'defaults' => ['animate' => 'shimmer'],
            'variants' => [
                'shimmer' => 'ui-skeleton-shimmer motion-reduce:animate-none bg-linear-to-r from-ui-muted via-ui-accent to-ui-muted bg-[length:200%_100%]',
                'pulse' => 'animate-pulse bg-ui-muted',
            ],
            'sizes' => [
                'base' => 'h-4',
                'lg' => 'h-6',
            ],
        ],

        'spinner' => [
            'base' => 'inline-block animate-spin rounded-full border-2 border-ui-muted border-t-ui-primary',
            'defaults' => ['size' => 'base'],
            'sizes' => [
                'xs' => 'size-3',
                'sm' => 'size-4',
                'base' => 'size-5',
                'lg' => 'size-6',
            ],
        ],

    ],

];
