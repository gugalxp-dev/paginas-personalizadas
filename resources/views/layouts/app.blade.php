<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Páginas Personalizadas')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Google Fonts para o Logo Artístico -->
    <link href="https://fonts.googleapis.com/css2?family=Love+Light&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #8b5cf6;
            --primary-dark: #7c3aed;
            --secondary-color: #ec4899;
            --accent-color: #f97316;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #0f0f0f;
            --light-color: #faf7ff;
            --purple-pink: linear-gradient(135deg, #8b5cf6 0%, #ec4899 50%, #f97316 100%);
            --dark-purple: #2d1b69;
            --soft-pink: #fdf2f8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a0b2e 0%, #000000 25%, #4c0f60 50%, #000000 75%, #000000 100%);
            min-height: 100vh;
            color: var(--light-color);
        }

        .navbar {
            background: #000;
            backdrop-filter: blur(15px);
            border-bottom: 2px solid rgba(139, 92, 246, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .navbar-brand {
            font-weight: 700;
            background: var(--purple-pink);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.5rem;
        }

        .nav-link {
            color: var(--light-color) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--secondary-color) !important;
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--purple-pink);
            border: none;
            border-radius: 25px;
            padding: 14px 35px;
            font-weight: 600;
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.4);
            filter: brightness(1.1);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--dark-color), #374151);
            border: 2px solid var(--secondary-color);
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            color: var(--light-color);
            transition: all 0.4s ease;
        }

        .btn-secondary:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(236, 72, 153, 0.4);
            color: white;
        }

        .btn-outline-secondary {
            border: 2px solid var(--secondary-color);
            color: var(--secondary-color);
            background: transparent;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.4s ease;
        }

        .btn-outline-secondary:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.3);
        }

        .card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            background: rgba(15, 15, 15, 0.8);
            border: 1px solid rgba(139, 92, 246, 0.2);
            transition: all 0.4s ease;
            color: var(--light-color);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.4);
            border-color: rgba(139, 92, 246, 0.4);
        }

        .card-body {
            padding: 2.5rem;
        }

        .card.bg-light {
            background: rgba(139, 92, 246, 0.1) !important;
            border: 1px solid rgba(139, 92, 246, 0.3);
        }

        .form-control {
            border-radius: 20px;
            border: 2px solid rgba(139, 92, 246, 0.3);
            padding: 15px 25px;
            background: rgba(15, 15, 15, 0.6);
            color: var(--light-color);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.3rem rgba(139, 92, 246, 0.25);
            background: rgba(15, 15, 15, 0.8);
            color: var(--light-color);
        }

        .form-control::placeholder {
            color: rgba(250, 247, 255, 0.6);
        }

        .form-label {
            color: var(--light-color);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-text {
            color: rgba(250, 247, 255, 0.7);
        }

        .progress {
            height: 10px;
            border-radius: 15px;
            background: rgba(15, 15, 15, 0.6);
            border: 1px solid rgba(139, 92, 246, 0.3);
        }

        .progress-bar {
            background: var(--purple-pink);
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(139, 92, 246, 0.4);
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 40px 0;
        }

        .step {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(15, 15, 15, 0.8);
            border: 2px solid rgba(139, 92, 246, 0.3);
            color: var(--light-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin: 0 15px;
            transition: all 0.4s ease;
            font-size: 1.1rem;
        }

        .step.active {
            background: var(--purple-pink);
            border-color: var(--primary-color);
            color: white;
            transform: scale(1.2);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
        }

        .step.completed {
            background: var(--success-color);
            border-color: var(--success-color);
            color: white;
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .step-line {
            width: 60px;
            height: 3px;
            background: rgba(139, 92, 246, 0.3);
            margin: 0 10px;
            border-radius: 2px;
        }

        .step-line.completed {
            background: var(--success-color);
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        .upload-area {
            border: 3px dashed rgba(139, 92, 246, 0.5);
            border-radius: 25px;
            padding: 50px;
            text-align: center;
            transition: all 0.4s ease;
            cursor: pointer;
            background: rgba(15, 15, 15, 0.4);
        }

        .upload-area:hover {
            border-color: var(--primary-color);
            background: rgba(139, 92, 246, 0.1);
            transform: translateY(-5px);
        }

        .upload-area.dragover {
            border-color: var(--secondary-color);
            background: rgba(236, 72, 153, 0.1);
            transform: scale(1.02);
        }

        .theme-card {
            border: 3px solid rgba(139, 92, 246, 0.3);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s ease;
            background: rgba(15, 15, 15, 0.6);
        }

        .theme-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.3);
        }

        .theme-card.selected {
            border-color: var(--secondary-color);
            background: rgba(236, 72, 153, 0.1);
            box-shadow: 0 20px 40px rgba(236, 72, 153, 0.3);
        }

        .image-preview {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            margin: 15px;
            border: 2px solid rgba(139, 92, 246, 0.3);
            transition: all 0.3s ease;
        }

        .image-preview:hover {
            border-color: var(--secondary-color);
            transform: scale(1.05);
        }

        .image-preview img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .image-preview .delete-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(15, 15, 15, 0.9);
            color: var(--danger-color);
            border: 2px solid var(--danger-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
        }

        .image-preview:hover .delete-btn {
            opacity: 1;
        }

        .image-preview .delete-btn:hover {
            background: var(--danger-color);
            color: white;
            transform: scale(1.1);
        }

        .alert {
            border: none;
            border-radius: 20px;
            padding: 20px 25px;
            border-left: 5px solid;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-left-color: var(--success-color);
            color: var(--light-color);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger-color);
            color: var(--light-color);
        }

        .alert-info {
            background: rgba(139, 92, 246, 0.1);
            border-left-color: var(--primary-color);
            color: var(--light-color);
        }

        .loading {
            display: none;
        }

        .loading.show {
            display: block;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .text-muted {
            color: rgba(250, 247, 255, 0.7) !important;
        }

        .bg-primary {
            background: var(--purple-pink) !important;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--light-color);
            font-weight: 700;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Estilo para o logo textual */
        .logo-text-artistic {
            font-family: 'Love Light', cursive; /* Aplica a fonte Love Light */
            font-size: 2.5rem; /* Tamanho da fonte, ajuste conforme necessário */
            font-weight: normal; /* A fonte Love Light geralmente não usa bold */
            text-align: center;
            line-height: 1.2;
            
            /* Gradiente de cor no texto */
            background: linear-gradient(45deg, #7c18ff, #ffcc80, #7c18ff, #ff8a65);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;

            /* Sombra para profundidade e efeito 3D sutil */
            text-shadow: 
                2px 2px 4px rgba(0, 0, 0, 0.2), /* Sombra principal */
                4px 4px 8px rgba(255, 107, 107, 0.3); /* Sombra colorida para efeito de brilho */
            
            /* Efeito de brilho sutil ao passar o mouse */
            transition: all 0.3s ease-in-out;
        }

        .logo-text-artistic:hover {
            transform: scale(1.02); /* Leve aumento no tamanho */
            text-shadow: 
                3px 3px 6px rgba(0, 0, 0, 0.3), 
                6px 6px 12px rgba(255, 107, 107, 0.5); /* Sombra mais intensa no hover */
        }

        /* Responsividade para o logo */
        @media (max-width: 768px) {
            .logo-text-artistic {
                font-size: 2rem; /* Reduz o tamanho da fonte em telas menores */
            }
        }

        @media (max-width: 480px) {
            .logo-text-artistic {
                font-size: 1.5rem; /* Reduz ainda mais em telas muito pequenas */
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }
            
            .card {
                margin: 15px 0;
            }
            
            .card-body {
                padding: 1.5rem;
            }
            
            .btn {
                width: 100%;
                margin: 8px 0;
            }

            .step {
                width: 40px;
                height: 40px;
                margin: 0 8px;
                font-size: 1rem;
            }

            .step-line {
                width: 30px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand logo-text-artistic" href="{{ route('home') }}">
                <i class="fas fa-heart me-2"></i>
                Elo de Carinho
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('public.recover') }}">
                    <i class="fas fa-search me-1"></i>
                    Recuperar Página
                </a>
            </div>
        </div>
    </nav>

    <main style="margin-top: 80px;">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // CSRF Token para requisições AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Animações de entrada
        $(document).ready(function() {
            $('.fade-in-up').each(function(index) {
                $(this).delay(index * 100).queue(function() {
                    $(this).addClass('fade-in-up').dequeue();
                });
            });
        });

        // Função para mostrar loading
        function showLoading(element) {
            $(element).prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Carregando...');
        }

        // Função para esconder loading
        function hideLoading(element, originalText) {
            $(element).prop('disabled', false).html(originalText);
        }

        // Função para mostrar alertas
        function showAlert(type, message, container = '.container') {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $(container).prepend(alertHtml);
            
            // Auto-remove após 5 segundos
            setTimeout(() => {
                $('.alert').fadeOut();
            }, 5000);
        }
    </script>
    
    @stack('scripts')
</body>
</html>