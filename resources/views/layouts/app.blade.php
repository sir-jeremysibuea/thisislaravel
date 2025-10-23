<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NexusFlow - JJK Characters')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-red: #dc3545;
            --dark-red: #b02a37;
            --jet-black: #1a1a1a;
            --blood-crimson: #8b0000;
        }
        
        /* Video Background */
        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -3;
            overflow: hidden;
        }
        
        .video-background video {
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            filter: brightness(0.4);
        }
        
        .website-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: linear-gradient(rgba(26, 26, 26, 0.5), rgba(139, 0, 0, 0.3));
        }

        body {
            background: transparent;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
            position: relative;
            z-index: 1;
            min-height: 100vh;
        }
        
        .navbar-custom {
            background: rgba(26, 26, 26, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--primary-red);
        }
        
        .btn-blood {
            background: linear-gradient(45deg, var(--blood-crimson), var(--primary-red));
            color: white;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-blood:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }
        
        .card-character {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(220, 53, 69, 0.3);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card-character:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(220, 53, 69, 0.3);
            border-color: var(--primary-red);
        }
        
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 2rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-red), transparent);
        }
        
        .hero-section {
            background: linear-gradient(rgba(26, 26, 26, 0.4), rgba(139, 0, 0, 0.2));
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .content-overlay {
            position: relative;
            z-index: 2;
        }

        .character-portrait {
            width: 100%;
            height: 500px;
            object-fit: cover;
            object-position: top center;
            border: 3px solid var(--primary-red);
            border-radius: 10px;
        }

        .character-thumb {
            width: 100%;
            height: 300px;
            object-fit: cover;
            object-position: top center;
            transition: all 0.3s ease;
        }

        .character-thumb:hover {
            transform: scale(1.05);
        }

        .badge-sorcerer {
            background: linear-gradient(45deg, #4a90e2, #007bff);
        }

        .badge-curse {
            background: linear-gradient(45deg, #dc3545, #8b0000);
        }

        .badge-special {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
        }

        .stat-bar {
            height: 8px;
            border-radius: 4px;
        }

        .character-nav {
            background: rgba(26, 26, 26, 0.7);
            border: 1px solid var(--primary-red);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
        }

        .hero-content {
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.9);
        }

        .text-readable {
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
        }

        .section-bg {
            background: rgba(26, 26, 26, 0.6) !important;
        }

        /* Music Control Styles */
        .music-control {
            z-index: 1000;
        }

        .music-control button {
            width: 60px;
            height: 60px;
            border: 2px solid var(--primary-red);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
            transition: all 0.3s ease;
        }

        .music-control button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.6);
        }

        #musicStatus {
            font-size: 0.8rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
            background: rgba(0, 0, 0, 0.5);
            padding: 2px 8px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Video Background -->
    <div class="video-background">
        <video id="bgVideo" autoplay muted loop playsinline>
            <source src="{{ asset('images/backgrounds/videoplayback.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <!-- Overlay Gradient -->
    <div class="website-bg"></div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="{{ route('home') }}">
                <span class="text-danger">⚡</span> Jujutsu Kaisen <small class="text-muted">Characters</small>
            </a>
            
            <button class="navbar-toggler border-danger" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('characters.*') ? 'active' : '' }}" href="{{ route('characters.index') }}">Characters</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="content-overlay">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5 border-top border-danger" style="background: rgba(26, 26, 26, 0.8) !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-danger">Jujutsu Kaisen Characters</h5>
                    <p>Complete Jujutsu Kaisen Character Database</p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="h4">
                        <a href="#" class="text-danger me-3">📷</a>
                        <a href="#" class="text-danger me-3">🐦</a>
                        <a href="#" class="text-danger">📱</a>
                    </div>
                </div>
            </div>
            <hr class="bg-danger">
            <div class="text-center">
                <small>&copy; 2025 Jujutsu Kaisen Character Gallery. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Audio Player untuk Background Music -->
    <audio id="backgroundMusic" loop>
        <source src="{{ asset('images/song/song1.mp3') }}" type="audio/mpeg">
        <source src="{{ asset('images/song/song2.mp3') }}" type="audio/mpeg">
        <source src="{{ asset('images/song/song3.mp3') }}" type="audio/mpeg">
        <source src="{{ asset('images/song/song4.mp3') }}" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <!-- Music Control Button -->
    <div class="music-control position-fixed bottom-0 end-0 m-3">
        <button id="musicToggle" class="btn btn-blood rounded-circle p-3">
            <i class="fas fa-play" id="musicIcon"></i>
        </button>
        <div class="mt-2 text-center">
            <small class="text-white" id="musicStatus">Music Off</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome for Icons -->
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
    
    <script>
        // Background Music Control with Persistent State
        document.addEventListener('DOMContentLoaded', function() {
            const audio = document.getElementById('backgroundMusic');
            const toggleBtn = document.getElementById('musicToggle');
            const musicIcon = document.getElementById('musicIcon');
            const musicStatus = document.getElementById('musicStatus');
            
            // Get music state from localStorage
            let isPlaying = localStorage.getItem('musicPlaying') === 'true';
            let currentSongIndex = parseInt(localStorage.getItem('currentSongIndex')) || 0;
            let currentTime = parseFloat(localStorage.getItem('currentTime')) || 0;
            
            const songs = [
                "{{ asset('images/song/song1.mp3') }}",
                "{{ asset('images/song/song2.mp3') }}", 
                "{{ asset('images/song/song3.mp3') }}",
                "{{ asset('images/song/song4.mp3') }}"
            ];

            // Load saved song and time
            audio.src = songs[currentSongIndex];
            audio.currentTime = currentTime;

            // Update UI based on saved state
            if (isPlaying) {
                musicIcon.className = 'fas fa-pause';
                musicStatus.textContent = 'Playing...';
                // Try to play automatically if music was playing
                audio.play().catch(e => {
                    console.log('Autoplay blocked, waiting for user interaction');
                    musicStatus.textContent = 'Click to play';
                });
            } else {
                musicIcon.className = 'fas fa-play';
                musicStatus.textContent = 'Music Off';
            }

            // Function to play next song
            function playNextSong() {
                currentSongIndex = (currentSongIndex + 1) % songs.length;
                audio.src = songs[currentSongIndex];
                // Save current song index
                localStorage.setItem('currentSongIndex', currentSongIndex.toString());
                
                if (isPlaying) {
                    audio.play().catch(e => console.log('Audio play failed:', e));
                }
            }

            // Auto play next song when current ends
            audio.addEventListener('ended', playNextSong);

            // Save current time periodically
            audio.addEventListener('timeupdate', function() {
                localStorage.setItem('currentTime', audio.currentTime.toString());
            });

            // Toggle music play/pause
            toggleBtn.addEventListener('click', function() {
                if (isPlaying) {
                    audio.pause();
                    musicIcon.className = 'fas fa-play';
                    musicStatus.textContent = 'Music Off';
                    localStorage.setItem('musicPlaying', 'false');
                } else {
                    audio.play().catch(e => {
                        console.log('Audio play failed:', e);
                        musicStatus.textContent = 'Click to play';
                    });
                    musicIcon.className = 'fas fa-pause';
                    musicStatus.textContent = 'Playing...';
                    localStorage.setItem('musicPlaying', 'true');
                }
                isPlaying = !isPlaying;
            });

            // Save state when page is about to unload (navigating to another page)
            window.addEventListener('beforeunload', function() {
                localStorage.setItem('musicPlaying', isPlaying.toString());
                localStorage.setItem('currentSongIndex', currentSongIndex.toString());
                localStorage.setItem('currentTime', audio.currentTime.toString());
            });
        });
    </script>
</body>
</html>