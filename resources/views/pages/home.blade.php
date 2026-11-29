@extends('layouts.app')

@section('title', 'Solevia Solo Travel')
@section('meta_description', 'Austin solo travel for women with safety notes, lodging boards, and day-plan pathways on one chart - not a generic package that ignores arrival windows.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Solevia<br>Solo Travel</h1>
        <p>Austin solo travel for women with safety notes, lodging boards, and day-plan pathways on one chart - not a generic package that ignores arrival windows.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a solo trip</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse solo services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Solevia provides solo travel briefs, women-welcoming lodging desks, safety-aware itineraries, small-group meetup add-ons, destination workshops, and trip-week support across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['solo-travel-brief','Solo Travel Brief','Arrival windows captured first.','https://images.unsplash.com/photo-1473341302522-7419d805ecad?auto=format&fit=crop&w=1600&q=80'],
                ['women-welcoming-lodging-desk','Women-Welcoming Lodging Desk','Neighborhoods vetted before deposit.','https://images.unsplash.com/photo-1486406146922-c52d6a029eba?auto=format&fit=crop&w=1600&q=80'],
                ['safety-aware-itinerary','Safety-Aware Itinerary','Transit and lighting notes attached.','https://images.unsplash.com/photo-1600210492490-eebdd14d4e15?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Texas chooses Solevia</h2>
        <p class="lede">A solo female travel agency that treats briefs, safety research, and trip-week support as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Safety boards that stick</h3>
                <p>Arrival windows and lodging notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Day-plan windows that do not drift</h3>
                <p>Next booking dates sit beside neighborhood guidance.</p>
            </div>
            <div class="panel">
                <h3>ERP-run solo ops</h3>
                <p>Itineraries, supplier inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Solevia ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Solo trips in pipeline</div>
                    <div class="metric"><strong>$214k</strong> Booking pipeline</div>
                    <div class="metric"><strong>15</strong> Open brief slots</div>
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
