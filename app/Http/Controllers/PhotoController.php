<?php

namespace App\Http\Controllers;

use App\Http\Reps\PostRep;
use App\Models\Post;
use App\Models\TelegraphChat;
use Exception;
use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Redis;

class PhotoController extends BaseController
{
    public function send(TelegraphChat $chat, bool $protected = true, $languageCode)
    {
        try {
            $key = array_rand(json_decode(Redis::get(Post::REDIS_KEY), true)[PostRep::PHOTO_TYPE], 1);
            $post = json_decode(Redis::get(Post::REDIS_KEY), true)[PostRep::PHOTO_TYPE][$key]['file_id'];
            $response = Http::telegram()->post(sprintf($this->url . 'sendPhoto', $this->bot->token), [
                'chat_id' => $chat->chat_id,
                'photo' => $post,
                'protect_content' => $protected
            ]);
            if (!$response->ok()) {
                throw new Exception($response->body());
            }
        } catch (Exception $exception) {
            //file_put_contents('TEST_TEST.txt', json_decode(Redis::get(Post::REDIS_KEY), true)[PostRep::PHOTO_TYPE][$key]['file_id']);
            throw new Exception($exception->getMessage());
        }
    }

    public function getContent(int $userId): Post
    {
        $post = PostRep::getRandomPhoto();

        if ($post->isBlocked($userId)) {
            $this->getContent($userId);
        }
        return $post;
    }
}
