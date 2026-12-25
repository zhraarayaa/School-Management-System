<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    protected $fillable = ['name', 'semester', 'is_active', 'archived'];

    protected $casts = [
        'is_active' => 'boolean',
        'archived' => 'boolean',
    ];

    public function assignments(): HasMany
    {
        return $this->hasMany(ClassSubjectTeacher::class);
    }

    public static function activeId(): ?int
    {
        return static::where('is_active', true)->where('archived', false)->value('id');
    }
}
