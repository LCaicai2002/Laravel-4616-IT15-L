<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['course_code', 'course_name', 'capacity'];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    public function enrolledCount()
    {
        return $this->students()->count();
    }

    public function slotsLeft()
    {
        return $this->capacity - $this->enrolledCount();
    }
}
