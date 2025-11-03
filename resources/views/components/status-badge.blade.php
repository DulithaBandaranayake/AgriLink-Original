@props(['status'])

@php
    $s = $status ?? 'pending';
    $classes = 'px-2 py-1 text-xs font-medium rounded-full ';
    switch($s) {
        case 'confirmed': $classes .= 'bg-blue-500/20 text-blue-700'; break;
        case 'shipped': $classes .= 'bg-purple-500/20 text-purple-700'; break;
        case 'delivered': $classes .= 'bg-green-500/20 text-green-700'; break;
        case 'cancelled': $classes .= 'bg-red-500/20 text-red-700'; break;
        default: $classes .= 'bg-yellow-500/20 text-yellow-700';
    }
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>{{ ucfirst($s) }}</span>
