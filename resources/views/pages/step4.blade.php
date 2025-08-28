@extends('layouts.app')

@section('title', 'Etapa 4 - Música de Fundo')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="step-indicator fade-in-up">
                    <div class="step completed">1</div>
                    <div class="step-line completed"></div>
                    <div class="step completed">2</div>
                    <div class="step-line completed"></div>
                    <div class="step completed">3</div>
                    <div class="step-line completed"></div>
                    <div class="step active">4</div>
                    <div class="step-line"></div>
                    <div class="step">5</div>
                    <div class="step-line"></div>
                    <div class="step">6</div>
                </div>

                <div class="progress mb-4 fade-in-up">
                    <div class="progress-bar" style="width: 66.66%"></div>
                </div>

                <div class="card fade-in-up">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-music text-primary" style="font-size: 3rem;"></i>
                            <h2 class="mt-3">Música de Fundo</h2>
                            <p class="text-muted">Adicione uma trilha sonora especial à sua página</p>
                        </div>

                        <div class="upload-area mb-4" id="audio-upload-area">
                            <i class="fas fa-file-audio text-primary" style="font-size: 3rem;"></i>
                            <h4 class="mt-3">Adicionar Música</h4>
                            <p class="text-muted mb-3">Clique para selecionar um arquivo de áudio</p>
                            <button type="button" class="btn btn-primary" id="select-audio">
                                <i class="fas fa-upload me-2"></i>
                                Selecionar Música
                            </button>
                            <input type="file" id="audio-input" accept="audio/*" style="display: none;">
                            <div class="mt-3">
                                <small class="text-muted">Formatos: MP3, WAV, OGG | Máximo: 10MB</small>
                            </div>
                        </div>

                        <!-- Informações da música -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="music_title" class="form-label fw-bold">
                                    <i class="fas fa-music me-2"></i>
                                    Título da Música (Opcional)
                                </label>
                                <input type="text" class="form-control" id="music_title" name="music_title"
                                    value="{{ old('music_title', $page->music_title) }}" placeholder="Ex: Nossa Canção Especial"
                                    maxlength="255">
                            </div>
                            <div class="col-md-6">
                                <label for="music_artist" class="form-label fw-bold">
                                    <i class="fas fa-microphone me-2"></i>
                                    Artista (Opcional)
                                </label>
                                <input type="text" class="form-control" id="music_artist" name="music_artist"
                                    value="{{ old('music_artist', $page->music_artist) }}" placeholder="Ex: Nome do Artista"
                                    maxlength="255">
                            </div>
                        </div>

                        <!-- URL da música alternativa -->
                        <div class="mb-4">
                            <label for="music_url" class="form-label fw-bold">
                                <i class="fas fa-link me-2"></i>
                                URL da Música (Alternativa ao upload)
                            </label>
                            <input type="url" class="form-control" id="music_url" name="music_url"
                                value="{{ old('music_url', $page->music_url) }}" placeholder="https://exemplo.com/musica.mp3">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Cole o link direto para um arquivo de áudio online
                            </div>
                        </div>

                        @if ($page->audio)
                            <div class="card bg-light mb-4" id="current-audio">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-music text-primary me-3" style="font-size: 2rem;"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $page->audio->original_name }}</h6>
                                            <small class="text-muted">{{ $page->audio->getFormattedSize() }}</small>
                                        </div>
                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                            onclick="deleteAudio({{ $page->audio->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <audio controls class="w-100 mt-3">
                                        <source src="{{ $page->audio->getUrl() }}" type="{{ $page->audio->mime_type }}">
                                    </audio>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('page.update_step4', $page->uuid) }}" method="POST">
                            @csrf
                            <input type="hidden" name="music_title" id="hidden_music_title" value="{{ old('music_title', $page->music_title) }}">
                            <input type="hidden" name="music_artist" id="hidden_music_artist" value="{{ old('music_artist', $page->music_artist) }}">
                            <input type="hidden" name="music_url" id="hidden_music_url" value="{{ old('music_url', $page->music_url) }}">
                            
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('page.step3', $page->uuid) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Voltar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Próximo<i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Sincronizar campos com hidden inputs
                $('#music_title').on('input', function() {
                    $('#hidden_music_title').val($(this).val());
                });
                
                $('#music_artist').on('input', function() {
                    $('#hidden_music_artist').val($(this).val());
                });
                
                $('#music_url').on('input', function() {
                    $('#hidden_music_url').val($(this).val());
                });
                
                // Click para selecionar arquivos de áudio
                $("#select-audio").on("click", function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $("#audio-input").click();
                });
                
                $("#audio-upload-area").on("click", function(e) {
                    // Só abre o seletor se não clicou em um botão específico
                    if (!$(e.target).closest('button, input').length) {
                        e.preventDefault();
                        e.stopPropagation();
                        $("#audio-input").click();
                    }
                });

                $("#audio-input").on("change", function() {
                    const file = this.files[0];
                    if (!file) return;

                    // Mostrar loading
                    const loadingHtml = `
                        <div class="text-center" id="audio-loading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Carregando...</span>
                            </div>
                            <p class="mt-2">Fazendo upload do áudio...</p>
                        </div>
                    `;
                    $("#audio-upload-area").after(loadingHtml);

                    const formData = new FormData();
                    formData.append("audio", file);

                    $.ajax({
                        url: `{{ route('upload.audio', $page->uuid) }}`,
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                location.reload();
                            } else {
                                alert("Erro ao fazer upload do áudio");
                            }
                        },
                        error: function(xhr) {
                            const error = xhr.responseJSON?.message || 'Erro ao fazer upload do áudio';
                            alert(error);
                        },
                        complete: function() {
                            $("#audio-loading").remove();
                        }
                    });
                });

                function deleteAudio(id) {
                    if (confirm("Remover música?")) {
                        $.ajax({
                            url: `/upload/${id}`,
                            type: "DELETE",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    location.reload();
                                }
                            },
                            error: function() {
                                alert("Erro ao remover áudio");
                            }
                        });
                    }
                }
                
                // Tornar a função deleteAudio global
                window.deleteAudio = deleteAudio;
            });
        </script>
    @endpush

@endsection
