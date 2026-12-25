<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonCompletion extends Model
{
    public function enrollment() {
        return $this->belongsTo(Enrollment::class);
    }
    public function lesson() {
        return $this->belongsTo(Lesson::class);
    }
}
