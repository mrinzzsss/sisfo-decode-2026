@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="page-header">
    <h1>
        <i class="bi bi-person-plus-fill me-2"></i>
        Tambah Mahasiswa
    </h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text"
                    name="nim"
                    class="form-control"
                    value="{{ old('nim') }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <select name="study_program_id" class="form-select" required>
                    <option value="">Pilih Program Studi</option>
                    @foreach($studyPrograms as $program)
                    <option value="{{ $program->id }}"
                        {{ old('study_program_id') == $program->id ? 'selected' : '' }}>
                        {{ $program->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection