<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class PdfServices
{
    public function getPdf(string $url): \Barryvdh\DomPDF\PDF
    {
        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Low,
            size: config("mine.qr.size"),
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        // 2. Используем PngWriter для получения результата
        $result = (new PngWriter())->write($qrCode);

        // 3. Получаем Data URI (base64) для вставки в <img>
        $qrcodeDataUri = $result->getDataUri();

        return Pdf::loadView('pdf.qr_template', [
            'qrcode' => $qrcodeDataUri
        ]);
    }
}
