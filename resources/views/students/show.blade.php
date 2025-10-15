@extends('layout.app')

@section('content')
    <h3>Detail Siswa</h3>
    <hr>
    <div class="card">
        <div class="card-body">
            <div class="mb-2"><strong>NISN:</strong> {{ $student->nisn }}</div>
            <div class="mb-2"><strong>Nama:</strong> {{ $student->name }}</div>
            <div class="mb-2"><strong>Kelas:</strong> {{ $student->class }}</div>
        </div>
    </div>
    <div class="mt-3">
        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection

