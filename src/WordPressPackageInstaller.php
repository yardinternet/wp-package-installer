<?php

declare(strict_types=1);

namespace Yard\WordPressPackageInstaller;

use Composer\Factory;
use Composer\Installer\LibraryInstaller;
use Composer\Package\PackageInterface;

class WordPressPackageInstaller extends LibraryInstaller
{
	public function supports(string $packageType)
	{
		return 'wordpress-package' === $packageType;
	}

	public function getInstallPath(PackageInterface $package)
	{
		$extra = $this->composer->getPackage()->getExtra();
		$root = dirname(realpath(Factory::getComposerFile()));

		if (isset($extra['wordpress-packages-install-dir'])) {
			return $root . '/' . $extra['wordpress-packages-install-dir'] . '/' . $package->getPrettyName();
		}

		return $root . '/wp-content/packages/' . $package->getPrettyName();
	}
}
