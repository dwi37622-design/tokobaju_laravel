@foreach (['success', 'error', 'warning'] as $type)
    @if (session($type))
        <div class="alert {{ $type }}">{{ session($type) }}</div>
    @endif
@endforeach
