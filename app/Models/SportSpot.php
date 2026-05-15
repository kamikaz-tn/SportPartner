<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SportSpot extends Model
{
    protected $fillable = ['name', 'type', 'city', 'address'];
}
