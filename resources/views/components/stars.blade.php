@props(['value' => null, 'count' => null])
@if ($value)
    @php($full = (int) round($value))
    <span class="stars" title="{{ number_format($value, 1) }} out of 5"><span class="on">{{ str_repeat('★', $full) }}</span><span class="off">{{ str_repeat('★', 5 - $full) }}</span></span>
    <span class="rating-num">{{ number_format($value, 1) }}</span>
    @if ($count !== null)
        <span class="rating-count">({{ $count }})</span>
    @endif
@else
    <span class="no-rating">No ratings yet</span>
@endif
