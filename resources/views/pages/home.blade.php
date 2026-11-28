@extends('layouts.app')

@section('title', 'Saltkeel Kitchen')
@section('meta_description', 'Charleston oysters, shrimp, and catch-of-day plates with receiving notes on every ticket — so the raw bar and banquet trays taste like the same boat that landed this morning.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Saltkeel<br>Kitchen</h1>
        <p>Charleston oysters, shrimp, and catch-of-day plates with receiving notes on every ticket — so the raw bar and banquet trays taste like the same boat that landed this morning.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a table</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse seafood menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Saltkeel handles raw bar, grilled catch, shrimp boils, Lowcountry platters, private dining, and seafood catering for Charleston guests who want clear sourcing and calm service.</p>
        <div class="grid-3">
            @foreach([
                ['raw-bar','Raw Bar','Oysters with cold-chain notes on every ticket.','https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80'],
                ['shrimp-boil','Shrimp Boil','Dining room and catering packs from the same recipe.','https://images.unsplash.com/photo-1615141982883-c7ad0e69fd62?auto=format&fit=crop&w=1600&q=80'],
                ['seafood-catering','Seafood Catering','Trays and stations with ice plans that hold.','https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charleston books Saltkeel</h2>
        <p class="lede">Chefs who treat shellfish temps, allergen flags, and banquet counts as craft — tracked in one ops stack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Boat notes</h3>
                <p>Receiving logs stay on the ticket so specials match what actually landed.</p>
            </div>
            <div class="panel">
                <h3>Raw bar timing</h3>
                <p>Shucking pace follows seat times — not wishful double turns.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floor</h3>
                <p>Inventory, invoices, and private dining live in Filament for the host stand.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Saltkeel ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Open covers</div>
                    <div class="metric"><strong>$112k</strong> Month book</div>
                    <div class="metric"><strong>86</strong> Seafood SKUs</div>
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
