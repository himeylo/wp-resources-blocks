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

- **SCSS only**: Only edit SCSS files (`public/scss/`), never edit the compiled CSS files directly. The build process compiles SCSS to CSS.

## Architecture

This is a WordPress plugin following the WordPress Plugin Boilerplate pattern. It creates a "Resource" custom post type with filtering capabilities for TTI (Texas A&M Transportation Institute) websites.

### Core Structure

- **tti-resources.php** - Plugin bootstrap, defines version constant, registers activation/deactivation hooks
- **includes/class-tti-resources.php** - Core orchestrator class, loads dependencies and registers all hooks via the Loader pattern
- **includes/class-tti-resources-loader.php** - Hook registration system (actions/filters)
- **includes/class-tti-resources-post_types.php** - Registers the `resource` CPT and its taxonomies

### Custom Post Type: `resource`

Registered with taxonomies:
- `resource_format` - Format categories (e.g., websites, documents)
- `resource_type` - Type categories (e.g., featured)
- `focus-area` - Topic/focus area taxonomy (external)
- `organizational-area` - Organizational area taxonomy (external)
- Standard `category` and `post_tag`

### ACF Integration

ACF field groups are stored as JSON in `admin/acf/` and synced via `acf/settings/save_json` and `acf/settings/load_json` filters. The Resources field group (`group_5be47231c4ef2`) includes:
- `link` - URL field for external resource link
- `resource_date` - Year of publication (number field)
- `resource_attributes` - Post tags (multi-select)
- `resource_format` - Format taxonomy (checkbox)
- `focus` - Focus area taxonomy (checkbox)
- `organizational_area` - Organizational area taxonomy (checkbox)

### Frontend

- **public/class-tti-resources-public.php** - Enqueues styles/scripts, overrides archive template
- **public/archive-resource.php** - Genesis-based archive template with sidebar filtering by topic/year
- **public/js/src/resources.js** - Source JS (compiled to `js/tti-resources-public.min.js`)
- **public/scss/** - SCSS source files (compiled to `css/tti-resources-public.css`)

### Genesis Theme Dependency

The archive template uses Genesis Framework hooks (`genesis_after_header`, `genesis_loop`, `genesis_sidebar`, etc.) and layout functions. This plugin is designed to work with TTI Base theme.

## Known Issues

ACF load/save JSON functions need fixing per README.md TODO.
