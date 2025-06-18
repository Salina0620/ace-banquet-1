<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AceInfo extends Model
{
    use HasFactory;

     protected $fillable = [
        'address', 'phone_1', 'phone_2', 'phone_3', 'email'
    ];
}
