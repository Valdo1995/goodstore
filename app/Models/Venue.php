<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'no_telp',
        'description',
        'address',
        'image'
    ];

    protected $table = 'venues';
}
