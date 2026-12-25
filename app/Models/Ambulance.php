<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ambulance extends Model
{
    use Translatable, HasFactory;

    public $translatedAttributes = ['car_model', 'notes'];
    protected $guarded = [];
}