<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_code',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'phone',
        'address',
        'class_id',
        'enrollment_date',
    ];

    public function schoolClass()
    {   
    return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}
