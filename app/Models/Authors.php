<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Authors extends Model
{
    use SoftDeletes;

    public function entries()
    {
        return $this->hasMany(Entries::class, 'author', 'id');
        
    }

    public function statuses()
    {
        return $this->belongsTo(Status::class, 'status_id', 'status_id');
    }    

}


