@extends('layout.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h3>🏆 Peringkat Pengunjung Teraktif</h3>
        <div class="badge bg-info">Total Kunjungan: {{ $totalVisitors ?? 0 }}</div>
    </div>
    <hr>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-4">
        <canvas id="visitChart" height="100"></canvas>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Peringkat</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jumlah Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rankings as $index => $rank)
                <tr>
                    <td>
                        @php $pos = $index + 1; @endphp
                        @if($pos === 1)
                            <span class="badge bg-warning text-dark">🥇 {{ $pos }}</span>
                        @elseif($pos === 2)
                            <span class="badge bg-secondary">🥈 {{ $pos }}</span>
                        @elseif($pos === 3)
                            <span class="badge bg-bronze" style="background-color:#cd7f32">🥉 {{ $pos }}</span>
                        @else
                            {{ $pos }}
                        @endif
                    </td>
                    <td>{{ $rank->nisn }}</td>
                    <td>{{ $rank->name }}</td>
                    <td>{{ $rank->class }}</td>
                    <td>{{ $rank->total_visits }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function(){
            var ctx = document.getElementById('visitChart');
            if(!ctx) return;
            var chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels ?? []),
                    datasets: [{
                        label: 'Kunjungan (7 hari)',
                        data: @json($chartData ?? []),
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.1)',
                        tension: .3,
                        fill: true
                    }]
                },
                options: { scales: { y: { beginAtZero: true } } }
            });
        })();
    </script>
@endsection