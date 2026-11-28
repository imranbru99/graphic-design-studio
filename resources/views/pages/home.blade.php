@extends('layouts.app')

@section('title', 'Glyphmesa Studio')
@section('meta_description', 'Portland graphic design for identity, packaging, and print — type, color, and production files tracked from moodboard to press check.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Glyphmesa<br>Studio</h1>
        <p>Portland graphic design for identity, packaging, and print — type, color, and production files tracked from moodboard to press check.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a design brief</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View studio services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Glyphmesa provides brand identity, packaging design, print collateral, illustration systems, environmental graphics, and design retainers across metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['brand-identity','Brand Identity','Logo systems with usable guidelines.','https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1600&q=80'],
                ['packaging-design','Packaging Design','Dielines and print-aware craft.','https://images.unsplash.com/photo-1626785774573-4b7993143493?auto=format&fit=crop&w=1600&q=80'],
                ['print-collateral','Print Collateral','Production-ready sales and brand pieces.','https://images.unsplash.com/photo-1572044162444-ad60f128bdea?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland brands book Glyphmesa</h2>
        <p class="lede">Designers who sweat production specs as much as the concept board — so printers and fabricators are not guessing.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Systems not one-offs</h3>
                <p>Logos come with usage rules, color tokens, and file kits.</p>
            </div>
            <div class="panel">
                <h3>Print-aware craft</h3>
                <p>Bleed, substrates, and dielines live on the job before press day.</p>
            </div>
            <div class="panel">
                <h3>ERP-run studio</h3>
                <p>Revisions, asset inventory, and invoices stay on one project timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Glyphmesa ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Open briefs</div>
                    <div class="metric"><strong>$92k</strong> Pipeline</div>
                    <div class="metric"><strong>36</strong> Asset kits</div>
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
