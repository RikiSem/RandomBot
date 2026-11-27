<?php

namespace App\Http\Controllers;

use App\Http\Reps\PostBlacklistRep;
use App\Http\Reps\PostRep;
use App\Models\TelegraphBot;

class BaseController extends Controller
{
    public const string URL = 'https://api.telegram.org/bot%s/';

    public string $url = self::URL;

    public DailyActionController $dailyActionController;

    public ModerationController $moderationController;

    public TelegraphBot $bot;

    public function __construct(TelegraphBot $bot, DailyActionController $dailyActionController)
    {
        $this->dailyActionController = $dailyActionController;
        $this->bot = $bot;

        $this->moderationController = new ModerationController;
    }

    public function save(string $fileId, int $userId, string $type): void
    {
        if (! PostRep::isFileIdExist($fileId)) {
            $post = PostRep::savePost($type, $fileId, $userId);
            $this->moderationController->moderation($post, $this->bot);
        } else {
            throw new \Exception('Такой файл уже существует');
        }

    }

    public function setAction()
    {
        // $this->dailyActionController->setAction();
    }

    public function isPostBanned(int $postId, int $userId): bool
    {
        return PostBlacklistRep::isBlocked($postId, $userId);
    }
}
