<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Quiz;
use App\Models\Course;

class Path extends Model
{
    protected $fillable = [
        'title',
        'description',
        'quiz_id',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'path_course')
            ->withPivot('order')
            ->orderBy('path_course.order');
    }
}
