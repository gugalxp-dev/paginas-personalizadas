@extends('layouts.app')

@section('title', 'Criar Nova Página')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card fade-in-up mt-4">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-magic text-primary" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h1 class="h2 mb-4">Vamos criar sua página personalizada!</h1>
                    <p class="lead text-muted mb-5">
                        Em poucos passos você terá uma página única e especial para compartilhar com quem você ama.
                    </p>
                    
                    <div class="row g-3 mb-5">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clock text-primary me-3" style="font-size: 1.5rem;"></i>
                                <div class="text-start">
                                    <strong>5 minutos</strong><br>
                                    <small class="text-muted">Para criar</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-dollar-sign text-success me-3" style="font-size: 1.5rem;"></i>
                                <div class="text-start">
                                    <strong>R$ 29,90</strong><br>
                                    <small class="text-muted">Pagamento único</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-infinity text-warning me-3" style="font-size: 1.5rem;"></i>
                                <div class="text-start">
                                    <strong>Para sempre</strong><br>
                                    <small class="text-muted">Sem expiração</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('page.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-play me-2"></i>
                            Começar Criação
                        </button>
                    </form>
                    
                    <p class="text-muted mt-4 mb-0">
                        <i class="fas fa-shield-alt me-2"></i>
                        Seus dados estão seguros conosco
                    </p>
                </div>
            </div>
            
            <!-- Preview das etapas -->
            <div class="card mt-4 fade-in-up mb-4">
                <div class="card-body">
                    <h5 class="card-title text-center mb-4">
                        <i class="fas fa-list-ol me-2"></i>
                        Etapas da criação
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 rounded" style="background: rgba(99, 102, 241, 0.1);">
                                <div class="step me-3">1</div>
                                <div>
                                    <strong>Informações básicas</strong><br>
                                    <small class="text-muted">Título, descrição, versos biblícos, sessões extras</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 rounded" style="background: rgba(99, 102, 241, 0.1);">
                                <div class="step me-3">2</div>
                                <div>
                                    <strong>Escolher tema</strong><br>
                                    <small class="text-muted">Visual da página</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 rounded" style="background: rgba(99, 102, 241, 0.1);">
                                <div class="step me-3">3</div>
                                <div>
                                    <strong>Adicionar fotos</strong><br>
                                    <small class="text-muted">Suas melhores memórias</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 rounded" style="background: rgba(99, 102, 241, 0.1);">
                                <div class="step me-3">4</div>
                                <div>
                                    <strong>Música de fundo</strong><br>
                                    <small class="text-muted">Trilha sonora especial</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 rounded" style="background: rgba(99, 102, 241, 0.1);">
                                <div class="step me-3">5</div>
                                <div>
                                    <strong>Visualizar</strong><br>
                                    <small class="text-muted">Preview da página</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 rounded" style="background: rgba(99, 102, 241, 0.1);">
                                <div class="step me-3">6</div>
                                <div>
                                    <strong>Finalizar</strong><br>
                                    <small class="text-muted">Dados e pagamento</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

