<?php

namespace App\Models;

use App\Enums\StudentStatus;
use App\Models\Concerns\HasArchiveScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasArchiveScope, HasFactory;

    protected $table = 'tbl_students';

    protected $fillable = [
        'user_id',
        'class_id',
        'nis',
        'name',
        'gender',
        'birth_date',
        'address',
        'status',
        'img_url',
        'archived',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'status' => StudentStatus::class,
        ];
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Accessor agar Blade lama ($student->class_name, dll.) tetap kompatibel tanpa DB::table
    public function getClassNameAttribute(): ?string
    {
        return $this->schoolClass?->name;
    }

    public function getClassCodeAttribute(): ?string
    {
        return $this->schoolClass?->code;
    }

    public function getAccountUsernameAttribute(): ?string
    {
        return $this->user?->username;
    }

    // Accessor format tanggal lahir Indonesia (revisi B2.7)
    public function getFormattedBirthDateAttribute(): string
    {
        return $this->birth_date ? $this->birth_date->translatedFormat('d F Y') : '-';
    }
}
