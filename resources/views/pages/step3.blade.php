@extends('layouts.app')

@section('title', 'Etapa 3 - Adicionar Imagens')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Indicador de progresso -->
            <div class="step-indicator fade-in-up">
                <div class="step completed">1</div>
                <div class="step-line completed"></div>
                <div class="step completed">2</div>
                <div class="step-line completed"></div>
                <div class="step active">3</div>
                <div class="step-line"></div>
                <div class="step">4</div>
                <div class="step-line"></div>
                <div class="step">5</div>
                <div class="step-line"></div>
                <div class="step">6</div>
            </div>
            
            <div class="progress mb-4 fade-in-up">
                <div class="progress-bar" style="width: 50%"></div>
            </div>
            
            <div class="card fade-in-up">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-images text-primary" style="font-size: 3rem;"></i>
                        <h2 class="mt-3">Adicionar Imagens</h2>
                        <p class="text-muted">Faça upload das suas fotos favoritas para criar um carrossel especial</p>
                    </div>
                    
                    <!-- Área de upload -->
                    <div class="upload-area mb-4" id="upload-area">
                        <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Arraste suas fotos aqui</h4>
                        <p class="text-muted mb-3">ou clique para selecionar</p>
                        <button type="button" class="btn btn-primary" id="select-files">
                            <i class="fas fa-folder-open me-2"></i>
                            Selecionar Fotos
                        </button>
                        <input type="file" id="file-input" multiple accept="image/*" style="display: none;">
                        
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Formatos aceitos: JPG, PNG, GIF | Tamanho máximo: 5MB por foto
                            </small>
                        </div>
                    </div>
                    
                    <!-- Loading -->
                    <div class="text-center loading" id="upload-loading">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Carregando...</span>
                        </div>
                        <p class="mt-2">Fazendo upload das imagens...</p>
                    </div>
                    
                    <!-- Galeria de imagens -->
                    <div id="image-gallery" class="row g-3 mb-4">
                        @foreach($page->images as $image)
                            <div class="col-md-4 col-lg-3 image-item" data-id="{{ $image->id }}">
                                <div class="image-preview">
                                    <img src="{{ $image->getUrl() }}" alt="{{ $image->original_name }}">
                                    <button type="button" class="delete-btn" onclick="deleteImage({{ $image->id }})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Contador de imagens -->
                    <div class="text-center mb-4">
                        <span class="badge bg-primary fs-6">
                            <span id="image-count">{{ $page->images->count() }}</span> imagens adicionadas
                        </span>
                    </div>
                    
                    <form action="{{ route('page.update_step3', $page->uuid) }}" method="POST">
                        @csrf
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('page.step2', $page->uuid) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Voltar
                            </a>
                            
                            <button type="submit" class="btn btn-primary">
                                Próximo
                                <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Dicas -->
            <div class="card mt-4 fade-in-up">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        Dicas para suas fotos
                    </h6>
                    <ul class="mb-0">
                        <li>Use fotos de boa qualidade e bem iluminadas</li>
                        <li>Adicione entre 3 a 10 imagens para um carrossel perfeito</li>
                        <li>Misture fotos individuais e em grupo</li>
                        <li>Escolha momentos especiais e marcantes</li>
                        <li>Você pode reordenar as fotos arrastando-as</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const uploadArea = $('#upload-area');
        const fileInput = $('#file-input');
        const gallery = $('#image-gallery');
        const imageCount = $('#image-count');
        const loading = $('#upload-loading');
        
        // Click para selecionar arquivos
        $('#select-files').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            fileInput.click();
        });
        
        $('#upload-area').on('click', function(e) {
            // Só abre o seletor se não clicou em um botão ou elemento específico
            if (!$(e.target).closest('.delete-btn, button, .image-preview').length) {
                e.preventDefault();
                e.stopPropagation();
                fileInput.click();
            }
        });
        
        // Drag and drop
        uploadArea.on('dragover', function(e) {
            e.preventDefault();
            $(this).addClass('dragover');
        });
        
        uploadArea.on('dragleave', function(e) {
            e.preventDefault();
            $(this).removeClass('dragover');
        });
        
        uploadArea.on('drop', function(e) {
            e.preventDefault();
            $(this).removeClass('dragover');
            
            const files = e.originalEvent.dataTransfer.files;
            handleFiles(files);
        });
        
        // Seleção de arquivos
        fileInput.on('change', function() {
            const files = this.files;
            handleFiles(files);
        });
        
        // Processar arquivos
        function handleFiles(files) {
            if (files.length === 0) return;
            
            loading.addClass('show');
            
            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    uploadImage(file);
                }
            });
        }
        
        // Upload de imagem
        function uploadImage(file) {
            const formData = new FormData();
            formData.append('image', file);
            
            $.ajax({
                url: `{{ route('upload.image', $page->uuid) }}`,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        addImageToGallery(response.upload, response.url);
                        updateImageCount();
                    }
                },
                error: function(xhr) {
                    const error = xhr.responseJSON?.message || 'Erro ao fazer upload da imagem';
                    showAlert('danger', error);
                },
                complete: function() {
                    loading.removeClass('show');
                }
            });
        }
        
        // Adicionar imagem à galeria
        function addImageToGallery(upload, url) {
            const imageHtml = `
                <div class="col-md-4 col-lg-3 image-item fade-in-up" data-id="${upload.id}">
                    <div class="image-preview">
                        <img src="${url}" alt="${upload.original_name}">
                        <button type="button" class="delete-btn" onclick="deleteImage(${upload.id})">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            
            gallery.append(imageHtml);
        }
        
        // Atualizar contador
        function updateImageCount() {
            const count = $('.image-item').length;
            imageCount.text(count);
        }
        
        // Tornar galeria ordenável
        if (typeof Sortable !== 'undefined') {
            new Sortable(gallery[0], {
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: function(evt) {
                    // Aqui você pode implementar a atualização da ordem no backend
                    console.log('Nova ordem:', evt.newIndex);
                }
            });
        }
    });
    
    // Deletar imagem
    function deleteImage(uploadId) {
        if (!confirm('Tem certeza que deseja remover esta imagem?')) {
            return;
        }
        
        $.ajax({
            url: `/upload/${uploadId}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $(`.image-item[data-id="${uploadId}"]`).fadeOut(300, function() {
                        $(this).remove();
                        updateImageCount();
                    });
                }
            },
            error: function() {
                showAlert('danger', 'Erro ao remover imagem');
            }
        });
    }
    
    function updateImageCount() {
        const count = $('.image-item').length;
        $('#image-count').text(count);
    }
</script>
@endpush

@push('styles')
<style>
    .sortable-ghost {
        opacity: 0.5;
    }
    
    .image-item {
        cursor: move;
    }
    
    .image-preview:hover .delete-btn {
        opacity: 1;
    }
</style>
@endpush

