@extends('layouts.app')
@section('title', 'Outboard Motor Repair Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Purpose-built shop work for rough idle, gearcase leaks, overheat alarms, and seasonal prep — documented repairs, not guesswork.</p>
        <div class="grid-3">
            @foreach([
                ['diagnostics-tune-ups','Diagnostics & Tune-Ups','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['lower-unit-rebuilds','Lower Unit Rebuilds','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['winterization-storage','Winterization & Storage Prep','https://images.unsplash.com/photo-1505118380757-91f5f5632de0?auto=format&fit=crop&w=1600&q=80'],
                ['impeller-cooling','Impeller & Cooling Service','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['electrical-charging','Electrical & Charging Systems','https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1600&q=80'],
                ['dockside-pickup','Dockside Pickup & Delivery','https://images.unsplash.com/photo-1567899378494-47b22a754b4c?auto=format&fit=crop&w=1600&q=80'],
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
