<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trail extends Model
{
   protected $fillable = [
    'name',
    'location',
    'difficulty',
    'duration',
    'distance',
    'elevation',
    'description',
    'image1',
    'image2',
    'image3',
    'tips',
];

}