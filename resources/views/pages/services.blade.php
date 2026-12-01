@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Liberalspan offers Liberal Arts Admissions, Humanities Degree Tracks, Seminar & Salon Blocks, Writing Center Desk, Liberal Arts Registrar, and Alumni Continuing Programs pathways across Amherst, Northampton, Springfield, Holyoke & Pioneer Valley.</p>
        <div class="grid-3">
            @foreach([
                ['liberal-arts-admissions','Liberal Arts Admissions','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['humanities-degree-tracks','Humanities Degree Tracks','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['seminar-salon-blocks','Seminar & Salon Blocks','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['writing-center-desk','Writing Center Desk','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['liberal-arts-registrar','Liberal Arts Registrar','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['alumni-continuing-programs','Alumni Continuing Programs','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
