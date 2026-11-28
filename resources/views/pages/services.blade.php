@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Glyphmesa provides brand identity, packaging design, print collateral, illustration systems, environmental graphics, and design retainers across metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['brand-identity','Brand Identity','https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1600&q=80'],
                ['packaging-design','Packaging Design','https://images.unsplash.com/photo-1626785774573-4b7993143493?auto=format&fit=crop&w=1600&q=80'],
                ['print-collateral','Print Collateral','https://images.unsplash.com/photo-1572044162444-ad60f128bdea?auto=format&fit=crop&w=1600&q=80'],
                ['illustration-system','Illustration System','https://images.unsplash.com/photo-1609921212029-bb5a28e60960?auto=format&fit=crop&w=1600&q=80'],
                ['environmental-graphics','Environmental Graphics','https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?auto=format&fit=crop&w=1600&q=80'],
                ['design-retainer','Design Retainer','https://images.unsplash.com/photo-1634942537034-2531766767d1?auto=format&fit=crop&w=1600&q=80'],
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
