<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RealState extends Model
{
    use HasFactory;

     protected $fillable = [
        'title',
        'price',
        'location',
        'image',
        'property_type',
        'size',
        'completion_year',
        'bedroom',
        'bathroom',
        'balcony',
        'lift',
        'parking',
        'purpose',
        'description',
        'status'
    ];
}
