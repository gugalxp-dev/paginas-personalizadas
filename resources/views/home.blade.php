@extends('layouts.app')

@section('title', 'O Presente Perfeito para Quem Você Ama - Crie Memórias Inesquecíveis')

@section('content')
    <!-- Efeito de corações e frases flutuantes -->
    <div id="floating-hearts-container"></div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container-fluid px-3 px-md-5">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1 text-center text-lg-start">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            O <span class="destaque-texto">presente perfeito</span>
                            para quem você <span class="destaque-texto">ama</span>
                        </h1>
                        <p class="hero-subtitle">
                            Surpreenda sua pessoa especial com uma página personalizada única,
                            repleta de carinho e memórias. Por apenas <strong>R$ 29,90</strong>,
                            crie uma homenagem digital que chegará ao coração de quem você ama,
                            onde quer que ela esteja.
                        </p>

                        <div class="hero-buttons">
                            <a href="{{ route('page.start') }}" class="btn btn-empatic btn-primario btn-lg">
                                <i class="fas fa-heart me-2"></i>
                                Enviar Carinho
                            </a>
                            <a href="#preview-demo" class="btn btn-empatic btn-secundario btn-lg">
                                <i class="fas fa-eye me-2"></i>
                                Ver Exemplo
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 order-1 order-lg-2">
                    <div class="hero-image-container">
                        <div class="image-wrapper">
                            <img src="{{ asset('storage/images/image_carinho.png') }}" alt="Presente com carinho"
                                class="hero-image">
                            <div class="floating-hearts">
                                <i class="fas fa-heart heart-1"></i>
                                <i class="fas fa-heart heart-2"></i>
                                <i class="fas fa-heart heart-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Preview Demo Section -->
    <section class="section-preview" id="preview-demo">
        <div class="container-fluid px-3 px-md-5">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Veja Como Fica Sua Página Personalizada</h2>
                    <p class="section-subtitle">
                        Exemplo real de uma página criada com nosso serviço. Clique nos elementos para ver as opções
                        disponíveis!
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="preview-container">
                        <div class="preview-phone">
                            <div class="preview-screen">
                                <div class="preview-page">
                                    <!-- Header da página de exemplo -->
                                    <div class="preview-header" data-tooltip="Título Personalizado">
                                        <h3 class="preview-title">Para Minha Mãe Querida ❤️</h3>
                                        <p class="preview-subtitle">Uma homenagem especial no seu aniversário</p>
                                    </div>

                                    <!-- Galeria de fotos -->
                                    <div class="preview-gallery" data-tooltip="Galeria de Fotos">
                                        <div class="preview-image active">
                                            <div class="placeholder-image">
                                                <i class="fas fa-image"></i>
                                                <span>Suas Fotos Especiais</span>
                                            </div>
                                        </div>
                                        <div class="gallery-dots">
                                            <span class="dot active"></span>
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                        </div>
                                    </div>

                                    <!-- Texto personalizado -->
                                    <div class="preview-text" data-tooltip="Mensagem Personalizada">
                                        <p>"Mãe, você é a pessoa mais especial da minha vida. Cada momento ao seu lado é um
                                            presente. Obrigado por todo amor, carinho e dedicação. Te amo infinitamente!"
                                        </p>
                                    </div>

                                    <!-- Frase bíblica -->
                                    <div class="preview-bible" data-tooltip="Frase Bíblica (Opcional)">
                                        <div class="bible-verse">
                                            <i class="fas fa-quote-left"></i>
                                            <p>"Honra teu pai e tua mãe, para que se prolonguem os teus dias na terra."</p>
                                            <small>Êxodo 20:12</small>
                                        </div>
                                    </div>

                                    <!-- Player de música -->
                                    <div class="preview-music" data-tooltip="Música de Fundo">
                                        <div class="music-player">
                                            <i class="fas fa-music"></i>
                                            <span>Sua Música Especial</span>
                                            <div class="play-button">
                                                <i class="fas fa-play"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Elementos decorativos -->
                                    <div class="preview-decorations">
                                        <i class="fas fa-heart decoration-heart"></i>
                                        <i class="fas fa-star decoration-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Lista de recursos -->
                        <div class="preview-features">
                            <h4>O que você pode incluir:</h4>
                            <div class="features-grid">
                                <div class="feature-item">
                                    <i class="fas fa-heading"></i>
                                    <span>Título Personalizado</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-images"></i>
                                    <span>Galeria de Fotos</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-pen-fancy"></i>
                                    <span>Mensagens Especiais</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-bible"></i>
                                    <span>Frases Bíblicas</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-music"></i>
                                    <span>Música de Fundo</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-palette"></i>
                                    <span>Temas Personalizados</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-heart"></i>
                                    <span>Elementos Decorativos</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>Responsivo</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12 text-center">
                    <a href="{{ route('page.start') }}" class="btn btn-empatic btn-primario btn-lg">
                        <i class="fas fa-magic me-2"></i>
                        Criar Para Minha Pessoa Amada
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Por que é o Presente Perfeito -->
    <section class="section-benefits">
        <div class="container-fluid px-3 px-md-5">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Por que é o Presente Perfeito para Quem Você Ama?</h2>
                    <p class="section-subtitle">
                        Muito mais que um presente comum, é uma declaração de amor que permanece para sempre
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-infinity"></i>
                        </div>
                        <h4>Eterniza Momentos Especiais</h4>
                        <p>
                            Uma cápsula do tempo digital com suas fotos mais queridas, músicas especiais
                            e mensagens de amor que podem ser revisitadas sempre que a saudade bater.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h4>Cabe no Seu Orçamento</h4>
                        <p>
                            Por apenas R$ 29,90, você oferece um presente único e emocionante.
                            Porque demonstrar amor não precisa custar caro, mas precisa vir do coração.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <h4>Chega Instantaneamente</h4>
                        <p>
                            Não importa a distância - sua homenagem chega em segundos.
                            Perfeito para surpreender quem está longe ou para uma surpresa de última hora.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row mt-5 align-items-center">
                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="content-block">
                        <h3>Conecte-se com Quem Importa</h3>
                        <p>
                            Seja para sua mãe, seu amor, seu melhor amigo ou aquela pessoa especial que
                            está distante - uma página personalizada é a forma mais carinhosa de dizer
                            "você é importante para mim" e fazer alguém se sentir verdadeiramente amado.
                        </p>
                        <a href="{{ route('page.start') }}" class="btn btn-empatic btn-primario">
                            <i class="fas fa-heart me-2"></i>
                            Demonstrar Meu Carinho
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 order-1 order-lg-2">
                    <div class="image-container">
                        <img src="{{ asset('storage/images/image_global.png') }}" alt="Conexão com pessoas amadas"
                            class="responsive-image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Como Funciona -->
    <section class="section-how-it-works" id="como-funciona">
        <div class="container-fluid px-3 px-md-5">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Como Criar Sua Homenagem Especial</h2>
                    <p class="section-subtitle">
                        Em 3 passos simples, você transforma suas memórias em uma página emocionante
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <div class="step-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Personalize com Amor</h4>
                        <p>
                            Escolha um título carinhoso, adicione uma mensagem especial, selecione
                            um tema bonito e faça upload das fotos que contam a história de vocês.
                            Adicione aquela música que tem significado especial.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <div class="step-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h4>Pagamento Simples</h4>
                        <p>
                            Informe seus dados e efetue o pagamento seguro de apenas R$ 29,90.
                            Aceitamos PIX (instantâneo). Processo rápido e protegido.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <div class="step-icon">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <h4>Compartilhe a Emoção</h4>
                        <p>
                            Receba o link único da sua página e compartilhe com sua pessoa especial
                            por WhatsApp, e-mail ou redes sociais. Prepare-se para ver o sorriso no rosto dela!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="section-cta">
        <div class="container-fluid px-3 px-md-5">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="cta-title">Pronto para Emocionar Quem Você Ama?</h2>
                    <p class="cta-subtitle">
                        Não deixe para depois. Crie agora uma homenagem especial que vai tocar
                        o coração de quem você mais ama. É rápido, fácil e inesquecível.
                    </p>

                    <div class="cta-buttons">
                        <a href="{{ route('page.start') }}" class="btn btn-empatic btn-primario btn-xl">
                            <i class="fas fa-heart me-2"></i>
                            Criar Minha Homenagem - R$ 29,90
                        </a>
                    </div>

                    <div class="cta-guarantees">
                        <span><i class="fas fa-shield-alt"></i> Pagamento Seguro</span>
                        <span><i class="fas fa-bolt"></i> Entrega Instantânea</span>
                        <span><i class="fas fa-heart"></i> Satisfação Garantida</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-empatic">
        <div class="container-fluid px-3 px-md-5">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">
                        © 2025 Páginas que Tocam a Alma. Feito com <i class="fas fa-heart text-danger"></i>
                        para conectar corações e eternizar momentos especiais.
                    </p>
                </div>
            </div>
        </div>
    </footer>
@endsection

@push('styles')
    <style>
        /* Variáveis CSS */
        :root {
            --cor-primaria: #ff6b6b;
            --cor-secundaria: #4ecdc4;
            --cor-acento: #ffd93d;
            --cor-rosa-suave: #ffb3ba;
            --cor-azul-suave: #bae1ff;
            --cor-texto-escuro: #2c3e50;
            --cor-texto-claro: #ffffff;
            --cor-fundo-gradiente-1: #667eea;
            --cor-fundo-gradiente-2: #764ba2;
            --cor-fundo-gradiente-3: #f093fb;
            --cor-fundo-gradiente-4: #f5576c;
            --cor-sombra: rgba(0, 0, 0, 0.1);
            --cor-sombra-hover: rgba(0, 0, 0, 0.2);
            --border-radius: 20px;
            --border-radius-pequeno: 10px;
            --transicao: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --espacamento-xs: 0.5rem;
            --espacamento-sm: 1rem;
            --espacamento-md: 2rem;
            --espacamento-lg: 3rem;
            --espacamento-xl: 4rem;
        }

        /* Reset e base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            line-height: 1.6;
            color: var(--cor-texto-escuro);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Container responsivo */
        .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Animações */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            33% {
                transform: translateY(-10px) rotate(5deg);
            }

            66% {
                transform: translateY(-5px) rotate(-3deg);
            }
        }

        @keyframes heartBeat {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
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

        @keyframes slideInPhone {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Hero Section */
        .hero-section {
            display: flex;
            align-items: center;
            position: relative;
            padding: var(--espacamento-xl) 0;
        }

        .hero-content {
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 3.4rem);
            font-weight: 800;
            color: var(--cor-texto-claro);
            margin-bottom: var(--espacamento-sm);
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
            line-height: 1.1;
        }

        .destaque-texto {
            background: linear-gradient(45deg, #7c18ff, var(--cor-acento));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 900;
        }

        .hero-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.4rem);
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: var(--espacamento-md);
            max-width: 600px;
            line-height: 1.7;
        }

        .hero-buttons {
            display: flex;
            flex-direction: column;
            gap: var(--espacamento-sm);
        }

        @media (min-width: 768px) {
            .hero-buttons {
                flex-direction: row;
                gap: var(--espacamento-sm);
            }
        }

        .hero-image-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: var(--espacamento-md);
        }

        .image-wrapper {
            position: relative;
            max-width: 500px;
            width: 100%;
        }

        .hero-image {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .floating-hearts {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
        }

        .floating-hearts i {
            position: absolute;
            color: var(--cor-primaria);
            font-size: 1.5rem;
            animation: float 4s ease-in-out infinite;
            opacity: 0.7;
        }

        .heart-1 {
            top: 10%;
            right: 10%;
            animation-delay: 0s;
        }

        .heart-2 {
            bottom: 20%;
            left: 15%;
            animation-delay: 1s;
        }

        .heart-3 {
            top: 50%;
            right: 5%;
            animation-delay: 2s;
        }

        /* Preview Section */
        .section-preview {
            padding: var(--espacamento-xl) 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .preview-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: var(--espacamento-lg);
        }

        @media (min-width: 992px) {
            .preview-container {
                flex-direction: row;
                align-items: flex-start;
            }
        }

        .preview-phone {
            background: #333;
            border-radius: 30px;
            padding: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideInPhone 1s ease-out;
            max-width: 350px;
            width: 100%;
        }

        .preview-screen {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
        }

        .preview-page {
            padding: var(--espacamento-md);
            min-height: 600px;
            background: linear-gradient(135deg, #ffeef8 0%, #f0f8ff 100%);
        }

        .preview-header {
            text-align: center;
            margin-bottom: var(--espacamento-md);
            cursor: pointer;
            transition: var(--transicao);
        }

        .preview-header:hover {
            transform: scale(1.02);
        }

        .preview-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--cor-primaria);
            margin-bottom: 0.5rem;
        }

        .preview-subtitle {
            color: #666;
            font-size: 0.9rem;
        }

        .preview-gallery {
            margin-bottom: var(--espacamento-md);
            cursor: pointer;
            transition: var(--transicao);
        }

        .preview-gallery:hover {
            transform: scale(1.02);
        }

        .preview-image {
            background: #f8f9fa;
            border-radius: var(--border-radius-pequeno);
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            border: 2px dashed #ddd;
        }

        .placeholder-image {
            text-align: center;
            color: #999;
        }

        .placeholder-image i {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .gallery-dots {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ddd;
            transition: var(--transicao);
        }

        .dot.active {
            background: var(--cor-primaria);
        }

        .preview-text {
            background: rgba(255, 255, 255, 0.8);
            padding: var(--espacamento-sm);
            border-radius: var(--border-radius-pequeno);
            margin-bottom: var(--espacamento-md);
            cursor: pointer;
            transition: var(--transicao);
        }

        .preview-text:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: scale(1.02);
        }

        .preview-text p {
            font-style: italic;
            color: #555;
            margin: 0;
            line-height: 1.6;
        }

        .preview-bible {
            background: rgba(255, 255, 255, 0.9);
            padding: var(--espacamento-sm);
            border-radius: var(--border-radius-pequeno);
            margin-bottom: var(--espacamento-md);
            border-left: 4px solid var(--cor-secundaria);
            cursor: pointer;
            transition: var(--transicao);
        }

        .preview-bible:hover {
            transform: scale(1.02);
        }

        .bible-verse {
            text-align: center;
        }

        .bible-verse i {
            color: var(--cor-secundaria);
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .bible-verse p {
            font-style: italic;
            color: #555;
            margin: 0.5rem 0;
        }

        .bible-verse small {
            color: #888;
            font-weight: 600;
        }

        .preview-music {
            background: rgba(255, 255, 255, 0.9);
            padding: var(--espacamento-sm);
            border-radius: var(--border-radius-pequeno);
            margin-bottom: var(--espacamento-md);
            cursor: pointer;
            transition: var(--transicao);
        }

        .preview-music:hover {
            transform: scale(1.02);
        }

        .music-player {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .music-player i:first-child {
            color: var(--cor-primaria);
            font-size: 1.5rem;
        }

        .music-player span {
            flex: 1;
            color: #555;
            font-weight: 600;
        }

        .play-button {
            width: 40px;
            height: 40px;
            background: var(--cor-primaria);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: var(--transicao);
        }

        .play-button:hover {
            background: #ff5252;
            transform: scale(1.1);
        }

        .preview-decorations {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
        }

        .decoration-heart {
            position: absolute;
            top: 20%;
            right: 10%;
            color: var(--cor-rosa-suave);
            font-size: 1.5rem;
            animation: float 3s ease-in-out infinite;
        }

        .decoration-star {
            position: absolute;
            bottom: 30%;
            left: 10%;
            color: var(--cor-acento);
            font-size: 1.2rem;
            animation: float 4s ease-in-out infinite;
            animation-delay: 1s;
        }

        .preview-features {
            max-width: 400px;
            width: 100%;
        }

        .preview-features h4 {
            color: var(--cor-texto-claro);
            margin-bottom: var(--espacamento-md);
            font-size: 1.5rem;
            text-align: center;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: var(--espacamento-sm);
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.9);
            padding: var(--espacamento-sm);
            border-radius: var(--border-radius-pequeno);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transicao);
        }

        .feature-item:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-2px);
        }

        .feature-item i {
            color: var(--cor-primaria);
            font-size: 1.2rem;
        }

        .feature-item span {
            font-size: 0.9rem;
            font-weight: 600;
            color: #555;
        }

        /* Tooltip */
        [data-tooltip] {
            position: relative;
        }

        [data-tooltip]:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-size: 0.8rem;
            white-space: nowrap;
            z-index: 1000;
            animation: fadeInUp 0.3s ease-out;
        }

        /* Botões */
        .btn-empatic {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border: none;
            border-radius: var(--border-radius-pequeno);
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transicao);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }

        .btn-primario {
            background: linear-gradient(45deg, var(--cor-primaria), #ff8a80);
            color: var(--cor-texto-claro);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        }

        .btn-primario:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 107, 107, 0.6);
            color: var(--cor-texto-claro);
            text-decoration: none;
        }

        .btn-secundario {
            background: rgba(255, 255, 255, 0.2);
            color: var(--cor-texto-claro);
            border: 2px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .btn-secundario:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-3px);
            color: var(--cor-texto-claro);
            text-decoration: none;
        }

        .btn-lg {
            padding: 1.2rem 2.5rem;
            font-size: 1.2rem;
        }

        .btn-xl {
            padding: 1.5rem 3rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        /* Seções */
        .section-benefits,
        .section-how-it-works,
        .section-cta {
            padding: var(--espacamento-xl) 0;
            position: relative;
        }

        .section-benefits {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .section-how-it-works {
            background: rgba(255, 255, 255, 0.05);
        }

        .section-title {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 700;
            color: var(--cor-texto-claro);
            text-align: center;
            margin-bottom: var(--espacamento-sm);
            text-shadow: 1px 1px 3px var(--cor-sombra);
        }

        .section-subtitle {
            font-size: clamp(1rem, 2vw, 1.3rem);
            color: rgba(255, 255, 255, 0.8);
            text-align: center;
            margin-bottom: var(--espacamento-md);
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Cards */
        .benefit-card,
        .step-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: var(--border-radius);
            padding: var(--espacamento-md);
            text-align: center;
            transition: var(--transicao);
            border: none;
            backdrop-filter: blur(10px);
            height: 100%;
            box-shadow: 0 10px 30px var(--cor-sombra);
        }

        .benefit-card:hover,
        .step-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px var(--cor-sombra-hover);
        }

        .benefit-icon {
            font-size: 3rem;
            margin-bottom: var(--espacamento-sm);
            background: linear-gradient(45deg, var(--cor-primaria), var(--cor-secundaria));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .step-card {
            position: relative;
            padding-top: var(--espacamento-lg);
        }

        .step-number {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, var(--cor-primaria), var(--cor-acento));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .step-icon {
            font-size: 2.5rem;
            margin-bottom: var(--espacamento-sm);
            color: var(--cor-primaria);
        }

        h4 {
            color: var(--cor-primaria);
        }

        /* Content blocks */
        .content-block {
            padding: var(--espacamento-md);
        }

        .content-block h3 {
            color: var(--cor-texto-claro);
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            margin-bottom: var(--espacamento-sm);
            font-weight: 700;
        }

        .content-block p {
            color: rgba(255, 255, 255, 0.9);
            font-size: clamp(1rem, 2vw, 1.2rem);
            margin-bottom: var(--espacamento-md);
            line-height: 1.7;
        }

        /* Imagens responsivas */
        .responsive-image {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius);
            box-shadow: 0 15px 40px var(--cor-sombra);
            transition: var(--transicao);
        }

        .responsive-image:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 50px var(--cor-sombra-hover);
        }

        .image-container {
            padding: var(--espacamento-sm);
        }

        /* CTA Section */
        .cta-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            color: var(--cor-texto-claro);
            margin-bottom: var(--espacamento-sm);
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
        }

        .cta-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.4rem);
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: var(--espacamento-md);
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            margin-bottom: var(--espacamento-md);
        }

        .cta-guarantees {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: var(--espacamento-md);
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        .cta-guarantees span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Footer */
        .footer-empatic {
            background: rgb(0, 0, 0);
            backdrop-filter: blur(15px);
            padding: var(--espacamento-md) 0;
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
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
            font-size: 2.5rem;
            color: var(--cor-rosa-suave);
            animation: floatUp 12s linear infinite;
            opacity: 0.8;
        }

        .floating-phrase {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--cor-azul-suave);
            white-space: nowrap;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Responsividade */
        @media (max-width: 768px) {
            :root {
                --espacamento-sm: 0.75rem;
                --espacamento-md: 1.5rem;
                --espacamento-lg: 2rem;
                --espacamento-xl: 3rem;
            }

            .hero-section {
                min-height: 90vh;
                text-align: center;
            }

            .btn-empatic {
                width: 100%;
                justify-content: center;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .cta-guarantees {
                flex-direction: column;
                gap: var(--espacamento-sm);
            }

            .preview-container {
                flex-direction: column;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .floating-element {
                font-size: 2rem;
            }

            .floating-phrase {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .container-fluid {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            .benefit-card,
            .step-card {
                padding: var(--espacamento-sm);
            }

            .content-block {
                padding: var(--espacamento-sm);
            }

            .preview-phone {
                padding: 15px;
            }

            .preview-page {
                padding: var(--espacamento-sm);
                min-height: 500px;
            }
        }

        /* Acessibilidade */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        .btn-empatic:focus,
        .benefit-card:focus,
        .step-card:focus {
            outline: 3px solid var(--cor-acento);
            outline-offset: 2px;
        }

        /* Melhorias para telas de alta resolução */
        @media (-webkit-min-device-pixel-ratio: 2),
        (min-resolution: 192dpi) {

            .hero-title,
            .section-title,
            .cta-title {
                text-rendering: optimizeLegibility;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scroll para âncoras
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Efeito de corações e frases flutuantes (maiores)
            const container = document.getElementById('floating-hearts-container');
            const hearts = ['💖', '💕', '💗', '💝', '💘', '❤️', '💜', '💙', '🥰', '😍'];
            const phrases = [
                'Te amo muito',
                'Você é especial',
                'Saudades infinitas',
                'Carinho eterno',
                'Amor verdadeiro',
                'Para sempre juntos',
                'Meu coração',
                'Você é tudo pra mim',
                'Minha vida',
                'Amor da minha vida'
            ];

            function createFloatingElement() {
                const element = document.createElement('div');
                element.className = 'floating-element';

                // Alternar entre coração e frase (mais frases)
                if (Math.random() > 0.4) {
                    element.textContent = hearts[Math.floor(Math.random() * hearts.length)];
                } else {
                    element.textContent = phrases[Math.floor(Math.random() * phrases.length)];
                    element.classList.add('floating-phrase');
                }

                // Posição horizontal aleatória
                element.style.left = Math.random() * 100 + '%';

                // Delay aleatório
                element.style.animationDelay = Math.random() * 3 + 's';

                // Duração aleatória
                element.style.animationDuration = (10 + Math.random() * 6) + 's';

                container.appendChild(element);

                // Remover elemento após animação
                setTimeout(() => {
                    if (element.parentNode) {
                        element.parentNode.removeChild(element);
                    }
                }, 16000);
            }

            // Criar elementos flutuantes mais frequentemente
            setInterval(createFloatingElement, 2000);

            // Criar alguns elementos iniciais
            for (let i = 0; i < 5; i++) {
                setTimeout(createFloatingElement, i * 800);
            }

            // Interatividade do preview
            const previewElements = document.querySelectorAll('[data-tooltip]');
            previewElements.forEach(element => {
                element.addEventListener('click', function() {
                    // Adicionar efeito visual ao clicar
                    this.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                });
            });

            // Animação dos dots da galeria
            const dots = document.querySelectorAll('.dot');
            let currentDot = 0;

            setInterval(() => {
                dots[currentDot].classList.remove('active');
                currentDot = (currentDot + 1) % dots.length;
                dots[currentDot].classList.add('active');
            }, 3000);

            // Animação de entrada dos elementos quando entram na viewport
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.8s ease-out forwards';
                    }
                });
            }, observerOptions);

            // Observar todos os cards
            document.querySelectorAll('.benefit-card, .step-card, .content-block, .preview-container').forEach(
                el => {
                    observer.observe(el);
                });
        });
    </script>
@endpush
