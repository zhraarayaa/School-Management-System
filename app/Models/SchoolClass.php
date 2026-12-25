<?php

namespace App\Models;

use App\Models\Concerns\HasArchiveScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasArchiveScope, HasFactory;

    protected $table = 'tbl_classes';

    protected $fillable = [
        'code',
        'name',
        'description',
        'archived',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }
}
