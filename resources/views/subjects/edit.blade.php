@extends('layouts.app')

@section('title', 'Edit Mata Kuliah')

@section('content')
<div class="page-header">
    <h1>
        <i class="bi bi-pencil-square me-2"></i>
        Edit Mata Kuliah
    </h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Mata Kuliah</label>
                <input type="text"
                    name="code"
                    class="form-control"
                    value="{{ old('code', $subject->code) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mata Kuliah</label>
                <input type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $subject->name) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <select name="study_program_id" class="form-select" required>
                    <option value="">Pilih Program Studi</option>
                    @foreach($studyPrograms as $program)
                    <option value="{{ $program->id }}"
                        {{ $subject->study_program_id == $program->id ? 'selected' : '' }}>
                        {{ $program->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Batal
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection