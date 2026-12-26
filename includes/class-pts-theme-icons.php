<?php

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Bundled SVG icons copied into generated themes for the WordPress 7.1 Icon API.
 */
class Picotse_Theme_Icons
{
    /**
     * Icon filenames (without .svg) shipped with the plugin.
     *
     * @return array<int, string>
     */
    public static function get_icon_slugs()
    {
        return array('check', 'arrow-right', 'star');
    }

    /**
     * @return string Absolute path to plugin icon directory.
     */
    public static function get_source_dir()
    {
        return PICOTSE_PLUGIN_DIR . 'assets/icons/';
    }

    /**
     * Copy bundled SVG icons into a generated theme directory.
     *
     * @param string $theme_dir Absolute theme root path.
     * @return true|WP_Error
     */
    public static function copy_to_theme($theme_dir)
    {
        foreach (self::get_icon_slugs() as $slug) {
            $relative = $slug . '.svg';
            $source   = self::get_source_dir() . $relative;
            $dest     = $theme_dir . '/assets/icons/' . $relative;

            if (! file_exists($source)) {
                /* translators: %s: icon file path. */
                return new WP_Error('icon_missing', sprintf(__('Bundled icon file is missing: %s', 'picot-theme-seeder'), $relative));
            }

            wp_mkdir_p(dirname($dest));

            if (! copy($source, $dest)) {
                /* translators: %s: icon file path. */
                return new WP_Error('icon_copy_failed', sprintf(__('Could not copy icon file: %s', 'picot-theme-seeder'), $relative));
            }
        }

        return true;
    }

    /**
     * PHP that registers a theme icon collection with the WordPress 7.1 Icon API.
     *
     * @param string $theme_slug Theme slug (collection namespace).
     * @param string $theme_name Theme display name.
     * @param string $func_prefix Prefixed function name.
     * @return string
     */
    public static function get_register_php($theme_slug, $theme_name, $func_prefix)
    {
        $label = str_replace(array('\\', "'"), array('\\\\', "\\'"), $theme_name);
        $slug  = str_replace(array('\\', "'"), array('\\\\', "\\'"), $theme_slug);

        $php  = "/**\n * Register theme SVG icons for the Icon block (WordPress 7.1+).\n */\n";
        $php .= "function {$func_prefix}_register_icons() {\n";
        $php .= "    if (! function_exists('wp_register_icon_collection') || ! function_exists('wp_register_icon')) {\n";
        $php .= "        return;\n";
        $php .= "    }\n";
        $php .= "    wp_register_icon_collection(\n";
        $php .= "        '{$slug}',\n";
        $php .= "        array(\n";
        $php .= "            'label'       => '{$label}',\n";
        $php .= "            'description' => 'Theme icons for the Icon block and wp_get_icon().',\n";
        $php .= "        )\n";
        $php .= "    );\n";
        $php .= "    \$icons_dir = get_template_directory() . '/assets/icons';\n";
        $php .= "    \$icons = array(\n";
        $php .= "        'check'       => 'Check',\n";
        $php .= "        'arrow-right' => 'Arrow right',\n";
        $php .= "        'star'        => 'Star',\n";
        $php .= "    );\n";
        $php .= "    foreach (\$icons as \$name => \$icon_label) {\n";
        $php .= "        \$path = \$icons_dir . '/' . \$name . '.svg';\n";
        $php .= "        if (! is_readable(\$path)) {\n";
        $php .= "            continue;\n";
        $php .= "        }\n";
        $php .= "        wp_register_icon(\n";
        $php .= "            '{$slug}/' . \$name,\n";
        $php .= "            array(\n";
        $php .= "                'label'     => \$icon_label,\n";
        $php .= "                'file_path' => \$path,\n";
        $php .= "            )\n";
        $php .= "        );\n";
        $php .= "    }\n";
        $php .= "}\n";
        $php .= "add_action('init', '{$func_prefix}_register_icons');\n";

        return $php;
    }
}
