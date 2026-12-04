@extends('site.layouts.app')

@section('title', content('pa.portada_titulo', 'Parque Acuático').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('pa.portada_subtitulo'))

@php
    // "valor|descripción" por línea
    $stats = array_map(function ($line) {
        [$value, $label] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

        return ['value' => $value, 'label' => $label];
    }, content_lines('pa.datos'));

    $blocks = [
        ['title' => 'pa.ubicacion_titulo', 'text' => 'pa.ubicacion_texto', 'image' => 'pa.ubicacion_imagen', 'icon' => 'map-pin'],
        ['title' => 'pa.complejo_titulo', 'text' => 'pa.complejo_texto', 'image' => 'pa.complejo_imagen', 'icon' => 'layers'],
    ];
@endphp

@section('content')
    <div class="tone-aqua">
        @include('site.partials.page-hero', ['prefix' => 'pa'])

        {{-- ═══════════════ PRESENTACIÓN ═══════════════ --}}
        <section class="section section-tight">
            <div class="container">
                <article class="intro reveal">
                    <div class="intro-body">
                        @if (content('pa.estado'))
                            <span class="status"><span class="dot"></span><span {{ editable('pa.estado') }}>{{ content('pa.estado') }}</span></span>
                        @endif
                        <p class="intro-lead" {{ editable('pa.texto') }}>{{ content('pa.texto') }}</p>
                    </div>
                    <div class="visual-card">
                        <svg class="visual-lines" viewBox="0 0 400 300" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0 230 C 80 190, 140 250, 220 205 S 340 170, 400 200" />
                            <path d="M0 260 C 90 225, 150 280, 230 238 S 340 205, 400 232" />
                            <path d="M0 290 C 100 260, 160 305, 240 270 S 340 240, 400 262" />
                        </svg>
                        <span class="visual-icon"><x-admin.icon name="waves" :size="22" /></span>
                        @if (content('pa.logo'))
                            <img src="{{ content('pa.logo') }}" alt="Parque Acuático La Reserva" {{ editable('pa.logo') }}>
                        @endif
                    </div>
                </article>

                @if ($stats)
                    <ul class="stats reveal" {{ editable('pa.datos', modal: true) }}>
                        @foreach ($stats as $stat)
                            <li>
                                <strong>{{ $stat['value'] }}</strong>
                                <span>{{ $stat['label'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @foreach ($blocks as $block)
                    <article @class(['split', 'is-reversed' => $loop->odd, 'reveal'])>
                        <div class="split-media">
                            @if (content($block['image']))
                                <img src="{{ content($block['image']) }}" alt="{{ content($block['title']) }}" loading="lazy" {{ editable($block['image']) }}>
                            @endif
                        </div>
                        <div class="split-body">
                            <span class="split-icon"><x-admin.icon :name="$block['icon']" :size="22" /></span>
                            <h2 {{ editable($block['title']) }}>{{ content($block['title']) }}</h2>
                            <p {{ editable($block['text']) }}>{{ content($block['text']) }}</p>
                            @if ($loop->last)
                                <div class="link-chips">
                                    <a href="{{ route('la-cumbre') }}" class="chip chip-petrol"><x-admin.icon name="mountain" :size="16" /> La Cumbre</a>
                                    <a href="{{ route('country-club') }}" class="chip chip-forest"><x-admin.icon name="trees" :size="16" /> Country Club</a>
                                    <a href="{{ route('home') }}#paseo" class="chip chip-sand"><x-admin.icon name="map-pin" :size="16" /> Villa Alemana</a>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- ═══════════════ GALERÍA ═══════════════ --}}
        <section class="section section-sand" id="galeria">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow">Galería</span>
                    <h2 {{ editable('pa.galeria_titulo') }}>{{ content('pa.galeria_titulo') }}</h2>
                    @if (content('pa.galeria_texto'))<p {{ editable('pa.galeria_texto') }}>{{ content('pa.galeria_texto') }}</p>@endif
                </header>
                <x-site.gallery key="pa.galeria" alt="Parque Acuático" class="reveal" />
            </div>
        </section>

        @include('site.partials.cta', ['prefix' => 'pa'])
    </div>

    @include('site.partials.contact')
@endsection
