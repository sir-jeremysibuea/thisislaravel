@extends('layouts.app')

@section('title', $character['name'] . ' - Jujutsu Kaisen Character')

@section('content')
<div class="container py-5 mt-5">
    <div class="row">
        <!-- Character Image & Basic Info -->
        <div class="col-lg-5">
            <div class="card card-character">
                <img src="{{ asset("images/jjk-characters/{$character['image']}") }}" 
                     class="character-portrait" 
                     alt="{{ $character['name'] }}">
            </div>
            
            <!-- Quick Stats -->
            <div class="card card-character mt-4">
                <div class="card-body">
                    <h5 class="text-danger mb-3">Character Stats</h5>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="text-warning h4">{{ $character['stats']['power'] }}%</div>
                            <small class="text-muted">Power</small>
                        </div>
                        <div class="col-4">
                            <div class="text-warning h4">{{ $character['stats']['speed'] }}%</div>
                            <small class="text-muted">Speed</small>
                        </div>
                        <div class="col-4">
                            <div class="text-warning h4">{{ $character['stats']['intelligence'] }}%</div>
                            <small class="text-muted">Intelligence</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-white">Overall Rating:</small>
                        <div class="progress bg-dark stat-bar mt-1">
                            <div class="progress-bar bg-success" style="width: {{ $character['stats']['overall'] }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Character Details -->
        <div class="col-lg-7">
            <div class="card card-character">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h1 class="text-danger fw-bold">{{ $character['name'] }}</h1>
                        <span class="badge {{ $character['badge_class'] }} px-3 py-2">{{ $character['grade'] }}</span>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <strong class="text-white">Japanese Name:</strong>
                            <span class="text-muted ms-2">{{ $character['japanese_name'] }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong class="text-white">Affiliation:</strong>
                            <span class="text-muted ms-2">{{ $character['affiliation'] }}</span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <strong class="text-white">Status:</strong>
                            <span class="text-muted ms-2">{{ $character['status'] }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong class="text-white">Cursed Technique:</strong>
                            <span class="text-muted ms-2">{{ $character['cursed_technique'] }}</span>
                        </div>
                    </div>

                    <h4 class="text-danger mt-4">Background Story</h4>
                    <p class="text-white">{{ $character['background'] }}</p>

                    <h4 class="text-danger mt-4">Abilities & Techniques</h4>
                    <ul class="text-white">
                        @foreach($character['abilities'] as $ability)
                        <li>{{ $ability }}</li>
                        @endforeach
                    </ul>

                    @if($character['domain_expansion'])
                    <h4 class="text-danger mt-4">Domain Expansion</h4>
                    <p class="text-white">{{ $character['domain_expansion'] }}</p>
                    @endif

                    <h4 class="text-danger mt-4">Notable Battles</h4>
                    <ul class="text-white">
                        @foreach($character['battles'] as $battle)
                        <li>{{ $battle }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Navigation -->
            <div class="character-nav">
                <div class="d-flex justify-content-between">
                    @if($previousCharacter)
                    <a href="{{ route('characters.show', $previousCharacter['id']) }}" class="btn btn-outline-danger">
                        ← {{ $previousCharacter['name'] }}
                    </a>
                    @else
                    <span></span>
                    @endif
                    
                    <a href="{{ route('characters.index') }}" class="btn btn-outline-danger">All Characters</a>
                    
                    @if($nextCharacter)
                    <a href="{{ route('characters.show', $nextCharacter['id']) }}" class="btn btn-outline-danger">
                        {{ $nextCharacter['name'] }} →
                    </a>
                    @else
                    <span></span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection