# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Build Commands

```bash
npm install          # Install dependencies
npm run build        # Development build (SCSS + JS with source maps)
npm run prod         # Production build (minified, no source maps)
npm run watch        # Watch mode for development (SCSS + JS)
npm run watch:scss   # Watch SCSS files only
npm run watch:js     # Watch JS files only
```

## Important Guidelines

- **SCSS only**: Only edit SCSS files (`public/scss/`), never edit compiled CSS files directly
- **Theme-agnostic styling**: Plugin CSS provides layout only (grid, flex, spacing). Fonts, colors, and backgrounds come from the theme
- **Kadence-first**: Primary support is for Kadence theme, with fallback template for other themes

## Architecture

WordPress plugin following the Plugin Boilerplate pattern. Creates a "Resource" custom post type with filtering capabilities for TTI (Texas A&M Transportation Institute) websites.

### Core Structure

- **tti-resources.php** - Plugin bootstrap, defines version constant, registers activation/deactivation hooks
- **includes/class-tti-resources.php** - Core orchestrator, loads dependencies and registers hooks via Loader pattern
- **includes/class-tti-resources-loader.php** - Hook registration system (actions/filters)
- **includes/class-tti-resources-post_types.php** - Registers `resource` CPT and taxonomies
- **includes/template-functions.php** - Shared rendering functions for archive display

### Theme Integration

**Kadence Theme (Recommended)**
- Hooks into `kadence_archive` action at priority 5
- Settings in Customizer → Posts/Pages Layout → Resources Archive
- `admin/class-tti-resources-customizer.php` registers Customizer options

**Other Themes (Fallback)**
- Uses `public/archive-resource.php` template
- Filters `archive_template` to provide custom template
- Self-contained layout with sidebar

### Custom Post Type: `resource`

Registered with taxonomies:
- `resource_format` - Format categories (e.g., websites, documents)
- `resource_type` - Type categories (e.g., "featured" for homepage display)
- `focus-area` - Topic taxonomy (external, shared across site)
- `organizational-area` - Organizational taxonomy (external)
- `post_tag` - Standard tags

### ACF Integration

Field groups stored as JSON in `admin/acf/` with automatic sync via `acf/settings/save_json` and `acf/settings/load_json` filters.

**Resources field group** (`group_5be47231c4ef2`):
- `link` - URL for external resource
- `resource_date` - Year of publication
- `resource_attributes` - Post tags (multi-select)
- `resource_format` - Format taxonomy (checkbox)
- `focus` - Focus area taxonomy (checkbox)
- `organizational_area` - Organizational area taxonomy (checkbox)

### Frontend Files

- **public/class-tti-resources-public.php** - Enqueues styles/scripts, handles template routing
- **public/archive-resource.php** - Fallback archive template (non-Kadence themes)
- **public/js/src/resources.js** - Source JS → compiled to `js/tti-resources-public.min.js`
- **public/scss/** - SCSS source → compiled to `css/tti-resources-public.css`

## Key Features

1. **Format Groupings** - Resources grouped by format with collapsible headers
2. **Topic Filtering** - Sidebar with clickable topic tags
3. **Year Range Filter** - jQuery UI slider for date filtering
4. **Featured Section** - Resources with `resource_type=featured` appear at top
5. **Toggle All** - Expand/collapse all format groups

## Version History

- **2.0.0** - Kadence theme support, removed Genesis dependency, theme-agnostic styling
- **1.x** - Genesis Framework dependent (TTI Base theme)

## Migration Notes (v2.0.0)

The plugin was migrated from Genesis Framework to Kadence theme support:

1. **Template approach**: Created `template-functions.php` with shared rendering logic used by both Kadence hook and fallback template
2. **Styling philosophy**: Removed all font/color styling from plugin CSS to let theme control typography
3. **Settings**: Added Kadence Customizer integration; fallback settings page for non-Kadence
4. **Body class**: Moved `body_class` filter to `define_public_hooks()` for proper timing

## Customizer Settings

Three boolean options (stored as `tti_resources_*` options):
- `show_featured` - Display featured resources section
- `show_sidebar` - Display topic/year filter sidebar
- `show_year_filter` - Display year range slider

## Development Notes

- Empty `enqueue_scripts()` in admin class - add admin JS here if needed
- Three places check for Kadence theme - consider consolidating to single utility
- ACF sync required after plugin update: ACF → Tools → Sync
