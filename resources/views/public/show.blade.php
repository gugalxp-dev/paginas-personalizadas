<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title ?? 'Página Especial' }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Cores padrão - serão sobrescritas pelo tema selecionado */
            --primary-color: {{ $page->theme_colors['primary'] ?? '#ff6b6b' }};
            --secondary-color: {{ $page->theme_colors['secondary'] ?? '#4ecdc4' }};
            --accent-color: {{ $page->theme_colors['accent'] ?? '#ffd93d' }};
            --background-color: {{ $page->theme_colors['background'] ?? '#ffeef8' }};
            --text-color: {{ $page->theme_colors['text'] ?? '#2c3e50' }};
            --card-background: {{ $page->theme_colors['card_background'] ?? 'rgba(255, 255, 255, 0.9)' }};
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: '{{ $page->theme_font ?? 'Poppins' }}', sans-serif;
            background: linear-gradient(135deg, var(--background-color) 0%, var(--primary-color) 100%);
            min-height: 100vh;
            color: var(--text-color);
            overflow-x: hidden;
            position: relative;
        }

        /* Efeito de corações flutuantes */
        #floating-hearts-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            font-size: 1.5rem;
            color: var(--accent-color);
            animation: floatUp 15s linear infinite;
            opacity: 0.7;
        }

        @keyframes floatUp {
            0% {
                opacity: 1;
                transform: translateY(100vh) scale(0.8);
            }
            10% {
                opacity: 1;
                transform: translateY(90vh) scale(1);
            }
            90% {
                opacity: 1;
                transform: translateY(10vh) scale(1.2);
            }
            100% {
                opacity: 0;
                transform: translateY(-10vh) scale(1.5);
            }
        }

        /* Container principal */
        .page-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem 1rem;
            position: relative;
            z-index: 2;
        }

        /* Header da página */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: var(--card-background);
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .page-subtitle {
            font-size: clamp(1rem, 2.5vw, 1.3rem);
            color: var(--text-color);
            opacity: 0.8;
            font-style: italic;
        }

        /* Galeria de imagens */
        .image-gallery {
            margin-bottom: 3rem;
        }

        .image-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            margin-bottom: 2rem;
            background: var(--card-background);
        }

        .gallery-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .gallery-image:hover {
            transform: scale(1.05);
        }

        .image-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
            color: white;
            padding: 2rem 1.5rem 1.5rem;
            font-size: 1.1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        /* Navegação da galeria */
        .gallery-navigation {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .gallery-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .gallery-dot.active {
            background: var(--primary-color);
            transform: scale(1.3);
        }

        /* Seção de texto personalizado */
        .custom-text-section {
            background: var(--card-background);
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 3rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .custom-text {
            font-size: clamp(1.1rem, 2vw, 1.3rem);
            line-height: 1.8;
            color: var(--text-color);
            text-align: center;
            font-style: italic;
        }

        /* Seção de frase bíblica */
        .bible-section {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 3rem;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            color: white;
        }

        .bible-quote-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }

        .bible-verse {
            font-size: clamp(1.2rem, 2.5vw, 1.5rem);
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .bible-reference {
            font-size: 1rem;
            opacity: 0.9;
            font-weight: 600;
        }

        /* Player de música */
        .music-section {
            background: var(--card-background);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 3rem;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .music-player {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .music-icon {
            font-size: 2rem;
            color: var(--primary-color);
        }

        .music-info {
            flex: 1;
            min-width: 200px;
        }

        .music-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        .music-artist {
            font-size: 1rem;
            color: var(--text-color);
            opacity: 0.7;
        }

        .play-button {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .play-button:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        /* Elementos decorativos */
        .decorative-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 1;
        }

        .decoration-heart {
            position: absolute;
            color: var(--accent-color);
            font-size: 1.5rem;
            animation: float 4s ease-in-out infinite;
            opacity: 0.6;
        }

        .decoration-star {
            position: absolute;
            color: var(--secondary-color);
            font-size: 1.2rem;
            animation: float 5s ease-in-out infinite;
            opacity: 0.5;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-10px) rotate(5deg); }
            66% { transform: translateY(-5px) rotate(-3deg); }
        }

        /* Rodapé */
        .page-footer {
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
            background: var(--card-background);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .footer-text {
            color: var(--text-color);
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .footer-heart {
            color: var(--primary-color);
            animation: heartBeat 2s ease-in-out infinite;
        }

        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .page-container {
                padding: 1rem 0.5rem;
            }
            
            .page-header,
            .custom-text-section,
            .bible-section,
            .music-section,
            .page-footer {
                padding: 1.5rem;
                margin-bottom: 2rem;
            }
            
            .gallery-image {
                height: 250px;
            }
            
            .music-player {
                flex-direction: column;
                gap: 1rem;
            }
        }

        /* Temas específicos */
        .theme-romantic {
            --primary-color: #ff6b9d;
            --secondary-color: #c44569;
            --accent-color: #f8b500;
        }

        .theme-elegant {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #f39c12;
        }

        .theme-nature {
            --primary-color: #27ae60;
            --secondary-color: #2ecc71;
            --accent-color: #f1c40f;
        }

        .theme-ocean {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #1abc9c;
        }
    </style>
</head>
<body class="{{ $page->theme_class ?? 'theme-romantic' }}">
    <!-- Container de corações flutuantes -->
    <div id="floating-hearts-container"></div>

    <!-- Container principal -->
    <div class="page-container">
        <!-- Header da página -->
        <div class="page-header">
            <h1 class="page-title">{{ $page->title ?? 'Título da Página' }}</h1>
            @if($page->subtitle)
                <p class="page-subtitle">{{ $page->subtitle }}</p>
            @endif
        </div>

        <!-- Galeria de imagens -->
        @if($page->images && count($page->images) > 0)
        <div class="image-gallery">
            <div class="image-container">
                @foreach($page->images as $index => $image)
                    <img src="{{ asset('storage/' . $image->path) }}" 
                         alt="{{ $image->caption ?? 'Imagem ' . ($index + 1) }}" 
                         class="gallery-image {{ $index === 0 ? 'active' : '' }}" 
                         style="{{ $index === 0 ? '' : 'display: none;' }}">
                    @if($image->caption)
                        <div class="image-caption {{ $index === 0 ? 'active' : '' }}" 
                             style="{{ $index === 0 ? '' : 'display: none;' }}">
                            {{ $image->caption }}
                        </div>
                    @endif
                @endforeach
            </div>
            
            @if(count($page->images) > 1)
            <div class="gallery-navigation">
                @foreach($page->images as $index => $image)
                    <span class="gallery-dot {{ $index === 0 ? 'active' : '' }}" 
                          data-index="{{ $index }}"></span>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        <!-- Seção de texto personalizado -->
        @if($page->custom_text)
        <div class="custom-text-section">
            <p class="custom-text">{{ $page->custom_text }}</p>
        </div>
        @endif

        <!-- Seção de frase bíblica -->
        @if($page->bible_verse)
        <div class="bible-section">
            <i class="fas fa-quote-left bible-quote-icon"></i>
            <p class="bible-verse">{{ $page->bible_verse }}</p>
            @if($page->bible_reference)
                <p class="bible-reference">{{ $page->bible_reference }}</p>
            @endif
        </div>
        @endif

        <!-- Player de música -->
        @if($page->music_file || $page->music_url)
        <div class="music-section">
            <div class="music-player">
                <i class="fas fa-music music-icon"></i>
                <div class="music-info">
                    <div class="music-title">{{ $page->music_title ?? 'Música Especial' }}</div>
                    @if($page->music_artist)
                        <div class="music-artist">{{ $page->music_artist }}</div>
                    @endif
                </div>
                <button class="play-button" id="playButton">
                    <i class="fas fa-play" id="playIcon"></i>
                </button>
            </div>
            
            @if($page->music_file)
                <audio id="audioPlayer" preload="metadata">
                    <source src="{{ asset('storage/' . $page->music_file) }}" type="audio/mpeg">
                    Seu navegador não suporta o elemento de áudio.
                </audio>
            @elseif($page->music_url)
                <audio id="audioPlayer" preload="metadata">
                    <source src="{{ $page->music_url }}" type="audio/mpeg">
                    Seu navegador não suporta o elemento de áudio.
                </audio>
            @endif
        </div>
        @endif

        <!-- Elementos decorativos -->
        <div class="decorative-elements">
            <i class="fas fa-heart decoration-heart" style="top: 20%; right: 10%; animation-delay: 0s;"></i>
            <i class="fas fa-star decoration-star" style="bottom: 30%; left: 15%; animation-delay: 1s;"></i>
            <i class="fas fa-heart decoration-heart" style="top: 60%; left: 5%; animation-delay: 2s;"></i>
            <i class="fas fa-star decoration-star" style="top: 40%; right: 20%; animation-delay: 3s;"></i>
        </div>

        <!-- Rodapé -->
        <div class="page-footer">
            <p class="footer-text">
                Feito com <i class="fas fa-heart footer-heart"></i> especialmente para você
            </p>
            @if($page->created_by)
                <p class="footer-text" style="margin-top: 0.5rem; font-size: 0.8rem;">
                    Por: {{ $page->created_by }}
                </p>
            @endif
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Galeria de imagens
            const galleryDots = document.querySelectorAll('.gallery-dot');
            const galleryImages = document.querySelectorAll('.gallery-image');
            const imageCaptions = document.querySelectorAll('.image-caption');
            
            galleryDots.forEach(dot => {
                dot.addEventListener('click', function() {
                    const index = parseInt(this.dataset.index);
                    
                    // Remover classe active de todos
                    galleryDots.forEach(d => d.classList.remove('active'));
                    galleryImages.forEach(img => {
                        img.classList.remove('active');
                        img.style.display = 'none';
                    });
                    imageCaptions.forEach(cap => {
                        cap.classList.remove('active');
                        cap.style.display = 'none';
                    });
                    
                    // Adicionar classe active ao selecionado
                    this.classList.add('active');
                    if (galleryImages[index]) {
                        galleryImages[index].classList.add('active');
                        galleryImages[index].style.display = 'block';
                    }
                    if (imageCaptions[index]) {
                        imageCaptions[index].classList.add('active');
                        imageCaptions[index].style.display = 'block';
                    }
                });
            });

            // Player de música
            const audioPlayer = document.getElementById('audioPlayer');
            const playButton = document.getElementById('playButton');
            const playIcon = document.getElementById('playIcon');
            
            if (audioPlayer && playButton) {
                let isPlaying = false;
                
                playButton.addEventListener('click', function() {
                    if (isPlaying) {
                        audioPlayer.pause();
                        playIcon.className = 'fas fa-play';
                        isPlaying = false;
                    } else {
                        audioPlayer.play();
                        playIcon.className = 'fas fa-pause';
                        isPlaying = true;
                    }
                });
                
                audioPlayer.addEventListener('ended', function() {
                    playIcon.className = 'fas fa-play';
                    isPlaying = false;
                });
            }

            // Efeito de corações flutuantes
            const container = document.getElementById('floating-hearts-container');
            const hearts = ['💖', '💕', '💗', '💝', '💘', '❤️', '💜', '💙'];
            const phrases = [
                'Te amo',
                'Você é especial',
                'Saudades',
                'Carinho',
                'Para sempre',
                'Meu amor',
                'Querido(a)',
                'Especial'
            ];

            function createFloatingElement() {
                const element = document.createElement('div');
                element.className = 'floating-element';
                
                // Alternar entre coração e frase
                if (Math.random() > 0.6) {
                    element.textContent = hearts[Math.floor(Math.random() * hearts.length)];
                } else {
                    element.textContent = phrases[Math.floor(Math.random() * phrases.length)];
                    element.style.fontSize = '1rem';
                    element.style.fontWeight = '600';
                }
                
                // Posição horizontal aleatória
                element.style.left = Math.random() * 100 + '%';
                
                // Delay aleatório
                element.style.animationDelay = Math.random() * 3 + 's';
                
                container.appendChild(element);
                
                // Remover elemento após animação
                setTimeout(() => {
                    if (element.parentNode) {
                        element.parentNode.removeChild(element);
                    }
                }, 15000);
            }

            // Criar elementos flutuantes
            setInterval(createFloatingElement, 3000);
            
            // Criar alguns elementos iniciais
            for (let i = 0; i < 3; i++) {
                setTimeout(createFloatingElement, i * 1000);
            }
        });
    </script>
</body>
</html>