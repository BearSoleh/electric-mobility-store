@extends('layouts.app')
@section('title', 'About EFORGE — Electric Mobility Store')
@section('content')
<div class="container">
    <section class="store-story" aria-labelledby="story-heading">
        <div>
            <h1 id="story-heading" class="store-title">About <br>EFORGE<span>.</span></h1>
            <p>In 2019, three entrepreneurs founded EFORGE Bikes to make everyday trips around Malaysian cities easier.</p>
            <p>They spent two years researching and riding different models before choosing which ones to bring to Malaysia. Today, riders can try electric bicycles, bikes, scooters and motorcycles at two showrooms in Selangor.</p>
            <a class="button button-dark" href="{{ route('contact') }}">Find a showroom <span aria-hidden="true">→</span></a>
        </div>
        <div class="story-photos">
            @foreach(config('showrooms') as $branch => $store)
                <figure>
                    @include('components.showroom-photo')
                    <figcaption>{{ $store['name'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </section>
    <section class="store-support" aria-labelledby="support-heading">
        <h2 id="support-heading">From the showroom<br>to the workshop.</h2>
        <div>
            <h3>Take a test ride</h3>
            <p>Bring your usual route to the team. Tell them how far you ride, where you park and whether you need to carry your bike upstairs. Try a few models in person to see what fits.</p>
            <h3>Service and spare parts</h3>
            <p>EFORGE’s in-house service centre handles repairs and supplies replacement parts. Customers can also bring their ride in for free brake tuning.</p>
            <h3>Warranty and delivery</h3>
            <p>Selected electrical components, including the battery, have a limited warranty of six or twelve months, depending on the model and terms. Delivery is free within the Klang Valley.</p>
        </div>
    </section>
    <aside class="academic-note"><strong>Academic prototype</strong> This independent student project uses a demo catalogue and fictional prices. Checkout does not collect payment or arrange delivery.</aside>
</div>
@endsection
