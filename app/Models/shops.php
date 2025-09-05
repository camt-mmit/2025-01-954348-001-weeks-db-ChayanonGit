<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class shops extends Model
{
    //
    protected $fillable = ['code', 'name','owner','latitude', 'longitude','address'];
}
