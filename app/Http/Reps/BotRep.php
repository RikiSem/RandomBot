<?php

namespace App\Http\Reps;

use App\Models\TelegraphBot;

class BotRep
{
    public const BOT_NAME = 'RandomBot';
    public function getBotByToken(string $token): TelegraphBot
    {
        return TelegraphBot::where('token', '=',$token)->first();
    }

    public function getBotByName(string $name): TelegraphBot
    {
        return TelegraphBot::where('name', '=', $name)->first();
    }

    public static function getBotByNameStatic(string $name): TelegraphBot
    {
        return (new BotRep)->getBotByName($name);
    }
}
