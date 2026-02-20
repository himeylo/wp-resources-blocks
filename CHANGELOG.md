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

### Changed
- Plugin styling is now theme-agnostic (layout only, no fonts/colors)
- Archive template uses shared rendering functions
- Settings moved to Kadence Customizer (fallback settings page for other themes)
- Updated README with current architecture

### Removed
- Genesis Framework dependency
- Category taxonomy from resource CPT
- Plugin-specific font, color, and background styling
- Unused boilerplate files (partials, empty admin JS)

### Fixed
- WP_Error handling when focus-area taxonomy returns error
- Body class filter timing (now fires before template)

## [1.x] - Legacy

Genesis Framework dependent version for TTI Base theme.
