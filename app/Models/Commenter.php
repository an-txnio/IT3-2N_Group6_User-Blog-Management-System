<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commenter extends Model
{
    protected $table = 'commenters';
    protected $primaryKey = 'commenters_id';
    public $timestamps = false;

    protected $fillable = [
        'commenters_name',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class, 'commenter_id', 'commenters_id');
    }
}