@php
    $class = match ($status) {
        'shipped' => 'text-bg-info',
        'delivered' => 'text-bg-success',
        default => 'text-bg-warning',
    };
@endphp
<span class="badge {{ $class }}">{{ ucfirst($status) }}</span>