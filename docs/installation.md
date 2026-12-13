# Installation

Install the package, import its stylesheet, load the client runtime, and render one component to confirm the wiring.

## Requirements

The package needs PHP 8.3+, Laravel 12 or 13, Livewire 4, and Tailwind CSS 4. See the [documentation index](README.md#requirements).

## Install the package

```bash
composer require elicordero/laravel-ui
```

Laravel discovers the service provider automatically. You do not register a provider or copy component views into the application.

## Import the stylesheet

The package stylesheet lives in `vendor`; the host imports it, never copies it. Add these four lines to your Tailwind stylesheet, after the Tailwind import:

```css
@import "tailwindcss";
@import "../../vendor/elicordero/laravel-ui/resources/css/ui.css";
@source "../../vendor/elicordero/laravel-ui/resources/views";
@source "../../vendor/elicordero/laravel-ui/config/ui.php";
```

The paths assume the stylesheet is `resources/css/app.css`. Adjust the relative path if yours lives elsewhere, but keep the order: Tailwind first, then `ui.css`.

- The first import brings Preflight exactly once. `ui.css` imports the tokens, component CSS, and animations, and imports no Tailwind core or Preflight of its own.
- The two `@source` lines are required. Tailwind does not scan `vendor` automatically, so those lines contribute the component markup and the variant class names from `config/ui.php`. Without them, utilities used only by the package are never generated.

## Load the client runtime

Publish the scripts:

```bash
php artisan ui:publish --tag=ui-assets
```

Then render the directive in your layout, for example inside `<head>`:

```blade
<head>
    @uiScripts
</head>
```

`@uiScripts` emits deferred script tags for `ui.js` and the widget files. The directive points at `public/vendor/laravel-ui`, so publish the assets (or otherwise serve that path) before using it; otherwise those URLs return 404. The directive works in plain Blade views too.

The runtime does not bundle or start Alpine. It registers widgets during Livewire's `livewire:init` event, so the interactive components need Livewire's Alpine on the page. Without it, the markup still renders but overlays, menus, tabs, and other widgets stay inert. See [Livewire](livewire.md).

## Check the environment

```bash
php artisan ui:install
```

This reports the detected PHP, Laravel, and Livewire versions, whether a Tailwind stylesheet was found, and the stylesheet lines above. It writes nothing unless you pass `--publish`, which publishes the configuration file.

```bash
php artisan ui:about
```

This reports the package version, active prefix, theme, dark mode setting, merge driver, and registered component count. Use it when the rendering differs from what the configuration claims.

```bash
php artisan ui:components
```

This lists the registered components and whether the current configuration has disabled any of them.

## Verify it works

Render one button in any Blade view:

```blade
<eli:button variant="primary">Save</eli:button>
```

Rebuild your stylesheet with your usual asset pipeline and load the page. The button should be styled, and the native Blade spelling should render the same component:

```blade
<x-eli::button variant="primary">Save</x-eli::button>
```

If the markup renders but the button looks unstyled, check the two `@source` lines and the stylesheet build. If interactive components do nothing, check that the scripts are published and `@uiScripts` is present.

## The `view:clear` caveat

Compiled views are keyed by component name, not by the resolved file path. After adding an application override under `resources/views/eli/` or changing the component prefix, run:

```bash
php artisan view:clear
```

Otherwise the previously compiled markup can keep rendering. The same rule is covered in [Customizing](customizing.md).

Next: [Theming](theming.md).
