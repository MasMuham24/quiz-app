@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h4 class="fw-bold">Daftar Kuis Tersedia</h4>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @forelse($quizzes as $quiz)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 {{ in_array($quiz->id, $takenQuizIds) ? 'opacity-75' : '' }}">
                    <div class="card-body">
                        <span class="badge bg-primary-subtle text-primary mb-2">{{ strtoupper($quiz->category) }}</span>
                        <h5 class="card-title fw-bold">{{ $quiz->name }}</h5>

                        <div class="small text-muted mb-3">
                            <div><i class="bi bi-calendar3 me-2"></i> {{ \Carbon\Carbon::parse($quiz->schedule)->format('d M Y') }}</div>
                            <div><i class="bi bi-clock me-2"></i> {{ $quiz->time_start }} - {{ $quiz->time_end }}</div>
                            <div><i class="bi bi-question-circle me-2"></i> {{ $quiz->questions_count }} Soal</div>
                        </div>

                        @if(in_array($quiz->id, $takenQuizIds))
                            <div class="alert alert-success py-2 mb-0 text-center fw-bold">
                                <i class="bi bi-check-circle-fill me-1"></i> SELESAI
                            </div>
                        @else
                            <form action="{{ route('user.quiz.join', $quiz->id) }}" method="POST">
                                @csrf
                                <div class="input-group">
                                    <input type="text" name="password" class="form-control form-control-sm" placeholder="Token" required>
                                    <button class="btn btn-primary btn-sm px-3" type="submit">Mulai</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Tidak ada kuis tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
