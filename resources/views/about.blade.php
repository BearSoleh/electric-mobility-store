@extends('layouts.app')
@section('title', 'About — Electric Mobility Store')
@section('content')
<div class="container">
    <section class="about-hero"><h1>Small beginnings.<br>Electric possibilities.</h1><p>Electric Mobility Store is an academic prototype exploring how an online shopping experience can bring electric mobility categories together.</p></section>
    <img class="about-image" src="{{ asset('images/demo/electric-mobility-hero.png') }}" alt="A fictional unbranded electric bicycle, generated as academic concept imagery." width="1536" height="1024">
    <section class="about-content" aria-labelledby="about-academic-title"><h2 id="about-academic-title">Academic prototype</h2><div><p>This project is being developed in stages as a student-led learning exercise. Its initial categories are Electric Bicycle, Electric Bike, Electric Scooter and Electric Motorcycle.</p><p>The name and concept imagery are temporary. The catalogue uses fictional demo products, prices and availability. Client content and media require permission before use; no partnership or endorsement is claimed.</p><p>Account registration, sign-in, a shopping cart and academic demo orders are available. No payment is collected and no real delivery is arranged.</p><a class="button button-dark" href="{{ route('shop.index') }}">Shop mobility</a></div></section>
</div>
@endsection
