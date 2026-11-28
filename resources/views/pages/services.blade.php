@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Saltkeel handles raw bar, grilled catch, shrimp boils, Lowcountry platters, private dining, and seafood catering for Charleston guests who want clear sourcing and calm service.</p>
        <div class="grid-3">
            @foreach([
                ['raw-bar','Raw Bar','https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80'],
                ['catch-of-day','Catch of Day','https://images.unsplash.com/photo-1615141982883-c7ad0e69fd62?auto=format&fit=crop&w=1600&q=80'],
                ['shrimp-boil','Shrimp Boil','https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=1600&q=80'],
                ['lowcountry-platters','Lowcountry Platters','https://images.unsplash.com/photo-1534604973900-c43ab4c2e0bf?auto=format&fit=crop&w=1600&q=80'],
                ['private-dining','Private Dining','https://images.unsplash.com/photo-1579631542720-3a88824aef17?auto=format&fit=crop&w=1600&q=80'],
                ['seafood-catering','Seafood Catering','https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
