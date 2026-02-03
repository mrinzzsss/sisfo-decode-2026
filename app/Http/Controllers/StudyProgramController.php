<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index()
    {
        $studyPrograms = StudyProgram::all();
        return view('study-programs.index', compact('studyPrograms'));
    }

    public function create()
    {
        return view('study-programs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:study_programs,code'
        ]);

        StudyProgram::create($request->only([
            'name',
            'code'
        ]));

        return redirect()->route('study-programs.index')
            ->with('success', 'Study Program berhasil ditambahkan');
    }

    public function edit(StudyProgram $studyProgram)
    {
        return view('study-programs.edit', compact('studyProgram'));
    }

    public function update(Request $request, StudyProgram $studyProgram)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:study_programs,code,' . $studyProgram->id
        ]);

        $studyProgram->update($request->only([
            'name',
            'code'
        ]));

        return redirect()->route('study-programs.index')
            ->with('success', 'Study Program berhasil diupdate');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $studyProgram->delete();

        return redirect()->route('study-programs.index')
            ->with('success', 'Study Program berhasil dihapus');
    }
}
