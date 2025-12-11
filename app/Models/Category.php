<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

     public function batch()
        {
            return $this->hasMany(Batch::class, 'batch_id');
        }

    
}
