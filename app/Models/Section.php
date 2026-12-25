<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
   public function course() {
     return  $this->belongsTo(Course::class);
   }

   public function lessons() {
    return $this->hasMany(lesson::class);
   }

   protected $fillable = [
      'course_id',
      'title',
   ];
}
