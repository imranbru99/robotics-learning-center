@extends('layouts.app')

@section('title', 'Gearnest Robotics Center')
@section('meta_description', 'Gearnest connects robotics skills intake, coding & logic blocks, engineering docs lab, build & test lab, and showcase review on one ERP — so session notes, milestones, and invoices stop living in scattered spreadsheets.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Gearnest<br>Robotics Center</h1>
        <p>Gearnest connects robotics skills intake, coding & logic blocks, engineering docs lab, build & test lab, and showcase review on one ERP — so session notes, milestones, and invoices stop living in scattered spreadsheets.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a robotics skills intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse robotics learning center programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gearnest offers Robotics Skills Intake, Coding & Logic Blocks, Engineering Docs Lab, Build & Test Lab, Team Robotics Cohort, Showcase Review across Pittsburgh, Oakland, Squirrel Hill, South Side & Allegheny County.</p>
        <div class="grid-3">
            @foreach([
                ['robotics-skills-intake','Robotics Skills Intake','Plans families can follow week to week.','https://images.unsplash.com/photo-1485827783510-2d378205007f?auto=format&fit=crop&w=1600&q=80'],
                ['coding-logic-blocks','Coding & Logic Blocks','Plans families can follow week to week.','https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80'],
                ['engineering-docs-lab','Engineering Docs Lab','Plans families can follow week to week.','https://images.unsplash.com/photo-1581091226825-a6a2a5aee302?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Allegheny County learners choose Gearnest</h2>
        <p class="lede">A robotics learning center that treats diagnostics, weekly coaching, and practice logs as one plan — not a stack of unmarked worksheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Diagnostic-first paths</h3>
                <p>Baselines map gaps before the calendar fills with generic sessions.</p>
            </div>
            <div class="panel">
                <h3>Coach notes teams trust</h3>
                <p>Session summaries stay on the learner record for families and educators.</p>
            </div>
            <div class="panel">
                <h3>ERP-run enrollments</h3>
                <p>Hours, materials, invoices, and milestones stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Gearnest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>68</strong> Active learners</div>
                    <div class="metric"><strong>$118k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Slots open</div>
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
