@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Isisbridge offers Collegiate Skills Diagnostic, Tutorial Methods Coaching, Seminar Source Review Block, Scriptorium Lab Studio, Graduate Collegiate Cohort, and Tutor Progress Review across Oxford, Abingdon, Witney, Banbury & Thames Valley.</p>
        <div class="grid-3">
            @foreach([
                ['collegiate-skills-diagnostic','Collegiate Skills Diagnostic','https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80'],
                ['tutorial-methods-coaching','Tutorial Methods Coaching','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['seminar-source-review-block','Seminar Source Review Block','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['scriptorium-lab-studio','Scriptorium Lab Studio','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-collegiate-cohort','Graduate Collegiate Cohort','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['tutor-progress-review','Tutor Progress Review','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
