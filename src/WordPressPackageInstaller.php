<?php
namespace Yard\WordPressPackageInstaller;

use Composer\Package\PackageInterface;
use Composer\Installer\LibraryInstaller;

class WordPressPackageInstaller extends LibraryInstaller
{

    public function supports(string $packageType): bool
    {
        return 'wordpress-package' === $packageType;
    }

    public function getInstallPath(PackageInterface $package)
    {
        return 'wp-content/packages/' . $package->getPrettyName();
    }

}
