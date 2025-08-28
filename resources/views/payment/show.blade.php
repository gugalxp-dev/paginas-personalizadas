@extends('layouts.app')

@section('title', 'Pagamento')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card fade-in-up">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-credit-card text-primary" style="font-size: 3rem;"></i>
                            <h2 class="mt-3">Finalizar Pagamento</h2>
                            <p class="text-muted">Pague de forma rápida e segura com PIX</p>
                        </div>

                        <!-- Resumo -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="mb-3">
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    Resumo do Pedido
                                </h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $page->title }}</strong><br>
                                        <small class="text-muted">{{ $page->user_name }} - {{ $page->user_email }}</small>
                                        @if($page->description)
                                            <br><small class="text-muted">{{ $page->description }}</small>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        <h4 class="text-primary mb-0">R$ {{ number_format($page->amount, 2, ',', '.') }}</h4>
                                        <small class="text-muted">Pagamento único</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Método de Pagamento PIX -->
                        <div class="card border-primary mb-4">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-qrcode text-primary" style="font-size: 4rem;"></i>
                                <h4 class="mt-3 text-primary">Pagamento via PIX</h4>
                                <p class="text-muted mb-4">
                                    Pagamento instantâneo, seguro e disponível 24 horas por dia
                                </p>
                                
                                <div class="row text-start">
                                    <div class="col-md-4 mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-clock text-success me-2"></i>
                                            <small>Instantâneo</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-shield-alt text-success me-2"></i>
                                            <small>100% Seguro</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-mobile-alt text-success me-2"></i>
                                            <small>Qualquer banco</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informações sobre o Abacate Pay -->
                        <div class="alert alert-info">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-3" style="font-size: 1.5rem;"></i>
                                <div>
                                    <strong>Processado pelo Abacate Pay</strong><br>
                                    <small>Gateway de pagamento seguro e confiável para desenvolvedores</small>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('payment.process', $page->uuid) }}" method="POST">
                            @csrf
                            <input type="hidden" name="payment_method" value="pix">

                            <button type="submit" class="btn btn-primary btn-lg w-100 pulse">
                                <i class="fas fa-qrcode me-2"></i>
                                Pagar R$ {{ number_format($page->amount, 2, ',', '.') }} com PIX
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="fas fa-lock me-1"></i>
                                Seus dados estão protegidos com criptografia SSL
                            </small>
                        </div>

                        <!-- Botão Voltar -->
                        <div class="text-center mt-3">
                            <a href="{{ route('page.step6', $page->uuid) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Voltar para edição
                            </a>
                        </div>
                    </div>
                </div>

                <!-- FAQ sobre PIX -->
                <div class="card mt-4 fade-in-up">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-question-circle text-info me-2"></i>
                            Como funciona o pagamento via PIX?
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li><strong>Rápido:</strong> Pagamento confirmado em segundos</li>
                                    <li><strong>Seguro:</strong> Criptografia bancária de ponta</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="mb-0">
                                    <li><strong>Prático:</strong> Use qualquer banco ou carteira digital</li>
                                    <li><strong>Gratuito:</strong> Sem taxas adicionais para você</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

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
            transform: scale(1.02);
        }
        100% {
            transform: scale(1);
        }
    }
    
    .card.border-primary {
        border-width: 2px !important;
    }
</style>
@endpush
