<?php

namespace App\Http\Controllers;

use App\Models\User;

class ResponseController extends Controller
{
    public const TYPE_USER = 'user';

    public const BOOL_TRUE = 'Да';

    public const BOOL_FALSE = 'Нет';

    public function makeRouletteResponse(array $fileData, ?User $user): array
    {
        $result = [];
        $result['file'] = $fileData;
        $result['user'] = $this->makeUserResponse($user);

        return $result;
    }

    public function makeContentResponse(array $fileData, ?User $user): array
    {
        $result = [];
        $result['file'] = $fileData;
        $result['author'] = $user === null ? [] : $this->makeUserResponse($user);

        return $result;
    }

    public function makeUserResponse(User $user): array
    {
        $result = [];
        $result['id'] = $user->id;
        $result['telegram_id'] = $user->telegram_id;
        $result['isBanned'] = $this->makeBoolToString($user->banned()->exists());
        $result['isAdmin'] = $this->makeBoolToString($user->is_admin);
        $result['isSub'] = $this->makeBoolToString($user->sub()->exists());
        $result['sub'] = ! $user->sub()->exists() ? $this->makeBoolToString(false) : $this->makeSubscribeResponseBody($user);
        $result['params'] = $user->params;

        return $result;
    }

    public function makeSubscribeResponseBody(User $user): array
    {
        $result = [];
        $result['id'] = $user->sub()->first()->id;
        $result['user_id'] = $user->sub()->first()->user_id;
        $result['start_sub'] = $user->sub()->first()->start_sub;
        $result['end_sub'] = $user->sub()->first()->end_sub;

        return $result;
    }

    public function makeBoolToString(bool $bool): array
    {
        return [
            'status' => $bool,
            'value' => $this->boolToString($bool),
        ];
    }

    public function boolToString(bool $bool): string
    {
        return $bool ? self::BOOL_TRUE : self::BOOL_FALSE;
    }
}
