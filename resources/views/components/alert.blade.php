@props(['type' => 'success'])

@if(session($type))
    @php
        $styles = [
            'success' => 'border-green-300 bg-green-50 text-green-800',
            'error'   => 'border-red-300 bg-red-50 text-red-800',
            'warning' => 'border-yellow-300 bg-yellow-50 text-yellow-800',
            'info'    => 'border-blue-300 bg-blue-50 text-blue-800',
        ][$type] ?? 'border-gray-300 bg-gray-50 text-gray-800';
    @endphp
    <div class="p-4 mb-4 rounded-md border {{ $styles }}">
        {{ session($type) }}
    </div>
@endif