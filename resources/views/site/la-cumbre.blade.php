@extends('site.layouts.app')

@section('title', content('lc.portada_titulo', 'La Cumbre').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('lc.portada_subtitulo'))

@php($benefitIcons = ['sparkles', 'heart', 'shield-check', 'users', 'key', 'trophy'])

@section('content')
    <div class="tone-petrol">
        @include('site.partials.page-hero', ['prefix' => 'lc'])

        {{-- ═══════════════ PRESENTACIÓN ═══════════════ --}}
        <section class="section section-tight">
            <div class="container">
                <article class="intro reveal">
                    <div class="intro-body">
                        @if (content('lc.estado'))
                            <span class="status"><span class="dot"></span><span {{ editable('lc.estado') }}>{{ content('lc.estado') }}</span></span>
                        @endif
                        <p class="intro-lead" {{ editable('lc.texto') }}>{{ content('lc.texto') }}</p>
                        @if (content('lc.texto2'))<p {{ editable('lc.texto2') }}>{{ content('lc.texto2') }}</p>@endif
                    </div>
                    <div class="visual-card">
                        <svg class="visual-lines" viewBox="0 0 400 300" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0 230 C 80 190, 140 250, 220 205 S 340 170, 400 200" />
                            <path d="M0 260 C 90 225, 150 280, 230 238 S 340 205, 400 232" />
                            <path d="M0 290 C 100 260, 160 305, 240 270 S 340 240, 400 262" />
                        </svg>
                        <span class="visual-icon"><x-admin.icon name="mountain" :size="22" /></span>
                        @if (content('lc.logo'))
                            <img src="{{ content('lc.logo') }}" alt="La Cumbre Resort Hotel" {{ editable('lc.logo') }}>
                        @endif
                    </div>
                </article>

                @if (content_lines('lc.beneficios_lista'))
                    <div class="benefits-strip reveal">
                        <h2 class="subsection-title" {{ editable('lc.beneficios_titulo') }}>{{ content('lc.beneficios_titulo') }}</h2>
                        <ul class="feature-tiles" {{ editable('lc.beneficios_lista', modal: true) }}>
                            @foreach (content_lines('lc.beneficios_lista') as $i => $item)
                                <li>
                                    <span class="hl-icon"><x-admin.icon :name="$benefitIcons[$i % count($benefitIcons)]" :size="20" /></span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>

        {{-- ═══════════════ GALERÍA ═══════════════ --}}
        <section class="section section-sand" id="galeria">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow">Galería</span>
                    <h2 {{ editable('lc.galeria_titulo') }}>{{ content('lc.galeria_titulo') }}</h2>
                    @if (content('lc.galeria_texto'))<p {{ editable('lc.galeria_texto') }}>{{ content('lc.galeria_texto') }}</p>@endif
                </header>
                <x-site.gallery key="lc.galeria" alt="La Cumbre Resort Hotel" class="reveal" />
            </div>
        </section>

        {{-- ═══════════════ VIDEO ═══════════════ --}}
        @if (content('lc.video') || edit_mode())
            <section class="section" id="video">
                <div class="container">
                    <header class="section-head reveal">
                        <span class="eyebrow">Video</span>
                        <h2 {{ editable('lc.video_titulo') }}>{{ content('lc.video_titulo') }}</h2>
                    </header>
                    <div class="video-frame reveal">
                        @if (content('lc.video'))
                            <video controls preload="metadata" playsinline data-video-for="lc.video">
                                <source src="{{ content('lc.video') }}" type="video/mp4">
                            </video>
                        @endif
                        @if (edit_mode())
                            <button type="button" class="ie-btn ie-floating" {{ editable('lc.video') }}><x-admin.icon name="video" :size="15" /> Cambiar video</button>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @include('site.partials.cta', ['prefix' => 'lc'])
    </div>

    @include('site.partials.contact')
@endsection
