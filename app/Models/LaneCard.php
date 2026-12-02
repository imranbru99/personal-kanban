<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaneCard extends Model
{
    protected $table = 'lane_cards';

    protected $fillable = ['card', 'lane', 'wip_ok', 'pull_note'];

    protected $casts = ['wip_ok' => 'boolean'];
}
