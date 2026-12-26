<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class lesson extends Model
{
     protected $fillable = [
        'section_id',
        'title',
        'content',
        'resource_url',
        'pdf_path',
    ];

    public function section() {
        return $this->belongsTo(Section::class);

    }
    public function completions() {
        return $this->hasMany(LessonCompletion::class);
    }
}
