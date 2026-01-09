<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Hobby extends Model
{
    protected $collection = 'hobbies';
    protected $fillable = ['id', 'name', 'description'];
}
