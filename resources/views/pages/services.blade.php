@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Solevia provides solo travel briefs, women-welcoming lodging desks, safety-aware itineraries, small-group meetup add-ons, destination workshops, and trip-week support across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['solo-travel-brief','Solo Travel Brief','https://images.unsplash.com/photo-1473341302522-7419d805ecad?auto=format&fit=crop&w=1600&q=80'],
                ['women-welcoming-lodging-desk','Women-Welcoming Lodging Desk','https://images.unsplash.com/photo-1486406146922-c52d6a029eba?auto=format&fit=crop&w=1600&q=80'],
                ['safety-aware-itinerary','Safety-Aware Itinerary','https://images.unsplash.com/photo-1600210492490-eebdd14d4e15?auto=format&fit=crop&w=1600&q=80'],
                ['small-group-meetup-add-on','Small-Group Meetup Add-On','https://images.unsplash.com/photo-1610890716171-6b1bb98ffd09?auto=format&fit=crop&w=1600&q=80'],
                ['destination-workshop','Destination Workshop','https://images.unsplash.com/photo-1606167668584-78701c57f13d?auto=format&fit=crop&w=1600&q=80'],
                ['trip-week-support','Trip-Week Support','https://images.unsplash.com/photo-1513467535987-fd81bc7c7f8d?auto=format&fit=crop&w=1600&q=80'],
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
