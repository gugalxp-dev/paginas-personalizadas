@extends('layouts.app')

@section('title', 'Recuperar Página')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card fade-in-up">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-search text-primary" style="font-size: 3rem;"></i>
                        <h2 class="mt-3">Recuperar Página</h2>
                        <p class="text-muted">Digite seu e-mail para receber o link da sua página</p>
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <form action="{{ route('public.send_recovery') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>
                                E-mail usado na criação
                            </label>
                            <input type="email" 
                                   class="form-control form-control-lg" 
                                   id="email" 
                                   name="email" 
                                   placeholder="seu@email.com"
                                   required>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>
                                Enviar Links
                            </button>
                        </div>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}" class="text-muted">
                            <i class="fas fa-arrow-left me-2"></i>
                            Voltar ao início
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4 fade-in-up">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-question-circle text-info me-2"></i>
                        Como funciona?
                    </h6>
                    <ul class="mb-0">
                        <li>Digite o e-mail que você usou ao criar a página</li>
                        <li>Enviaremos todos os links das suas páginas pagas</li>
                        <li>Verifique sua caixa de entrada e spam</li>
                        <li>Os links não expiram nunca</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

