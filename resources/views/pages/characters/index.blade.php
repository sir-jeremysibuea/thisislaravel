@extends('layouts.app')

@section('title', 'All Characters - Jujutsu Kaisen')

@section('content')
<div class="container py-5 mt-5">
    <h1 class="section-title display-4 fw-bold text-white">ALL <span class="text-danger">CHARACTERS</span></h1>
    <p class="lead text-center text-muted mb-5">Complete roster of Jujutsu Kaisen characters with detailed profiles</p>

    <!-- Filter Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <button class="btn btn-outline-danger active">All</button>
                <button class="btn btn-outline-danger">Grade 1</button>
                <button class="btn btn-outline-danger">Grade 2</button>
                <button class="btn btn-outline-danger">Curses</button>
                <button class="btn btn-outline-danger">Special Grade</button>
                <button class="btn btn-outline-danger">God's Touch</button>
            </div>
        </div>
    </div>
    
    <!-- Characters Grid -->
    <div class="row g-4">
        @foreach($characters as $character)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-character h-100">
                <img src="{{ asset("images/jjk-characters/{$character['image']}") }}" 
                     class="character-thumb" 
                     alt="{{ $character['name'] }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title text-danger mb-0">{{ $character['name'] }}</h5>
                        <span class="badge {{ $character['badge_class'] }} px-2 py-1 small">{{ $character['grade'] }}</span>
                    </div>
                    <p class="card-text text-muted small">{{ $character['short_description'] }}</p>
                    
                    <div class="character-stats mt-3">
                        <div class="mb-2">
                            <small class="text-white">Cursed Energy:</small>
                            <div class="progress bg-dark stat-bar">
                                <div class="progress-bar bg-danger" style="width: {{ $character['energy'] }}%"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <small class="text-white">Combat Skills:</small>
                            <div class="progress bg-dark stat-bar">
                                <div class="progress-bar bg-warning" style="width: {{ $character['combat'] }}%"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <small class="text-white">Intelligence:</small>
                            <div class="progress bg-dark stat-bar">
                                <div class="progress-bar bg-info" style="width: {{ $character['intelligence'] }}%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('characters.show', $character['id']) }}" class="btn btn-outline-danger btn-sm w-100 mt-3">View Full Profile</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection