@extends('layout.app')

@section('content')
    <h3>Catat Kunjungan Baru</h3>
    <hr>
    <form action="{{ route('visits.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="student_id" class="form-label">Pilih Siswa</label>
            <select name="student_id" id="student_id" class="form-control" required>
                <option value="">-- Pilih Nama Siswa --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->class }})</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Kunjungan</button>
    </form>
@endsection