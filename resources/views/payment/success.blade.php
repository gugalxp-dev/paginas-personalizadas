@extends("layouts.app")

@section("title", "Pagamento Confirmado!")

@section("content")
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card fade-in-up">
                <div class="card-body p-5 text-center">
                    <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                    <h1 class="text-success mt-4">Pagamento Confirmado!</h1>
                    <p class="lead text-muted mb-4">Sua página foi criada com sucesso</p>
                    
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h5>{{ $page->title }}</h5>
                            <p class="text-muted mb-3">{{ $page->description }}</p>
                            
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" value="{{ $page->getPublicUrl() }}" id="page-url" readonly>
                                <button class="btn btn-outline-primary" onclick="copyUrl()">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="{{ $page->getPublicUrl() }}" class="btn btn-primary" target="_blank">
                                    <i class="fas fa-external-link-alt me-2"></i>
                                    Ver Minha Página
                                </a>
                                <a href="{{ route("home") }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-plus me-2"></i>
                                    Criar Nova Página
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-envelope me-2"></i>
                        O link também foi enviado para <strong>{{ $page->user_email }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push("scripts")
<script>
function copyUrl() {
    const urlInput = document.getElementById("page-url");
    urlInput.select();
    document.execCommand("copy");
    
    showAlert("success", "Link copiado para a área de transferência!");
}
</script>
@endpush
@endsection
