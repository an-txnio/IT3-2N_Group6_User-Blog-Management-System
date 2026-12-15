<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;

    protected $table = 'comments';
    protected $primaryKey = 'comment_id';
    const UPDATED_AT = null;

    protected $fillable = [
        'commenter_id',
        'blog_no',
        'comment_body',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function commenter()
    {
        return $this->belongsTo(Commenter::class, 'commenter_id', 'commenters_id');
    }

    public function entry()
    {
        return $this->belongsTo(Entries::class, 'blog_no', 'blog_no');
    }
}