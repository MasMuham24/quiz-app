<div class="modal fade" id="editQuiz{{ $quiz->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="/admin/quiz/{{ $quiz->id }}" method="POST" class="modal-content shadow-lg border-0">
            @csrf
            @method('PUT')
            <div class="modal-header border-0 bg-light">
                <h5 class="fw-bold mb-0">Edit Informasi Kuis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Nama Kuis</label>
                    <input type="text" name="name" class="form-control form-control-lg border-2 shadow-none"
                           value="{{ $quiz->name }}" required>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Kategori</label>
                        <input type="text" name="category" class="form-control shadow-none"
                               value="{{ $quiz->category }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Tanggal</label>
                        <input type="date" name="schedule" class="form-control shadow-none"
                               value="{{ $quiz->schedule }}" required>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Jam Mulai</label>
                        <input type="time" name="time_start" class="form-control shadow-none"
                               value="{{ $quiz->time_start }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Jam Selesai</label>
                        <input type="time" name="time_end" class="form-control shadow-none"
                               value="{{ $quiz->time_end }}" required>
                    </div>
                </div>

                <div class="mb-0">
                    <label class="form-label small fw-bold text-muted text-uppercase">Token Masuk</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-primary"><i class="bi bi-key-fill"></i></span>
                        <input type="text" name="password" class="form-control border-start-0 fw-bold shadow-none"
                               value="{{ $quiz->password }}" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-link text-secondary fw-bold text-decoration-none" data-bs-dismiss="modal">BATAL</button>
                <button type="submit" class="btn btn-warning px-4 fw-bold text-white shadow-sm">SIMPAN PERUBAHAN</button>
            </div>
        </form>
    </div>
</div>
