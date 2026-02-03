<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('studyProgram')->get();
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        $studyPrograms = StudyProgram::all();
        return view('subjects.create', compact('studyPrograms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:subjects,code',
            'study_program_id' => 'required|exists:study_programs,id'
        ]);

        Subject::create($request->only([
            'name',
            'code',
            'study_program_id'
        ]));

        return redirect()->route('subjects.index')
            ->with('success', 'Subject berhasil ditambahkan');
    }

    public function edit(Subject $subject)
    {
        $subject->load('studyProgram');
        $studyPrograms = StudyProgram::all();

        return view('subjects.edit', compact('subject', 'studyPrograms'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:subjects,code,' . $subject->id,
            'study_program_id' => 'required|exists:study_programs,id'
        ]);

        $subject->update($request->only([
            'name',
            'code',
            'study_program_id'
        ]));

        return redirect()->route('subjects.index')
            ->with('success', 'Subject berhasil diupdate');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject berhasil dihapus');
    }
}
