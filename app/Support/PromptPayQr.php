<?php

namespace App\Support;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QROptions;

class PromptPayQr
{
    public static function generateSvg(string $promptPayId, float|string $amount): string
    {
        $payload = self::payload($promptPayId, $amount);
        $options = new QROptions([
            'outputType' => QROutputInterface::MARKUP_SVG,
            'svgAddViewBox' => true,
            'eccLevel' => QRCode::ECC_M,
            'scale' => 8,
        ]);

        return (new QRCode($options))->render($payload);
    }

    public static function payload(string $promptPayId, float|string $amount): string
    {
        $id = preg_replace('/\D/', '', trim($promptPayId)) ?? '';
        if (str_starts_with($id, '0') && strlen($id) === 10) {
            $proxy = '0066' . substr($id, 1);
        } elseif (strlen($id) === 13) {
            $proxy = $id;
        } else {
            throw new \InvalidArgumentException('PromptPay ID must be 10-digit mobile or 13-digit citizen ID.');
        }

        $merchantInfo = self::tlv('00', 'A000000677010111')
            . self::tlv('01', $proxy);

        $payload = self::tlv('00', '01')
            . self::tlv('01', '11')
            . self::tlv('29', $merchantInfo)
            . self::tlv('53', '764')
            . self::tlv('58', 'TH');

        $amountNumber = round((float) $amount, 2);
        if ($amountNumber > 0) {
            $payload .= self::tlv('54', number_format($amountNumber, 2, '.', ''));
        }

        $payload .= '6304';
        $payload .= self::crc16($payload);

        return $payload;
    }

    private static function tlv(string $tag, string $value): string
    {
        return $tag . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT) . $value;
    }

    private static function crc16(string $value): string
    {
        $crc = 0xFFFF;
        for ($index = 0, $length = strlen($value); $index < $length; $index++) {
            $crc ^= (ord($value[$index]) << 8);
            for ($bit = 0; $bit < 8; $bit++) {
                $crc = ($crc & 0x8000)
                    ? (($crc << 1) ^ 0x1021) & 0xFFFF
                    : ($crc << 1) & 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
