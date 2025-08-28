@extends('layouts.app')

@section('title', 'Etapa 5 - Preview')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="step-indicator fade-in-up">
                <div class="step completed">1</div><div class="step-line completed"></div>
                <div class="step completed">2</div><div class="step-line completed"></div>
                <div class="step completed">3</div><div class="step-line completed"></div>
                <div class="step completed">4</div><div class="step-line completed"></div>
                <div class="step active">5</div><div class="step-line"></div>
                <div class="step">6</div>
            </div>
            
            <div class="progress mb-4 fade-in-up">
                <div class="progress-bar" style="width: 83.33%"></div>
            </div>
            
            <div class="card fade-in-up">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-eye text-primary" style="font-size: 3rem;"></i>
                        <h2 class="mt-3">Preview da Página</h2>
                        <p class="text-muted">Veja como sua página ficará</p>
                    </div>
                    
                    <!-- Preview da página -->
                    <div class="card border-0 shadow-lg mb-4" style="background: {{ $page->theme_colors['background'] ?? 'linear-gradient(135deg, #667eea, #764ba2)' }};">
                        <div class="card-body p-5 text-center" style="color: {{ $page->theme_colors['text'] ?? 'white' }};">
                            <h1 class="display-4 mb-3" style="color: {{ $page->theme_colors['primary'] ?? '#ff6b9d' }};">{{ $page->title }}</h1>
                            
                            @if($page->subtitle)
                                <h4 class="mb-4" style="color: {{ $page->theme_colors['secondary'] ?? '#c44569' }}; font-style: italic;">{{ $page->subtitle }}</h4>
                            @endif
                            
                            @if($page->description)
                                <p class="lead mb-4">{{ $page->description }}</p>
                            @endif
                            
                            @if($page->custom_text)
                                <div class="alert" style="background: rgba(255,255,255,0.2); border: none; color: inherit;">
                                    <i class="fas fa-quote-left me-2"></i>
                                    <em>{{ $page->custom_text }}</em>
                                </div>
                            @endif
                            
                            @if($page->images->count() > 0)
                                <div id="imageCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach($page->images as $index => $image)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <img src="{{ $image->getUrl() }}" class="d-block mx-auto" style="max-height: 300px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($page->images->count() > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon"></span>
                                    </button>
                                    @endif
                                </div>
                            @endif
                            
                            @if($page->custom_sections && count($page->custom_sections) > 0)
                                <div class="row mb-4">
                                    @foreach($page->custom_sections as $section)
                                        @if(isset($section['title']) && isset($section['content']))
                                        <div class="col-md-6 mb-3">
                                            <div class="card h-100" style="background: rgba(255,255,255,0.1); border: none;">
                                                <div class="card-body">
                                                    <h6 class="card-title" style="color: {{ $page->theme_colors['accent'] ?? '#f8b500' }};">{{ $section['title'] }}</h6>
                                                    <p class="card-text small">{{ $section['content'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                            
                            @if($page->bible_verse)
                                <div class="alert mb-4" style="background: rgba(255,255,255,0.15); border: none; color: inherit;">
                                    <i class="fas fa-book me-2"></i>
                                    <em>"{{ $page->bible_verse }}"</em>
                                    @if($page->bible_reference)
                                        <br><small>{{ $page->bible_reference }}</small>
                                    @endif
                                </div>
                            @endif
                            
                            @if($page->audio || $page->music_title)
                                <div class="d-flex align-items-center justify-content-center mb-4">
                                    <i class="fas fa-music me-3" style="font-size: 2rem; color: {{ $page->theme_colors['accent'] ?? '#f8b500' }};"></i>
                                    <div>
                                        <strong>{{ $page->music_title ?? 'Música Especial' }}</strong>
                                        @if($page->music_artist)
                                            <br><small>{{ $page->music_artist }}</small>
                                        @endif
                                    </div>
                                </div>
                                @if($page->audio)
                                    <audio controls class="w-100" style="max-width: 400px;">
                                        <source src="{{ $page->audio->getUrl() }}" type="{{ $page->audio->mime_type }}">
                                    </audio>
                                @endif
                            @endif
                            
                            @if($page->created_by)
                                <div class="mt-4">
                                    <small style="opacity: 0.8;">Por: {{ $page->created_by }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Esta é uma prévia de como sua página ficará após o pagamento.
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('page.step4', $page->uuid) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Voltar
                        </a>
                        <a href="{{ route('page.step6', $page->uuid) }}" class="btn btn-primary">
                            Finalizar<i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

