<?php

namespace App\Http\Controllers;

use App\Http\Reps\PostRep;
use App\Models\Post;
use App\Models\TelegraphChat;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;

class VideoController extends BaseController
{
    public function send(TelegraphChat $chat, bool $protected, $languageCode)
    {
        try {
            $key = array_rand(json_decode(Redis::get(Post::REDIS_KEY), true)[PostRep::VIDEO_TYPE], 1);
            $post = json_decode(Redis::get(Post::REDIS_KEY), true)[PostRep::VIDEO_TYPE][$key]['file_id'];
            $response = Http::telegram()->post(sprintf($this->url.'sendVideo', $this->bot->token), [
                'chat_id' => $chat->chat_id,
                'video' => $post,
                'protect_content' => $protected,
            ]);
            if (! $response->ok()) {
                throw new Exception($response->body());
            }
        } catch (Exception $exception) {
            throw new Exception($exception->getMessage());
        }
    }

    public function sendNote(TelegraphChat $chat, bool $protected, $languageCode)
    {
        try {
            $key = array_rand(json_decode(Redis::get(Post::REDIS_KEY), true)[PostRep::VIDEO_NOTE_TYPE], 1);
            $post = json_decode(Redis::get(Post::REDIS_KEY), true)[PostRep::VIDEO_NOTE_TYPE][$key]['file_id'];
            $response = Http::telegram()->post(sprintf($this->url.'sendVideo', $this->bot->token), [
                'chat_id' => $chat->chat_id,
                'video' => $post,
                'protect_content' => $protected,
            ]);
            if (! $response->ok()) {
                throw new Exception($response->body());
            }
        } catch (Exception $exception) {
            throw new Exception($exception->getMessage());
        }
    }

    public function getContent(int $userId, $type): Post
    {
        switch ($type) {
            // для видео
            case 1:
                $post = PostRep::getRandomVideo();
                if ($post->isBlocked($userId)) {
                    $this->getContent($userId, $type);
                }
                break;
                // для кружков
            case 2:
                $post = PostRep::getRandomVideoNote();
                if ($post->isBlocked($userId)) {
                    $this->getContent($userId, $type);
                }
                break;
        }

        return $post;
    }
}
