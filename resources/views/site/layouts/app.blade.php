<!DOCTYPE html>
@php
    $editing = edit_mode();
    $siteName = content('general.nombre_sitio', config('app.name'));
    $logo = content('general.logo');
    $whatsapp = preg_replace('/\D/', '', (string) content('general.whatsapp'));
    $facebook = content('general.facebook');
    $nav = [
        ['Inicio', route('home'), 'home'],
        ['Reserva Country Club', route('country-club'), 'country-club'],
        ['La Cumbre', route('la-cumbre'), 'la-cumbre'],
        ['Parque Acuático', route('parque-acuatico'), 'parque-acuatico'],
        ['Galería', route('galeria'), 'galeria'],
        ['Blog', route('blog.index'), 'blog.*'],
        ['Contacto', '#contacto', null],
    ];
    $phones = preg_split('/\s*[–—,\-]\s*(?=\d)/u', (string) content('contacto.telefonos'), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<html lang="es" @class(['no-js', 'editing' => $editing])>
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.remove("no-js")</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteName)</title>
    <meta name="description" content="@yield('description', content('general.descripcion'))">
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('description', content('general.descripcion'))">
    <meta property="og:image" content="{{ content('portada.imagen') }}">
    <meta name="theme-color" content="#1f4d47">
    @if ($editing)
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="inline-endpoint" content="{{ route('admin.inline.update', '__KEY__') }}">
    @endif
    @if ($logo)<link rel="icon" href="{{ $logo }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    @if ($editing)
        <link rel="stylesheet" href="{{ asset('css/inline-edit.css') }}?v={{ filemtime(public_path('css/inline-edit.css')) }}">
    @endif
    @stack('head')
</head>
<body>
<a href="#contenido" class="skip-link">Saltar al contenido</a>

@if ($editing)
    <div class="ie-toolbar" role="region" aria-label="Modo edición">
        <div class="ie-toolbar-info">
            <span class="ie-pulse"></span>
            <strong>Modo edición</strong>
            <span class="ie-hint">Haz clic en un texto para escribir o en una imagen para cambiarla. Se guarda automáticamente.</span>
        </div>
        <div class="ie-toolbar-actions">
            <span class="ie-status" id="ie-status"></span>
            <nav class="ie-pages" aria-label="Página a editar">
                <a href="{{ route('home', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('home')])>Inicio</a>
                <a href="{{ route('country-club', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('country-club')])>Country Club</a>
                <a href="{{ route('la-cumbre', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('la-cumbre')])>La Cumbre</a>
                <a href="{{ route('parque-acuatico', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('parque-acuatico')])>Parque</a>
                <a href="{{ route('galeria', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('galeria')])>Galería</a>
                <a href="{{ route('blog.index', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('blog.*')])>Blog</a>
            </nav>
            <a href="{{ url()->current() }}" class="ie-btn ie-exit" target="_blank" rel="noopener"><x-admin.icon name="eye" :size="15" /> Ver como visitante</a>
            <a href="{{ route('admin.dashboard') }}" class="ie-btn ie-btn-primary ie-exit"><x-admin.icon name="arrow-left" :size="15" /> Volver al panel</a>
        </div>
    </div>
@endif

<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }} — inicio">
            @if ($logo)<span class="brand-logo"><img src="{{ $logo }}" alt="" width="52" height="52" {{ editable('general.logo') }}></span>@endif
            <span class="brand-name" {{ editable('general.nombre_sitio') }}>{{ $siteName }}</span>
        </a>

        <nav class="main-nav" id="main-nav" aria-label="Principal">
            <ul>
                @foreach ($nav as [$label, $href, $routeName])
                    <li><a href="{{ $href }}" @class(['active' => $routeName && request()->routeIs($routeName)])>{{ $label }}</a></li>
                @endforeach
            </ul>
            <a href="#contacto" class="btn btn-primary nav-cta">Consultar</a>
        </nav>

        <button class="nav-toggle" id="nav-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="main-nav">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main id="contenido">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="brand">
                @if ($logo)<span class="brand-logo"><img src="{{ $logo }}" alt="" width="52" height="52" loading="lazy"></span>@endif
                <span class="brand-name">{{ $siteName }}</span>
            </a>
            <p {{ editable('general.descripcion') }}>{{ content('general.descripcion') }}</p>
            <div class="socials">
                @if ($facebook)
                    <a href="{{ $facebook }}" target="_blank" rel="noopener" aria-label="Facebook" {{ editable_link('general.facebook') }}><x-admin.icon name="facebook" /></a>
                @endif
                @if ($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><x-admin.icon name="message-circle" /></a>
                @endif
                @if (content('contacto.email'))
                    <a href="mailto:{{ content('contacto.email') }}" aria-label="Email"><x-admin.icon name="mail" /></a>
                @endif
            </div>
        </div>

        <div>
            <h3>Recomendaciones</h3>
            <ul class="footer-links">
                <li><a href="{{ route('country-club') }}">Reserva Country Club</a></li>
                <li><a href="{{ route('la-cumbre') }}">La Cumbre</a></li>
                <li><a href="{{ route('parque-acuatico') }}">Parque Acuático</a></li>
            </ul>
        </div>

        <div>
            <h3>Contacto</h3>
            <ul class="footer-contact">
                @if (content('contacto.direccion'))
                    <li><x-admin.icon name="map-pin" :size="16" /> <span {{ editable('contacto.direccion') }}>{{ content('contacto.direccion') }}</span></li>
                @endif
                @foreach ($phones as $phone)
                    <li><x-admin.icon name="phone" :size="16" /> <a href="tel:{{ preg_replace('/\D/', '', $phone) }}">{{ trim($phone) }}</a></li>
                @endforeach
            </ul>
        </div>

        <div id="suscripcion">
            <h3 {{ editable('pie.suscripcion_titulo') }}>{{ content('pie.suscripcion_titulo', 'Suscripción') }}</h3>
            <p class="footer-muted" {{ editable('pie.suscripcion_texto') }}>{{ content('pie.suscripcion_texto') }}</p>
            @if (session('subscribe_ok'))
                <p class="form-success"><x-admin.icon name="check-circle" :size="16" /> ¡Gracias por suscribirte!</p>
            @else
                <form method="POST" action="{{ route('subscribe.store') }}" class="subscribe-form">
                    @csrf
                    <div class="hp" aria-hidden="true"><label>No completar <input type="text" name="zx_confirmacion" value="" tabindex="-1" autocomplete="one-time-code" data-lpignore="true" data-1p-ignore data-form-type="other"></label></div>
                    <label for="sub-email" class="sr-only">Email</label>
                    <input type="email" id="sub-email" name="email" placeholder="Tu email" required value="{{ $errors->subscribe->any() ? old('email') : '' }}">
                    <button type="submit" aria-label="Suscribirme"><x-admin.icon name="send" :size="18" /></button>
                </form>
                @error('email', 'subscribe')<p class="form-error">{{ $message }}</p>@enderror
            @endif
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© {{ date('Y') }} <span {{ editable('general.copyright') }}>{{ content('general.copyright') }}</span></p>
    </div>
</footer>

@if ($whatsapp)
    <a href="https://wa.me/{{ $whatsapp }}" class="wa-float" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
        @if (content('general.whatsapp_mensaje'))<span class="wa-bubble" {{ editable('general.whatsapp_mensaje') }}>{{ content('general.whatsapp_mensaje') }}</span>@endif
        <span class="wa-icon"><x-admin.icon name="message-circle" :size="28" /></span>
    </a>
@endif

<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
@if ($editing)
    <script src="{{ asset('js/inline-edit.js') }}?v={{ filemtime(public_path('js/inline-edit.js')) }}" defer></script>
@endif
@stack('scripts')
</body>
</html>
