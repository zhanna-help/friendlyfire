<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\EventFactory;

class Event extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return EventFactory::new();
    }

    public function bets()
    {
        return $this->hasMany(Bet::class);
    }
    protected $fillable = [
    'title', 'option_a', 'option_b', 'option_c', 'creator_id', 'deadline',
];
    //
}
