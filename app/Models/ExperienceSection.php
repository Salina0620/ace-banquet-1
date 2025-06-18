<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExperienceSection extends Model
{
    use HasFactory;

     protected $fillable = [
        'image',
        'heading',
        'paragraph1',
        'paragraph2',
        'experience_years',
        'events_hosted',
        'event_space',
        'guest_capacity',
    ];
}
