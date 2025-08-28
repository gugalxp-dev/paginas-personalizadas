<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperação de Links</title>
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

        .recovery-icon {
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

        .page-card {
            background: linear-gradient(135deg, #fdf2f8 0%, #f3e8ff 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
            border-left: 5px solid #8b5cf6;
        }

        .page-card h3 {
            color: #2d1b69;
            font-size: 20px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .page-details {
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .page-info {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        .access-button {
            display: inline-block;
            background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
            color: white !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        }

        .access-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.6);
        }

        .no-pages {
            background: linear-gradient(135deg, #fef3cd 0%, #fde68a 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
            text-align: center;
            border-left: 5px solid #f59e0b;
        }

        .no-pages h3 {
            color: #92400e;
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .no-pages p {
            color: #a16207;
            font-size: 14px;
        }

        .security-notice {
            background: linear-gradient(135deg, #e0f2fe 0%, #e1f5fe 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            text-align: center;
        }

        .security-notice h4 {
            color: #0369a1;
            font-size: 16px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .security-notice p {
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
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="recovery-icon">
                🔗
            </div>
            <h1>Recuperação de Links</h1>
            <p>Aqui estão os links das suas páginas personalizadas</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Olá! 👋
            </div>

            <div class="message">
                Você solicitou a recuperação dos links das suas páginas personalizadas. 
                Abaixo você encontrará todas as páginas associadas ao seu e-mail.
            </div>

            @if ($page)
                <div class="page-card">
                    <h3>📄 Sua Página Personalizada</h3>
                    <div class="page-details">
                        <div class="page-title">{{ $page->title ?? 'Página Personalizada' }}</div>
                        <div class="page-info">
                            <strong>Email:</strong> {{ $page->user_email }}<br>
                            @if($page->user_name)
                            <strong>Nome:</strong> {{ $page->user_name }}<br>
                            @endif
                            <strong>Criada em:</strong> {{ $page->created_at->format('d/m/Y H:i') }}<br>
                            <strong>Status:</strong> 
                            @if($page->status === 'paid')
                                <span style="color: #10b981; font-weight: 600;">✓ Ativa</span>
                            @else
                                <span style="color: #f59e0b; font-weight: 600;">⏳ Pendente</span>
                            @endif
                        </div>
                    </div>
                    
                    <a href="{{ route('public.show', $page->token) }}" class="access-button">
                        🚀 Acessar Página
                    </a>
                </div>
            @else
                <div class="no-pages">
                    <h3>📭 Nenhuma página encontrada</h3>
                    <p>Não encontramos nenhuma página associada a este e-mail. Que tal criar sua primeira página personalizada?</p>
                </div>
            @endif

            <!-- Security Notice -->
            <div class="security-notice">
                <h4>🔒 Aviso de Segurança</h4>
                <p>Se você não solicitou esta recuperação, pode ignorar este e-mail com segurança. Seus dados estão protegidos.</p>
            </div>

            <div class="message">
                <strong>Dica:</strong> Salve este e-mail para ter sempre os links das suas páginas em mãos. 
                Você pode solicitar a recuperação novamente a qualquer momento através do nosso sistema.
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
                <p>Este e-mail foi enviado porque você solicitou a recuperação de links das suas páginas.</p>
            </div>
        </div>
    </div>
</body>
</html>

