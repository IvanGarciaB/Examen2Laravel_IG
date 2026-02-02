<?php

namespace App\Models;

use App\Models\PostIG;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommentIG extends Model
{
    use HasFactory;

    protected $table = 'commentsIG';

    protected static function newFactory()
    {
        return \Database\Factories\CommentFactory::new();
    }

    protected $fillable = [
        'post_id',
        'author_name',
        'author_email',
        'body',
        'approved',
    ];

    protected function casts(): array
    {
        return [
            'approved' => 'bool',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(PostIG::class, 'post_id');
    }
}