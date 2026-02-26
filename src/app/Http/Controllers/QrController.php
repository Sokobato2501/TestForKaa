<?php declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\PdfServices;
use Illuminate\Http\Response;

class QrController extends Controller
{
    public function stream(PdfServices $pdfServices): Response
    {
        return $pdfServices->getPdf("https://google.com")->stream('endroid_qr_document.pdf');
    }

    public function download(PdfServices $pdfServices): Response
    {
        return $pdfServices->getPdf("https://google.com")->download('endroid_qr_document.pdf');
    }
}
