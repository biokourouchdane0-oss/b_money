<?php

namespace App\Http\Controllers;

use App\Services\WalletQrCode;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WalletQrCodeController extends Controller
{
    public function __invoke(Request $request, WalletQrCode $qrCode): Response
    {
        $number = $request->user()->wallet?->number;
        abort_if($number === null, 404);

        return response($qrCode->svgForWalletNumber($number), 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => ($request->boolean('download') ? 'attachment' : 'inline').'; filename="b-money-qr.svg"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
