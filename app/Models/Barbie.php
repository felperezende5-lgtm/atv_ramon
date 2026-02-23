<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barbie extends Model
{
    protected $fillable = [
        'name',
        'profession',
        'release_year',
        'collection'
    ];
}