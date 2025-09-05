<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
// ... other declaration

protected $fillable = ['code', 'name', 'price', 'description'];
}