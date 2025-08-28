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
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Cores dinâmicas baseadas no tema */
            --primary-color: {{ $page->theme_colors['primary'] ?? '#ff6b9d' }};
            --secondary-color: {{ $page->theme_colors['secondary'] ?? '#c44569' }};
            --accent-color: {{ $page->theme_colors['accent'] ?? '#f8b500' }};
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
            background: {{ $page->background_style === 'solid' ? 'var(--background-color)' : 'linear-gradient(135deg, var(--background-color) 0%, var(--primary-color) 100%)' }};
            min-height: 100vh;
            color: var(--text-color);
            overflow-x: hidden;
            position: relative;
        }

        /* Efeitos de fundo baseados no tema */
        @if($page->show_decorative_elements)
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 107, 157, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(248, 181, 0, 0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }
        @endif

        /* Container de corações flutuantes */
        @if($page->show_floating_hearts)
        #floating-hearts-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 2;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            font-size: 1.5rem;
            color: var(--accent-color);
            animation: floatUp 15s linear infinite;
            opacity: 0.7;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        @keyframes floatUp {
            0% {
                opacity: 1;
                transform: translateY(100vh) scale(0.8) rotate(0deg);
            }
            10% {
                opacity: 1;
                transform: translateY(90vh) scale(1) rotate(45deg);
            }
            90% {
                opacity: 1;
                transform: translateY(10vh) scale(1.2) rotate(315deg);
            }
            100% {
                opacity: 0;
                transform: translateY(-10vh) scale(1.5) rotate(360deg);
            }
        }
        @endif

        /* Container principal */
        .page-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
            position: relative;
            z-index: 3;
        }

        /* Header da página */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 3rem 2rem;
            background: var(--card-background);
            border-radius: 30px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .page-title {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }

        .page-subtitle {
            font-size: clamp(1.2rem, 3vw, 1.6rem);
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
            font-style: italic;
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        .page-description {
            font-size: clamp(1rem, 2.5vw, 1.3rem);
            color: var(--text-color);
            opacity: 0.9;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        /* Galeria de imagens melhorada */
        .image-gallery {
            margin-bottom: 3rem;
        }

        .image-container {
            position: relative;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            margin-bottom: 2rem;
            background: var(--card-background);
            transform: perspective(1000px) rotateX(0deg);
            transition: all 0.6s cubic-bezier(0.23, 1, 0.320, 1);
        }

        .image-container:hover {
            transform: perspective(1000px) rotateX(5deg) translateY(-10px);
            box-shadow: 
                0 35px 70px rgba(0, 0, 0, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.2);
        }

        .gallery-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.23, 1, 0.320, 1);
        }

        .gallery-image:hover {
            transform: scale(1.05);
        }

        .image-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: white;
            padding: 3rem 2rem 2rem;
            font-size: 1.2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            font-weight: 500;
        }

        /* Navegação da galeria melhorada */
        .gallery-navigation {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .gallery-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.3);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
            position: relative;
        }

        .gallery-dot::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            border-radius: 50%;
            background: var(--primary-color);
            opacity: 0;
            transform: scale(0);
            transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
        }

        .gallery-dot.active {
            background: var(--primary-color);
            transform: scale(1.3);
        }

        .gallery-dot.active::before {
            opacity: 0.3;
            transform: scale(1);
        }

        /* Seção de texto personalizado melhorada */
        .custom-text-section {
            background: var(--card-background);
            border-radius: 25px;
            padding: 3rem;
            margin-bottom: 3rem;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
        }

        .custom-text-section::before {
            content: '"';
            position: absolute;
            top: -10px;
            left: 30px;
            font-size: 6rem;
            color: var(--primary-color);
            opacity: 0.2;
            font-family: serif;
        }

        .custom-text {
            font-size: clamp(1.2rem, 2.5vw, 1.5rem);
            line-height: 1.8;
            color: var(--text-color);
            text-align: center;
            font-style: italic;
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        /* Seção de versículo bíblico melhorada */
        .bible-section {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            border-radius: 25px;
            padding: 3rem;
            margin-bottom: 3rem;
            text-align: center;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .bible-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .bible-quote-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .bible-verse {
            font-size: clamp(1.3rem, 3vw, 1.7rem);
            font-style: italic;
            margin-bottom: 1.5rem;
            line-height: 1.7;
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        .bible-reference {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        /* Seções personalizadas */
        .custom-sections {
            margin-bottom: 3rem;
        }

        .custom-section {
            background: var(--card-background);
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .custom-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .custom-section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1rem;
            text-align: center;
        }

        .custom-section-content {
            font-size: 1.1rem;
            line-height: 1.7;
            color: var(--text-color);
            text-align: center;
        }

        /* Player de música melhorado */
        .music-section {
            background: var(--card-background);
            border-radius: 25px;
            padding: 3rem;
            margin-bottom: 3rem;
            text-align: center;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .music-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: rotate 10s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .music-player {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .music-icon {
            font-size: 3rem;
            color: var(--primary-color);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .music-info {
            flex: 1;
            min-width: 250px;
        }

        .music-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        .music-artist {
            font-size: 1.1rem;
            color: var(--text-color);
            opacity: 0.7;
        }

        .play-button {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .play-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .play-button:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .play-button:hover::before {
            transform: translateX(100%);
        }

        .play-button:active {
            transform: scale(0.95);
        }

        /* Elementos decorativos melhorados */
        .decorative-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 1;
        }

        .decoration-heart, .decoration-star {
            position: absolute;
            animation: float 6s ease-in-out infinite;
            opacity: 0.4;
        }

        .decoration-heart {
            color: var(--accent-color);
            font-size: 2rem;
        }

        .decoration-star {
            color: var(--secondary-color);
            font-size: 1.5rem;
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg) scale(1); 
            }
            33% { 
                transform: translateY(-15px) rotate(10deg) scale(1.1); 
            }
            66% { 
                transform: translateY(-8px) rotate(-5deg) scale(0.9); 
            }
        }

        /* Rodapé melhorado */
        .page-footer {
            text-align: center;
            padding: 3rem 2rem;
            margin-top: 4rem;
            background: var(--card-background);
            border-radius: 25px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
        }

        .footer-text {
            color: var(--text-color);
            opacity: 0.8;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .footer-heart {
            color: var(--primary-color);
            animation: heartBeat 2s ease-in-out infinite;
            font-size: 1.2rem;
        }

        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.1); }
            50% { transform: scale(1.3); }
            75% { transform: scale(1.1); }
        }

        /* Responsividade melhorada */
        @media (max-width: 768px) {
            .page-container {
                padding: 1rem 0.5rem;
            }
            
            .page-header,
            .custom-text-section,
            .bible-section,
            .music-section,
            .page-footer,
            .custom-section {
                padding: 2rem 1.5rem;
                margin-bottom: 2rem;
                border-radius: 20px;
            }
            
            .gallery-image {
                height: 300px;
            }
            
            .music-player {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .play-button {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }
        }

        /* Temas específicos melhorados */
        .theme-romantic {
            --primary-color: #ff6b9d;
            --secondary-color: #c44569;
            --accent-color: #f8b500;
            --background-color: #ffeef8;
        }

        .theme-birthday {
            --primary-color: #ffa726;
            --secondary-color: #ff7043;
            --accent-color: #ffeb3b;
            --background-color: #fff3e0;
        }

        .theme-wedding {
            --primary-color: #8e24aa;
            --secondary-color: #c5cae9;
            --accent-color: #3f51b5;
            --background-color: #f8f9fa;
        }

        .theme-memorial {
            --primary-color: #90a4ae;
            --secondary-color: #607d8b;
            --accent-color: #ffffff;
            --background-color: #eceff1;
        }

        .theme-celebration {
            --primary-color: #42a5f5;
            --secondary-color: #1e88e5;
            --accent-color: #ffeb3b;
            --background-color: #e3f2fd;
        }

        /* Animações de entrada */
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .fade-in-up:nth-child(1) { animation-delay: 0.1s; }
        .fade-in-up:nth-child(2) { animation-delay: 0.2s; }
        .fade-in-up:nth-child(3) { animation-delay: 0.3s; }
        .fade-in-up:nth-child(4) { animation-delay: 0.4s; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="{{ $page->theme_class ?? 'theme-romantic' }}">
    @if($page->show_floating_hearts)
    <!-- Container de corações flutuantes -->
    <div id="floating-hearts-container"></div>
    @endif

    <!-- Container principal -->
    <div class="page-container">
        <!-- Header da página -->
        <div class="page-header fade-in-up">
            <h1 class="page-title">{{ $page->title ?? 'Título da Página' }}</h1>
            @if($page->subtitle)
                <p class="page-subtitle">{{ $page->subtitle }}</p>
            @endif
            @if($page->description)
                <p class="page-description">{{ $page->description }}</p>
            @endif
        </div>

        <!-- Galeria de imagens -->
        @if($page->images && count($page->images) > 0)
        <div class="image-gallery fade-in-up">
            <div class="image-container">
                @foreach($page->images as $index => $image)
                    <img src="{{ $image->getUrl() }}" 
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
        <div class="custom-text-section fade-in-up">
            <p class="custom-text">{{ $page->custom_text }}</p>
        </div>
        @endif

        <!-- Seções personalizadas -->
        @if($page->custom_sections && count($page->custom_sections) > 0)
        <div class="custom-sections fade-in-up">
            @foreach($page->custom_sections as $section)
                @if(isset($section['title']) && isset($section['content']))
                <div class="custom-section">
                    <h3 class="custom-section-title">{{ $section['title'] }}</h3>
                    <p class="custom-section-content">{{ $section['content'] }}</p>
                </div>
                @endif
            @endforeach
        </div>
        @endif

        <!-- Seção de versículo bíblico -->
        @if($page->bible_verse)
        <div class="bible-section fade-in-up">
            <i class="fas fa-quote-left bible-quote-icon"></i>
            <p class="bible-verse">{{ $page->bible_verse }}</p>
            @if($page->bible_reference)
                <p class="bible-reference">{{ $page->bible_reference }}</p>
            @endif
        </div>
        @endif

        <!-- Player de música -->
        @if($page->audio || $page->music_file || $page->music_url)
        <div class="music-section fade-in-up">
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
            
            @if($page->audio)
                <audio id="audioPlayer" preload="metadata">
                    <source src="{{ $page->audio->getUrl() }}" type="{{ $page->audio->mime_type }}">
                    Seu navegador não suporta o elemento de áudio.
                </audio>
            @elseif($page->music_file)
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

        @if($page->show_decorative_elements)
        <!-- Elementos decorativos -->
        <div class="decorative-elements">
            <i class="fas fa-heart decoration-heart" style="top: 20%; right: 10%; animation-delay: 0s;"></i>
            <i class="fas fa-star decoration-star" style="bottom: 30%; left: 15%; animation-delay: 1s;"></i>
            <i class="fas fa-heart decoration-heart" style="top: 60%; left: 5%; animation-delay: 2s;"></i>
            <i class="fas fa-star decoration-star" style="top: 40%; right: 20%; animation-delay: 3s;"></i>
            <i class="fas fa-heart decoration-heart" style="bottom: 20%; right: 30%; animation-delay: 4s;"></i>
        </div>
        @endif

        <!-- Rodapé -->
        <div class="page-footer fade-in-up">
            <p class="footer-text">
                Feito com <i class="fas fa-heart footer-heart"></i> especialmente para você
            </p>
            @if($page->created_by)
                <p class="footer-text" style="margin-top: 0.5rem; font-size: 0.9rem; font-weight: 500;">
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

            // Auto-play da galeria
            if (galleryImages.length > 1) {
                let currentIndex = 0;
                setInterval(() => {
                    currentIndex = (currentIndex + 1) % galleryImages.length;
                    galleryDots[currentIndex].click();
                }, 5000);
            }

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

            @if($page->show_floating_hearts)
            // Efeito de corações flutuantes melhorado
            const container = document.getElementById('floating-hearts-container');
            const hearts = ['💖', '💕', '💗', '💝', '💘', '❤️', '💜', '💙', '🌟', '✨'];
            const phrases = [
                'Te amo',
                'Você é especial',
                'Saudades',
                'Carinho',
                'Para sempre',
                'Meu amor',
                'Querido(a)',
                'Especial',
                'Amor eterno',
                'Sempre juntos'
            ];

            function createFloatingElement() {
                const element = document.createElement('div');
                element.className = 'floating-element';
                
                // Alternar entre coração e frase
                if (Math.random() > 0.7) {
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
                
                // Duração aleatória
                element.style.animationDuration = (12 + Math.random() * 6) + 's';
                
                container.appendChild(element);
                
                // Remover elemento após animação
                setTimeout(() => {
                    if (element.parentNode) {
                        element.parentNode.removeChild(element);
                    }
                }, 18000);
            }

            // Criar elementos flutuantes
            setInterval(createFloatingElement, 2500);
            
            // Criar alguns elementos iniciais
            for (let i = 0; i < 5; i++) {
                setTimeout(createFloatingElement, i * 800);
            }
            @endif
        });
    </script>
</body>
</html>

