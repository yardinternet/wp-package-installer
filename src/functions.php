<?php

namespace Yard\WordPressPackageInstaller;

use Composer\InstalledVersions;

function package_url(string $package, ?string $path): ?string
{
    $packagePath = package_path($package, $path);
    if (null === $packagePath) {
        return null;
    }
    $webroot = $_SERVER['DOCUMENT_ROOT'] ?? \ABSPATH;

    if (! str_starts_with($packagePath, $webroot)) {
        return null;
    }

    $relativePath = substr($packagePath, strlen($webroot));

    return home_url($relativePath);
}

function package_path(string $package, ?string $path): ?string
{
    if (! InstalledVersions::isInstalled($package)) {
        return null;
    }

    $packagePath = InstalledVersions::getInstallPath($package);
    if (null === $packagePath) {
        return null;
    }
    $packagePath = realpath($packagePath . ($path ?? ''));
    if (false === $packagePath) {
        return null;
    }

    return wp_normalize_path($packagePath);
}