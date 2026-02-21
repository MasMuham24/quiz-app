@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <h4 class="fw-bold mb-0">Riwayat Kuis: {{ $user->name }}</h4>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Nama Kuis</th>
                            <th>Kategori</th>
                            <th>Skor</th>
                            <th>Tanggal Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($results as $res)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $res->quiz->name }}</td>
                                <td><span class="badge bg-info-subtle text-info">{{ $res->quiz->category }}</span></td>
                                <td class="text-success fw-bold">{{ $res->score }} / 100</td>
                                <td class="text-muted">{{ $res->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">User ini belum menyelesaikan kuis
                                    apapun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
