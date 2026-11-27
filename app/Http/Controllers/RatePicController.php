<?php

namespace App\Http\Controllers;

use App\Http\Bots\RandomBot\src\Confs;
use App\Http\Bots\RandomBot\src\RatePicConfs;
use App\Models\TelegraphChat;

class RatePicController extends Controller
{

    public const SHORT = 'short';
    public const LONG = 'long';

    public const INVOICE_TITLE = 'Оценка фото от ИИ девушки';
    public const INVOICE_DESCRIPTION = 'Подробная оценка фото от ИИ-девушки';
    public const INVOICE_CURRENCY = Confs::DEFAULT_CURRENCY;
    public const INVOICE_PAYLOAD = 'long_rate';
    public const INVOICE_PRICE = 50;



    public function sendLongRateInvoice(TelegraphChat $chat)
    {
        $chat->invoice(self::INVOICE_TITLE)
            ->description(self::INVOICE_DESCRIPTION)
            ->currency(self::INVOICE_CURRENCY)
            ->payload(self::INVOICE_PAYLOAD)
            ->addItem(
                self::INVOICE_CURRENCY,
                self::INVOICE_PRICE
            )
            ->send();
    }
    public function getRatePic(string $fileId, $languageCode, $type = self::SHORT)
    {
        $score = $this->getScoreByFileId($fileId);
        $result = RatePicConfs::SCORES[$score][$type][$languageCode][array_rand(RatePicConfs::SCORES[$score]['short'][$languageCode])];
        return $result;
    }
    public function getScoreByFileId(string $fileId): int
    {
        preg_match_all('/\d+/', $fileId, $numArray);
        $numSum = array_sum($numArray[0] ?? []);
        while (strlen((string)$numSum) > 1 && $numSum > 10) {
            $numSum = array_sum(str_split((string)$numSum, strlen((string)$numSum) - 1));

            if ($numSum < 5) {
                $numSum += 15;
            }
        }
        return $numSum;
    }
}
