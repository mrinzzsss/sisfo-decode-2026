<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('studyProgram')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $studyPrograms = StudyProgram::all();
        return view('students.create', compact('studyPrograms'));
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'nim' => 'required|string|unique:students,nim',
            'study_program_id' => 'required|exists:study_programs,id'
        ]);

        Student::create($request->only([
            'name',
            'nim',
            'study_program_id'
        ]));

        return redirect()->route('students.index')
            ->with('success', 'Student berhasil ditambahkan');
    }


    public function edit(Student $student)
    {
        $student->load('studyProgram');
        $studyPrograms = StudyProgram::all();

        return view('students.edit', compact('student', 'studyPrograms'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string',
            'nim' => 'required|string|unique:students,nim,' . $student->id,
            'study_program_id' => 'required|exists:study_programs,id'
        ]);

        $student->update($request->only([
            'name',
            'nim',
            'study_program_id'
        ]));


        return redirect()->route('students.index')
            ->with('success', 'Student berhasil diupdate');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student berhasil dihapus');
    }
}
