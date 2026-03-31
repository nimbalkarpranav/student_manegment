<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class students extends Model
{
    use HasFactory;
    protected $table='_students';
      protected $fillable = [
        'name',
        'user_name',
        'password',
        'Address',
        'phone',
        'class',

    ];
}
