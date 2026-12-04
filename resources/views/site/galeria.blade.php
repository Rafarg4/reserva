@extends('site.layouts.app')

@section('title', content('gal.portada_titulo', 'Galería').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('gal.portada_subtitulo'))

@php
    $videos = array_values(array_filter([
        ['title' => 'gal.video1_titulo', 'video' => 'gal.video1', 'poster' => 'gal.video1_portada'],
        ['title' => 'gal.video2_titulo', 'video' => 'gal.video2', 'poster' => 'gal.video2_portada'],
    ], fn ($v) => content($v['video']) || edit_mode()));

    // Galerías de cada proyecto (se actualizan solas al editar esas páginas)
    $projectGalleries = array_values(array_filter([
        ['name' => 'Country Club · Club House', 'key' => 'cc.clubhouse_galeria', 'url' => route('country-club').'#club-house', 'icon' => 'trees', 'tone' => 'forest'],
        ['name' => 'Country Club · Jardín Japonés', 'key' => 'cc.jardin_galeria', 'url' => route('country-club').'#jardin', 'icon' => 'leaf', 'tone' => 'forest'],
        ['name' => 'La Cumbre Resort Hotel', 'key' => 'lc.galeria', 'url' => route('la-cumbre').'#galeria', 'icon' => 'mountain', 'tone' => 'petrol'],
        ['name' => 'Parque Acuático', 'key' => 'pa.galeria', 'url' => route('parque-acuatico').'#galeria', 'icon' => 'waves', 'tone' => 'aqua'],
        ['name' => 'Complejo turístico', 'key' => 'cc.complejo_galeria', 'url' => route('country-club').'#beneficios', 'icon' => 'map-pin', 'tone' => 'sand'],
    ], fn ($g) => count(content_gallery($g['key'])) > 0));
@endphp

@section('content')
    @include('site.partials.page-hero', ['prefix' => 'gal'])

    {{-- ═══════════════ FOTOS ═══════════════ --}}
    <section class="section section-tight" id="fotos">
        <div class="container">
            <header class="section-head reveal">
                <span class="eyebrow">Fotos</span>
                <h2 {{ editable('gal.fotos_titulo') }}>{{ content('gal.fotos_titulo') }}</h2>
                @if (content('gal.fotos_texto'))<p {{ editable('gal.fotos_texto') }}>{{ content('gal.fotos_texto') }}</p>@endif
            </header>
            <x-site.gallery key="gal.fotos" variant="grid" :alt="content('gal.fotos_titulo')" class="reveal" />
        </div>
    </section>

    {{-- ═══════════════ VIDEOS ═══════════════ --}}
    @if ($videos)
        <section class="section section-sand" id="videos">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow">Videos</span>
                    <h2 {{ editable('gal.videos_titulo') }}>{{ content('gal.videos_titulo') }}</h2>
                </header>
                <div class="video-grid">
                    @foreach ($videos as $v)
                        <figure class="video-card reveal">
                            <div class="video-frame">
                                @if (content($v['video']))
                                    <video controls preload="none" playsinline data-video-for="{{ $v['video'] }}" @if (content($v['poster'])) poster="{{ content($v['poster']) }}" @endif>
                                        <source src="{{ content($v['video']) }}" type="video/mp4">
                                    </video>
                                    <button type="button" class="video-play" aria-label="Reproducir"><x-admin.icon name="play" :size="28" /></button>
                                @endif
                                @if (edit_mode())
                                    <div class="ie-floating ie-floating-group">
                                        <button type="button" class="ie-btn" {{ editable($v['video']) }}><x-admin.icon name="video" :size="15" /> Cambiar video</button>
                                        <button type="button" class="ie-btn" {{ editable($v['poster']) }}><x-admin.icon name="image" :size="15" /> Miniatura</button>
                                    </div>
                                @endif
                            </div>
                            <figcaption {{ editable($v['title']) }}>{{ content($v['title']) }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ═══════════════ GALERÍAS POR PROYECTO ═══════════════ --}}
    @if ($projectGalleries)
        <section class="section" id="proyectos">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow">Proyectos</span>
                    <h2 {{ editable('gal.proyectos_titulo') }}>{{ content('gal.proyectos_titulo') }}</h2>
                </header>
                <div class="album-grid">
                    @foreach ($projectGalleries as $album)
                        @php($images = content_gallery($album['key']))
                        <a href="{{ $album['url'] }}" class="album-card album-{{ $album['tone'] }} reveal">
                            <span class="album-cover">
                                <img src="{{ $images[0]['url'] }}" alt="{{ $album['name'] }}" loading="lazy">
                                @if (isset($images[1]))<img src="{{ $images[1]['url'] }}" alt="" loading="lazy">@endif
                            </span>
                            <span class="album-info">
                                <span class="album-icon"><x-admin.icon :name="$album['icon']" :size="18" /></span>
                                <span>
                                    <strong>{{ $album['name'] }}</strong>
                                    <small>{{ count($images) }} {{ count($images) === 1 ? 'foto' : 'fotos' }}</small>
                                </span>
                                <x-admin.icon name="arrow-right" :size="18" class="album-go" />
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.partials.contact')
@endsection
