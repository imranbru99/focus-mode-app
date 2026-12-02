<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FocusBlock extends Model
{
    protected $table = 'focus_blocks';

    protected $fillable = ['intention', 'minutes', 'distraction', 'finished', 'review'];

    protected $casts = ['finished' => 'boolean'];
}
