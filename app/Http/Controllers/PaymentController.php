<?php

namespace App\Http\Controllers;

use App\Http\Bots\RandomBot\src\Texts;
use App\Models\Subscriber;
use App\Models\TelegraphBot;
use App\Models\TelegraphChat;
use Illuminate\Support\Facades\Http;

class PaymentController extends BaseController
{
    public const SUBSCRIBE_PAYMENT = 'subscribe';
    public const ROULETTE_PAYMENT = 'roulette';
    public function answerPreCheckoutQuery(string $queryId)
    {
        Http::post(sprintf($this->url . 'answerPreCheckoutQuery', $this->bot->token), [
            'pre_checkout_query_id' => $queryId,
            'ok' => true
        ]);
    }

    public function sendSubInvoice(TelegraphChat $chat) {
        $chat->invoice(Subscriber::TITLE)
            ->description(Subscriber::DESCRIPTION[Texts::RU])
            ->currency(Subscriber::CURRENCY)
            ->payload(Subscriber::PAYLOAD)
            ->addItem(
                Subscriber::CURRENCY,
                Subscriber::PRICE
            )
            ->send();
    }
}
