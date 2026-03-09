<?php

namespace MatthijsNeijenhuijs\FilamentQrButton;

use Closure;
use Filament\Tables\Columns\Column;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\URL;
use LaraZeus\QrCode\Facades\QrCode;

class QrCodeColumn extends Column
{
    protected string $view = 'filament-qr-button::qr-code-column';

    protected string|Closure|null $urlAttribute = null;

    protected int|Closure $size = 150;

    protected string|Closure $buttonLabel = 'QR Code';

    protected bool|Closure $showInModal = true;

    protected string|Closure|null $title = null;

    protected bool $hasCustomTitle = false;

    protected string|Closure|null $errorCorrectionLevel = 'M';

    protected string|Closure|null $format = 'svg';

    protected int|Closure $pdfExpiresInMinutes = 15;

    /**
     * Set the URL attribute or callback to generate the URL for the QR code
     */
    public function qrUrl(string|Closure|null $attribute): static
    {
        $this->urlAttribute = $attribute;

        return $this;
    }

    /**
     * Set the size of the QR code
     */
    public function size(int|Closure $size): static
    {
        $this->size = $size;

        return $this;
    }

    /**
     * Set the button label text
     */
    public function buttonLabel(string|Closure $label): static
    {
        $this->buttonLabel = $label;

        return $this;
    }

    /**
     * Whether to show the QR code in a modal
     */
    public function showInModal(bool|Closure $condition = true): static
    {
        $this->showInModal = $condition;

        return $this;
    }

    /**
     * Set the title for PDF metadata and label rendering.
     */
    public function setTitle(string|Closure $title): static
    {
        $this->title = $title;
        $this->hasCustomTitle = true;

        return $this;
    }

    /**
     * Backward-compatible alias for setTitle().
     */
    public function modalHeading(string|Closure $heading): static
    {
        return $this->setTitle($heading);
    }

    /**
     * Set the error correction level (L, M, Q, H)
     */
    public function errorCorrectionLevel(string|Closure $level): static
    {
        $this->errorCorrectionLevel = $level;

        return $this;
    }

    /**
     * Set the QR code format (svg, png, eps, pdf)
     */
    public function format(string|Closure $format): static
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Set how long the signed PDF URL stays valid.
     */
    public function pdfExpiresInMinutes(int|Closure $minutes): static
    {
        $this->pdfExpiresInMinutes = $minutes;

        return $this;
    }

    /**
     * Get the URL for the current record
     */
    public function getQrUrl(): ?string
    {
        $record = $this->getRecord();

        if ($this->urlAttribute instanceof Closure) {
            return $this->evaluate($this->urlAttribute, [
                'record' => $record,
            ]);
        }

        if (is_string($this->urlAttribute)) {
            return data_get($record, $this->urlAttribute);
        }

        return null;
    }

    /**
     * Get the size for the current record
     */
    public function getSize(): int
    {
        return $this->evaluate($this->size);
    }

    /**
     * Get the button label for the current record
     */
    public function getButtonLabel(): string
    {
        return $this->evaluate($this->buttonLabel);
    }

    /**
     * Get the title for the current record.
     */
    public function getTitle(): ?string
    {
        if (! $this->hasCustomTitle) {
            return null;
        }

        return $this->evaluate($this->title);
    }

    /**
     * Get whether to show in modal for the current record
     */
    public function shouldShowInModal(): bool
    {
        return $this->evaluate($this->showInModal);
    }

    /**
     * Get the error correction level for the current record
     */
    public function getErrorCorrectionLevel(): ?string
    {
        return $this->evaluate($this->errorCorrectionLevel);
    }

    /**
     * Get the format for the current record
     */
    public function getFormat(): ?string
    {
        return $this->evaluate($this->format);
    }

    /**
     * Generate a signed URL that renders the QR code as PDF.
     */
    public function getPdfUrl(): ?string
    {
        $url = $this->getQrUrl();

        if (! $url) {
            return null;
        }

        $parameters = [
            'url' => base64_encode($url),
            'size' => $this->getSize(),
        ];

        if ($this->hasCustomTitle && $this->getTitle()) {
            $parameters['title'] = base64_encode($this->getTitle());
        }

        return URL::temporarySignedRoute(
            'filament-qr-button.pdf',
            now()->addMinutes($this->evaluate($this->pdfExpiresInMinutes)),
            $parameters,
        );
    }

    /**
     * Generate the QR code
     */
    public function getQrCode(): ?Htmlable
    {
        $url = $this->getQrUrl();

        if (! $url) {
            return null;
        }

        $qrCode = QrCode::size($this->getSize())
            ->errorCorrection($this->getErrorCorrectionLevel());

        return match ($this->getFormat()) {
            'png' => $qrCode->generate($url),
            'svg' => $qrCode->generate($url),
            'eps' => $qrCode->generate($url),
            'pdf' => $qrCode->generate($url),
            default => $qrCode->generate($url),
        };
    }
}
