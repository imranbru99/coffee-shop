@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Copperfinch offers espresso bar drinks, pour-over flights, pastry pairings, wholesale beans, cafe catering kits, and cupping workshops across NE Portland.</p>
        <div class="grid-3">
            @foreach([
                ['espresso-bar','Espresso Bar','https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1600&q=80'],
                ['pour-over-flights','Pour-Over Flights','https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80'],
                ['pastry-pairings','Pastry Pairings','https://images.unsplash.com/photo-1442512595331-e89e73839903?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-beans','Wholesale Beans','https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=1600&q=80'],
                ['cafe-catering','Cafe Catering Kits','https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=1600&q=80'],
                ['cupping-workshops','Cupping Workshops','https://images.unsplash.com/photo-1459755486867-b5540a510b37?auto=format&fit=crop&w=1600&q=80'],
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
