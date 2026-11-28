@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cratefold offers Saturday market stalls, CSA shares, restaurant wholesale crates, farm stand pickups, seasonal preserves, and school education visits across Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['market-stall','Saturday Market Stall','https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=80'],
                ['csa-share','CSA Shares','https://images.unsplash.com/photo-1500937386664-56d1dfef6924?auto=format&fit=crop&w=1600&q=80'],
                ['restaurant-wholesale','Restaurant Wholesale','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
                ['farm-stand-pickup','Farm Stand Pickup','https://images.unsplash.com/photo-1592419044706-39796d40f98c?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-preserves','Seasonal Preserves','https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1600&q=80'],
                ['school-farm-visit','School Farm Visits','https://images.unsplash.com/photo-1461354464878-ad92f492a5a0?auto=format&fit=crop&w=1600&q=80'],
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
