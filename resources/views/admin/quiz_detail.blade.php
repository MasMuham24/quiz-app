@extends('layouts.app')
@section('title', 'Detail Quiz: ' . $quiz->name)

@section('content')
<div class="container-fluid p-2 p-md-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div class="w-100">
                    <div class="mb-3">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light border text-secondary fw-bold shadow-sm d-inline-flex align-items-center">
                            <i class="bi bi-arrow-left me-2"></i> KEMBALI KE DASHBOARD
                        </a>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $quiz->name }}</h3>
                    <div class="d-flex flex-wrap gap-2 align-items-center text-muted small">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-uppercase">{{ $quiz->category }}</span>
                        <span class="d-flex align-items-center"><i class="bi bi-calendar3 me-1"></i> {{ $quiz->schedule }}</span>
                        <span class="d-flex align-items-center"><i class="bi bi-clock me-1"></i> {{ $quiz->time_start }}-{{ $quiz->time_end }}</span>
                    </div>
                </div>
                <button class="btn btn-success fw-bold w-100 w-md-auto py-2 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addQuestion">
                    <i class="bi bi-plus-lg"></i> <span class="ms-1 text-uppercase">Tambah Soal</span>
                </button>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center mb-3 px-1">
        <h6 class="fw-bold mb-0 text-uppercase">Daftar Soal</h6>
        <span class="badge bg-secondary ms-2">{{ $quiz->questions->count() }}</span>
    </div>

    <div class="row g-3">
        @forelse($quiz->questions as $index => $q)
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <h5 class="fw-bold mb-0 flex-grow-1" style="line-height: 1.5;">
                            {{ $index + 1 }}. {{ $q->question_text }}
                        </h5>
                        <div class="d-flex flex-row gap-2">
                            <button class="btn btn-outline-warning btn-sm px-3 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#editQuestion{{ $q->id }}">
                                EDIT
                            </button>
                            <form action="/admin/question/{{ $q->id }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm px-3 fw-bold shadow-sm">HAPUS</button>
                            </form>
                        </div>
                    </div>

                    <div class="row g-2 mt-2">
                        @foreach($q->options as $opt)
                        <div class="col-12 col-md-6">
                            <div class="p-2 px-3 rounded border {{ $opt->is_correct ? 'border-success text-success fw-bold bg-success-subtle' : 'bg-light border-light-subtle text-muted' }}"
                                 style="{{ $opt->is_correct ? 'border-width: 2px !important;' : '' }}">
                                <div class="d-flex align-items-center">
                                    <i class="bi {{ $opt->is_correct ? 'bi-check-circle-fill' : 'bi-circle' }} me-2"></i>
                                    <span>{{ $opt->option_text }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editQuestion{{ $q->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <form action="{{ route('admin.question.update', $q->id) }}" method="POST" class="modal-content shadow-lg border-0">
                    @csrf @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="fw-bold">Edit Soal #{{ $index + 1 }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted">Teks Pertanyaan</label>
                            <textarea name="question_text" class="form-control border-2 shadow-none" rows="3" required>{{ $q->question_text }}</textarea>
                        </div>
                        <label class="form-label small fw-bold text-uppercase text-muted mb-2">Pilihan Jawaban</label>
                        <div class="row g-2">
                            @foreach($q->options as $optIndex => $opt)
                            <div class="col-12 col-md-6">
                                <div class="input-group shadow-none border rounded overflow-hidden">
                                    <input type="hidden" name="option_ids[]" value="{{ $opt->id }}">
                                    <div class="input-group-text bg-light border-0">
                                        <input class="form-check-input mt-0" type="radio" name="correct_index" value="{{ $optIndex }}" {{ $opt->is_correct ? 'checked' : '' }} required>
                                    </div>
                                    <input type="text" name="options[]" class="form-control border-0 shadow-none" value="{{ $opt->option_text }}" required>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light px-4 fw-bold" data-bs-dismiss="modal">BATAL</button>
                        <button type="submit" class="btn btn-warning px-4 fw-bold text-white text-uppercase shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 bg-white rounded shadow-sm border border-dashed text-muted">
            <i class="bi bi-journal-x display-4 text-light"></i>
            <p class="mt-2 mb-0">Belum ada soal untuk kuis ini.</p>
        </div>
        @endforelse
    </div>
</div>

<div class="modal fade" id="addQuestion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="/admin/quiz/{{ $quiz->id }}/question" method="POST" class="modal-content shadow-lg border-0">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Buat Soal Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase text-muted">Teks Pertanyaan</label>
                    <textarea name="question_text" class="form-control border-2 shadow-none" rows="3" placeholder="Tulis pertanyaan..." required></textarea>
                </div>
                <div class="row g-2">
                    @for($i = 0; $i < 4; $i++)
                    <div class="col-12 col-md-6">
                        <div class="input-group border rounded overflow-hidden">
                            <div class="input-group-text bg-light border-0">
                                <input class="form-check-input mt-0" type="radio" name="correct_index" value="{{ $i }}" required>
                            </div>
                            <input type="text" name="options[]" class="form-control border-0 shadow-none" placeholder="Opsi {{ $i+1 }}" required>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light px-4 fw-bold" data-bs-dismiss="modal">BATAL</button>
                <button type="submit" class="btn btn-primary px-4 fw-bold text-uppercase">Simpan Soal</button>
            </div>
        </form>
    </div>
</div>
@endsection
