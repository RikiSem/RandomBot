<?php

namespace App\Http\Controllers;

use App\Http\Bots\RandomBot\RandomBot;
use App\Http\Reps\BotRep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class DownloadController extends Controller
{
    public function download(Request $request, BotRep $botRep)
    {
        $fileName = Crypt::decryptString($request->criptedFileName);
        $url = sprintf('https://api.telegram.org/file/bot%s/%s', $botRep->getBotByName(RandomBot::BOT_NAME)->token, $fileName);
        return redirect()->away($url);
    }
}
