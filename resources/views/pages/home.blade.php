@extends('layouts.app')

@section('title', 'Cratefold Market')
@section('meta_description', 'Seasonal crates, CSA shares, and Saturday stall runs for Madison — harvest notes and inventory that keep the tent stocked.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cratefold<br>Market</h1>
        <p>Seasonal crates, CSA shares, and Saturday stall runs for Madison — harvest notes and inventory that keep the tent stocked.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Join the CSA waitlist</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse market services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cratefold offers Saturday market stalls, CSA shares, restaurant wholesale crates, farm stand pickups, seasonal preserves, and school education visits across Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['market-stall','Market Stall','Saturday crates with harvest notes.','https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=80'],
                ['csa-share','CSA Shares','Weekly boxes with pickup windows.','https://images.unsplash.com/photo-1500937386664-56d1dfef6924?auto=format&fit=crop&w=1600&q=80'],
                ['restaurant-wholesale','Restaurant Wholesale','Standing crates for kitchens.','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Madison shops Cratefold</h2>
        <p class="lede">Vendors who publish harvest windows and crate counts — so customers know what lands at the stall.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Harvest notes</h3>
                <p>Every crate logs crop, pick day, and storage note before market.</p>
            </div>
            <div class="panel">
                <h3>CSA clarity</h3>
                <p>Share sizes, pickup windows, and swap rules live on one member job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run stall</h3>
                <p>Produce, jars, and tent gear stay visible for Saturday load-out.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cratefold ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Active crates</div>
                    <div class="metric"><strong>$41k</strong> Pipeline</div>
                    <div class="metric"><strong>92</strong> CSA seats</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
