<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'tbl_students';

    protected $fillable = [
        'user_id',
        'class_id',
        'nis',
        'name',
        'gender',
        'birth_date',
        'address',
        'img_url',
        'status',
        'archived',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}