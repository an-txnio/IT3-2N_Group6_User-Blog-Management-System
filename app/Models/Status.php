<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{

    protected $primaryKey = 'status_id';

    public function authors()
    {
        return $this->hasMany(Authors::class, 'status_id');
    }

}