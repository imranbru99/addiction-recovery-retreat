@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rivermark provides intake briefs, program-match desks, recovery calendar stacks, sober kit routing, lodge logistics, and stay-week support across Bend addiction recovery corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','https://images.unsplash.com/photo-1493976044372-0bfb6a7c8e2a?auto=format&fit=crop&w=1600&q=80'],
                ['program-match-desk','Program Match Desk','https://images.unsplash.com/photo-1501594907352-04cda38ebc29?auto=format&fit=crop&w=1600&q=80'],
                ['recovery-calendar','Recovery Calendar','https://images.unsplash.com/photo-1540962351504-bee0c061a3f8?auto=format&fit=crop&w=1600&q=80'],
                ['sober-kit-routing','Sober Kit Routing','https://images.unsplash.com/photo-1436491865332-7a61a1098800?auto=format&fit=crop&w=1600&q=80'],
                ['recovery-lodging','Recovery Lodging','https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=1600&q=80'],
                ['stay-week-support','Stay-Week Support','https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=1600&q=80'],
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
