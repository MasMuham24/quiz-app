@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
    <div class="container-fluid py-4 px-3 px-md-4">
        <ul class="nav nav-tabs border-bottom-0 shadow-sm rounded-top bg-light" id="adminTab" role="tablist">
            <li class="nav-item flex-fill flex-md-grow-0" role="presentation">
                <button class="nav-link active fw-bold w-100 px-md-5 py-3" id="quiz-tab" data-bs-toggle="tab"
                    data-bs-target="#quiz-content" type="button" role="tab">Quiz</button>
            </li>
            <li class="nav-item flex-fill flex-md-grow-0" role="presentation">
                <button class="nav-link fw-bold w-100 px-md-5 py-3" id="user-tab" data-bs-toggle="tab"
                    data-bs-target="#user-content" type="button" role="tab">User</button>
            </li>
        </ul>

        <div class="tab-content border rounded-bottom bg-white shadow-sm" id="adminTabContent" style="min-height: 70vh;">

            <div class="tab-pane fade show active p-3 p-md-4" id="quiz-content" role="tabpanel">
                <div class="row g-3 mb-4 align-items-center">
                    <div class="col-12 col-md-8">
                        <form action="" method="GET">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i
                                        class="bi bi-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0"
                                    placeholder="Cari kuis atau kategori..." value="{{ request('search') }}">
                                <button class="btn btn-primary px-4" type="submit">Cari</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4 text-md-end">
                        <button class="btn btn-success fw-bold w-100 shadow-sm py-2" data-bs-toggle="modal"
                            data-bs-target="#createQuiz">
                            <i class="bi bi-plus-lg me-1"></i> CREATE QUIZ
                        </button>
                    </div>
                </div>

                <div class="row g-3">
                    @forelse ($quizzes as $index => $quiz)
                        <div class="col-12">
                            <div class="card border shadow-sm p-3">
                                <div class="row align-items-center">
                                    <div class="col-12 col-md-8">
                                        <div class="d-flex align-items-start gap-3">
                                            <span
                                                class="badge bg-dark rounded-circle d-flex align-items-center justify-content-center"
                                                style="width:25px; height:25px">{{ $index + 1 }}</span>
                                            <div>
                                                <h5 class="fw-bold mb-1">{{ $quiz->name }}</h5>
                                                <div class="mb-2">
                                                    <span
                                                        class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ strtoupper($quiz->category) }}</span>
                                                    <span
                                                        class="badge bg-light text-dark border ms-1">{{ $quiz->questions_count }}
                                                        Soal</span>
                                                </div>
                                                <div class="text-muted small">
                                                    <span class="d-inline-block me-3"><i class="bi bi-calendar3 me-1"></i>
                                                        {{ \Carbon\Carbon::parse($quiz->schedule)->format('d M Y') }}</span>
                                                    <span class="d-inline-block"><i class="bi bi-clock me-1"></i>
                                                        {{ $quiz->time_start }} - {{ $quiz->time_end }}</span>
                                                    <div class="mt-1 text-primary fw-semibold">Token: {{ $quiz->password }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 mt-3 mt-md-0">
                                        <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                                            <a href="{{ route('admin.quiz.show', $quiz->id) }}"
                                                class="btn btn-outline-primary btn-sm px-3 flex-fill flex-md-grow-0">DETAIL</a>
                                            <button
                                                class="btn btn-warning btn-sm px-3 text-white flex-fill flex-md-grow-0 shadow-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editQuiz{{ $quiz->id }}">EDIT</button>
                                            <form action="/admin/quiz/{{ $quiz->id }}" method="POST"
                                                class="flex-fill flex-md-grow-0"
                                                onsubmit="return confirm('Hapus kuis ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-danger btn-sm w-100 px-3 shadow-sm">DELETE</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @include('admin.modals.edit_quiz')
                    @empty
                        <div class="text-center py-5 text-muted">Belum ada kuis ditemukan.</div>
                    @endforelse
                </div>
            </div>

            <div class="tab-pane fade p-3 p-md-4" id="user-content" role="tabpanel">
                <div class="row g-3">
                    @forelse ($users as $user)
                        <div class="col-12 col-md-6 col-xl-4">
                            <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width: 45px; height: 45px; font-weight: bold; flex-shrink: 0;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div class="overflow-hidden">
                                            <h6 class="fw-bold mb-0 text-truncate">{{ $user->name }}</h6>
                                            <p class="text-muted small mb-0 text-truncate">@ {{ $user->username }}</p>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <div class="small">
                                            <span
                                                class="badge bg-success-subtle text-success border border-success-subtle px-2 mb-1">
                                                {{ $user->taken_quizzes_count ?? 0 }} Selesai
                                            </span>
                                            <div class="text-muted" style="font-size: 0.7rem;">{{ $user->email }}</div>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.user.results', $user->id) }}"
                                                class="btn btn-sm btn-light border" title="Lihat Nilai">
                                                <i class="bi bi-bar-chart-fill"></i>
                                            </a>

                                            <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Hapus User">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted w-100">Belum ada user terdaftar.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createQuiz" tabindex="-1" aria-labelledby="createQuizLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('admin.quiz.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title fw-bold" id="createQuizLabel">Buat Kuis Baru</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">NAMA KUIS</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Contoh: Matematika Dasar" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">KATEGORI</label>
                                <input type="text" name="category" class="form-control" placeholder="SAINS" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">TANGGAL</label>
                                <input type="date" name="schedule" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">MULAI</label>
                                <input type="time" name="time_start" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">SELESAI</label>
                                <input type="time" name="time_end" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-bold small">TOKEN / PASSWORD</label>
                            <input type="text" name="password" class="form-control fw-bold text-primary"
                                placeholder="TOKEN123" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success px-4">Simpan Kuis</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
