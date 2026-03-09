# Filament QR Button - Quick Reference

## Installation (Local Development)

Already installed! Package is symlinked from `../filament-qr-button`

## Basic Import

```php
use MatthijsNeijenhuijs\FilamentQrButton\QrCodeColumn;
```

## Quick Examples

### 1. Simple Button with URL
```php
QrCodeColumn::make('qr')
    ->qrUrl(fn ($record) => route('show', $record))
```

### 2. Custom Labels
```php
QrCodeColumn::make('qr')
    ->qrUrl('url_field')
    ->buttonLabel('Scan Me')
    ->modalHeading('Product QR Code')
```

### 3. Large QR with High Error Correction
```php
QrCodeColumn::make('qr')
    ->qrUrl(fn ($record) => route('track', $record))
    ->size(200)
    ->errorCorrectionLevel('H')
```

### 4. Inline Display (No Modal)
```php
QrCodeColumn::make('qr')
    ->qrUrl('url')
    ->showInModal(false)
    ->size(80)
```

### 5. Conditional Display
```php
QrCodeColumn::make('qr')
    ->qrUrl(fn ($record) => route('public', $record))
    ->visible(fn ($record) => $record->is_public)
```

## Configuration Methods

| Method | Type | Default | Description |
|--------|------|---------|-------------|
| `qrUrl()` | string\|Closure | - | URL source (column or callback) |
| `size()` | int\|Closure | 150 | QR code size in pixels |
| `buttonLabel()` | string\|Closure | 'QR Code' | Button text |
| `modalHeading()` | string\|Closure | 'QR Code' | Modal title |
| `showInModal()` | bool\|Closure | true | Display mode |
| `errorCorrectionLevel()` | string\|Closure | 'M' | L, M, Q, or H |
| `format()` | string\|Closure | 'svg' | svg, png, eps, pdf |

## Error Correction Levels

- **L** (Low): 7% correction
- **M** (Medium): 15% correction - Default
- **Q** (Quartile): 25% correction
- **H** (High): 30% correction

## Package Commands

```bash
# Show package info
composer show matthijs-neijenhuijs/filament-qr-button

# Update after changes
composer dump-autoload

# Publish config (optional)
php artisan vendor:publish --tag="filament-qr-button-config"

# Publish views (optional)
php artisan vendor:publish --tag="filament-qr-button-views"
```

## Common Patterns

### Product URL
```php
->qrUrl(fn ($record) => route('products.public', $record))
```

### Tracking URL
```php
->qrUrl(fn ($record) => "https://track.example.com/{$record->tracking_code}")
```

### Order Details
```php
->qrUrl(fn ($record) => route('orders.show', ['order' => $record->id, 'token' => $record->token]))
```

### Location Code
```php
->qrUrl(fn ($record) => route('warehouse.location', $record->location_code))
```

## Package Location

**Path**: `/Users/matthijsneijenhuijs/www/filament-qr-button`

**Documentation**: 
- Full docs: `../filament-qr-button/README.md`
- Structure: `../filament-qr-button/STRUCTURE.md`
- Installation: `../filament-qr-button/INSTALLATION.md`

## Support

- Package issues: Track in package repository
- WMS integration: Track in project issues
- Documentation: See files above

---

**Quick Tip**: The package is symlinked, so changes to the package files are immediately reflected in your project after running `composer dump-autoload`.
