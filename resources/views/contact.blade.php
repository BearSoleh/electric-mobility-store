@extends('layouts.app')
@section('title', 'Contact EFORGE — Showrooms & directions')
@section('content')
@php($stores = config('showrooms'))
<div class="container contact-heading">
    <div>
        <h1 class="store-title">Get in touch<span>.</span></h1>
        <p>Visit either showroom for a test ride, repairs or help choosing a model.</p>
    </div>
    @include('components.opening-hours')
</div>
<section aria-label="Showroom locations" data-showroom-map>
    <div class="store-map" role="region" aria-label="Map of EFORGE showrooms in Selangor" hidden></div>
    <div class="container map-options" role="group" aria-label="Show on map" hidden>
        <button type="button" aria-pressed="true">Both stores</button>
        @foreach($stores as $branch => $store)
            <button type="button" aria-pressed="false" data-branch="{{ $branch }}"
                data-position="{{ json_encode($store['position']) }}">{{ $store['name'] }}</button>
        @endforeach
    </div>
    <div class="container store-list">
        @foreach($stores as $branch => $store)
            <article id="{{ $branch }}" class="store-location">
                <template>
                    <a class="store-pin" target="_blank" rel="noopener" aria-label="Directions to EFORGE {{ $store['name'] }}">
                        <span class="store-pin-label">
                            <strong>EFORGE {{ $store['name'] }}</strong>
                            <span>Directions <span aria-hidden="true">↗</span></span>
                        </span>
                        <svg width="32" height="40" viewBox="0 0 32 40" aria-hidden="true">
                            <path d="M16 39C13 35 1 24 1 16a15 15 0 0 1 30 0c0 8-12 19-15 23Z" fill="var(--color-accent)" stroke="#000000" stroke-width="2"/>
                            <circle cx="16" cy="16" r="6" fill="#000000"/>
                        </svg>
                    </a>
                </template>
                @include('components.showroom-photo')
                <div>
                    <h2>{{ $store['name'] }}</h2>
                    @include('components.showroom-links')
                </div>
            </article>
        @endforeach
    </div>
</section>
<section class="container visit-faq" aria-labelledby="faq-heading">
    <h2 id="faq-heading">Before you visit</h2>
    <div>
        <details>
            <summary>Can I try a model in person?</summary>
            <p>Yes. Call or WhatsApp your preferred showroom to check that the model you want to ride is available.</p>
        </details>
        <details>
            <summary>Do you deliver outside the Klang Valley?</summary>
            <p>EFORGE offers free delivery within the Klang Valley. For other destinations, share your postcode with a showroom for a delivery quote.</p>
        </details>
        <details>
            <summary>What does the warranty cover?</summary>
            <p>Depending on the model, limited coverage lasts six to twelve months and can include the motor, controller and battery. Ask the team for the terms for your model.</p>
        </details>
        <details>
            <summary>How long does charging take?</summary>
            <p>Charging time depends on the battery capacity and charger. Send the showroom your model name and the details on your charger for an estimate.</p>
        </details>
    </div>
</section>
@endsection
