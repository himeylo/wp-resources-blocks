<?php

// Note: Doesn't seem like Save is working but Load seems to be working

// Save acf field groups
add_filter('acf/settings/save_json', 'tti_resources_acf_json_save_point');
function tti_resources_acf_json_save_point($path)
{

    $path = plugin_dir_path( dirname( __FILE__ ) ) . 'templates/acf';

    return $path;
}

// Load acf field groups
add_filter('acf/settings/load_json', 'tti_resources_acf_json_load_point');
function tti_resources_acf_json_load_point($paths)
{

    // remove original path (optional)
    // unset($paths[0]);
    $paths[] = plugin_dir_path( dirname( __FILE__ ) ) . 'templates/acf';

    return $paths;
}