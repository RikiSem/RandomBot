<?php

namespace App\Http\Controllers;

use App\Http\Bots\RandomBot\src\Confs;
use App\Http\Reps\BotRep;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LoggerController extends Controller
{
    public function log(string $text): void
    {
        Log::build([
            'driver' => 'daily',
            'path' => storage_path('logs/botLogs/random_bot.log'),
        ])->info(sprintf('%s - %s', Carbon::now('Europe/Moscow')->format('H:i:s'), $text));
    }
}
