<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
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