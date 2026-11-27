<?php

namespace App\Http\Controllers;

use App\Http\Reps\BotRep;
use Illuminate\Support\Facades\Http;

class TgApiController extends Controller
{
    protected const URL = 'https://api.telegram.org/bot%s/';

    public string $url = self::URL;

    public function __construct(
        public BotRep $botRep,
    ) {}

    public function getFile(string $fileId): array
    {
        $bot = $this->botRep->getBotByName($this->botRep::BOT_NAME);
        $response = Http::telegram()->get(sprintf($this->url.'getFile', $bot->token), [
            'file_id' => $fileId,
        ]);

        return [
            'response_data' => json_decode($response->getBody(), true),
            'bot_token' => $bot->token,
        ];

    }
}
