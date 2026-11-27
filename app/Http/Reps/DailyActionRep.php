<?php

namespace App\Http\Reps;

use App\Models\DailyActions;
use Illuminate\Database\Eloquent\Collection;

class DailyActionRep
{
    public function getActionByUserId(int $userId): Collection
    {
        return DailyActions::where('user_id', '=', $userId)
            ->get();
    }


    public function addShowPicAction(int $userId)
    {
        $dailyAction = new DailyActions();
        $dailyAction->user_id = $userId;
        $dailyAction->show_pics = true;
        $dailyAction->save();
    }

    public function addShowVideoAction(int $userId)
    {
        $dailyAction = new DailyActions();
        $dailyAction->user_id = $userId;
        $dailyAction->show_video = true;
        $dailyAction->save();
    }
    public function addShowVideoNoteAction(int $userId)
    {
        $dailyAction = new DailyActions();
        $dailyAction->user_id = $userId;
        $dailyAction->show_video_note = true;
        $dailyAction->save();
    }
    public function addShowAudioAction(int $userId)
    {
        $dailyAction = new DailyActions();
        $dailyAction->user_id = $userId;
        $dailyAction->show_audio = true;
        $dailyAction->save();
    }

    public function addLoadPicAction(int $userId)
    {
        $dailyAction = new DailyActions();
        $dailyAction->user_id = $userId;
        $dailyAction->load_pics = true;
        $dailyAction->save();
    }

    public function addLoadVideoAction(int $userId)
    {
        $dailyAction = new DailyActions();
        $dailyAction->user_id = $userId;
        $dailyAction->load_video = true;
        $dailyAction->save();
    }
    public function addLoadVideoNoteAction(int $userId)
    {
        $dailyAction = new DailyActions();
        $dailyAction->user_id = $userId;
        $dailyAction->load_video_note = true;
        $dailyAction->save();
    }
    public function addLoadAudioAction(int $userId)
    {
        $dailyAction = new DailyActions();
        $dailyAction->user_id = $userId;
        $dailyAction->load_audio = true;
        $dailyAction->save();
    }


    public static function clearTable()
    {
        DailyActions::truncate();
    }
}
