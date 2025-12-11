<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;
     protected $fillable = [
        'introduction', 'vision', 'mission', 'image', 'title',
        'offline_image','offline_course',
        'online_image','online_course',
        'record_image','record_classes',
        'certificate_image','certification',
        'status'
    ];

}
