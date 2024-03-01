@props(['number', 'title'])

<div class="d-flex p-3 border-bottom position-relative">
    <div class="flex-1 me-2 fs-5 fw-bold">{{ $number }}.</div>
    <div class="w-100">
        <div class="title fs-5 fw-bold">{{ $title }}</div>
        <div class="description">
            {{ $slot }}
        </div>
    </div>
    
    @if (isset($action))
        <div {{ $attributes->class(["position-absolute top-0 end-0 p-3"])->merge(["class" => $action->attributes['class']]) }} >
            {{ $action }}
        </div>
    @endif
</div>
