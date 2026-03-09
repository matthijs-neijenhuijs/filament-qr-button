# Installation Guide

## Installing from Local Directory (Development)

When developing or testing the package locally before publishing to Packagist, you can install it directly from your local filesystem.

### Step 1: Add Local Repository to Your Project

Edit your Laravel project's `composer.json` and add the local repository:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../filament-qr-button",
            "options": {
                "symlink": true
            }
        }
    ]
}
```

The `url` should point to the relative path from your Laravel project to the package directory.

### Step 2: Require the Package

Run the following command in your Laravel project:

```bash
composer require matthijs-neijenhuijs/filament-qr-button:@dev
```

> **Note**: The `@dev` flag tells Composer to use the local development version.

### Step 3: Verify Installation

Check that the package is properly installed:

```bash
composer show matthijs-neijenhuijs/filament-qr-button
```

You should see the package information displayed.

### Step 4: Update After Changes

When you make changes to the package, run:

```bash
composer update matthijs-neijenhuijs/filament-qr-button
```

Or if using symlink (recommended):

```bash
composer dump-autoload
```

## Installing from Packagist (Production)

Once the package is published to Packagist, install it normally:

```bash
composer require matthijs-neijenhuijs/filament-qr-button
```

## Quick Usage Example

After installation, use the QR code column in any Filament resource:

```php
use MatthijsNeijenhuijs\FilamentQrButton\QrCodeColumn;

public static function table(Table $table): Table
{
    return $table
        ->columns([
            QrCodeColumn::make('qr_code')
                ->url(fn ($record) => route('resource.show', $record))
                ->buttonLabel('View QR')
        ]);
}
```

## Publishing Assets (Optional)

### Publish Configuration

```bash
php artisan vendor:publish --tag="filament-qr-button-config"
```

This creates `config/filament-qr-button.php` where you can customize default settings.

### Publish Views

```bash
php artisan vendor:publish --tag="filament-qr-button-views"
```

This copies views to `resources/views/vendor/filament-qr-button/` for customization.

## Troubleshooting

### Package Not Found

If you get a "Package not found" error:

1. Check the repository path in `composer.json` is correct
2. Verify the package name matches in both files
3. Try running `composer clear-cache`

### Autoload Issues

If classes aren't being found:

```bash
composer dump-autoload
```

### View Not Found

If you get view errors, ensure the service provider is loaded:

```bash
php artisan config:clear
php artisan view:clear
```

## Uninstalling

To remove the package:

```bash
composer remove matthijs-neijenhuijs/filament-qr-button
```

If installed locally, also remove the repository entry from your `composer.json`.
