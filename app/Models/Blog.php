<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'content',
        'image',
        'status'
    ];

    // Relationship: Belongs to an Author (User)
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
