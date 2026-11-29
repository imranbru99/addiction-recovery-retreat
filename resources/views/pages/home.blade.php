@extends('layouts.app')

@section('title', 'Rivermark Recovery Lodges')
@section('meta_description', 'Bend addiction recovery retreats with program boards, lodge windows, and steady holds on one chart - not a brochure that loses the next circle slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rivermark<br>Recovery Lodges</h1>
        <p>Bend addiction recovery retreats with program boards, lodge windows, and steady holds on one chart - not a brochure that loses the next circle slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a recovery stay</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse lodge services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rivermark provides intake briefs, program-match desks, recovery calendar stacks, sober kit routing, lodge logistics, and stay-week support across Bend addiction recovery corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Goals and dates first.','https://images.unsplash.com/photo-1493976044372-0bfb6a7c8e2a?auto=format&fit=crop&w=1600&q=80'],
                ['program-match-desk','Program Match Desk','Circle notes before arrival.','https://images.unsplash.com/photo-1501594907352-04cda38ebc29?auto=format&fit=crop&w=1600&q=80'],
                ['recovery-calendar','Recovery Calendar','Days through last steady morning.','https://images.unsplash.com/photo-1540962351504-bee0c061a3f8?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Bend guests choose Rivermark</h2>
        <p class="lede">An addiction recovery retreat that treats intake briefs, program desks, and lodge logistics as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Program boards that stick</h3>
                <p>Circle notes and quiet windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Lodge windows that do not drift</h3>
                <p>Room holds sit beside session maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run recovery ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rivermark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Recovery stays in pipeline</div>
                    <div class="metric"><strong>$820k</strong> Booking pipeline</div>
                    <div class="metric"><strong>9</strong> Open intake slots</div>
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
