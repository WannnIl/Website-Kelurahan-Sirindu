<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demographic extends Model
{
    protected $fillable = [
        'total_population',
        'male_population',
        'female_population',
    ];
}
