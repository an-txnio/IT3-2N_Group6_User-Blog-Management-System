<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function entries(){
        return $this -> hasMany(Entries::class, 'category');
    }
    
}
