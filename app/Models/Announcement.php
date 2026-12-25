<?php

namespace App\Models;

use App\Models\Concerns\HasArchiveScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasArchiveScope, HasFactory;

    protected $table = 'tbl_announcements';

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'target_role',
        'is_pinned',
        'archived',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'archived' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
