<!DOCTYPE html>
<html lang="ru">
<head>
    <title>PDF_File</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; text-align: center; }
        .qr-container { margin-top: 30px; border: 1px solid #eee; padding: 20px; display: inline-block; }
    </style>
</head>
<body>
<h1>Документ с QR-кодом</h1>
<p>Привет! Это текст в PDF, сгенерированный через Endroid.</p>

<div class="qr-container">
    <!-- Переменная уже содержит 'data:image/png;base64,...' -->
    <img src="{{ $qrcode }}" alt="QR Code">
</div>
</body>
</html>
