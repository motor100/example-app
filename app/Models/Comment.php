<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;

    protected $fillable = [
        'body', 
        'user_id'
    ];

    // Метод указывает, что модель может принадлежать разным сущностям
    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    // Комментарии тоже можно лайкать!
    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }
}
