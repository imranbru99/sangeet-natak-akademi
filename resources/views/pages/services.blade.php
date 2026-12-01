@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sangeetlane offers Performing Arts Skills Diagnostic, Composition Coaching, Archive Score Review Block, Rabindra Bhavan Lab Studio, Graduate Music Cohort, and Fellow Progress Review across New Delhi, Mandi House, Lodi, NCR & Capital Region.</p>
        <div class="grid-3">
            @foreach([
                ['performing-arts-skills-diagnostic','Performing Arts Skills Diagnostic','https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1600&q=80'],
                ['composition-coaching','Composition Coaching','https://images.unsplash.com/photo-1511379936008-856be74b76da?auto=format&fit=crop&w=1600&q=80'],
                ['archive-score-review-block','Archive Score Review Block','https://images.unsplash.com/photo-1516450360451-1bf255146e2b?auto=format&fit=crop&w=1600&q=80'],
                ['rabindra-bhavan-lab-studio','Rabindra Bhavan Lab Studio','https://images.unsplash.com/photo-1470228621042-7de0ce12682d?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-music-cohort','Graduate Music Cohort','https://images.unsplash.com/photo-1516280448087-6c9a9242ba5f?auto=format&fit=crop&w=1600&q=80'],
                ['fellow-progress-review','Fellow Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
