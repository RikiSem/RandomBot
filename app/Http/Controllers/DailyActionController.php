<?php

namespace App\Http\Controllers;

use App\Http\Reps\DailyActionRep;
use App\Models\DailyActions;
use App\Models\User;

class DailyActionController extends Controller
{
    protected DailyActionRep $dailyActionRep;
    public function __construct(DailyActionRep $dailyActionRep)
    {
        $this->dailyActionRep = $dailyActionRep;
    }

    public function getDailyStatistic(int $userId): array
    {
        $result['totalShow'] = $this->getTotalShowCount($userId);
        $result['totalLoad'] = $this->getTotalLoadCount($userId);
        $result['showPic'] = $this->getDailyShowPic($userId);
        $result['showVideo'] = $this->getDailyShowVideo($userId);
        $result['showVideoNote'] = $this->getDailyShowVideoNote($userId);
        $result['showAudio'] = $this->getDailyShowAudio($userId);
        $result['loadPic'] = $this->getDailyLoadPic($userId);
        $result['loadVideo'] = $this->getDailyLoadVideo($userId);
        $result['loadVideoNote'] = $this->getDailyLoadVideoNote($userId);
        $result['loadAudio'] = $this->getDailyLoadAudio($userId);
        return $result;
    }

    public function getDailyShowPic(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->show_pics) {
                $count++;
            }
        });

        return $count;
    }

    public function getDailyShowVideo(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->show_video) {
                $count++;
            }
        });

        return $count;
    }

    public function getDailyShowVideoNote(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->show_video_note) {
                $count++;
            }
        });

        return $count;
    }
        public function getDailyShowAudio(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->show_audio) {
                $count++;
            }
        });

        return $count;
    }
    public function getDailyLoadPic(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->load_pics) {
                $count++;
            }
        });

        return $count;
    }

    public function getDailyLoadVideo(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->load_video) {
                $count++;
            }
        });

        return $count;
    }
    public function getDailyLoadVideoNote(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->load_video_note) {
                $count++;
            }
        });

        return $count;
    }
        public function getDailyLoadAudio(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->load_audio) {
                $count++;
            }
        });

        return $count;
    }

    public function getTotalShowCount(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->isShowAction()) {
                $count++;
            }
        });

        return $count;
    }

    public function getTotalLoadCount(int $userId): int
    {
        $collection = $this->dailyActionRep->getActionByUserId($userId);
        $count = 0;
        $collection->each(function (DailyActions $action) use(&$count) {
            if ($action->isLoadAction()) {
                $count++;
            }
        });

        return $count;
    }

    public function setAction(string $type = DailyActions::ACTION_SHOW_PIC, User $user)
    {
        switch($type) {
            case DailyActions::ACTION_SHOW_PIC:
                $this->dailyActionRep->addShowPicAction($user->id);
                break;
            case DailyActions::ACTION_SHOW_VIDEO:
                $this->dailyActionRep->addShowVideoAction($user->id);
                break;
            case DailyActions::ACTION_SHOW_VIDEO_NOTE:
                $this->dailyActionRep->addShowVideoNoteAction($user->id);
                break;
            case DailyActions::ACTION_SHOW_AUDIO:
                $this->dailyActionRep->addShowAudioAction($user->id);
                break;
            case DailyActions::ACTION_LOAD_PIC:
                $this->dailyActionRep->addLoadPicAction($user->id);
                break;
            case DailyActions::ACTION_LOAD_VIDEO:
                $this->dailyActionRep->addLoadVideoAction($user->id);
                break;
            case DailyActions::ACTION_LOAD_VIDEO_NOTE:
                $this->dailyActionRep->addLoadVideoNoteAction($user->id);
                break;
            case DailyActions::ACTION_LOAD_AUDIO:
                $this->dailyActionRep->addLoadAudioAction($user->id);
                break;
        }
    }
}
