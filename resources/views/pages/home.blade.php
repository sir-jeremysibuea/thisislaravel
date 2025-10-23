@extends('layouts.app')

@section('title', 'Home - Jujutsu Kaisen Characters')

@section('content')
<!-- Hero Section dengan Website Background yang lebih transparan -->
<section class="hero-section">
    <div class="container content-overlay">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="display-3 fw-bold mb-4 text-readable">
                        <span class="text-danger">JUJUTSU</span> KAISEN<br>
                        <span class="text-white">CHARACTER DATABASE</span>
                    </h1>
                    <p class="lead mb-4 text-readable">
                        Explore the complete collection of Jujutsu Kaisen characters. 
                        From powerful sorcerers to terrifying curses - discover their stories, 
                        abilities, and backgrounds.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('characters.index') }}" class="btn btn-blood btn-lg px-4">View All Characters</a>
                        <a href="{{ route('about') }}" class="btn btn-outline-danger btn-lg px-4">Learn More</a>
                    </div>
                </div>
            </div>
<div class="col-lg-6 text-center">
    <div class="position-relative">
        <div class="bg-danger rounded-circle position-absolute top-0 start-50 translate-middle" 
             style="width: 300px; height: 300px; opacity: 0.1; filter: blur(50px);"></div>
        <!-- Ganti emoji dengan logo -->
        <img src="{{ asset('images/logos/logo.png') }}" 
             alt="JJK Characters Logo" 
             class="logo-home"
             style="max-width: 200px; height: auto;">
        <p class="text-muted mt-2 text-readable">13 Characters • Complete Profiles</p>
    </div>
</div>
        </div>
    </div>
</section>

<!-- Featured Characters -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center display-5 fw-bold text-white text-readable">FEATURED <span class="text-danger">CHARACTERS</span></h2>
        <p class="text-center text-muted mb-5 text-readable">Get to know the most prominent characters in the Jujutsu Kaisen universe</p>
        
        <div class="row g-4">
            @foreach($featuredCharacters as $character)
            <div class="col-md-4">
                <div class="card card-character h-100">
                    <img src="{{ asset("images/jjk-characters/{$character['image']}") }}" 
                         class="character-thumb" 
                         alt="{{ $character['name'] }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title text-danger mb-0">{{ $character['name'] }}</h5>
                            <span class="badge {{ $character['badge_class'] }} px-2 py-1">{{ $character['grade'] }}</span>
                        </div>
                        <p class="card-text text-muted">{{ $character['description'] }}</p>
                        <div class="mt-3">
                            <span class="text-warning small">⚡ Cursed Energy: {{ $character['energy'] }}%</span>
                            <span class="text-info small ms-3">🎯 Technique: {{ $character['technique'] }}</span>
                        </div>
                        <a href="{{ route('characters.show', $character['id']) }}" class="btn btn-outline-danger btn-sm w-100 mt-3">View Profile</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('characters.index') }}" class="btn btn-blood btn-lg">Explore All Characters</a>
        </div>
    </div>
</section>

<!-- Stats Section - Lebih transparan -->
<section class="py-5 section-bg">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <div class="display-4 text-danger fw-bold">13</div>
                <div class="text-muted">Characters</div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="display-4 text-danger fw-bold">9</div>
                <div class="text-muted">Sorcerers</div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="display-4 text-danger fw-bold">3</div>
                <div class="text-muted">Curses</div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="display-4 text-danger fw-bold">2</div>
                <div class="text-muted">Special Grade</div>
            </div>
        </div>
    </div>
</section>
@endsection