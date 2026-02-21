@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div
                        class="card-header bg-white py-3 d-flex justify-content-between align-items-center sticky-top shadow-sm">
                        <div>
                            <h5 class="fw-bold mb-0 text-primary">{{ $quiz->name }}</h5>
                            <small class="text-muted">Soal <span id="currentNumber">1</span> dari
                                {{ $quiz->questions->count() }}</small>
                        </div>
                        <div class="badge bg-danger p-2 fs-6">
                            <i class="bi bi-clock me-1"></i> <span id="timer">--:--</span>
                        </div>
                    </div>

                    <form action="{{ route('user.quiz.submit', $quiz->id) }}" method="POST" id="quizForm">
                        @csrf
                        <div class="card-body p-4">
                            @foreach ($quiz->questions as $index => $q)
                                <div class="question-step" id="step-{{ $index }}"
                                    style="display: {{ $index == 0 ? 'block' : 'none' }}">
                                    <div class="mb-4 p-3 rounded border-start border-4 border-primary bg-light">
                                        <p class="fw-bold mb-0 fs-5">{{ $index + 1 }}. {{ $q->question_text }}</p>
                                    </div>

                                    <div class="d-flex flex-column gap-2">
                                        @foreach ($q->options as $option)
                                            <div class="form-check custom-option border bg-white rounded p-3">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="answers[{{ $q->id }}]" id="opt{{ $option->id }}"
                                                    value="{{ $option->id }}" onclick="autoNext({{ $index }})"
                                                    required>
                                                <label class="form-check-label w-100 cursor-pointer"
                                                    for="opt{{ $option->id }}">
                                                    {{ $option->option_text }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="card-footer bg-white py-3 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary px-4" id="prevBtn"
                                onclick="changeStep(-1)" disabled>Kembali</button>
                            <div>
                                <button type="button" class="btn btn-primary px-4" id="nextBtn"
                                    onclick="changeStep(1)">Lanjut</button>
                                <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm" id="submitBtn"
                                    style="display: none;"
                                    onclick="return confirm('Kirim jawaban sekarang?')">KIRIM</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 0;
        const totalSteps = {{ $quiz->questions->count() }};
        const steps = document.querySelectorAll('.question-step');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');
        const currentNumberDisplay = document.getElementById('currentNumber');

        function changeStep(n) {
            steps[currentStep].style.display = 'none';
            currentStep += n;
            steps[currentStep].style.display = 'block';

            currentNumberDisplay.innerText = currentStep + 1;
            prevBtn.disabled = (currentStep === 0);

            if (currentStep === totalSteps - 1) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'block';
            } else {
                nextBtn.style.display = 'block';
                submitBtn.style.display = 'none';
            }
        }

        function autoNext(index) {
            if (index < totalSteps - 1) {
                setTimeout(() => {
                    changeStep(1);
                }, 500);
            }
        }

        let durationInMinutes = {{ $duration }};
        let timeInSeconds = durationInMinutes * 60;
        const timerElement = document.getElementById('timer');

        const countdown = setInterval(function() {
            let minutes = Math.floor(timeInSeconds / 60);
            let seconds = timeInSeconds % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            timerElement.innerHTML = `${minutes}:${seconds}`;

            if (timeInSeconds <= 0) {
                clearInterval(countdown);
                window.onbeforeunload = null;
                document.getElementById('quizForm').submit();
            }
            timeInSeconds--;
        }, 1000);

        window.onbeforeunload = function() {
            return "Data akan hilang jika keluar.";
        };
        document.getElementById('quizForm').onsubmit = function() {
            window.onbeforeunload = null;
        };
    </script>

    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .custom-option {
            transition: all 0.2s;
            border-width: 2px !important;
        }

        .custom-option:hover {
            background-color: #f0f7ff !important;
            border-color: #0d6efd !important;
        }

        .form-check-input:checked+.form-check-label {
            font-weight: bold;
            color: #0d6efd;
        }

        .sticky-top {
            top: 0;
            z-index: 1020;
        }
    </style>
@endsection
