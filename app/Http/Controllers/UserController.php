<?php

namespace App\Http\Controllers;

use App\Http\Reps\BlacklistRep;
use App\Models\Blacklist;

class UserController extends Controller
{
    public function blockUser(int $userId)
    {
        BlacklistRep::block($userId);
    }

    public function isBlocked(int $userId): Blacklist|null
    {
        return BlacklistRep::getUser($userId);
    }

    public function unBlockUser(int $userId) {
        BlacklistRep::unBanUser($userId);
    }
}
