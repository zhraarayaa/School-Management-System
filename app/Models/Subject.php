<?php

namespace App\Models;

use App\Models\Concerns\HasArchiveScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasArchiveScope, HasFactory;

    protected $table = 'tbl_subjects';

    protected $fillable = [
        'code',
        'name',
        'description',
        'archived',
    ];

    public function teachers()
    {
        return $this->hasMany(Teacher::class, 'subject_id');
    }
}
