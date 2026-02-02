<?php

namespace App\Models;

use App\Models\CommentIG;
use App\Models\UserIG;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostIG extends Model
{
    use HasFactory;

    protected $table = 'postsIG';

    protected static function newFactory()
    {
        return \Database\Factories\PostFactory::new();
    }

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserIG::class, 'user_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(CommentIG::class, 'post_id');
    }
}