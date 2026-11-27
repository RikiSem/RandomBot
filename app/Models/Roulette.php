<?php

namespace App\Models;

use App\Http\Bots\RandomBot\src\Confs;
use Illuminate\Database\Eloquent\Model;

class Roulette extends Model
{
    public const TITLE = 'Крутка рулетки';
    public const DESCRIPTION = 'Оплата %s крутки рулетки';
    public const DESCRIPTION_PACK = 'Оплата пака из %s круток для рулетки, экономия %s звезд';
    public const CURRENCY = Confs::DEFAULT_CURRENCY;
    public const PAYLOAD = 'roulette';
    public const PAYLOAD_X10 = 'roulette_x10';
    public const PAYLOAD_X20 = 'roulette_x20';
    public const PAYLOAD_X50 = 'roulette_x50';

    public const PRICE = 50;
    public const PRICE_X10 = 400;
    public const PRICE_X20 = 750;
    public const PRICE_X50 = 1500;

    public const PARAMS_KEY = 'roulett_attempts';
}
