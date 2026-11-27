<?php

namespace App\Http\Controllers;

use App\Http\Reps\BotRep;
use App\Jobs\RandomBotHandler;
use DefStudio\Telegraph\Handlers\WebhookHandler;
use Exception;
use Illuminate\Http\Request;

class BotController extends WebhookHandler
{
    public const FOTO_PATH = '/../../storage/app/public/storage/';

    public function handler(
        Request $request,
        BotRep $botRep,
        )
    {
        $startTime = microtime(true);
        try{
            $bot = $botRep->getBotByName(BotRep::BOT_NAME);

            RandomBotHandler::dispatchSync(
                $request->all(),
                $bot
            );

        } catch (Exception $e) {
            file_put_contents('error.txt', $e->getMessage());
        }
        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 1);
        $body = [
            'status' => 'OK',
            'duration_sec' => $duration
        ];
        $result = response(json_encode($body), 200);
        return $result;
    }
}
