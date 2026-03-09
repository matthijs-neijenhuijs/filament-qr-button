<?php

namespace MatthijsNeijenhuijs\FilamentQrButton\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use LaraZeus\QrCode\Facades\QrCode;
use Spatie\LaravelPdf\Facades\Pdf;
use Symfony\Component\HttpFoundation\Response;

class QrCodePdfController extends Controller
{
    public function __invoke(Request $request): Response
    {
        abort_unless($request->hasValidSignature(), 403);

        $decodedUrl = base64_decode((string) $request->query('url'), true);
        $encodedTitle = $request->query('title');

        $decodedTitle = is_string($encodedTitle)
            ? base64_decode($encodedTitle, true)
            : false;

        abort_if(! is_string($decodedUrl) || $decodedUrl === '', 404);

        $title = is_string($decodedTitle) && $decodedTitle !== ''
            ? $decodedTitle
            : null;

        $size = max(80, min(600, (int) $request->query('size', 180)));

        $titleBlockHeight = $title ? 24 : 0;
        $pageHeight = $size + $titleBlockHeight;

        $qrCodeSvg = QrCode::format('svg')
            ->size($size)
            ->errorCorrection('H')
            ->generate($decodedUrl);

        $qrCodeDataUri = 'data:image/svg+xml;base64,'.base64_encode((string) $qrCodeSvg);

        $filename = $title ? (Str::slug($title) ?: 'qr-code') : 'qr-code';

        return Pdf::view('filament-qr-button::pdf.qr-code', [
            'title' => $title,
            'size' => $size,
            'pageHeight' => $pageHeight,
            'qrCodeDataUri' => $qrCodeDataUri,
        ])
            ->driver('dompdf')
            ->paperSize($size, $pageHeight, 'px')
            ->margins(0, 0, 0, 0, 'px')
            ->name($filename . '.pdf')
            ->inline($filename . '.pdf')
            ->toResponse($request);
    }
}
