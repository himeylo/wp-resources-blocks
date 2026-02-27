# Changelog

All notable changes to this plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/), and this project adheres to [Semantic Versioning](https://semver.org/).

## [2.3.0] - 2026-02-27

### Added
- Three Gutenberg blocks replace legacy archive template: Resource List, Resource Filters, Featured Resources
- Cross-block communication via vanilla JS event bus (shared `view.js`)
- `ToolsPanel` / `ToolsPanelItem` editor controls with `BorderControl` and `FontSizePicker`
- Featured resources block: configurable heading, tag slug selector via `ComboboxControl`
- Year range dual-slider filter (native, no jQuery dependency)
- "Undated resources" toggle for resources without a publication year
- `groupByFormat` attribute — flat grid mode when disabled
- "Other" group for unassigned resources with `showOtherGroup` toggle
- Settings page with "Disable Archive" option (replaces Customizer integration)
- WCAG 2.1 AA accessibility: `focus-visible` outlines, `aria-live` regions, 44px touch targets, screen reader announcements
- `.sr-only` utility class in shared SCSS

### Changed
- Block-first architecture — all rendering via Gutenberg blocks, no legacy archive template
- Theme-agnostic styling: plugin CSS provides layout only; fonts/colors from Kadence CSS custom properties with hardcoded fallbacks
- `ColorPaletteControl` from `@wordpress/block-editor` replaces manual `ColorPalette` + label pattern
- CI workflows upgraded: Node 14 → Node 20, `actions/checkout@v4`, `actions/setup-node@v4`
- Version synced to 2.3.0 across all plugin files and block.json manifests

### Removed
- Legacy archive template and Customizer integration
- jQuery UI slider dependency (replaced by native dual-range slider)

### Fixed
- CI build failure caused by `Object.hasOwn` (Node 16.9+) in `@wordpress/scripts@28` webpack config
- Accessibility issues across all blocks (WCAG 2.1 AA compliance)

## [2.0.0] - 2025-02-20

### Added
- Kadence theme support with Customizer integration (Posts/Pages Layout → Resources Archive)
- Fallback template for non-Kadence themes
- Shared template functions (`includes/template-functions.php`)
- ACF field group JSON for version-controlled sync (`admin/acf/`)
- "Featured" term auto-creation on plugin activation
- Developer documentation (`CLAUDE.md`)
- jQuery UI slider styled with theme-compliant accent colors via CSS custom properties
- Inline SVG external-link icons on featured items and resource items
- Resources submenu reordering (Resource Formats, Focus Areas, Tags, Categories)
- Topic icon uploader in admin
- Grid fallback using `:has()` so resources take full width when sidebar is disabled
- ARIA live regions for format group state announcements

### Changed
- Plugin styling is now theme-agnostic (layout only, no fonts/colors)
- Archive template uses shared rendering functions
- Settings moved to Kadence Customizer (fallback settings page for other themes)
- Updated README with current architecture
- Topic filters converted from `<li role="button">` to native `<button>` elements (WCAG 2.1)
- `$yellow` updated to `#deac38` for WCAG AA contrast compliance
- `focus-visible` outlines on all interactive elements (headers, buttons, slider handles)
- `resource_type` taxonomy replaced by `focus-area`
- Migrated Sass from deprecated `@import` to `@use`
- Extracted SCSS into `_variables.scss` and `_base.scss` partials
- Format group grid uses `auto-fill` for consistent item widths

### Removed
- Genesis Framework dependency
- Category taxonomy from resource CPT
- Plugin-specific font, color, and background styling
- Unused boilerplate files (partials, empty admin JS)
- CTS-specific items from ACF field group
- Stale SCSS rules (forced sidebar background, margin-top, sticky positioning)
- Font Awesome dependency (replaced by inline SVGs)

### Fixed
- WP_Error handling when focus-area taxonomy returns error
- Body class filter timing (now fires before template)
- Archive title prefix stripped ("Resources" instead of "Archives: Resources")

## [1.x] - Legacy

Genesis Framework dependent version for TTI Base theme.
