<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referee extends Model
{
    /** @use HasFactory<\Database\Factories\RefereeFactory> */
    use HasFactory;
    public function matches(){
        return $this->belongsToMany(User::class);
    }
}
