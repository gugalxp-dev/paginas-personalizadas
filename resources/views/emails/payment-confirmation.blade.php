<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Confirmado</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #1a0b2e 0%, #16213e 25%, #0f3460 50%, #533483 75%, #7209b7 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .header {
            background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 50%, #f97316 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .header p {
            font-size: 16px;
            opacity: 0.9;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
        }

        .content {
            padding: 40px 30px;
        }

        .greeting {
            font-size: 18px;
            color: #2d1b69;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .message {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.7;
        }

        .page-info {
            background: linear-gradient(135deg, #fdf2f8 0%, #f3e8ff 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            border-left: 5px solid #8b5cf6;
        }

        .page-info h3 {
            color: #2d1b69;
            font-size: 20px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .page-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .page-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .page-amount {
            font-size: 18px;
            font-weight: 700;
            color: #10b981;
        }

        .page-description {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .access-button {
            display: inline-block;
            background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
            color: white !important;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
            margin: 20px 0;
            display: block;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .access-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.6);
        }

        .features {
            background: #f8fafc;
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
        }

        .features h4 {
            color: #2d1b69;
            font-size: 18px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            padding: 8px 0;
            color: #555;
            position: relative;
            padding-left: 25px;
        }

        .feature-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #10b981;
            font-weight: bold;
            font-size: 16px;
        }

        .support-section {
            background: linear-gradient(135deg, #e0f2fe 0%, #e1f5fe 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            text-align: center;
        }

        .support-section h4 {
            color: #0369a1;
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .support-section p {
            color: #0284c7;
            font-size: 14px;
        }

        .footer {
            background: #1f2937;
            color: #9ca3af;
            padding: 30px;
            text-align: center;
        }

        .footer h4 {
            color: #f3f4f6;
            font-size: 18px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .footer p {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .social-links {
            margin: 20px 0;
        }

        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #8b5cf6;
            text-decoration: none;
            font-size: 14px;
        }

        .copyright {
            border-top: 1px solid #374151;
            padding-top: 20px;
            margin-top: 20px;
            font-size: 12px;
            color: #6b7280;
        }

        @media (max-width: 600px) {
            .email-container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .header, .content, .footer {
                padding: 25px 20px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .page-details {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="success-icon">
                ✓
            </div>
            <h1>Pagamento Confirmado!</h1>
            <p>Sua página personalizada está pronta para ser compartilhada</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Olá, {{ $page->user_name }}! 🎉
            </div>

            <div class="message">
                Ficamos muito felizes em confirmar que seu pagamento foi processado com sucesso! 
                Sua página personalizada já está ativa e pronta para ser compartilhada com seus amigos e familiares.
            </div>

            <!-- Page Information -->
            <div class="page-info">
                <h3>📄 Detalhes da sua página</h3>
                <div class="page-details">
                    <div class="page-title">{{ $page->title }}</div>
                    <div class="page-amount">R$ {{ number_format($page->amount, 2, ',', '.') }}</div>
                </div>
                @if($page->description)
                <div class="page-description">{{ $page->description }}</div>
                @endif
                
                <a href="{{ route('public.show', $page->token) }}" class="access-button">
                    🚀 Acessar Minha Página
                </a>
            </div>

            <!-- Features -->
            <div class="features">
                <h4>🌟 O que você pode fazer agora:</h4>
                <ul class="feature-list">
                    <li>Compartilhar sua página com amigos e familiares</li>
                    <li>Visualizar suas fotos em um carrossel interativo</li>
                    <li>Ouvir sua música de fundo personalizada</li>
                    <li>Receber mensagens e comentários dos visitantes</li>
                    <li>Acompanhar as visualizações da sua página</li>
                </ul>
            </div>

            <!-- Support Section -->
            <div class="support-section">
                <h4>💬 Precisa de ajuda?</h4>
                <p>Nossa equipe está sempre pronta para ajudar! Entre em contato conosco se tiver alguma dúvida ou sugestão.</p>
            </div>

            <div class="message">
                <strong>Dica:</strong> Salve este e-mail para ter sempre o link da sua página em mãos. 
                Você também pode solicitar a recuperação do link a qualquer momento através do nosso sistema.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <h4>Páginas Personalizadas</h4>
            <p>Criando memórias digitais únicas e especiais</p>
            
            <div class="social-links">
                <a href="#">📧 Suporte</a>
                <a href="#">🌐 Website</a>
                <a href="#">📱 Instagram</a>
            </div>

            <div class="copyright">
                <p>&copy; {{ date('Y') }} Páginas Personalizadas. Todos os direitos reservados.</p>
                <p>Este e-mail foi enviado para {{ $page->user_email }} porque você criou uma página personalizada conosco.</p>
            </div>
        </div>
    </div>
</body>
</html>

