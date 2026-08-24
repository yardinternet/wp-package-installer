# WordPress Package Installer

A Composer plugin that installs packages of type `wordpress-package` into a
dedicated directory, similar to how `composer/installers` handles plugins and
themes.

## Installation

```bash
composer require yard/wordpress-package-installer
```

## Usage

Give a package the `wordpress-package` type in its `composer.json`:

```json
{
    "name": "yard/some-wordpress-package",
    "type": "wordpress-package"
}
```

When required by a project, it will be installed into:

```text
wp-content/packages/<vendor>/<package-name>
```

### Custom install directory

Override the default install location by setting `wordpress-packages-install-dir`
in the root project's `composer.json`:

```json
{
    "extra": {
        "wordpress-packages-install-dir": "web/app/packages"
    }
}
```

## Runtime helpers

This package also ships a small set of helper functions for use inside
installed packages, analogous to WordPress core's `plugin_dir_path()` and
`plugin_dir_url()`. They live under the `Yard\WordPressPackageInstaller`
namespace:

- `Yard\WordPressPackageInstaller\package_dir_path( string $file ): string` —
  absolute filesystem path to the directory containing `$file`.
- `Yard\WordPressPackageInstaller\package_dir_url( string $file ): string` —
  URL to the directory containing `$file`.
- `Yard\WordPressPackageInstaller\package_basename( string $file ): string` —
  path of `$file` relative to the packages directory.

```php
use function Yard\WordPressPackageInstaller\package_dir_path;
use function Yard\WordPressPackageInstaller\package_dir_url;

$path = package_dir_path( __FILE__ );
$url  = package_dir_url( __FILE__ );
```

By default these resolve against `WP_CONTENT_DIR . '/packages'`, matching the
installer's default install path. If you configured a custom
`wordpress-packages-install-dir`, define matching `WP_PACKAGES_DIR` and
`WP_PACKAGES_URL` constants (e.g. in `wp-config.php`) so the helpers resolve
correctly:

```php
define( 'WP_PACKAGES_DIR', ABSPATH . 'web/app/packages' );
define( 'WP_PACKAGES_URL', home_url( 'web/app/packages' ) );
```

These functions are loaded automatically wherever this package's Composer
autoloader is included (e.g. `vendor/autoload.php`).
