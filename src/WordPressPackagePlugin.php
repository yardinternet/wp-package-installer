<?php

declare(strict_types=1);

namespace Yard\WordPressPackageInstaller;

use Composer\Composer;
use Composer\IO\IOInterface;
use Composer\Plugin\PluginInterface;

class WordPressPackagePlugin implements PluginInterface
{
	public function activate(Composer $composer, IOInterface $io)
	{
		$installer = new WordPressPackageInstaller($io, $composer);
		$composer->getInstallationManager()->addInstaller($installer);
	}

	public function deactivate(Composer $composer, IOInterface $io)
	{
	}

	public function uninstall(Composer $composer, IOInterface $io)
	{
	}
}
