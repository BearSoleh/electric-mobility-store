@php
    $number = preg_replace('/\D/', '', $store['phone']);
    $directions = 'https://www.google.com/maps/dir/?api=1&destination='.urlencode('EFORGE '.$store['name']);
@endphp
<address class="showroom-links">
    <p>{{ $store['address'] }}</p>
    <a href="tel:+{{ $number }}">{{ $store['phone'] }}</a>
    <a href="mailto:{{ $store['email'] }}">{{ $store['email'] }}</a>
    <div class="showroom-actions">
        <a href="{{ $directions }}" data-directions target="_blank" rel="noopener" aria-label="Directions to {{ $store['name'] }}">Directions <span aria-hidden="true">↗</span></a>
        <a href="https://wa.me/{{ $number }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ $store['name'] }}">WhatsApp <span aria-hidden="true">↗</span></a>
    </div>
</address>
