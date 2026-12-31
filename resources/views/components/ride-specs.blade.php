@props(['product'])
@php
    $key = $product->demo_key;
    $specs = array_filter($product->specifications());
    if (isset($specs['Max range'])) {
        $specs['Max range'] .= match ($key) {
            'eforge-motorcycle0','eforge-motorcycle1' => ' Eco range',
            'canva-m2-pro','canva-mc','eforge-bicycle2' => ' pedal assist',
            default => ' range',
        };
    }
    if (isset($specs['Motor'])) $specs['Motor'] .= ' motor';
    $specs += config('ride')[$key] ?? [];
    $icons = [
        'Motor'=>'M14 2 4 14h7l-1 8 10-12h-7z',
        'Max range'=>'M2 12h18m-5-5 5 5-5 5M3 6v12',
        'Battery'=>'M2 6h17v12H2zM22 10v4M6 10v4m4-4v4m4-4v4',
        'Speed'=>'M3 18a10 10 0 1 1 18 0M12 14l5-6M6 11h1m5-5v1',
        'Charging'=>'M7 3v5m10-5v5M5 8h14v3a7 7 0 0 1-14 0zM12 18v4',
        'Brakes'=>'M21 12a9 9 0 1 1-9-9M15 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0M15 3h6v6h-4z',
        'Tyres'=>'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M18 12a6 6 0 1 1-12 0 6 6 0 1 1 12 0',
        'Weight'=>'M9 6a3 3 0 1 1 6 0M6 7h12l3 14H3z',
        'Load'=>'M3 8h18v13H3zM9 8v5h6V8M12 2v4m-2-2 2 2 2-2',
        'Suspension'=>'M12 2v3L6 7l12 3-12 4 12 3-6 2v3',
        'Design'=>'M2 16h20M5 16l3-8h7l4 8M12 8V4h5',
        'Feature'=>'M12 2l3 7 7 3-7 3-3 7-3-7-7-3 7-3z',
    ];
@endphp
@if($specs)
<ul class="ride-specs" aria-label="Specifications">
    @foreach($specs as $label=>$value)
        <li><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"><path d="{{ $icons[$label] }}"/></svg>
            <span><span class="sr-only">{{ $label }} </span>{{ $value }}</span>
        </li>
    @endforeach
</ul>
@endif
