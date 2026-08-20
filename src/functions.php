<?php
/**
 * Runtime helpers for WordPress packages, analogous to WordPress core's
 * plugin_dir_path() / plugin_dir_url().
 *
 * Packages are installed to WP_PACKAGES_DIR (defaults to WP_CONTENT_DIR . '/packages'),
 * matching WordPressPackageInstaller's default install path. Projects using a custom
 * 'wordpress-packages-install-dir' should define WP_PACKAGES_DIR and WP_PACKAGES_URL
 * accordingly.
 */

if (!function_exists('package_dir_path')) {
    function package_dir_path(string $file): string
    {
        return trailingslashit(dirname($file));
    }
}

if (!function_exists('package_dir_url')) {
    function package_dir_url(string $file): string
    {
        $packages_dir = wp_normalize_path(defined('WP_PACKAGES_DIR') ? WP_PACKAGES_DIR : WP_CONTENT_DIR . '/packages');
        $packages_url = defined('WP_PACKAGES_URL') ? WP_PACKAGES_URL : content_url('packages');

        $file = wp_normalize_path($file);
        $dir = trailingslashit(dirname($file));

        if (0 !== strpos($dir, trailingslashit($packages_dir))) {
            return trailingslashit($packages_url);
        }

        $relative = substr($dir, strlen(trailingslashit($packages_dir)));

        return trailingslashit($packages_url . '/' . $relative);
    }
}

if (!function_exists('package_basename')) {
    function package_basename(string $file): string
    {
        $packages_dir = wp_normalize_path(defined('WP_PACKAGES_DIR') ? WP_PACKAGES_DIR : WP_CONTENT_DIR . '/packages');

        $file = wp_normalize_path($file);

        if (0 !== strpos($file, trailingslashit($packages_dir))) {
            return $file;
        }

        return ltrim(substr($file, strlen(trailingslashit($packages_dir))), '/');
    }
}
