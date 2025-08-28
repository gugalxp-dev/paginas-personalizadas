@extends('layouts.app')

@section('title', 'Etapa 2 - Escolher Tema')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Indicador de progresso -->
                <div class="step-indicator fade-in-up">
                    <div class="step completed">1</div>
                    <div class="step-line completed"></div>
                    <div class="step active">2</div>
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
                    <div class="progress-bar" style="width: 33.33%"></div>
                </div>

                <div class="card fade-in-up">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-palette text-primary" style="font-size: 3rem;"></i>
                            <h2 class="mt-3">Escolher Tema</h2>
                            <p class="text-muted">Selecione o visual que mais combina com sua página</p>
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

                        <form action="{{ route('page.update_step2', $page->uuid) }}" method="POST" id="theme-form">
                            @csrf

                            <div class="row g-4 mb-4">
                                @foreach ($themes as $key => $name)
                                    <div class="col-md-6 col-lg-4">
                                        <div class="theme-card {{ $page->theme === $key ? 'selected' : '' }}"
                                            data-theme="{{ $key }}">
                                            <input type="radio" name="theme" value="{{ $key }}"
                                                id="theme-{{ $key }}" {{ $page->theme === $key ? 'checked' : '' }}
                                                style="display: none;">

                                            <div class="theme-preview mb-3"
                                                style="height: 120px; border-radius: 10px; position: relative; overflow: hidden;">
                                                @switch($key)
                                                    @case('romantic')
                                                        <div
                                                            style="background: linear-gradient(135deg, #ff6b9d, #c44569); height: 100%; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-heart text-white" style="font-size: 2rem;"></i>
                                                        </div>
                                                    @break

                                                    @case('birthday')
                                                        <div
                                                            style="background: linear-gradient(135deg, #ffa726, #ff7043); height: 100%; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-birthday-cake text-white" style="font-size: 2rem;"></i>
                                                        </div>
                                                    @break

                                                    @case('wedding')
                                                        <div
                                                            style="background: linear-gradient(135deg, #e8eaf6, #c5cae9); height: 100%; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-rings-wedding text-primary"
                                                                style="font-size: 2rem;"></i>
                                                        </div>
                                                    @break

                                                    @case('memorial')
                                                        <div
                                                            style="background: linear-gradient(135deg, #90a4ae, #607d8b); height: 100%; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-dove text-white" style="font-size: 2rem;"></i>
                                                        </div>
                                                    @break

                                                    @case('celebration')
                                                        <div
                                                            style="background: linear-gradient(135deg, #42a5f5, #1e88e5); height: 100%; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-star text-white" style="font-size: 2rem;"></i>
                                                        </div>
                                                    @break

                                                    @default
                                                        <div
                                                            style="background: linear-gradient(135deg, #667eea, #764ba2); height: 100%; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-magic text-white" style="font-size: 2rem;"></i>
                                                        </div>
                                                @endswitch
                                            </div>

                                            <h5 class="text-center mb-2">{{ $name }}</h5>

                                            <div class="text-center">
                                                @switch($key)
                                                    @case('romantic')
                                                        <small class="text-muted">Perfeito para declarações de amor</small>
                                                    @break

                                                    @case('birthday')
                                                        <small class="text-muted">Ideal para aniversários e comemorações</small>
                                                    @break

                                                    @case('wedding')
                                                        <small class="text-muted">Elegante para casamentos</small>
                                                    @break

                                                    @case('memorial')
                                                        <small class="text-muted">Respeitoso para homenagens</small>
                                                    @break

                                                    @case('celebration')
                                                        <small class="text-muted">Vibrante para celebrações</small>
                                                    @break

                                                    @default
                                                        <small class="text-muted">Versátil para qualquer ocasião</small>
                                                @endswitch
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Preview do tema selecionado -->
                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-eye me-2"></i>
                                        Preview do Tema
                                    </h6>
                                    <div id="theme-preview" class="p-4 rounded text-center" style="min-height: 100px;">
                                        <h4 id="preview-title">{{ $page->title }}</h4>
                                        <p id="preview-description">{{ $page->description }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('page.step1', $page->uuid) }}" class="btn btn-outline-secondary">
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
            // Seleção de tema
            $('.theme-card').on('click', function() {
                $('.theme-card').removeClass('selected');
                $(this).addClass('selected');

                const theme = $(this).data('theme');
                $(`#theme-${theme}`).prop('checked', true);

                updateThemePreview(theme);
            });

            // Atualizar preview do tema
            function updateThemePreview(theme) {
                const preview = $('#theme-preview');
                const title = $('#preview-title');
                const description = $('#preview-description');

                // Reset classes
                preview.removeClass();
                preview.addClass('p-4 rounded text-center');

                switch (theme) {
                    case 'romantic':
                        preview.css('background', 'linear-gradient(135deg, #ff6b9d, #c44569)');
                        title.css('color', 'white');
                        description.css('color', 'rgba(255,255,255,0.8)');
                        break;
                    case 'birthday':
                        preview.css('background', 'linear-gradient(135deg, #ffa726, #ff7043)');
                        title.css('color', 'white');
                        description.css('color', 'rgba(255,255,255,0.8)');
                        break;
                    case 'wedding':
                        preview.css('background', 'linear-gradient(135deg, #e8eaf6, #c5cae9)');
                        title.css('color', '#3f51b5');
                        description.css('color', '#666');
                        break;
                    case 'memorial':
                        preview.css('background', 'linear-gradient(135deg, #90a4ae, #607d8b)');
                        title.css('color', 'white');
                        description.css('color', 'rgba(255,255,255,0.8)');
                        break;
                    case 'celebration':
                        preview.css('background', 'linear-gradient(135deg, #42a5f5, #1e88e5)');
                        title.css('color', 'white');
                        description.css('color', 'rgba(255,255,255,0.8)');
                        break;
                    default:
                        preview.css('background', 'linear-gradient(135deg, #667eea, #764ba2)');
                        title.css('color', 'white');
                        description.css('color', 'rgba(255,255,255,0.8)');
                }
            }

            // Inicializar preview com tema atual
            const currentTheme = $('input[name="theme"]:checked').val() || 'default';
            updateThemePreview(currentTheme);

            // Hover effects
            $('.theme-card').hover(
                function() {
                    if (!$(this).hasClass('selected')) {
                        $(this).css('transform', 'translateY(-5px)');
                    }
                },
                function() {
                    if (!$(this).hasClass('selected')) {
                        $(this).css('transform', 'translateY(0)');
                    }
                }
            );
        });
    </script>
@endpush
