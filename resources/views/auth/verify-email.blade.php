@extends('layout.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h3 class="mb-3">Verifikasi Email</h3>

            <p class="text-muted">Terima kasih sudah mendaftar. Silakan cek email Anda dan klik tautan verifikasi. Jika belum menerima, kirim ulang tautan di bawah ini.</p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success">Tautan verifikasi baru telah dikirim ke email Anda.</div>
            @endif

            <div class="d-flex justify-content-between">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Kirim Ulang Email Verifikasi</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">Keluar</button>
                </form>
            </div>
        </div>
    </div>
@endsection
