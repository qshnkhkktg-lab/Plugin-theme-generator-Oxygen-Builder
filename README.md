# Theme Generator for Oxygen Builder

A WordPress plugin that generates and manages a complete design system (colors, typography, spacing, shadows) for **Oxygen Builder** via CSS custom properties.

## Features

- **Color Palette** — Define brand colors; each color becomes a CSS variable (`--tgo-color-primary`, `--tgo-color-primary-rgb`, …) and is injected into the Oxygen Builder global color palette.
- **Typography** — Set font families, base size, line-height, letter-spacing and a full type scale (`--tgo-text-xs` … `--tgo-text-6xl`).
- **Spacing Scale** — Consistent spacing tokens (`--tgo-space-1` … `--tgo-space-64`).
- **Border Radius** — Radius tokens (`--tgo-radius-none` … `--tgo-radius-full`).
- **Shadows** — Box shadow tokens (`--tgo-shadow-sm` … `--tgo-shadow-xl`) with live preview.
- **Breakpoints** — Media query reference variables (`--tgo-breakpoint-sm` … `--tgo-breakpoint-2xl`).
- **Export / Import** — Full JSON export/import for migrating settings between sites.
- **Live CSS Preview** — See the generated CSS before saving.

## Installation

1. Upload the `Plugin-theme-generator-Oxygen-Builder` folder to `/wp-content/plugins/`.
2. Activate the plugin through **Plugins → Installed Plugins**.
3. Navigate to **Theme Generator** in the WordPress admin sidebar.

## Usage in Oxygen Builder

All CSS variables are available globally via `:root`. In Oxygen Builder you can reference them in any CSS field:

```css
color: var(--tgo-color-primary);
font-family: var(--tgo-font-primary);
padding: var(--tgo-space-4) var(--tgo-space-8);
border-radius: var(--tgo-radius-md);
box-shadow: var(--tgo-shadow-md);
```

Colors are also injected into the **Oxygen global color palette**, so they appear in the color pickers inside the builder.

## CSS Variables Reference

| Category      | Pattern                        | Example                    |
|---------------|--------------------------------|----------------------------|
| Colors        | `--tgo-color-{id}`             | `--tgo-color-primary`      |
| Color RGB     | `--tgo-color-{id}-rgb`         | `--tgo-color-primary-rgb`  |
| Typography    | `--tgo-font-{primary\|secondary\|mono}` | `--tgo-font-primary` |
| Text sizes    | `--tgo-text-{xs…6xl}`          | `--tgo-text-2xl`           |
| Spacing       | `--tgo-space-{0…64}`           | `--tgo-space-8`            |
| Border Radius | `--tgo-radius-{none…full}`     | `--tgo-radius-lg`          |
| Shadows       | `--tgo-shadow-{none…xl}`       | `--tgo-shadow-md`          |
| Breakpoints   | `--tgo-breakpoint-{sm…2xl}`    | `--tgo-breakpoint-lg`      |

## Requirements

- WordPress 5.6+
- PHP 7.4+
- Oxygen Builder (optional – the CSS variables work with any builder)

## License

GPL-2.0+ — see [LICENSE](LICENSE)
