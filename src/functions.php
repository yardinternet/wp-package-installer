<?php

declare(strict_types=1);

namespace Yard\WordPressPackageInstaller;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;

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

function package_version(string $package): ?string
{
	if (! InstalledVersions::isInstalled($package)) {
		return null;
	}
	$version = InstalledVersions::getVersion($package);
	if (VersionParser::parseStability($version) === 'dev') {
		return InstalledVersions::getReference($package);
	}

	return $version;
}
