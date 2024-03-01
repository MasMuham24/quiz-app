{{-- EXAMPLE USAGE OF LAYOUTS AND COMPONENTS --}}

@extends('layouts.authenticated')

@section('title', 'Example')

@section('content')
    <nav>
        <div class="nav nav-tabs p-3 pb-0" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-first-tab" data-bs-toggle="tab" data-bs-target="#nav-first" type="button" role="tab" aria-controls="nav-first" aria-selected="true">
                First
            </button>
            <button class="nav-link" id="nav-second-tab" data-bs-toggle="tab" data-bs-target="#nav-second" type="button" role="tab" aria-controls="nav-second" aria-selected="false">
                Second
            </button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="nav-first" role="tabpanel" aria-labelledby="nav-first-tab">
            <div class="p-3 border-bottom">
                <div class="row">
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Cari">
                    </div>
                    <div class="col-2">
                        <select class="form-select">
                            <option value="">Sort By</option>
                        </select>
                    </div>
                </div>
            </div>

            @php
                $list = collect(range(1, 45))->paginate(10)
            @endphp
            <div class="">
                @forelse ($list as $number)
                    <x-list-item :number="$number" title="Example">
                        <div>Foo: bar</div>
                        <div>Bar: baz</div>

                        <x-slot:action class="bg-secondary text-white">
                            Score: -
                        </x-slot>
                        
                        {{-- <x-slot:action class="border-start border-bottom">
                            <div class="hstack gap-2">
                                <button class="btn btn-primary">Foo</button>
                                <button class="btn btn-warning">Bar</button>
                                <button class="btn btn-danger">Baz</button>
                            </div>
                        </x-slot> --}}
                    </x-list-item>
                @empty
                    <div class="text-center">No Data</div>
                @endforelse
            </div>


            <div class="p-3">
                {{ $list->links() }}
            </div>
        </div>
        <div class="tab-pane fade" id="nav-second" role="tabpanel" aria-labelledby="nav-second-tab">
            <div class="p-3">
                Coming Soon
            </div>
        </div>
    </div>
@endsection
