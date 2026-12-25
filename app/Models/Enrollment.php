<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
   public function student()  {
    return $this->belongsTo(User::class, 'studnet_id');
   }

   public function course() {
    return $this->belongsTo(Course::class);
   }
   public function completions() {
    return $this->hasMany(LessonCompletion::class);
   }
}
