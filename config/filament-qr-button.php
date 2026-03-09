<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default QR Code Size
    |--------------------------------------------------------------------------
    |
    | The default size (in pixels) for generated QR codes.
    |
    */
    'default_size' => 150,

    /*
    |--------------------------------------------------------------------------
    | Default Error Correction Level
    |--------------------------------------------------------------------------
    |
    | The default error correction level for QR codes.
    | Options: 'L' (Low), 'M' (Medium), 'Q' (Quartile), 'H' (High)
    |
    */
    'default_error_correction' => 'M',

    /*
    |--------------------------------------------------------------------------
    | Default Format
    |--------------------------------------------------------------------------
    |
    | The default format for generated QR codes.
    | Options: 'svg', 'png', 'eps', 'pdf'
    |
    */
    'default_format' => 'svg',

    /*
    |--------------------------------------------------------------------------
    | Default Button Label
    |--------------------------------------------------------------------------
    |
    | The default label text for the QR code button.
    |
    */
    'default_button_label' => 'QR Code',

    /*
    |--------------------------------------------------------------------------
    | Show in Modal by Default
    |--------------------------------------------------------------------------
    |
    | Whether to show QR codes in a modal by default (true) or inline (false).
    |
    */
    'show_in_modal' => true,

    /*
    |--------------------------------------------------------------------------
    | Default Modal Heading
    |--------------------------------------------------------------------------
    |
    | The default heading text for the QR code modal.
    |
    */
    'default_modal_heading' => 'QR Code',
];
