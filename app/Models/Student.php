<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nim',
        'study_program_id'
    ];

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }
}
