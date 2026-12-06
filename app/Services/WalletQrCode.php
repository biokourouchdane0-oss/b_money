<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRMarkupSVG;
use InvalidArgumentException;

class WalletQrCode
{
    public function svgForWalletNumber(string $number): string
    {
        if (! preg_match('/^\+?[0-9]{7,23}$/D', $number)) {
            throw new InvalidArgumentException('Le numéro de portefeuille ne peut pas être encodé.');
        }

        $options = new QROptions;
        $options->outputInterface = QRMarkupSVG::class;
        $options->outputBase64 = false;
        $options->eccLevel = 'M';

        return (new QRCode($options))->render($number);
    }
}
