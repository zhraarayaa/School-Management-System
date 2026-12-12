<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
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