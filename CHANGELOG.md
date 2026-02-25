# Changelog

All notable changes to this plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/), and this project adheres to [Semantic Versioning](https://semver.org/).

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
