# Package Structure

```
filament-qr-button/
├── .gitignore                           # Git ignore file
├── CHANGELOG.md                         # Package changelog
├── INSTALLATION.md                      # Installation guide
├── LICENSE.md                           # MIT License
├── README.md                            # Main documentation
├── composer.json                        # Package configuration
│
├── config/
│   └── filament-qr-button.php          # Configuration file
│
├── resources/
│   └── views/
│       └── qr-code-column.blade.php    # QR code column view
│
└── src/
    ├── FilamentQrButtonServiceProvider.php  # Service provider
    └── QrCodeColumn.php                     # Main column component
```

## File Descriptions

### Root Files

- **composer.json**: Package metadata, dependencies, and autoload configuration
- **README.md**: Complete package documentation with examples
- **INSTALLATION.md**: Local development and production installation guide
- **CHANGELOG.md**: Version history and changes
- **LICENSE.md**: MIT License
- **.gitignore**: Files to exclude from version control

### Configuration

- **config/filament-qr-button.php**: Default configuration for QR code generation
  - Default size
  - Error correction level
  - Format
  - Button labels
  - Modal settings

### Source Files

- **src/FilamentQrButtonServiceProvider.php**: Laravel service provider
  - Registers configuration
  - Publishes views and config
  - Loads package views

- **src/QrCodeColumn.php**: Main component class
  - Extends `Filament\Tables\Columns\Column`
  - Handles QR code generation
  - Provides fluent API for configuration

### Resources

- **resources/views/qr-code-column.blade.php**: Blade template
  - Renders QR code button
  - Handles modal display
  - Supports inline display mode

## Namespace

**Namespace**: `MatthijsNeijenhuijs\FilamentQrButton`

**Before publishing**, replace with your actual vendor name throughout:
- composer.json
- FilamentQrButtonServiceProvider.php
- QrCodeColumn.php

## Dependencies

### Runtime Dependencies
- php: ^8.2
- filament/filament: ^4.0
- lara-zeus/simple-qrcode: ^5.0
- illuminate/support: ^11.0|^12.0

### Development Dependencies
- laravel/pint: ^1.0
- orchestra/testbench: ^9.0
- pestphp/pest: ^3.0
- pestphp/pest-plugin-laravel: ^3.0

## Publishing to Packagist

1. **Update Vendor Name**
   - Namespace already set to `MatthijsNeijenhuijs`
   - Update namespace throughout all files

2. **Initialize Git Repository**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   ```

3. **Create GitHub Repository**
   - Push code to GitHub

4. **Tag Version**
   ```bash
   git tag v1.0.0
   git push origin v1.0.0
   ```

5. **Submit to Packagist**
   - Go to https://packagist.org/packages/submit
   - Enter repository URL
   - Enable auto-update hook

## Local Development

The package is currently symlinked to the WMS project via Composer's path repository.

After making changes:
```bash
cd /path/to/wms
composer dump-autoload
```

## Testing in WMS Project

Import and use:
```php
use MatthijsNeijenhuijs\FilamentQrButton\QrCodeColumn;

QrCodeColumn::make('qr_code')
    ->qrUrl(fn ($record) => route('resource.show', $record))
```
