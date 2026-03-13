<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    protected $table = 'user_progress';

    protected $fillable = [
        'user_id',
        'course_id',
        'path_id',
        'video_completed',
        'quiz_completed',
        'quiz_score',
        'quiz_attempts'
    ];

    /**
     * Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke course
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Relasi ke path
     */
    public function path()
    {
        return $this->belongsTo(Path::class);
    }

    /**
     * Hitung persentase progres
     * Course = video + quiz → masing² 50%
     * Path = total dari semua course + quiz path
     */
    public function getPercentageAttribute()
    {
        $completed = 0;
        $total = 0;

        // Progress untuk Course
        if ($this->course_id) {
            $total = 2; // video + quiz

            if ($this->video_completed) $completed++;
            if ($this->quiz_completed) $completed++;
        }

        // Progress untuk Path
        if ($this->path_id) {
            $path = $this->path;

            $total = $path->courses->count() * 2; // tiap course punya video + quiz
            if ($path->quiz) $total++;            // + 1 quiz path

            // hitung progress dari user_progress table
            $courseProgress = UserProgress::where('user_id', $this->user_id)
                ->whereIn('course_id', $path->courses->pluck('id'))
                ->get();

            foreach ($courseProgress as $cp) {
                if ($cp->video_completed) $completed++;
                if ($cp->quiz_completed) $completed++;
            }

            // quiz path
            if ($this->quiz_completed) $completed++;
        }

        if ($total === 0) return 0;

        return round(($completed / $total) * 100);
    }
}
