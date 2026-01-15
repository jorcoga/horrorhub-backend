<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Monster extends Model
{
    protected $fillable = [
        'name',
        'origin',
        'type',
        'danger_level',
        'short_desc',
        'description',
        'weaknesses',
        'habitat',
        'first_recorded',
        'image_url',
        'image_path',
        'user_id',
    ];


    public function votes()
    {
        return $this->hasMany(MonsterVote::class);
    }
}
