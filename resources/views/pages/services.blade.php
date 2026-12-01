@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aiishwell offers Communication Skills Diagnostic, Audiology Methods Coaching, Clinical Literature Review Block, Manasagangotri Lab Studio, Graduate Speech Sciences Cohort, and Clinical Director Progress Review across Mysuru, Srirangapatna, Mandya, Nanjangud & Southern Karnataka.</p>
        <div class="grid-3">
            @foreach([
                ['communication-skills-diagnostic','Communication Skills Diagnostic','https://images.unsplash.com/photo-1518611012118-a696a353e566?auto=format&fit=crop&w=1600&q=80'],
                ['audiology-methods-coaching','Audiology Methods Coaching','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['clinical-literature-review-block','Clinical Literature Review Block','https://images.unsplash.com/photo-1551884170-4ac0a4a63863?auto=format&fit=crop&w=1600&q=80'],
                ['manasagangotri-lab-studio','Manasagangotri Lab Studio','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-speech-sciences-cohort','Graduate Speech Sciences Cohort','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['clinical-director-progress-review','Clinical Director Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
