<?php

declare(strict_types=1);

namespace Yard\WordPressPackageInstaller;

use Composer\InstalledVersions;

function package_url(string $package, ?string $path = null): ?string
{
	$packagePath = package_path($package, $path);
	if (null === $packagePath) {
		return null;
	}
	$webroot = realpath($_SERVER['DOCUMENT_ROOT']) ?? \ABSPATH;

	if (! str_starts_with($packagePath, $webroot)) {
		return null;
	}

	$relativePath = substr($packagePath, strlen($webroot));

	return home_url($relativePath);
}

function package_path(string $package, ?string $path = null): ?string
{
	$installPath = resolve_install_path($package);
	if (null === $installPath) {
		return null;
	}

	$packagePath = realpath($installPath . ($path ?? ''));
	if (false === $packagePath) {
		return null;
	}

	return wp_normalize_path($packagePath);
}

function resolve_install_path(string $package): ?string
{
	if (InstalledVersions::isInstalled($package)) {
		$installPath = InstalledVersions::getInstallPath($package);
		if (null !== $installPath) {
			return $installPath;
		}
	}

	if (\defined('WP_PACKAGES_DIR')) {
		return rtrim(\WP_PACKAGES_DIR, '/') . '/' . $package;
	}

	return null;
}
