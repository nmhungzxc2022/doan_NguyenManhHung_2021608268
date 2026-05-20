<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    /** @use HasFactory<\Database\Factories\LessonFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'course_id',
        'title',
        'video_url',
        'order',
        'type',
        'content',
        'max_attempts',
        'passing_score',
        'description',
        'has_quiz',
    ];

    /**
     * Get the course that owns the lesson.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the quiz for this lesson
     */
    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    /**
     * Get all assignments for this lesson.
     */
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
