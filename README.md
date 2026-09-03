# WordPress Package Installer

A Composer plugin that installs packages of type `wordpress-package` into a
dedicated directory, similar to how `composer/installers` handles plugins and
themes.

## Installation

```bash
composer require yard/wp-package-installer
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

This package also ships a small set of helper functions for resolving the
filesystem path or URL of any installed `wordpress-package`, by its Composer
package name. They live under the `Yard\WordPressPackageInstaller` namespace:

- `Yard\WordPressPackageInstaller\package_path( string $package, ?string $path = null ): ?string` —
  absolute filesystem path to the installed package (optionally appending
  `$path`), or `null` if the package isn't installed.
- `Yard\WordPressPackageInstaller\package_url( string $package, ?string $path = null ): ?string` —
  URL to the installed package (optionally appending `$path`), or `null` if
  the package isn't installed or its path falls outside the webroot.

```php
use function Yard\WordPressPackageInstaller\package_path;
use function Yard\WordPressPackageInstaller\package_url;

$path = package_path( 'yard/some-wordpress-package' );
$url  = package_url( 'yard/some-wordpress-package', '/assets/style.css' );
```

`package_url()` derives the URL by stripping `$_SERVER['DOCUMENT_ROOT']` (or
`ABSPATH` if unset) from the resolved path and passing the remainder to
`home_url()`, so it requires the package to be installed somewhere under the
site's webroot.

These functions are loaded automatically wherever this package's Composer
autoloader is included (e.g. `vendor/autoload.php`).

### `WP_PACKAGES_DIR` fallback

Both helpers resolve the install path via Composer's `InstalledVersions`
runtime API. Some plugins overwrite or hijack that generated metadata, which
can make an installed package appear as not installed. As a fallback, define
a `WP_PACKAGES_DIR` constant (e.g. in `wp-config.php`) pointing at the
directory packages are installed into:

```php
define( 'WP_PACKAGES_DIR', ABSPATH . 'wp-content/packages' );
```

When `InstalledVersions` can't resolve a package, `package_path()` and
`package_url()` fall back to `WP_PACKAGES_DIR . '/' . $package` (matching the
Composer package name, e.g. `yard/some-wordpress-package`).
