<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyActions extends Model
{

    public const ACTION_SHOW_PIC = 'show_pic';
    public const ACTION_SHOW_VIDEO = 'show_video';
    public const ACTION_SHOW_VIDEO_NOTE = 'show_video_note';
    public const ACTION_SHOW_AUDIO = 'show_audio';
    public const ACTION_LOAD_PIC = 'load_pic';
    public const ACTION_LOAD_VIDEO = 'load_video';
    public const ACTION_LOAD_VIDEO_NOTE = 'load_video_note';
    public const ACTION_LOAD_AUDIO = 'load_audio';

    public const ACTION_SHOW_PIC_LIMIT = 100;
    public const ACTION_LOAD_PIC_LIMIT = 100;

    protected $connection = 'randomBot';
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id', 'user_id');
    }

    public function isLoadAction(): bool
    {
        return $this->load_pics || $this->load_video || $this->load_video_note || $this->load_audio;
    }

    public function isShowAction(): bool
    {
        return $this->show_pics || $this->show_video || $this->show_video_note || $this->show_audio;
    }
}
