# TTI Resources Plugin

Creates the custom post types, taxonomies, and templates for a Resources archive page.

## Version
2.0.0

## Features
- Custom "Resource" post type with archive page
- Resource format groupings (collapsible sections)
- Topic filtering sidebar
- Year range filtering with jQuery UI slider
- Featured resources section
- Kadence theme integration with Customizer settings
- Fallback template for non-Kadence themes

## Dependencies
- WordPress 5.0+
- [ACF (Advanced Custom Fields)](https://www.advancedcustomfields.com/) - Required for resource fields
- Kadence theme (recommended) or any WordPress theme

## Installation
1. Upload to `/wp-content/plugins/tti-resources/`
2. Activate through WordPress Plugins menu
3. Install and activate ACF plugin
4. Go to ACF → Tools → Sync to import field groups

## Development

### Requirements
- Node.js
- npm

### Setup
```bash
cd /wp-content/plugins/tti-resources
npm install
```

### Build Commands
- `npm run build` - Development build (SCSS + JS)
- `npm run prod` - Production build (minified)
- `npm run watch` - Watch for changes

### File Structure
- `public/scss/` - SCSS source files
- `public/js/src/` - JavaScript source files
- `public/css/` - Compiled CSS (do not edit directly)
- `public/js/` - Compiled JS

## Theme Configuration

### Kadence Theme
Settings available in Customizer → Posts/Pages Layout → Resources Archive:
- Show Featured Section
- Show Sidebar
- Show Year Filter

### Other Themes
Uses `public/archive-resource.php` fallback template.

## Deploy
Uses GitHub Actions for automatic deployment on push to main branch.
See `.github/workflows/main.yml`
