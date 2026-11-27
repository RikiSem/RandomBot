<?php

namespace App\Http\Reps;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;

class PostRep
{
    public const PHOTO_TYPE = 'photo';
    public const VIDEO_TYPE = 'video';
    public const AUDIO_TYPE = 'audio';
    public const VIDEO_NOTE_TYPE = 'video_note';

    public static function getAllApproved(): Collection
    {
        return Post::where('isApproved', '=', true)
            ->get();
    }

    public static function getPostById(int $id): Post|null
    {
        return Post::where('id', '=', $id)
            ->first();
    }
    public static function getRandomPhoto(): Post
    {
        $request = self::getRandomPost()
            ->where('type', self::PHOTO_TYPE);
        $postCount = $request->count();
        $offset = rand(0, $postCount - 1);
        return $request->skip($offset)->first();
    }

    public static function getRandomVideoNote(): Post
    {
        $request = self::getRandomPost()
            ->where('type', self::VIDEO_NOTE_TYPE);
        $postCount = $request->count();
        $offset = rand(0, $postCount - 1);
        return $request->skip($offset)->first();
    }

    public static function getRandomVideo(): Post
    {
        $request = self::getRandomPost()
            ->where('type', self::VIDEO_TYPE);
        $postCount = $request->count();
        $offset = rand(0, $postCount - 1);
        return $request->skip($offset)->first();
    }

    public static function getRandomAudio(): Post
    {
        $request = self::getRandomPost()
            ->where('type', self::AUDIO_TYPE);
        $postCount = $request->count();
        $offset = rand(0, $postCount - 1);
        return $request->skip($offset)->first();
    }

    public static function getRandomPost()
    {
        return Post::where('isApproved', '=', true);
    }

    public static function isFileIdExist(string $fileId): bool
    {
        return Post::where('file_id', '=', $fileId)->exists();
    }

    public static function savePost(string $type, string $fileId, int $userId): Post
    {
        $post = new Post();
        $post->type = $type;
        $post->file_id = $fileId;
        $post->user_id = $userId;
        $post->save();
        return $post;
    }


}
