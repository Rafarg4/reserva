@extends('site.layouts.app')

@section('title', content('cc.portada_titulo', 'Reserva Country Club').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('cc.portada_subtitulo'))

@php
    $serviceIcons = ['droplet', 'zap', 'wifi', 'recycle', 'shield-check', 'navigation'];
    $amenityIcons = ['trophy', 'leaf', 'mountain', 'building', 'flame', 'sparkles'];
    $benefitIcons = ['map-pin', 'utensils', 'mountain', 'key', 'heart', 'sparkles'];

    // Bloques con imagen y texto alternados
    $blocks = [
        ['title' => 'cc.intro_titulo', 'text' => 'cc.intro_texto', 'image' => 'cc.intro_imagen', 'list' => null, 'icon' => 'trees'],
        ['title' => 'cc.socios_titulo', 'text' => 'cc.socios_texto', 'image' => 'cc.socios_imagen', 'list' => null, 'icon' => 'key'],
        ['title' => 'cc.servicios_titulo', 'text' => 'cc.servicios_texto', 'image' => 'cc.servicios_imagen', 'list' => 'cc.servicios_lista', 'icon' => 'shield-check'],
    ];
@endphp

@section('content')
    {{-- ═══════════════ PORTADA ═══════════════ --}}
    <section class="page-hero">
        @if (content('cc.portada_imagen'))
            <img class="page-hero-img" src="{{ content('cc.portada_imagen') }}" alt="" {{ editable('cc.portada_imagen') }}>
        @endif
        <div class="page-hero-overlay"></div>
        <div class="container page-hero-content">
            <nav class="breadcrumb" aria-label="Ruta">
                <a href="{{ route('home') }}">Inicio</a>
                <x-admin.icon name="chevron-right" :size="14" />
                <span>{{ content('cc.portada_titulo', 'Reserva Country Club') }}</span>
            </nav>
            @if (content('cc.portada_etiqueta'))
                <span class="eyebrow eyebrow-light"><span {{ editable('cc.portada_etiqueta') }}>{{ content('cc.portada_etiqueta') }}</span></span>
            @endif
            <h1 class="page-title" {{ editable('cc.portada_titulo') }}>{{ content('cc.portada_titulo', 'Reserva Country Club') }}</h1>
            @if (content('cc.portada_subtitulo'))
                <p class="page-subtitle" {{ editable('cc.portada_subtitulo') }}>{{ content('cc.portada_subtitulo') }}</p>
            @endif
        </div>
    </section>

    {{-- Navegación interna de la página --}}
    <nav class="page-tabs" aria-label="Secciones">
        <div class="container page-tabs-inner">
            <a href="#presentacion"><x-admin.icon name="trees" :size="16" /> El country</a>
            <a href="#amenities"><x-admin.icon name="trophy" :size="16" /> Amenities</a>
            <a href="#club-house"><x-admin.icon name="building" :size="16" /> Club House</a>
            <a href="#beneficios"><x-admin.icon name="sparkles" :size="16" /> Beneficios</a>
            <a href="#reglamento"><x-admin.icon name="file-text" :size="16" /> Reglamento</a>
            <a href="#contacto"><x-admin.icon name="mail" :size="16" /> Contacto</a>
        </div>
    </nav>

    {{-- ═══════════════ PRESENTACIÓN ═══════════════ --}}
    <section class="section section-tight" id="presentacion">
        <div class="container">
            @if (content('cc.presentacion_imagen'))
                <figure class="showcase reveal">
                    <img src="{{ content('cc.presentacion_imagen') }}" alt="La Reserva Country Club Residencial" {{ editable('cc.presentacion_imagen') }}>
                </figure>
            @endif

            @foreach ($blocks as $block)
                <article @class(['split', 'is-reversed' => $loop->even, 'reveal'])>
                    <div class="split-media">
                        @if (content($block['image']))
                            <img src="{{ content($block['image']) }}" alt="{{ content($block['title']) }}" loading="lazy" {{ editable($block['image']) }}>
                        @endif
                    </div>
                    <div class="split-body">
                        <span class="split-icon"><x-admin.icon :name="$block['icon']" :size="22" /></span>
                        <h2 {{ editable($block['title']) }}>{{ content($block['title']) }}</h2>
                        <p {{ editable($block['text']) }}>{{ content($block['text']) }}</p>

                        @if ($block['list'] && content_lines($block['list']))
                            <ul class="service-grid" {{ editable($block['list'], modal: true) }}>
                                @foreach (content_lines($block['list']) as $i => $item)
                                    <li><span class="hl-icon"><x-admin.icon :name="$serviceIcons[$i % count($serviceIcons)]" :size="18" /></span> {{ $item }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ═══════════════ JARDÍN JAPONÉS ═══════════════ --}}
    <section class="section section-sand" id="jardin">
        <div class="container">
            <header class="section-head reveal">
                <span class="eyebrow">Galería</span>
                <h2 {{ editable('cc.jardin_titulo') }}>{{ content('cc.jardin_titulo') }}</h2>
                @if (content('cc.jardin_texto'))<p {{ editable('cc.jardin_texto') }}>{{ content('cc.jardin_texto') }}</p>@endif
            </header>
            <x-site.gallery key="cc.jardin_galeria" :alt="content('cc.jardin_titulo')" class="reveal" />
        </div>
    </section>

    {{-- ═══════════════ AMENITIES ═══════════════ --}}
    <section class="section section-dark" id="amenities">
        <div class="container">
            <header class="section-head reveal">
                <span class="eyebrow eyebrow-light">Amenities</span>
                <h2 {{ editable('cc.amenities_titulo') }}>{{ content('cc.amenities_titulo') }}</h2>
                @if (content('cc.amenities_texto'))<p {{ editable('cc.amenities_texto') }}>{{ content('cc.amenities_texto') }}</p>@endif
            </header>

            <ul class="amenity-grid reveal" {{ editable('cc.amenities_lista', modal: true) }}>
                @foreach (content_lines('cc.amenities_lista') as $i => $item)
                    <li class="amenity-card">
                        <span class="amenity-icon"><x-admin.icon :name="$amenityIcons[$i % count($amenityIcons)]" :size="22" /></span>
                        <p>{{ $item }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ═══════════════ CLUB HOUSE ═══════════════ --}}
    <section class="section" id="club-house">
        <div class="container">
            <header class="section-head reveal">
                <span class="eyebrow">Galería</span>
                <h2 {{ editable('cc.clubhouse_titulo') }}>{{ content('cc.clubhouse_titulo') }}</h2>
                @if (content('cc.clubhouse_texto'))<p {{ editable('cc.clubhouse_texto') }}>{{ content('cc.clubhouse_texto') }}</p>@endif
            </header>
            <x-site.gallery key="cc.clubhouse_galeria" :alt="content('cc.clubhouse_titulo')" class="reveal" />
        </div>
    </section>

    {{-- ═══════════════ BENEFICIOS ADICIONALES ═══════════════ --}}
    <section class="section section-sand" id="beneficios">
        <div class="container">
            <header class="section-head reveal">
                <span class="eyebrow">Para socios</span>
                <h2 {{ editable('cc.beneficios_titulo') }}>{{ content('cc.beneficios_titulo') }}</h2>
            </header>

            <ol class="benefit-list reveal" {{ editable('cc.beneficios_lista', modal: true) }}>
                @foreach (content_lines('cc.beneficios_lista') as $i => $item)
                    <li class="benefit-card">
                        <span class="benefit-icon"><x-admin.icon :name="$benefitIcons[$i % count($benefitIcons)]" :size="20" /></span>
                        <p>{{ $item }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="subsection reveal">
                <h3 class="subsection-title" {{ editable('cc.complejo_titulo') }}>{{ content('cc.complejo_titulo') }}</h3>
                <x-site.gallery key="cc.complejo_galeria" :alt="content('cc.complejo_titulo')" />
            </div>
        </div>
    </section>

    {{-- ═══════════════ VIDEO LA CUMBRE ═══════════════ --}}
    @if (content('cc.video') || edit_mode())
        <section class="section" id="video">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow">Video</span>
                    <h2 {{ editable('cc.video_titulo') }}>{{ content('cc.video_titulo') }}</h2>
                    @if (content('cc.video_texto'))<p {{ editable('cc.video_texto') }}>{{ content('cc.video_texto') }}</p>@endif
                </header>
                <div class="video-frame reveal">
                    @if (content('cc.video'))
                        <video controls preload="metadata" playsinline data-video-for="cc.video">
                            <source src="{{ content('cc.video') }}" type="video/mp4">
                        </video>
                    @endif
                    @if (edit_mode())
                        <button type="button" class="ie-btn ie-floating" {{ editable('cc.video') }}><x-admin.icon name="video" :size="15" /> Cambiar video</button>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ═══════════════ REGLAMENTO ═══════════════ --}}
    <section class="section section-tight" id="reglamento">
        <div class="container">
            <div class="doc-card reveal">
                <span class="doc-icon"><x-admin.icon name="file-text" :size="30" /></span>
                <div class="doc-body">
                    <h2 {{ editable('cc.reglamento_titulo') }}>{{ content('cc.reglamento_titulo') }}</h2>
                    @if (content('cc.reglamento_texto'))<p {{ editable('cc.reglamento_texto') }}>{{ content('cc.reglamento_texto') }}</p>@endif
                </div>
                <div class="doc-actions">
                    @if (content('cc.reglamento_archivo'))
                        <a href="{{ content('cc.reglamento_archivo') }}" class="btn btn-primary" download data-file-for="cc.reglamento_archivo">
                            <x-admin.icon name="download" :size="18" /> <span {{ editable('cc.reglamento_boton') }}>{{ content('cc.reglamento_boton', 'Descargar') }}</span>
                        </a>
                        <a href="{{ content('cc.reglamento_archivo') }}" class="btn btn-outline" target="_blank" rel="noopener" data-file-for="cc.reglamento_archivo">
                            <x-admin.icon name="eye" :size="18" /> Ver en línea
                        </a>
                    @endif
                    @if (edit_mode())
                        <button type="button" class="ie-btn ie-btn-dark" {{ editable('cc.reglamento_archivo') }}><x-admin.icon name="upload" :size="15" /> Cambiar PDF</button>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @include('site.partials.contact')
@endsection
