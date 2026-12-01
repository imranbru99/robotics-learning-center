@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gearnest offers Robotics Skills Intake, Coding & Logic Blocks, Engineering Docs Lab, Build & Test Lab, Team Robotics Cohort, Showcase Review across Pittsburgh, Oakland, Squirrel Hill, South Side & Allegheny County.</p>
        <div class="grid-3">
            @foreach([
                ['robotics-skills-intake','Robotics Skills Intake','https://images.unsplash.com/photo-1485827783510-2d378205007f?auto=format&fit=crop&w=1600&q=80'],
                ['coding-logic-blocks','Coding & Logic Blocks','https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80'],
                ['engineering-docs-lab','Engineering Docs Lab','https://images.unsplash.com/photo-1581091226825-a6a2a5aee302?auto=format&fit=crop&w=1600&q=80'],
                ['build-test-lab','Build & Test Lab','https://images.unsplash.com/photo-1504384308090-c894fdcc538e?auto=format&fit=crop&w=1600&q=80'],
                ['team-robotics-cohort','Team Robotics Cohort','https://images.unsplash.com/photo-1516145408915-62cbb6f9210b?auto=format&fit=crop&w=1600&q=80'],
                ['showcase-review','Showcase Review','https://images.unsplash.com/photo-1535224328700-b1bf72997593?auto=format&fit=crop&w=1600&q=80'],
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
