<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lingkungan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'area_size',
        'population',
        'livelihood',
        'description',
        'image',
        'image2',
        'image3',
    ];
}
