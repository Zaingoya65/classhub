<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassJoinRequest extends Model
{
    protected $fillable = [
        'class_id',
        'student_id',
        'status',
    ];

    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
