<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    // Allow these fields to be inserted using Course::create()
    protected $fillable = [
        'title',
        'description',
        'status',
    ];

    // One course has many sections.
    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    // One course has many enrollments.
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // One course has one instructor assignment.
    public function instructorCourse()
    {
        return $this->hasOne(InstructorCourse::class);
    }
}