@extends('layouts.app')

@section('title', 'Etapa 6 - Seus Dados')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="step-indicator fade-in-up">
                <div class="step completed">1</div><div class="step-line completed"></div>
                <div class="step completed">2</div><div class="step-line completed"></div>
                <div class="step completed">3</div><div class="step-line completed"></div>
                <div class="step completed">4</div><div class="step-line completed"></div>
                <div class="step completed">5</div><div class="step-line completed"></div>
                <div class="step active">6</div>
            </div>
            
            <div class="progress mb-4 fade-in-up">
                <div class="progress-bar" style="width: 100%"></div>
            </div>
            
            <div class="card fade-in-up">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-user text-primary" style="font-size: 3rem;"></i>
                        <h2 class="mt-3">Seus Dados</h2>
                        <p class="text-muted">Precisamos de suas informações para finalizar</p>
                    </div>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                    
                    <form action="{{ route('page.update_step6', $page->uuid) }}" method="POST">
                        @csrf
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="user_name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nome Completo *
                                </label>
                                <input type="text" class="form-control" id="user_name" name="user_name" 
                                       value="{{ old('user_name', $page->user_name) }}" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="user_email" class="form-label fw-bold">
                                    <i class="fas fa-envelope me-2"></i>E-mail *
                                </label>
                                <input type="email" class="form-control" id="user_email" name="user_email" 
                                       value="{{ old('user_email', $page->user_email) }}" required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Usaremos para enviar o link da sua página
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="created_by" class="form-label fw-bold">
                                <i class="fas fa-signature me-2"></i>
                                Assinatura (Opcional)
                            </label>
                            <input type="text" class="form-control" id="created_by" name="created_by"
                                value="{{ old('created_by', $page->created_by) }}" placeholder="Ex: Com amor, João"
                                maxlength="100">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Aparecerá no rodapé da página como "Por: [sua assinatura]"
                            </div>
                        </div>
                        
                        <!-- Resumo do pedido -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-receipt me-2"></i>Resumo do Pedido
                                </h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Página Personalizada</strong><br>
                                        <small class="text-muted">{{ $page->title }}</small>
                                    </div>
                                    <div class="text-end">
                                        <h4 class="text-primary mb-0">R$ {{ number_format($page->amount, 2, ',', '.') }}</h4>
                                        <small class="text-muted">Pagamento único</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-success">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>Garantia:</strong> Seus dados estão seguros e sua página ficará disponível para sempre.
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('page.step5', $page->uuid) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Voltar
                            </a>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-credit-card me-2"></i>
                                Ir para Pagamento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

