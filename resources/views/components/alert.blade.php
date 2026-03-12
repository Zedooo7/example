@props(['type' => 'success'])

@if(session($type))
<div class="px-4 py-2 rounded mb-4
    {{ $type == 'success' ? 'bg-green-100 border border-green-400 text-green-700' : '' }}
    {{ $type == 'error' ? 'bg-red-100 border border-red-400 text-red-700' : '' }}
    {{ $type == 'warning' ? 'bg-yellow-100 border border-yellow-400 text-yellow-700' : '' }}
">
    {{ session($type) }}
</div>
@endif
