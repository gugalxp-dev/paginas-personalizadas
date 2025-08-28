@extends('layouts.app')

@section('title', 'Pagamento PIX')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card fade-in-up">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-qrcode text-primary" style="font-size: 3rem;"></i>
                        <h2 class="mt-3">Pagamento PIX</h2>
                        <p class="text-muted">Escaneie o QR Code ou copie o código PIX</p>
                    </div>

                    <!-- Resumo do Pedido -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Resumo do Pedido
                            </h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $page->title }}</h6>
                                    <small class="text-muted">{{ $page->user_name }} - {{ $page->user_email }}</small>
                                    @if($page->description)
                                        <br><small class="text-muted">{{ $page->description }}</small>
                                    @endif
                                </div>
                                <div class="text-end">
                                    <h5 class="mb-0 text-primary">R$ {{ number_format($page->amount, 2, ',', '.') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- QR Code PIX -->
                    @if(isset($qrCode) && isset($qrCode['data']))
                    <div class="card border-primary mb-4">
                        <div class="card-body text-center p-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-qrcode me-2"></i>
                                QR Code PIX
                            </h5>
                            
                            <!-- QR Code Image -->
                            @if(isset($qrCode['data']['qrCode']))
                            <div class="mb-4">
                                <img src="data:image/png;base64,{{ $qrCode['data']['qrCode'] }}" 
                                     alt="QR Code PIX" 
                                     class="img-fluid border rounded" 
                                     style="max-width: 300px;">
                            </div>
                            @endif

                            <!-- Instruções -->
                            <div class="alert alert-info">
                                <h6><i class="fas fa-mobile-alt me-2"></i>Como pagar:</h6>
                                <ol class="text-start mb-0">
                                    <li>Abra o app do seu banco</li>
                                    <li>Escolha a opção PIX</li>
                                    <li>Escaneie o QR Code acima</li>
                                    <li>Confirme o pagamento</li>
                                </ol>
                            </div>

                            <!-- Código PIX para copiar -->
                            @if(isset($qrCode['data']['pixKey']))
                            <div class="mt-4">
                                <h6>Ou copie o código PIX:</h6>
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control" 
                                           id="pixCode" 
                                           value="{{ $qrCode['data']['pixKey'] }}" 
                                           readonly>
                                    <button class="btn btn-outline-primary" 
                                            type="button" 
                                            onclick="copyPixCode()">
                                        <i class="fas fa-copy"></i>
                                        Copiar
                                    </button>
                                </div>
                                <small class="text-muted">Cole este código na opção "PIX Copia e Cola" do seu banco</small>
                            </div>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="card border-danger mb-4">
                        <div class="card-body text-center p-4">
                            <h5 class="text-danger mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Erro ao gerar QR Code
                            </h5>
                            <p class="text-muted">Não foi possível gerar o QR Code PIX. Tente novamente.</p>
                            <a href="{{ route('payment.show', $page->uuid) }}" class="btn btn-primary">
                                <i class="fas fa-redo me-2"></i>
                                Tentar Novamente
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Status do Pagamento -->
                    <div class="card" id="payment-status">
                        <div class="card-body text-center">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Aguardando pagamento...</span>
                            </div>
                            <h6 id="status-title">Aguardando confirmação do pagamento</h6>
                            <p class="text-muted mb-0" id="status-message">
                                Após realizar o pagamento PIX, a confirmação será automática e instantânea.
                            </p>
                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-wifi me-1"></i>
                                    <span id="connection-status">Conectado - aguardando confirmação...</span>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Informações sobre PIX -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-bolt text-warning mb-3" style="font-size: 2rem;"></i>
                                    <h6>Instantâneo</h6>
                                    <p class="text-muted mb-0">Pagamento confirmado em segundos</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-shield-alt text-success mb-3" style="font-size: 2rem;"></i>
                                    <h6>Seguro</h6>
                                    <p class="text-muted mb-0">Criptografia bancária de ponta</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-mobile-alt text-info mb-3" style="font-size: 2rem;"></i>
                                    <h6>Prático</h6>
                                    <p class="text-muted mb-0">Use qualquer banco ou carteira</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('payment.show', $page->uuid) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Voltar
                        </a>
                        
                        <button type="button" class="btn btn-outline-info" onclick="reconnectEventSource()" id="reconnect-btn" style="display: none;">
                            <i class="fas fa-sync-alt me-2"></i>
                            Reconectar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Dúvidas sobre PIX -->
            <div class="card mt-4 fade-in-up">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-question-circle text-info me-2"></i>
                        Dúvidas sobre o PIX?
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="mb-0">
                                <li>PIX funciona 24 horas por dia, todos os dias</li>
                                <li>Não há cobrança de taxas para você</li>
                                <li>Pagamento é confirmado instantaneamente</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="mb-0">
                                <li>Funciona com qualquer banco brasileiro</li>
                                <li>Pode usar carteiras digitais como PicPay, Nubank</li>
                                <li>Seus dados estão protegidos</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let eventSource;
    let isPaymentCompleted = false;
    
    $(document).ready(function() {
        // Inicializar conexão Server-Sent Events
        initializeEventSource();
    });
    
    function initializeEventSource() {
        if (isPaymentCompleted) return;
        
        // Fechar conexão anterior se existir
        if (eventSource) {
            eventSource.close();
        }
        
        // Criar nova conexão SSE
        eventSource = new EventSource('{{ route("payment.events", $page->uuid) }}');
        
        eventSource.onopen = function(event) {
            console.log('Conexão SSE estabelecida');
            updateConnectionStatus('Conectado - aguardando confirmação...', 'success');
        };
        
        eventSource.onmessage = function(event) {
            try {
                const data = JSON.parse(event.data);
                console.log('Evento recebido:', data);
                
                if (data.status === 'paid') {
                    isPaymentCompleted = true;
                    eventSource.close();
                    
                    updateStatus('success', 'Pagamento Confirmado!', 'Redirecionando...');
                    updateConnectionStatus('Pagamento confirmado!', 'success');
                    
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 2000);
                }
            } catch (error) {
                console.error('Erro ao processar evento:', error);
            }
        };
        
        eventSource.onerror = function(event) {
            console.error('Erro na conexão SSE:', event);
            updateConnectionStatus('Erro de conexão - tentando reconectar...', 'error');
            
            // Mostrar botão de reconexão
            $('#reconnect-btn').show();
            
            // Tentar reconectar após 5 segundos
            setTimeout(() => {
                if (!isPaymentCompleted) {
                    initializeEventSource();
                }
            }, 5000);
        };
    }
    
    function reconnectEventSource() {
        $('#reconnect-btn').hide();
        updateConnectionStatus('Reconectando...', 'info');
        initializeEventSource();
    }
    
    function updateStatus(type, title, message) {
        const statusCard = $('#payment-status .card-body');
        let icon = '';
        let colorClass = '';
        
        switch(type) {
            case 'success':
                icon = '<i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>';
                colorClass = 'text-success';
                break;
            case 'error':
                icon = '<i class="fas fa-exclamation-triangle text-danger mb-3" style="font-size: 3rem;"></i>';
                colorClass = 'text-danger';
                break;
            default:
                icon = '<div class="spinner-border text-primary mb-3" role="status"><span class="visually-hidden">Aguardando...</span></div>';
                colorClass = 'text-primary';
        }
        
        statusCard.html(`
            ${icon}
            <h6 class="${colorClass}">${title}</h6>
            <p class="text-muted mb-0">${message}</p>
            <div class="mt-3">
                <small class="text-muted">
                    <i class="fas fa-wifi me-1"></i>
                    <span id="connection-status">Conectado</span>
                </small>
            </div>
        `);
    }
    
    function updateConnectionStatus(message, type) {
        const statusElement = $('#connection-status');
        statusElement.text(message);
        
        // Remover classes anteriores
        statusElement.removeClass('text-success text-danger text-warning text-info');
        
        // Adicionar classe baseada no tipo
        switch(type) {
            case 'success':
                statusElement.addClass('text-success');
                break;
            case 'error':
                statusElement.addClass('text-danger');
                break;
            case 'warning':
                statusElement.addClass('text-warning');
                break;
            case 'info':
                statusElement.addClass('text-info');
                break;
        }
    }
    
    function copyPixCode() {
        const pixCodeInput = document.getElementById('pixCode');
        if (pixCodeInput) {
            pixCodeInput.select();
            pixCodeInput.setSelectionRange(0, 99999);
            
            try {
                document.execCommand('copy');
                
                // Feedback visual
                const button = event.target.closest('button');
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> Copiado!';
                button.classList.remove('btn-outline-primary');
                button.classList.add('btn-success');
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('btn-success');
                    button.classList.add('btn-outline-primary');
                }, 2000);
            } catch (err) {
                console.error('Erro ao copiar código PIX:', err);
            }
        }
    }
    
    // Limpar conexão ao sair da página
    $(window).on('beforeunload', function() {
        if (eventSource) {
            eventSource.close();
        }
    });
    
    // Reconectar quando a janela volta ao foco
    $(window).on('focus', function() {
        if (!isPaymentCompleted && (!eventSource || eventSource.readyState === EventSource.CLOSED)) {
            initializeEventSource();
        }
    });
</script>
@endpush

@push('styles')
<style>
    .card.h-100 {
        height: 100% !important;
    }
    
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
    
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
    
    .card.border-primary {
        border-width: 2px !important;
    }
    
    .card.border-danger {
        border-width: 2px !important;
    }
    
    .spinner-border {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    #connection-status {
        font-weight: 500;
    }
</style>
@endpush
