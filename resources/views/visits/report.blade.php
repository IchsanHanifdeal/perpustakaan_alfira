@extends('layout.app')

@section('content')
    <h3>Laporan Kunjungan</h3>
    <hr>

    <form method="GET" class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" class="form-control" name="date_from" value="{{ $dateFrom }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" class="form-control" name="date_to" value="{{ $dateTo }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Siswa</label>
            <select name="student_id" class="form-select">
                <option value="">Semua</option>
                @isset($students)
                    @foreach($students as $s)
                        <option value="{{ $s->id }}" {{ ($studentId == $s->id) ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                @endisset
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a class="btn btn-outline-secondary" href="{{ route('visits.report') }}">Reset</a>
            <a class="btn btn-success" href="{{ route('visits.report', array_filter(['date_from'=>$dateFrom,'date_to'=>$dateTo,'student_id'=>$studentId,'export'=>'csv'])) }}">Export CSV</a>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Tanggal Kunjungan</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visits as $visit)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($visit->visit_time)->format('d-m-Y H:i') }}</td>
                    <td>{{ $visit->student->nisn ?? '-' }}</td>
                    <td>{{ $visit->student->name ?? '-' }}</td>
                    <td>{{ $visit->student->class ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if(method_exists($visits, 'links'))
        {{ $visits->links() }}
    @endif
@endsection
