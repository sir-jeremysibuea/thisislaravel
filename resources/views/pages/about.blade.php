@extends('layouts.app')

@section('title', 'About - Jujutsu Kaisen Characters')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="section-title display-4 fw-bold text-white">ABOUT <span class="text-danger">THIS WEBSITE</span></h1>
            
            <div class="card card-character">
                <div class="card-body p-5">
                    <h3 class="text-danger mb-4">Jujutsu Kaisen Character Database</h3>
                    
                    <p class="text-white">Welcome to NexusFlow, the ultimate destination for Jujutsu Kaisen character information. Our mission is to provide comprehensive and accurate details about every character in the Jujutsu Kaisen universe.</p>
                    
                    <h4 class="text-danger mt-4">What We Offer</h4>
                    <ul class="text-white">
                        <li>Complete character profiles with detailed background stories</li>
                        <li>Comprehensive ability and technique descriptions</li>
                        <li>Character stats and power levels</li>
                        <li>High-quality character images</li>
                        <li>Regular updates with new character information</li>
                    </ul>

                    <h4 class="text-danger mt-4">Our Collection</h4>
                    <p class="text-white">Currently featuring 13 characters including:</p>
                    <div class="row text-center mt-3">
                        <div class="col-md-4">
                            <span class="text-danger">⚡</span>
                            <div class="text-white">9 Sorcerers</div>
                        </div>
                        <div class="col-md-4">
                            <span class="text-danger">👹</span>
                            <div class="text-white">3 Curses</div>
                        </div>
                        <div class="col-md-4">
                            <span class="text-danger">👑</span>
                            <div class="text-white">2 Special Grade</div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="{{ route('characters.index') }}" class="btn btn-blood btn-lg">Explore Characters</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection