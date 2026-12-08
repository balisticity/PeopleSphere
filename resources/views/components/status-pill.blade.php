@props(['status'])
<span class="pill pill-{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>