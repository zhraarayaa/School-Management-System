<?php

namespace App\Models;

use App\Models\Concerns\HasArchiveScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasArchiveScope, HasFactory;

    protected $table = 'tbl_teachers';

    protected $fillable = [
        'user_id',
        'subject_id',
        'nip',
        'name',
        'phone',
        'img_url',
        'archived',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function getSubjectNameAttribute(): ?string
    {
        return $this->subject?->name;
    }

    public function getSubjectCodeAttribute(): ?string
    {
        return $this->subject?->code;
    }

    public function getAccountUsernameAttribute(): ?string
    {
        return $this->user?->username;
    }
}
