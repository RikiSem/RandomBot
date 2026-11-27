<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostBlacklist extends Model
{
    protected $connection = 'randomBot';
    protected $guarded = [];
}
