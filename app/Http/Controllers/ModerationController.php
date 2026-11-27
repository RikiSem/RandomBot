<?php

namespace App\Http\Controllers;

use App\Http\Bots\RandomBot\src\ReplyBtns;
use App\Http\Bots\RandomBot\src\Texts;
use App\Http\Reps\PostRep;
use App\Http\Reps\UserRep;
use App\Models\Post;
use App\Models\TelegraphBot;
use Exception;
use Illuminate\Support\Facades\Http;

class ModerationController extends Controller
{
    public function moderation(Post $post, TelegraphBot $bot)
    {
        try {
            $adminId = UserRep::getAdmin()->telegram_id;
            switch ($post->type) {
                case PostRep::AUDIO_TYPE:
                    Http::telegram()->post(sprintf(BaseController::URL . 'sendAudio', $bot->token), [
                        'chat_id' => $adminId,
                        'audio' => $post->file_id,
                        'reply_markup' => json_encode(ReplyBtns::postInLineModerationBtns($post->id, Texts::RU, $post->user_id)),
                        'parse_mode' => 'html'
                    ]);
                    break;
                case PostRep::PHOTO_TYPE:
                    Http::telegram()->post(sprintf(BaseController::URL . 'sendPhoto', $bot->token), [
                        'chat_id' => $adminId,
                        'photo' => $post->file_id,
                        'reply_markup' => json_encode(ReplyBtns::postInLineModerationBtns($post->id, Texts::RU, $post->user_id)),
                        'parse_mode' => 'html'
                    ]);
                    break;
                case PostRep::VIDEO_NOTE_TYPE:
                    Http::telegram()->post(sprintf(BaseController::URL . 'sendVideo', $bot->token), [
                        'chat_id' => $adminId,
                        'video' => $post->file_id,
                        'reply_markup' => json_encode(ReplyBtns::postInLineModerationBtns($post->id, Texts::RU, $post->user_id)),
                        'parse_mode' => 'html'
                    ]);
                    break;
                case PostRep::VIDEO_TYPE:
                    Http::telegram()->post(sprintf(BaseController::URL . 'sendVideo', $bot->token), [
                        'chat_id' => $adminId,
                        'video' => $post->file_id,
                        'reply_markup' => json_encode(ReplyBtns::postInLineModerationBtns($post->id, Texts::RU, $post->user_id)),
                        'parse_mode' => 'html'
                    ]);
                    break;
            }
        } catch (Exception $e) {
            file_put_contents('moderation_errors.txt', $e->getMessage());
        }
    }

    public function approve(int $postId): int
    {
        $result = 0;
        $post = PostRep::getPostById($postId);
        if (!is_null($post)) {
            $post->approveByModeration();
            $result = $post->id;
        }
        return $result;
    }
    public function reject(int $postId): int
    {
        $result = 0;
        $post = PostRep::getPostById($postId);
        if (!is_null($post)) {
            $post->rejectByModeration();
            $result = $post->id;
        }
        return $result;
    }

    public function deleteModeratedPost(string $chatId, int $msgId, TelegraphBot $bot)
    {
        Http::telegram()->post(sprintf(BaseController::URL . 'deleteMessage', $bot->token), [
            'chat_id' => $chatId,
            'message_id' => $msgId,
        ]);
    }
}
