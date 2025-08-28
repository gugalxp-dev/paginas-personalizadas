@extends('layouts.app')

@section('title', 'Pagamento - Abacate Pay')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card fade-in-up">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-credit-card text-primary" style="font-size: 3rem;"></i>
                        <h2 class="mt-3">Finalizar Pagamento</h2>
                        <p class="text-muted">Complete o pagamento para ativar sua página personalizada</p>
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
                                    <small class="text-muted">Página personalizada</small>
                                </div>
                                <div class="text-end">
                                    <h5 class="mb-0 text-primary">R$ {{ number_format($page->amount, 2, ',', '.') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informações do Pagamento -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Pagamento via PIX</strong><br>
                        Clique no botão abaixo para ser redirecionado para a página de pagamento segura do Abacate Pay.
                    </div>

                    <!-- Botão de Pagamento -->
                    <div class="text-center mb-4">
                        <a href="{{ $billing['url'] }}" target="_blank" class="btn btn-primary btn-lg pulse">
                            <i class="fas fa-qrcode me-2"></i>
                            Pagar com PIX
                        </a>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Pagamento processado de forma segura pelo Abacate Pay
                            </small>
                        </div>
                    </div>

                    <!-- Status do Pagamento -->
                    <div class="card" id="payment-status">
                        <div class="card-body text-center">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Aguardando pagamento...</span>
                            </div>
                            <h6>Aguardando confirmação do pagamento</h6>
                            <p class="text-muted mb-0">
                                Após realizar o pagamento, você será redirecionado automaticamente.
                            </p>
                        </div>
                    </div>

                    <!-- Informações Adicionais -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock text-warning mb-3" style="font-size: 2rem;"></i>
                                    <h6>Pagamento Instantâneo</h6>
                                    <p class="text-muted mb-0">O PIX é processado em tempo real, 24 horas por dia.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-shield-alt text-success mb-3" style="font-size: 2rem;"></i>
                                    <h6>100% Seguro</h6>
                                    <p class="text-muted mb-0">Seus dados são protegidos com criptografia de ponta.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('page.step6', $page->uuid) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Voltar
                        </a>
                        
                        <button type="button" class="btn btn-outline-primary" onclick="checkPaymentStatus()">
                            <i class="fas fa-sync-alt me-2"></i>
                            Verificar Status
                        </button>
                    </div>
                </div>
            </div>

            <!-- Dúvidas -->
            <div class="card mt-4 fade-in-up">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-question-circle text-info me-2"></i>
                        Dúvidas sobre o pagamento?
                    </h6>
                    <ul class="mb-0">
                        <li>O PIX é um método de pagamento instantâneo e gratuito</li>
                        <li>Você pode pagar usando qualquer banco ou carteira digital</li>
                        <li>Após o pagamento, sua página será ativada automaticamente</li>
                        <li>Em caso de problemas, entre em contato conosco</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let checkInterval;
    
    $(document).ready(function() {
        // Verificar status do pagamento a cada 5 segundos
        checkInterval = setInterval(checkPaymentStatus, 5000);
        
        // Parar verificação após 10 minutos
        setTimeout(() => {
            clearInterval(checkInterval);
        }, 600000);
    });
    
    function checkPaymentStatus() {
        $.ajax({
            url: '{{ route("payment.success", $page->uuid) }}',
            type: 'GET',
            success: function(response) {
                // Se a página de sucesso for retornada, redirecionar
                if (response.includes('Pagamento Confirmado') || response.includes('success')) {
                    clearInterval(checkInterval);
                    window.location.href = '{{ route("payment.success", $page->uuid) }}';
                }
            },
            error: function() {
                // Continuar verificando em caso de erro
            }
        });
    }
    
    // Verificar quando a janela volta ao foco (usuário voltou da página de pagamento)
    $(window).on('focus', function() {
        setTimeout(checkPaymentStatus, 1000);
    });
</script>
@endpush

@push('styles')
<style>
    .pulse {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
        100% {
            transform: scale(1);
        }
    }
    
    .card.h-100 {
        height: 100% !important;
    }
</style>
@endpush

