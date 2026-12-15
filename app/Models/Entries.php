<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entries extends Model
{

    public function authorInfo()
    {
        return $this->belongsTo(Authors::class, 'author', 'id')->withTrashed();
    }    

    public function categories(){
        return $this->belongsTo(Category::class, 'category', 'catid');

    }

    public function tags()
    {
        return $this->belongsToMany(
            Tag::class, 
            'entry_tags', 
            'blog_no', 
            'tag_id', 
            'blog_no', 
            'tagid'
        );
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'blog_no', 'blog_no')
            ->with('commenter')
            ->orderByDesc('created_at');
    }

    // Test

    use SoftDeletes;

    protected $casts = [
        'created_at' => 'datetime'
    ];

    const UPDATED_AT = null;
    protected $primaryKey = 'blog_no';
}

