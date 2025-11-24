<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * This allows for bulk assignment of these fields.    
     */
    protected $fillable = [
        'course_name',
        'description',
    ];

    /**
     * Get all students enrolled in the course.
     * Relationship: One Course has many Students.
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
