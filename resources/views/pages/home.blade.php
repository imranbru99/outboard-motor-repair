@extends('layouts.app')

@section('title', 'PropForge Marine Works')
@section('meta_description', 'Outboard diagnostics, lower-unit rebuilds, and cooling service for Tampa Bay captains — measured repairs, not parts roulette.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>PropForge<br>Marine Works</h1>
        <p>Outboard diagnostics, lower-unit rebuilds, and cooling service for Tampa Bay captains — measured repairs, not parts roulette.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book shop time</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View repair services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Purpose-built shop work for rough idle, gearcase leaks, overheat alarms, and seasonal prep — documented repairs, not guesswork.</p>
        <div class="grid-3">
            @foreach([
                ['diagnostics-tune-ups','Diagnostics & Tune-Ups','Compression, spark, and fuel checks before the season.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80'],
                ['lower-unit-rebuilds','Lower Unit Rebuilds','Seals, gears, and prop-shaft alignment that stop leaks.','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80'],
                ['impeller-cooling','Impeller & Cooling','Pump kits and thermostat checks that kill overheat alarms.','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why PropForge</h2>
        <p class="lede">Gulf Coast techs who baseline compression on arrival, set honest repair plans, and keep marina managers in the loop.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Factory-minded techs</h3>
                <p>We follow OEM torque and seal procedures — not “good enough” garage guesses.</p>
            </div>
            <div class="panel">
                <h3>Parts on the shelf</h3>
                <p>Common impellers, filters, anodes, and seal kits stocked for popular Yamaha, Mercury, and Honda outboards.</p>
            </div>
            <div class="panel">
                <h3>ERP-run shop</h3>
                <p>Jobs, parts inventory, invoices, and AI assist live in one stack so estimates stay honest.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the PropForge ERP used to schedule bay time, track parts, and close repair invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Open jobs</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Units on bench</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-weight:800;text-transform:uppercase">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Repair jobs & bay scheduling</li>
                    <li>Parts / supply inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the prop shop</h2>
        <p class="lede">Guides for Tampa Bay boaters keeping outboards reliable through salt, heat, and weekend runs.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
