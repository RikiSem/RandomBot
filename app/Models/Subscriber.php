<?php

namespace App\Models;

use App\Http\Bots\RandomBot\src\Texts;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    public const TITLE = 'Подписка на Рандом Бота';
    public const DESCRIPTION = [
        Texts::RU => 'Подписка дает доступ к загрузке и видео и аудио контенту',
        Texts::EN => 'A subscription gives you access to downloads of both video and audio content.'
    ];
    public const CURRENCY = 'XTR';
    public const PRICE = 250;
    public const PAYLOAD = 'sub';

    protected $connection = 'randomBot';
    protected $guarded = [];

    public function subscriptionIsActiv(): bool
    {
        return ceil(Carbon::now()->diffInSeconds($this->end_sub)) > 0;
    }
}
