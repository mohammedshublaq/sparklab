@php
    $colors = [
        'Pending'   => 'bg-slate-200 text-slate-700',
        'Running'   => 'bg-blue-100 text-blue-700',
        'Completed' => 'bg-green-100 text-green-700',
        'Failed'    => 'bg-red-100 text-red-700',
    ];
@endphp
<span class="rounded-full px-3 py-1 text-xs font-bold {{ $colors[$status] }}">{{ $status }}</span>