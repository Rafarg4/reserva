<?php

use App\Models\Content;
use Illuminate\Support\HtmlString;

if (! function_exists('content')) {
    /**
     * Obtiene un texto/imagen editable desde el panel.
     * Uso en Blade: {{ content('inicio.titulo', 'Texto por defecto') }}
     */
    function content(string $key, ?string $default = null): ?string
    {
        return Content::read($key, $default);
    }
}

if (! function_exists('edit_mode')) {
    /**
     * ¿Se está viendo el sitio en "modo edición"? (usuario del panel + ?editar=1)
     */
    function edit_mode(): bool
    {
        return request()->boolean('editar') && auth()->check() && auth()->user()->is_active;
    }
}

if (! function_exists('editable')) {
    /**
     * Atributos para editar un contenido directamente sobre la página.
     * Fuera del modo edición no imprime nada.
     *
     * Uso: <h2 {{ editable('proyectos.titulo') }}>{{ content('proyectos.titulo') }}</h2>
     *      <ul {{ editable('country_club.destacados', modal: true) }}>…</ul>  (se edita en una ventana)
     */
    function editable(string $key, bool $modal = false): HtmlString
    {
        if (! edit_mode()) {
            return new HtmlString('');
        }

        $item = Content::cached()->get($key, []);
        $attrs = sprintf(
            'data-edit="%s" data-type="%s" data-label="%s"',
            e($key),
            e($item['type'] ?? 'text'),
            e($item['label'] ?? $key),
        );

        if ($modal) {
            $attrs .= sprintf(' data-modal data-value="%s"', e($item['value'] ?? ''));
        }

        return new HtmlString($attrs);
    }
}

if (! function_exists('editable_link')) {
    /**
     * Atributos para cambiar el destino de un enlace/botón en modo edición.
     */
    function editable_link(string $key): HtmlString
    {
        if (! edit_mode()) {
            return new HtmlString('');
        }

        $item = Content::cached()->get($key, []);

        return new HtmlString(sprintf(
            'data-edit-link="%s" data-link-value="%s" data-label="%s"',
            e($key),
            e($item['value'] ?? ''),
            e($item['label'] ?? $key),
        ));
    }
}

if (! function_exists('content_gallery')) {
    /**
     * Imágenes de una galería editable.
     *
     * @return array<int, array{path: string, url: string}>
     */
    function content_gallery(string $key): array
    {
        return Content::galleryOf($key);
    }
}

if (! function_exists('content_lines')) {
    /**
     * Un texto largo dividido por líneas (para listas editables).
     *
     * @return array<int, string>
     */
    function content_lines(string $key): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) content($key)))));
    }
}
