<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    public function course(){
        return $this->belongsTo('App\Models\Course', 'course_id');
    }

    public function course_category(){
        return $this->belongsTo('App\Models\Category', 'category_id');
    }




    
}
