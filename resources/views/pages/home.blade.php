@extends('layouts.app')

@section('title', 'Middlecollegewell Middle College High School')
@section('meta_description', 'Middlecollegewell Middle College High School unifies admissions intake, math and literacy coaching, homework labs, and parent reviews on one ERP — so session notes and tuition lines stop living in separate inboxes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Middlecollegewell<br>Middle College High School</h1>
        <p>Middlecollegewell Middle College High School unifies admissions intake, math and literacy coaching, homework labs, and parent reviews on one ERP — so session notes and tuition lines stop living in separate inboxes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a skills check</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse middle college high school programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Middlecollegewell offers Middle College Skills Diagnostic, Career-Tech Math Coaching, Workforce Literacy Block, Jefferson Ave Homework Lab, Middle College Cohort, and Principal Progress Review across Detroit, Dearborn, Warren, Livonia & Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['middle-college-skills-diagnostic','Middle College Skills Diagnostic','Baselines that shape the plan.','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['career-tech-math-coaching','Career-Tech Math Coaching','Gap-focused grade-band coaching.','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['jefferson-ave-homework-lab','Jefferson Ave Homework Lab','After-school focus with notes.','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Livonia families choose Middlecollegewell</h2>
        <p class="lede">A middle college high school that treats diagnostics, weekly sessions, and teacher notes as one plan — not a stack of worksheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Skills-first intake</h3>
                <p>We map gaps before packing a calendar so hours hit what actually moves grades.</p>
            </div>
            <div class="panel">
                <h3>Notes teachers can use</h3>
                <p>Session summaries stay on the learner record for parents and school teams.</p>
            </div>
            <div class="panel">
                <h3>ERP-run caseloads</h3>
                <p>Appointments, materials, and invoices stay synchronized for front desk and tutors.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Middlecollegewell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>68</strong> Active learners</div>
                    <div class="metric"><strong>$112k</strong> Pipeline</div>
                    <div class="metric"><strong>24</strong> Slots open</div>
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
