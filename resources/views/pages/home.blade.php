@extends('layouts.app')

@section('title', 'Copperfinch Coffee')
@section('meta_description', 'Portland espresso, pour-overs, and wholesale bags with roast dates, pastry pars, and cafe tickets in one ops stack — not a sticky note on the grinder.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Copperfinch<br>Coffee</h1>
        <p>Portland espresso, pour-overs, and wholesale bags with roast dates, pastry pars, and cafe tickets in one ops stack — not a sticky note on the grinder.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order wholesale beans</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse cafe offerings</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Copperfinch offers espresso bar drinks, pour-over flights, pastry pairings, wholesale beans, cafe catering kits, and cupping workshops across NE Portland.</p>
        <div class="grid-3">
            @foreach([
                ['espresso-bar','Espresso Bar','Dialed milk drinks and shots.','https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-beans','Wholesale Beans','Roast-dated bags with routes.','https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80'],
                ['cupping-workshops','Cupping Workshops','Ticketed small-group tastings.','https://images.unsplash.com/photo-1442512595331-e89e73839903?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland drinks Copperfinch</h2>
        <p class="lede">A NE Alberta cafe that publishes roast dates and wholesale delivery windows before the first pour — so shops and regulars know what is fresh.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Roast-date clarity</h3>
                <p>Bags and cafe lots show roast windows managers can defend.</p>
            </div>
            <div class="panel">
                <h3>Wholesale routes</h3>
                <p>Cafe accounts get delivery slots and invoice codes that stick.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bar</h3>
                <p>Beans, pastry, and invoices share one Filament record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Copperfinch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>186</strong> Drinks today</div>
                    <div class="metric"><strong>$54k</strong> Wholesale pipeline</div>
                    <div class="metric"><strong>9</strong> Routes out</div>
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
