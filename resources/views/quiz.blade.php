{{-- EXAMPLE USAGE OF LAYOUTS AND COMPONENTS --}}

@extends('layouts.authenticated-quiz')

@section('title', 'COUNTDOWN HERE')

@section('content')
    <div class="p-3 border-bottom">
        <div class="row">
            <div class="col-6">
                <div>Nama Peserta: Toriq</div>
                <div>Username: Toriq</div>
            </div>
            <div class="col-6">
                <div>Nama Quiz: Belajar PHP</div>
                <div>Kategori Quiz: Pemrograman</div>
                <div>Soal Random: Ya</div>
            </div>
        </div>
    </div>

    @php
        $list = collect(range(1, 10))->paginate(1)
    @endphp
    <div class="">
        @forelse ($list as $number)
            <x-list-item :number="$number" title="Apa kepanjangan dari PHP?">
                <div class="row">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer" id="answer" value="a">
                        <label class="form-check-label" for="answer">
                            A. PHP Hypertext Preprocessor
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer" id="answer" value="b">
                        <label class="form-check-label" for="answer">
                            B. PHP Hypertext Paraprocessor
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer" id="answer" value="c">
                        <label class="form-check-label" for="answer">
                            C. Pemberi Harapan Palsu
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer" id="answer" value="d">
                        <label class="form-check-label" for="answer">
                            D. Program Hype Passed
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answer" id="answer" value="e">
                        <label class="form-check-label" for="answer">
                            D. Program High Profile
                        </label>
                    </div>
                </div>
            </x-list-item>
        @empty
            <div class="text-center">No Data</div>
        @endforelse
    </div>


    <div class="p-3">
        {{ $list->links() }}
    </div>
@endsection
