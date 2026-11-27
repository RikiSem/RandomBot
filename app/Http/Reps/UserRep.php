<?php

namespace App\Http\Reps;

use App\Models\User;

class UserRep
{
    public function isUserExist(int $telegramId): bool
    {
        return !User::where('telegram_id', '=', $telegramId)->get()->isEmpty();
    }
    public function createUser(int $telegramId, string $username): User
    {
        $user = self::getUser($telegramId);
        if ($user === null)
        {
            $user = new User();
            $user->username = $username;
            $user->telegram_id = $telegramId;
            $user->params = User::PARAMS_DEFAULT;
            $user->save();
        }
        return $user;
    }

    public function getUser(int $telegramId): User|null
    {
        return User::where('telegram_id', '=', $telegramId)->first();
    }

    public static function getAdmin(): User
    {
        return User::where('is_admin', '=', true)->first();
    }

    public function firstOrCreate(int $tgId, string $username): User
    {
        $attrs = [
            'telegram_id' => $tgId
        ];
        $createAttsr = array_merge($attrs, [
            'username' => $username,
            'params' => User::PARAMS_DEFAULT
        ]);
        return User::firstOrCreate($attrs, $createAttsr);
    }
}
