<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
     protected $fillable = [
        'title','slug','description','image',
        'start_date','start_time','location',
        'organizer_name','organizer_email','organizer_phone',
        'status'
    ];
}
