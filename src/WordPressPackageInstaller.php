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
        $extra = $this->composer->getPackage()->getExtra();

        if (isset($extra['wordpress-packages-install-dir'])) {
            return $extra['wordpress-packages-install-dir'] . '/' . $package->getPrettyName();
        }

        return 'wp-content/packages/' . $package->getPrettyName();
    }

}
