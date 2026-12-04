@extends('site.layouts.app')

@php
    $lines = fn (?string $text) => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $text))));
    $highlightIcons = ['trees', 'leaf', 'footprints', 'heart', 'shield-check', 'sparkles'];

    // Proyectos con logo (se muestran alternados texto / logo)
    $projects = [
        [
            'id' => 'country-club',
            'prefix' => 'country_club',
            'tone' => 'forest',
            'icon' => 'trees',
            'paragraphs' => ['country_club.texto'],
            'highlights' => $lines(content('country_club.destacados')),
        ],
        [
            'id' => 'la-cumbre',
            'prefix' => 'la_cumbre',
            'tone' => 'petrol',
            'icon' => 'mountain',
            'paragraphs' => ['la_cumbre.texto', 'la_cumbre.texto2'],
            'highlights' => [],
        ],
        [
            'id' => 'parque-acuatico',
            'prefix' => 'parque_acuatico',
            'tone' => 'aqua',
            'icon' => 'waves',
            'paragraphs' => ['parque_acuatico.texto'],
            'highlights' => [],
        ],
    ];
@endphp

@section('content')
    {{-- ═══════════════ PORTADA ═══════════════ --}}
    <section class="hero" id="inicio">
        <div class="hero-media">
            @if (content('portada.video'))
                <video autoplay muted loop playsinline preload="metadata" poster="{{ content('portada.imagen') }}" data-video-for="portada.video">
                    <source src="{{ content('portada.video') }}" type="video/mp4">
                </video>
            @elseif (content('portada.imagen'))
                <img src="{{ content('portada.imagen') }}" alt="">
            @endif
        </div>
        <div class="hero-overlay"></div>

        @if (edit_mode())
            <div class="ie-media-actions">
                <button type="button" class="ie-btn" {{ editable('portada.video') }}><x-admin.icon name="video" :size="15" /> Cambiar video</button>
                <button type="button" class="ie-btn" {{ editable('portada.imagen') }}><x-admin.icon name="image" :size="15" /> Imagen de respaldo</button>
            </div>
        @endif

        <div class="container hero-content">
            @if (content('portada.etiqueta'))
                <span class="eyebrow eyebrow-light reveal"><span {{ editable('portada.etiqueta') }}>{{ content('portada.etiqueta') }}</span></span>
            @endif
            {{-- El video ya muestra el logo: si el título está vacío, el h1 queda oculto (solo para buscadores) --}}
            @if (content('portada.titulo'))
                <h1 class="hero-title reveal" {{ editable('portada.titulo') }}>{{ content('portada.titulo') }}</h1>
            @else
                <h1 class="sr-only">{{ content('general.nombre_sitio', config('app.name')) }}</h1>
            @endif
            @if (content('portada.subtitulo'))
                <p class="hero-subtitle reveal" {{ editable('portada.subtitulo') }}>{{ content('portada.subtitulo') }}</p>
            @endif
            <div class="hero-actions reveal">
                @if (content('portada.boton_texto'))
                    <a href="{{ content('portada.boton_enlace', '#proyectos') }}" class="btn btn-primary btn-lg" {{ editable_link('portada.boton_enlace') }}>
                        <span {{ editable('portada.boton_texto') }}>{{ content('portada.boton_texto') }}</span> <x-admin.icon name="arrow-right" :size="18" />
                    </a>
                @endif
                @if (content('portada.boton2_texto'))
                    <a href="{{ content('portada.boton2_enlace', '#contacto') }}" class="btn btn-glass btn-lg" {{ editable_link('portada.boton2_enlace') }}><span {{ editable('portada.boton2_texto') }}>{{ content('portada.boton2_texto') }}</span></a>
                @endif
            </div>
        </div>

        <a href="#proyectos" class="scroll-hint" aria-label="Ver más">
            <x-admin.icon name="chevron-down" :size="22" />
        </a>
    </section>

    {{-- ═══════════════ PROYECTOS ═══════════════ --}}
    <section class="section projects" id="proyectos">
        <div class="container">
            <header class="section-head reveal">
                @if (content('proyectos.etiqueta'))<span class="eyebrow"><span {{ editable('proyectos.etiqueta') }}>{{ content('proyectos.etiqueta') }}</span></span>@endif
                <h2 {{ editable('proyectos.titulo') }}>{{ content('proyectos.titulo') }}</h2>
                @if (content('proyectos.subtitulo'))<p {{ editable('proyectos.subtitulo') }}>{{ content('proyectos.subtitulo') }}</p>@endif
            </header>

            {{-- Navegación rápida entre proyectos --}}
            <div class="project-chips reveal">
                <a href="#country-club" class="chip chip-forest"><x-admin.icon name="trees" :size="16" /> Country Club</a>
                <a href="#la-cumbre" class="chip chip-petrol"><x-admin.icon name="mountain" :size="16" /> La Cumbre</a>
                <a href="#parque-acuatico" class="chip chip-aqua"><x-admin.icon name="waves" :size="16" /> Parque Acuático</a>
                <a href="#paseo" class="chip chip-sand"><x-admin.icon name="map-pin" :size="16" /> Paseo turístico</a>
            </div>

            @foreach ($projects as $project)
                @php($p = $project['prefix'])
                <article class="project project-{{ $project['tone'] }} @if($loop->even) is-reversed @endif reveal" id="{{ $project['id'] }}">
                    <div class="project-body">
                        @if (content("$p.estado"))
                            <span class="status"><span class="dot"></span><span {{ editable("$p.estado") }}>{{ content("$p.estado") }}</span></span>
                        @endif

                        @foreach (array_filter($project['paragraphs'], fn ($k) => content($k)) as $paragraphKey)
                            <p @class(['lead' => $loop->first]) {{ editable($paragraphKey) }}>{{ content($paragraphKey) }}</p>
                        @endforeach

                        @if ($project['highlights'])
                            <ul class="highlights" {{ editable("$p.destacados", modal: true) }}>
                                @foreach ($project['highlights'] as $i => $highlight)
                                    <li>
                                        <span class="hl-icon"><x-admin.icon :name="$highlightIcons[$i % count($highlightIcons)]" :size="18" /></span>
                                        {{ $highlight }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if (content("$p.boton_texto") && content("$p.boton_enlace"))
                            <a href="{{ content("$p.boton_enlace") }}" class="btn btn-tone" {{ editable_link("$p.boton_enlace") }}>
                                <span {{ editable("$p.boton_texto") }}>{{ content("$p.boton_texto") }}</span> <x-admin.icon name="arrow-right" :size="16" />
                            </a>
                        @endif
                    </div>

                    <div class="project-visual">
                        <div class="visual-card">
                            <svg class="visual-lines" viewBox="0 0 400 300" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0 230 C 80 190, 140 250, 220 205 S 340 170, 400 200" />
                                <path d="M0 260 C 90 225, 150 280, 230 238 S 340 205, 400 232" />
                                <path d="M0 290 C 100 260, 160 305, 240 270 S 340 240, 400 262" />
                            </svg>
                            <span class="visual-icon"><x-admin.icon :name="$project['icon']" :size="22" /></span>
                            @if (content("$p.logo"))
                                <img src="{{ content("$p.logo") }}" alt="{{ \Illuminate\Support\Str::headline($p) }}" loading="lazy" {{ editable("$p.logo") }}>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach

            {{-- Paseo turístico: tarjeta con foto --}}
            <article class="feature-card reveal" id="paseo">
                @if (content('paseo.imagen'))
                    <img src="{{ content('paseo.imagen') }}" alt="{{ content('paseo.titulo') }}" loading="lazy" {{ editable('paseo.imagen') }}>
                @endif
                <div class="feature-overlay"></div>
                <div class="feature-content">
                    @if (content('paseo.estado'))
                        <span class="status status-light"><span class="dot"></span><span {{ editable('paseo.estado') }}>{{ content('paseo.estado') }}</span></span>
                    @endif
                    <h3 {{ editable('paseo.titulo') }}>{{ content('paseo.titulo') }}</h3>
                    @if (content('paseo.texto'))<p {{ editable('paseo.texto') }}>{{ content('paseo.texto') }}</p>@endif
                </div>
            </article>
        </div>
    </section>

    {{-- ═══════════════ BANNER PANORÁMICO ═══════════════ --}}
    @if (content('banner.imagen'))
        <section class="banner" aria-label="Paisaje del Ybytyruzu">
            <img src="{{ content('banner.imagen') }}" alt="Reserva del Ybytyruzu" loading="lazy" {{ editable('banner.imagen') }}>
        </section>
    @endif

    @include('site.partials.contact')
@endsection
