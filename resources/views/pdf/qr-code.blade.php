<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if(! empty($title))
        <title>{{ $title }}</title>
    @endif
</head>
<body style="margin:0;width:{{ $size }}px;height:{{ $pageHeight }}px;">

<div style="width:{{ $size }}px;height:{{ $size }}px;display:flex;align-items:center;justify-content:center;">

@if(! empty($title))
   <p style="margin:0;">{{ $title }}</p>
@endif

    <img src="{{ $qrCodeDataUri }}" alt="QR Code" width="{{ $size }}" height="{{ $size }}">
</div>
</body>
</html>
