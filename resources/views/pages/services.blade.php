@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Middlecollegewell offers Middle College Skills Diagnostic, Career-Tech Math Coaching, Workforce Literacy Block, Jefferson Ave Homework Lab, Middle College Cohort, and Principal Progress Review across Detroit, Dearborn, Warren, Livonia & Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['middle-college-skills-diagnostic','Middle College Skills Diagnostic','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['career-tech-math-coaching','Career-Tech Math Coaching','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['workforce-literacy-block','Workforce Literacy Block','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
                ['jefferson-ave-homework-lab','Jefferson Ave Homework Lab','https://images.unsplash.com/photo-1517076153301-b8edb1433088?auto=format&fit=crop&w=1600&q=80'],
                ['middle-college-cohort','Middle College Cohort','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['principal-progress-review','Principal Progress Review','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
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
