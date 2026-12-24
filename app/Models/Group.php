<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory, Translatable;

    protected $guarded = [];

    public array $translatedAttributes = ['name', 'notes'];

    public function services()
    {
        return $this->belongsToMany(Service::class, 'pivot_service_group')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}