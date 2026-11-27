<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $connection = 'randomBot';
    public const REDIS_KEY = 'approved_posts';
    public const DOWNLOAD_LIMIT = 20 * 1024 *1024;
    public const DOWNLOAD_LIMIT_ERROR_CODE = 678;
    public const DOWNLOAD_LIMIT_ERROR_MSG = 'Файл слишком большой. Размер не должен быть больше 20 мб';
    protected $guarded = [];

    public function blocked()
    {
        return $this->hasMany(PostBlacklist::class, 'post_id', 'id');
    }

    public function approveByModeration()
    {
        $this->isApproved = true;
        $this->update();
    }
    public function rejectByModeration()
    {
        $this->delete();
    }

    public function isBlocked(int $userId)
    {
        $this->blocked->where('user_id', '=', $userId)->isEmpty();
    }
}
