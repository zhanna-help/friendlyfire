<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\BetFactory;

class Bet extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return BetFactory::new();
    }
    //
}
