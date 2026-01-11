<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comic extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'author',
        'status',
        'notes',
        'poster',
        'current_chapter',
    ];
}
