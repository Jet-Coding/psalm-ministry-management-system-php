<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evangelism extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'location',
        'date_reached',
        'follow_up_status',
        'activity_name',
    ];

    protected $casts = [
        'date_reached' => 'date',
    ];
}