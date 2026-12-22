<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkSession extends Model
{
    protected $fillable = ['user_id', 'sessionStart', 'sessionEnd', 'sessionType'];
}
