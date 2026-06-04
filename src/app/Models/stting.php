<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stting extends Model
{
     protected $fillable = [
        'name',
        'headline',
        'hero_description',
        'photo',
        'about',
        'email',
        'phone',
        'location',
        'instagram',
        'linkedin',
        'github',
        'behance',
    ];
}
