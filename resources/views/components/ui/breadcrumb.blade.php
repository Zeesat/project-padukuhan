@props([
    'items' => [],
])

@if (count($items) > 0)
    <nav class="breadcrumb" aria-label="Breadcrumb">
        @foreach ($items as $index => $item)
            @if ($index > 0)
                <span class="breadcrumb__sep" aria-hidden="true">/</span>
            @endif
            @if (! empty($item['url']) && ! $loop->last)
                <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
            @else
                <span aria-current="page">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>
@endif
