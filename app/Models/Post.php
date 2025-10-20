<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'content',
        'author_id',
        'status',
        'category_id',
        'published_at',
    ];

    //Post belongsTo User as author
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    //Post belongsTo Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
