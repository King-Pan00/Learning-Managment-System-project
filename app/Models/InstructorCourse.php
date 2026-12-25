<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstructorCourse extends Model
{
    public function instructor() {
        return $this->belongsTo(User::class, 'instructor_id');

    }

    public function course() {
        return $this->belongsTo(Course::class);
    }
}
