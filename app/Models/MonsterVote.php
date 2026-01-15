<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonsterVote extends Model
{
    protected $fillable = ['monster_id','user_id','value'];

    public function monster()
    {
        return $this->belongsTo(Monster::class);
    }
}
