@extends('layouts.app')

@section('title', 'Etapa 1 - Informações Básicas')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Indicador de progresso -->
                <div class="step-indicator fade-in-up">
                    <div class="step active">1</div>
                    <div class="step-line"></div>
                    <div class="step">2</div>
                    <div class="step-line"></div>
                    <div class="step">3</div>
                    <div class="step-line"></div>
                    <div class="step">4</div>
                    <div class="step-line"></div>
                    <div class="step">5</div>
                    <div class="step-line"></div>
                    <div class="step">6</div>
                </div>

                <div class="progress mb-4 fade-in-up">
                    <div class="progress-bar" style="width: 16.66%"></div>
                </div>
                <!-- Dicas -->
                <div class="card mt-4 mb-4 fade-in-up">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            Dicas para um bom título
                        </h6>
                        <ul class="mb-0">
                            <li>Use o nome da pessoa homenageada</li>
                            <li>Mencione a ocasião (aniversário, casamento, etc.)</li>
                            <li>Seja carinhoso e pessoal</li>
                            <li>Mantenha entre 3 a 8 palavras</li>
                        </ul>
                    </div>
                </div>
                <div class="card fade-in-up mb-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-edit text-primary" style="font-size: 3rem;"></i>
                            <h2 class="mt-3">Informações Básicas</h2>
                            <p class="text-muted">Vamos começar com o título e descrição da sua página</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('page.update_step1', $page->uuid) }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label for="title" class="form-label fw-bold">
                                    <i class="fas fa-heading me-2"></i>
                                    Título da Página *
                                </label>
                                <input type="text" class="form-control form-control-lg" id="title" name="title"
                                    value="{{ old('title', $page->title) }}" placeholder="Ex: Feliz Aniversário Maria!"
                                    maxlength="255" required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Este será o título principal da sua página
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="subtitle" class="form-label fw-bold">
                                    <i class="fas fa-text-height me-2"></i>
                                    Subtítulo (Opcional)
                                </label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle"
                                    value="{{ old('subtitle', $page->subtitle) }}" placeholder="Ex: Uma pessoa muito especial"
                                    maxlength="255">
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Um subtítulo complementar que aparecerá abaixo do título
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">
                                    <i class="fas fa-align-left me-2"></i>
                                    Descrição (Opcional)
                                </label>
                                <textarea class="form-control" id="description" name="description" rows="4"
                                    placeholder="Ex: Uma homenagem especial para celebrar seus 30 anos de vida..." maxlength="1000">{{ old('description', $page->description) }}</textarea>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Uma mensagem especial que aparecerá na sua página
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="custom_text" class="form-label fw-bold">
                                    <i class="fas fa-quote-right me-2"></i>
                                    Texto Personalizado (Opcional)
                                </label>
                                <textarea class="form-control" id="custom_text" name="custom_text" rows="4"
                                    placeholder="Ex: Uma mensagem especial, dedicatória ou frase marcante..." maxlength="1000">{{ old('custom_text', $page->custom_text) }}</textarea>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Um texto especial que será destacado na página
                                </div>
                            </div>

                            <!-- Versículo Bíblico -->
                            <div class="mb-4">
                                <label for="bible_verse" class="form-label fw-bold">
                                    <i class="fas fa-book me-2"></i>
                                    Versículo Bíblico (Opcional)
                                </label>
                                <textarea class="form-control" id="bible_verse" name="bible_verse" rows="3"
                                    placeholder="Ex: O amor é paciente, o amor é bondoso..." maxlength="500">{{ old('bible_verse', $page->bible_verse) }}</textarea>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Adicione um versículo especial relacionado ao tema da página
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="bible_reference" class="form-label fw-bold">
                                    <i class="fas fa-bookmark me-2"></i>
                                    Referência Bíblica (Opcional)
                                </label>
                                <input type="text" class="form-control" id="bible_reference" name="bible_reference"
                                    value="{{ old('bible_reference', $page->bible_reference) }}"
                                    placeholder="Ex: 1 Coríntios 13:4" maxlength="100">
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Referência do versículo (livro, capítulo e versículo)
                                </div>
                            </div>

                            <!-- Seções Personalizáveis -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-plus-circle me-2"></i>
                                    Seções Personalizáveis
                                </label>
                                <div class="card">
                                    <div class="card-body">
                                        <div id="custom-sections">
                                            @if (old('custom_sections', $page->custom_sections))
                                                @foreach (old('custom_sections', $page->custom_sections) as $index => $section)
                                                    <div class="custom-section mb-3" data-index="{{ $index }}">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <input type="text" class="form-control"
                                                                    name="custom_sections[{{ $index }}][title]"
                                                                    placeholder="Título da seção"
                                                                    value="{{ $section['title'] ?? '' }}" maxlength="100">
                                                            </div>
                                                            <div class="col-md-7">
                                                                <textarea class="form-control" name="custom_sections[{{ $index }}][content]" placeholder="Conteúdo da seção"
                                                                    rows="2" maxlength="500">{{ $section['content'] ?? '' }}</textarea>
                                                            </div>
                                                            <div class="col-md-1">
                                                                <button type="button"
                                                                    class="btn btn-outline-danger btn-sm remove-section">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-section">
                                            <i class="fas fa-plus me-2"></i>
                                            Adicionar Seção
                                        </button>
                                        <div class="form-text mt-2">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Crie até 4 seções personalizadas para sua página (ex: "Nossa História",
                                            "Momentos Especiais", etc.)
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Preview -->
                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-eye me-2"></i>
                                        Preview
                                    </h6>
                                    <div class="preview-content">
                                        <h4 id="preview-title" class="text-primary">
                                            {{ $page->title ?: 'Título da sua página' }}</h4>
                                        <h6 id="preview-subtitle" class="text-muted mb-3" style="{{ $page->subtitle ? '' : 'display: none;' }}">
                                            {{ $page->subtitle ?: '' }}</h6>
                                        <p id="preview-description" class="text-muted">
                                            {{ $page->description ?: 'Descrição aparecerá aqui...' }}</p>
                                        <div id="preview-custom-text" class="alert alert-info" style="{{ $page->custom_text ? '' : 'display: none;' }}">
                                            <i class="fas fa-quote-left me-2"></i>
                                            <em>{{ $page->custom_text ?: '' }}</em>
                                        </div>
                                        @if($page->bible_verse)
                                        <div class="alert alert-success">
                                            <i class="fas fa-book me-2"></i>
                                            <em>"{{ $page->bible_verse }}"</em>
                                            @if($page->bible_reference)
                                                <br><small>{{ $page->bible_reference }}</small>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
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
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let sectionIndex = {{ count(old('custom_sections', $page->custom_sections ?? [])) }};

            // Preview em tempo real
            $('#title').on('input', function() {
                const title = $(this).val() || 'Título da sua página';
                $('#preview-title').text(title);
            });

            $('#subtitle').on('input', function() {
                const subtitle = $(this).val();
                if (subtitle) {
                    $('#preview-subtitle').text(subtitle).show();
                } else {
                    $('#preview-subtitle').hide();
                }
            });

            $('#description').on('input', function() {
                const description = $(this).val() || 'Descrição aparecerá aqui...';
                $('#preview-description').text(description);
            });

            $('#custom_text').on('input', function() {
                const customText = $(this).val();
                console.log(customText)
                if (customText) {
                    $('#preview-custom-text em').text(customText);
                    $('#preview-custom-text').show();
                } else {
                    $('#preview-custom-text').hide();
                }
            });

            // Adicionar nova seção
            $('#add-section').on('click', function() {
                if ($('.custom-section').length >= 4) {
                    alert('Máximo de 4 seções personalizadas permitidas.');
                    return;
                }

                const sectionHtml = `
                    <div class="custom-section mb-3" data-index="${sectionIndex}">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" class="form-control" 
                                    name="custom_sections[${sectionIndex}][title]" 
                                    placeholder="Título da seção" maxlength="100">
                            </div>
                            <div class="col-md-7">
                                <textarea class="form-control" 
                                    name="custom_sections[${sectionIndex}][content]" 
                                    placeholder="Conteúdo da seção" 
                                    rows="2" maxlength="500"></textarea>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-section">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                $('#custom-sections').append(sectionHtml);
                sectionIndex++;
            });

            // Remover seção
            $(document).on('click', '.remove-section', function() {
                $(this).closest('.custom-section').remove();
            });

            // Contador de caracteres
            $('#title').on('input', function() {
                const maxLength = 255;
                const currentLength = $(this).val().length;
                const remaining = maxLength - currentLength;

                if (!$('#title-counter').length) {
                    $(this).after(`<div id="title-counter" class="form-text text-end"></div>`);
                }

                $('#title-counter').text(`${currentLength}/${maxLength} caracteres`);

                if (remaining < 20) {
                    $('#title-counter').addClass('text-warning');
                } else {
                    $('#title-counter').removeClass('text-warning');
                }
            });

            $('#description').on('input', function() {
                const maxLength = 1000;
                const currentLength = $(this).val().length;
                const remaining = maxLength - currentLength;

                if (!$('#description-counter').length) {
                    $(this).after(`<div id="description-counter" class="form-text text-end"></div>`);
                }

                $('#description-counter').text(`${currentLength}/${maxLength} caracteres`);

                if (remaining < 50) {
                    $('#description-counter').addClass('text-warning');
                } else {
                    $('#description-counter').removeClass('text-warning');
                }
            });

            // Sugestões de versículos baseadas no tema
            const bibleSuggestions = {
                'romantic': [{
                        verse: 'O amor é paciente, o amor é bondoso. Não inveja, não se vangloria, não se orgulha.',
                        ref: '1 Coríntios 13:4'
                    },
                    {
                        verse: 'Ponha-me como um selo sobre o seu coração; como um selo sobre o seu braço; pois o amor é tão forte quanto a morte.',
                        ref: 'Cânticos 8:6'
                    }
                ],
                'birthday': [{
                        verse: 'Ensina-nos a contar os nossos dias para que o nosso coração alcance sabedoria.',
                        ref: 'Salmos 90:12'
                    },
                    {
                        verse: 'O Senhor te abençoe e te guarde; o Senhor faça resplandecer o seu rosto sobre ti.',
                        ref: 'Números 6:24-25'
                    }
                ],
                'wedding': [{
                        verse: 'Portanto, o que Deus uniu, ninguém separe.',
                        ref: 'Marcos 10:9'
                    },
                    {
                        verse: 'É melhor serem dois do que um, porque maior é a recompensa do trabalho de ambos.',
                        ref: 'Eclesiastes 4:9'
                    }
                ],
                'family': [{
                        verse: 'Instrua a criança segundo os objetivos que você tem para ela, e mesmo com o passar dos anos não se desviará deles.',
                        ref: 'Provérbios 22:6'
                    },
                    {
                        verse: 'Mas, se alguém não tem cuidado dos seus e principalmente dos da sua família, negou a fé.',
                        ref: '1 Timóteo 5:8'
                    }
                ]
            };

            // Adicionar botão de sugestões
            $('#bible_verse').after(`
                <div class="mt-2">
                    <button type="button" class="btn btn-outline-info btn-sm" id="suggest-verse">
                        <i class="fas fa-lightbulb me-1"></i>
                        Ver Sugestões
                    </button>
                </div>
            `);

            $('#suggest-verse').on('click', function() {
                const suggestions = Object.values(bibleSuggestions).flat();
                const randomSuggestion = suggestions[Math.floor(Math.random() * suggestions.length)];

                $('#bible_verse').val(randomSuggestion.verse);
                $('#bible_reference').val(randomSuggestion.ref);
            });

            // Trigger inicial para contadores
            $('#title').trigger('input');
            $('#description').trigger('input');
        });
    </script>
@endpush
