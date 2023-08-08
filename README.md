# TTI Resources Plugin
Organizes resource custom post type items into expandable groupings on a page

TODO:
[] ACF load/save functions need fixing. See [resources-fields.php](resources-fields.php)

## Dependencies
### Running locally (recommended)
- Local ([Install](https://localwp.com/), [*Developing locally with Local*](https://comweb.tti.tamu.edu/developing-locally-with-local/))

### Theme modifications
- node
- npm

## Plugin
TTI Resources plugin works with TTI Base theme for TTI groups sites depends on [Genesis](https://my.studiopress.com/documentation/genesis-framework/) theme functions.

### Install Plugin
- ```cd /wp-content/plugins/tti-resources```
- ```npm install```

### Build Plugin
- ```npm run build``` OR
- ```npm run watch``` then modify and save a watched file (files in [js/src/](js/src/) or [/scss/](/scss/)) 

## Deploy
- Uses Github Actions to automatically deploy on push or completed pull request to main branch
  - see [.github/workflows/main.yml](.github/workflows/main.yml)
  - skip build: [Skipping and requesting checks for individual commits](https://help.github.com/en/github/collaborating-with-issues-and-pull-requests/about-status-checks#skipping-and-requesting-checks-for-individual-commits)
- How to setup Github Actions: [Github Actions for WP Engine Build Deploy (comweb)](https://comweb.tti.tamu.edu/github-actions-for-wp-engine-build-deploy/) and, more recently, [Deploying to WPEngine via a Github Action](https://cognition.happycog.com/article/deploying-to-wpe-through-a-git-action)

- ## NOTE:
The dev branch has a version of the tti resources plugin that works on multiple categories/taxonomies

![resources](https://github.com/ttitamu/tti-resources-plugin/assets/58955802/2dc17a84-95ba-4330-bd07-66a59edbdfbf)
