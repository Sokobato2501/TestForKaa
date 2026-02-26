<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;

class QrController extends Controller {
    public function download() {
        $text = "Привет! Это текст в PDF, сгенерированный через Endroid.";
        $url = "https://google.com";

        // 1. Создаем QR-код
        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Low,
            size: 200,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        // 2. Используем PngWriter для получения результата
        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        // 3. Получаем Data URI (base64) для вставки в <img>
        $qrcodeDataUri = $result->getDataUri();

        $pdf = Pdf::loadView('pdf.qr_template', [
            'text' => $text,
            'qrcode' => $qrcodeDataUri
        ]);

        //return $pdf->download('endroid_qr_document.pdf');
        return $pdf->stream('endroid_qr_document.pdf');
    }
}
