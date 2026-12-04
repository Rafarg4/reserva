<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

/**
 * Campos editables del sitio.
 *
 * Es seguro volver a ejecutarlo: actualiza la estructura (sección, etiqueta, tipo, ayuda, orden)
 * pero NUNCA pisa un valor que ya tenga contenido (lo editado desde el panel se respeta).
 *
 * Los archivos que empiezan con "/" viven en public/ (img/home, video) y son los valores por defecto.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
            // ── General ──────────────────────────────────────────────
            ['general', 'general.nombre_sitio', 'Nombre del sitio', 'text', 'Reserva del Ybytyruzu', null],
            ['general', 'general.logo', 'Logo', 'image', '/img/home/logo.png', 'PNG con fondo transparente.'],
            ['general', 'general.facebook', 'Página de Facebook', 'url', 'https://www.facebook.com/reserva.yvytyruzu', null],
            ['general', 'general.whatsapp', 'Número de WhatsApp', 'text', '595985900294', 'Con código de país, sin + ni espacios. Ej: 595985900294'],
            ['general', 'general.whatsapp_mensaje', 'Texto de la burbuja de WhatsApp', 'text', '¿En qué te ayudamos?', null],
            ['general', 'general.descripcion', 'Descripción corta (pie de página)', 'textarea', 'Naturaleza y confort en un mismo lugar: country club residencial, resort hotel y parque acuático en el corazón del Ybytyruzu.', null],
            ['general', 'general.copyright', 'Texto de derechos', 'text', 'Todos los derechos reservados · La Reserva del Ybytyruzu', null],

            // ── Portada ──────────────────────────────────────────────
            ['portada', 'portada.video', 'Video de fondo', 'video', '/video/portada.mp4', 'MP4 o WebM, idealmente menos de 20 MB y sin audio.'],
            ['portada', 'portada.imagen', 'Imagen de respaldo', 'image', '/img/home/portada.png', 'Se ve mientras carga el video.'],
            ['portada', 'portada.etiqueta', 'Etiqueta superior', 'text', 'Country Club · Resort · Parque Acuático', null],
            ['portada', 'portada.titulo', 'Título grande (opcional)', 'text', null, 'Déjalo vacío si el video ya muestra el logo (como el actual). Complétalo si subes un video sin logo.'],
            ['portada', 'portada.subtitulo', 'Subtítulo', 'textarea', 'Una nueva forma de vivir, rodeada de bosques, senderos y grandes espacios verdes, con respeto total del medio ambiente.', null],
            ['portada', 'portada.boton_texto', 'Botón principal: texto', 'text', 'Conoce los proyectos', null],
            ['portada', 'portada.boton_enlace', 'Botón principal: enlace', 'url', '#proyectos', null],
            ['portada', 'portada.boton2_texto', 'Botón secundario: texto', 'text', 'Hacer una consulta', null],
            ['portada', 'portada.boton2_enlace', 'Botón secundario: enlace', 'url', '#contacto', null],

            // ── Proyectos (encabezado) ───────────────────────────────
            ['proyectos', 'proyectos.etiqueta', 'Etiqueta', 'text', 'Nuestros proyectos', null],
            ['proyectos', 'proyectos.titulo', 'Título', 'text', 'Un complejo, cuatro experiencias', null],
            ['proyectos', 'proyectos.subtitulo', 'Subtítulo', 'textarea', 'Vivienda, descanso, diversión y turismo integrados en plena naturaleza.', null],

            // ── Country Club ─────────────────────────────────────────
            ['country_club', 'country_club.logo', 'Logo', 'image', '/img/home/country-club.png', null],
            ['country_club', 'country_club.estado', 'Estado', 'text', 'Disponible', 'Ej: Disponible, En desarrollo, Próximamente.'],
            ['country_club', 'country_club.texto', 'Descripción', 'textarea', 'La Reserva Country Club Residencial combina naturaleza y confort, ofreciendo un espacio en el cual se pueda disfrutar de la misma de una manera confortable y segura. Planteando un ambiente único como una nueva forma de vivir, con respeto total del medio ambiente, ofreciendo una amplia superficie compuesta de bosques, grandes espacios verdes, senderos y varios amenities para el disfrute de toda la familia.', null],
            ['country_club', 'country_club.destacados', 'Destacados', 'textarea', "Bosques nativos\nGrandes espacios verdes\nSenderos\nAmenities para toda la familia", 'Uno por línea.'],
            ['country_club', 'country_club.boton_texto', 'Botón: texto', 'text', 'Más información', null],
            ['country_club', 'country_club.boton_enlace', 'Botón: enlace', 'url', '/country-club', null],

            // ── La Cumbre ────────────────────────────────────────────
            ['la_cumbre', 'la_cumbre.logo', 'Logo', 'image', '/img/home/la-cumbre.png', null],
            ['la_cumbre', 'la_cumbre.estado', 'Estado', 'text', 'En desarrollo', null],
            ['la_cumbre', 'la_cumbre.texto', 'Descripción', 'textarea', 'En la cúspide del complejo turístico se encontrará “La Cumbre Resort Hotel”.', null],
            ['la_cumbre', 'la_cumbre.texto2', 'Beneficios', 'textarea', 'Los socios del Country Club Residencial y sus familiares e invitados tendrán descuentos, servicios diferenciados y preferenciales en La Cumbre Resort Hotel.', null],
            ['la_cumbre', 'la_cumbre.boton_texto', 'Botón: texto', 'text', 'Conocer el hotel', 'Déjalo vacío para no mostrar botón.'],
            ['la_cumbre', 'la_cumbre.boton_enlace', 'Botón: enlace', 'url', '/la-cumbre', null],

            // ── Parque Acuático ──────────────────────────────────────
            ['parque_acuatico', 'parque_acuatico.logo', 'Logo', 'image', '/img/home/parque-acuatico.png', null],
            ['parque_acuatico', 'parque_acuatico.estado', 'Estado', 'text', 'En desarrollo', null],
            ['parque_acuatico', 'parque_acuatico.texto', 'Descripción', 'textarea', 'Contará también con beneficios especiales de pasaporte vitalicio para toda la familia en el complejo turístico “Parque Acuático”.', null],
            ['parque_acuatico', 'parque_acuatico.boton_texto', 'Botón: texto', 'text', 'Conocer el parque', 'Déjalo vacío para no mostrar botón.'],
            ['parque_acuatico', 'parque_acuatico.boton_enlace', 'Botón: enlace', 'url', '/parque-acuatico', null],

            // ── Paseo turístico ──────────────────────────────────────
            ['paseo', 'paseo.imagen', 'Imagen', 'image', '/img/home/paseo-aleman.jpg', 'Recomendado: horizontal, 1600×900 px.'],
            ['paseo', 'paseo.estado', 'Estado', 'text', 'Próximamente', null],
            ['paseo', 'paseo.titulo', 'Título', 'text', 'Paseo turístico Villa Alemana', null],
            ['paseo', 'paseo.texto', 'Descripción', 'textarea', 'Un nuevo circuito turístico con arquitectura de estilo europeo, rodeado de naturaleza.', null],

            // ── Banner ───────────────────────────────────────────────
            ['banner', 'banner.imagen', 'Imagen panorámica', 'image', '/img/home/portada.png', 'Imagen ancha (ej. 1920×700 px).'],

            // ── Contacto ─────────────────────────────────────────────
            ['contacto', 'contacto.titulo', 'Título del formulario', 'text', 'Formulario para consultas', null],
            ['contacto', 'contacto.subtitulo', 'Texto del formulario', 'textarea', 'Déjanos tus datos y te responderemos a la brevedad.', null],
            ['contacto', 'contacto.oficina_titulo', 'Título de la oficina', 'text', 'Encuéntranos en la oficina', null],
            ['contacto', 'contacto.direccion', 'Dirección', 'textarea', 'Independencia Nacional 1144, Edif. Mariscal, Encarnación, Paraguay', null],
            ['contacto', 'contacto.nombre', 'Nombre de contacto', 'text', 'Reserva Ybytyruzu', null],
            ['contacto', 'contacto.telefonos', 'Teléfonos', 'text', '0985 408 896 – 0981 670 297', 'Sepáralos con un guion (–) o una coma.'],
            ['contacto', 'contacto.email', 'Email', 'email', null, 'Opcional.'],

            // ══════════ PÁGINA: RESERVA COUNTRY CLUB (/country-club) ══════════
            ['country_club_portada', 'cc.portada_imagen', 'Imagen de portada', 'image', '/img/country-club/portada.jpg', 'Imagen ancha y horizontal.'],
            ['country_club_portada', 'cc.portada_etiqueta', 'Etiqueta', 'text', 'Country Club Residencial', null],
            ['country_club_portada', 'cc.portada_titulo', 'Título', 'text', 'Reserva Country Club', null],
            ['country_club_portada', 'cc.portada_subtitulo', 'Subtítulo', 'textarea', 'Naturaleza, confort y seguridad a casi 580 metros de altura, frente a la majestuosidad del Ybytyruzu.', null],

            ['country_club_presentacion', 'cc.presentacion_imagen', 'Imagen de presentación', 'image', '/img/country-club/presentacion.jpg', null],
            ['country_club_presentacion', 'cc.intro_titulo', 'Bloque 1: título', 'text', 'Una nueva forma de vivir', null],
            ['country_club_presentacion', 'cc.intro_texto', 'Bloque 1: texto', 'textarea', 'La Reserva Country Club Residencial combina naturaleza y confort, ofreciendo un espacio en el cual se pueda disfrutar de la misma de una manera confortable y segura. Planteando un ambiente único como una nueva forma de vivir, con respeto total del medio ambiente, ofreciendo una amplia superficie compuesta de bosques, grandes espacios verdes, senderos y varios amenities para el disfrute de toda la familia.', null],
            ['country_club_presentacion', 'cc.intro_imagen', 'Bloque 1: imagen', 'image', '/img/country-club/descripcion.jpg', null],
            ['country_club_presentacion', 'cc.socios_titulo', 'Bloque 2: título', 'text', 'Exclusivo para socios', null],
            ['country_club_presentacion', 'cc.socios_texto', 'Bloque 2: texto', 'textarea', 'El lugar será de uso exclusivo de los socios y al predio podrán ingresar solo aquellos autorizados por los mismos como invitados. Contará además con normas de uso del lugar y un reglamento de construcción de modo tal que las mismas sean armónicas con el entorno.', null],
            ['country_club_presentacion', 'cc.socios_imagen', 'Bloque 2: imagen', 'image', '/img/country-club/socios.jpg', null],
            ['country_club_presentacion', 'cc.servicios_titulo', 'Bloque 3: título', 'text', 'Naturaleza sin renunciar al confort', null],
            ['country_club_presentacion', 'cc.servicios_texto', 'Bloque 3: texto', 'textarea', 'Construiremos un espacio para quienes gustan de vivir la naturaleza sin renunciar al confort y la seguridad.', null],
            ['country_club_presentacion', 'cc.servicios_lista', 'Bloque 3: servicios', 'textarea', "Agua corriente\nEnergía eléctrica\nInternet\nRecolección de basura\nSeguridad 24 horas\nServicio de patrulla", 'Uno por línea.'],
            ['country_club_presentacion', 'cc.servicios_imagen', 'Bloque 3: imagen', 'image', '/img/country-club/servicios.jpg', null],

            ['country_club_amenities', 'cc.jardin_titulo', 'Jardín Japonés: título', 'text', 'Jardín Japonés', null],
            ['country_club_amenities', 'cc.jardin_texto', 'Jardín Japonés: texto', 'textarea', 'Un espacio de calma y contemplación, integrado al paisaje del Ybytyruzu.', null],
            ['country_club_amenities', 'cc.jardin_galeria', 'Jardín Japonés: fotos', 'gallery', self::gallery('country-club/jardin/jardin', range(1, 4)), null],
            ['country_club_amenities', 'cc.amenities_titulo', 'Amenities: título', 'text', 'Amenities para los socios', null],
            ['country_club_amenities', 'cc.amenities_texto', 'Amenities: introducción', 'text', 'Como parte de los amenities los socios contarán con:', null],
            ['country_club_amenities', 'cc.amenities_lista', 'Amenities: lista', 'textarea', "Zona de deportes.\nEstética paisajística, seguridad y naturaleza.\nLos amenities están distribuidos de manera tal que todos tendrán vistas a la majestuosidad del Ybytyruzu, a casi 580 metros de altura.\nEl Club House cuenta con dos alas en donde estarán concentrados el quincho de eventos, el restaurant, gimnasio, sauna, spa y piscinas.\nQuinchos individuales parrilleros, para que cada socio goce de la comodidad del club, pero en privacidad con sus familiares y amigos.", 'Uno por línea.'],
            ['country_club_amenities', 'cc.clubhouse_titulo', 'Club House: título', 'text', 'Club House', null],
            ['country_club_amenities', 'cc.clubhouse_texto', 'Club House: texto', 'textarea', 'Quincho de eventos, restaurant, gimnasio, sauna, spa y piscinas, con vistas a todo el valle.', null],
            ['country_club_amenities', 'cc.clubhouse_galeria', 'Club House: fotos', 'gallery', self::gallery('country-club/club-house/club-house', range(1, 15)), null],

            ['country_club_beneficios', 'cc.beneficios_titulo', 'Beneficios: título', 'text', 'Beneficios adicionales', null],
            ['country_club_beneficios', 'cc.beneficios_lista', 'Beneficios: lista', 'textarea', "El socio del Country Club y su familia tendrán acceso libre a la zona del paseo turístico de la Villa Alemana, que forma parte del complejo turístico “La Reserva” colindante al Country Club.\nDonde podrán deleitarse con las comidas típicas alemanas en la taberna, vinos de la zona y cervezas artesanales, hacer compras en el centro comercial, visitar el museo de los inmigrantes y mucho más.\nEn la cúspide del complejo turístico se encontrará “La Cumbre Resort Hotel”.\nLos socios del Country Club Residencial y sus familiares e invitados tendrán descuentos, servicios diferenciados y preferenciales en La Cumbre Resort Hotel.", 'Uno por línea.'],
            ['country_club_beneficios', 'cc.complejo_titulo', 'Complejo: título', 'text', 'El complejo turístico La Reserva', null],
            ['country_club_beneficios', 'cc.complejo_galeria', 'Complejo: fotos', 'gallery', self::gallery('country-club/proyecto/proyecto', range(1, 6)), null],
            ['country_club_beneficios', 'cc.video_titulo', 'Video: título', 'text', 'La Cumbre Resort Hotel', null],
            ['country_club_beneficios', 'cc.video_texto', 'Video: texto', 'textarea', 'Un recorrido por el futuro hotel en la cúspide del complejo.', null],
            ['country_club_beneficios', 'cc.video', 'Video', 'video', '/video/la-cumbre-hotel.mp4', 'MP4, idealmente menos de 30 MB.'],

            ['country_club_reglamento', 'cc.reglamento_titulo', 'Título', 'text', 'Reglamentos de construcción', null],
            ['country_club_reglamento', 'cc.reglamento_texto', 'Texto', 'textarea', 'Conoce el reglamento de copropiedad del consorcio de propietarios del club de campo, con las normas de uso y construcción.', null],
            ['country_club_reglamento', 'cc.reglamento_archivo', 'Archivo PDF', 'file', '/docs/reglamento-country-club.pdf', null],
            ['country_club_reglamento', 'cc.reglamento_boton', 'Texto del botón', 'text', 'Descargar reglamento', null],

            // ══════════ PÁGINA: LA CUMBRE (/la-cumbre) ══════════
            ['la_cumbre_portada', 'lc.portada_imagen', 'Imagen de portada', 'image', '/img/la-cumbre/portada.jpg', 'Imagen ancha y horizontal.'],
            ['la_cumbre_portada', 'lc.portada_etiqueta', 'Etiqueta', 'text', 'Resort Hotel', null],
            ['la_cumbre_portada', 'lc.portada_titulo', 'Título', 'text', 'La Cumbre', null],
            ['la_cumbre_portada', 'lc.portada_subtitulo', 'Subtítulo', 'textarea', 'En la cúspide del complejo turístico, con vistas a toda la majestuosidad del Ybytyruzu.', null],

            ['la_cumbre_contenido', 'lc.logo', 'Logo', 'image', '/img/home/la-cumbre.png', null],
            ['la_cumbre_contenido', 'lc.estado', 'Estado', 'text', 'En desarrollo', 'Ej: En desarrollo, Próximamente, Abierto.'],
            ['la_cumbre_contenido', 'lc.texto', 'Texto principal', 'textarea', 'En la cúspide del complejo turístico se encontrará “La Cumbre Resort Hotel”.', null],
            ['la_cumbre_contenido', 'lc.texto2', 'Texto secundario', 'textarea', 'Los socios del Country Club Residencial y sus familiares e invitados tendrán descuentos, servicios diferenciados y preferenciales en La Cumbre Resort Hotel.', null],
            ['la_cumbre_contenido', 'lc.beneficios_titulo', 'Beneficios: título', 'text', 'Beneficios para socios', null],
            ['la_cumbre_contenido', 'lc.beneficios_lista', 'Beneficios: lista', 'textarea', "Descuentos exclusivos\nServicios diferenciados\nAtención preferencial\nExtensivo a familiares e invitados", 'Uno por línea.'],
            ['la_cumbre_contenido', 'lc.galeria_titulo', 'Galería: título', 'text', 'Conoce el hotel', null],
            ['la_cumbre_contenido', 'lc.galeria_texto', 'Galería: texto', 'textarea', 'Habitaciones, espacios comunes y vistas del futuro resort hotel.', null],
            ['la_cumbre_contenido', 'lc.galeria', 'Galería: fotos', 'gallery', self::gallery('la-cumbre/galeria/hotel', [...range(4, 20), 1, 2, 3]), null],
            ['la_cumbre_contenido', 'lc.video_titulo', 'Video: título', 'text', 'Recorrido virtual', null],
            ['la_cumbre_contenido', 'lc.video', 'Video', 'video', '/video/la-cumbre-hotel.mp4', 'MP4, idealmente menos de 30 MB.'],
            ['la_cumbre_contenido', 'lc.cta_titulo', 'Llamado final: título', 'text', '¿Quieres disfrutar de estos beneficios?', null],
            ['la_cumbre_contenido', 'lc.cta_texto', 'Llamado final: texto', 'textarea', 'Los socios del Country Club Residencial acceden a condiciones preferenciales en La Cumbre Resort Hotel.', null],
            ['la_cumbre_contenido', 'lc.cta_boton', 'Llamado final: botón', 'text', 'Conocer el Country Club', null],
            ['la_cumbre_contenido', 'lc.cta_enlace', 'Llamado final: enlace', 'url', '/country-club', null],

            // ══════════ PÁGINA: PARQUE ACUÁTICO (/parque-acuatico) ══════════
            ['parque_acuatico_portada', 'pa.portada_imagen', 'Imagen de portada', 'image', '/img/parque-acuatico/portada.jpg', 'Imagen ancha y horizontal.'],
            ['parque_acuatico_portada', 'pa.portada_etiqueta', 'Etiqueta', 'text', 'Complejo turístico', null],
            ['parque_acuatico_portada', 'pa.portada_titulo', 'Título', 'text', 'Parque Acuático', null],
            ['parque_acuatico_portada', 'pa.portada_subtitulo', 'Subtítulo', 'textarea', 'Diversión para toda la familia, en el mismo cerro y a la misma altura que el Country Club.', null],

            ['parque_acuatico_contenido', 'pa.logo', 'Logo', 'image', '/img/parque-acuatico/presentacion.png', null],
            ['parque_acuatico_contenido', 'pa.estado', 'Estado', 'text', 'En desarrollo', 'Ej: En desarrollo, Próximamente, Abierto.'],
            ['parque_acuatico_contenido', 'pa.texto', 'Texto principal', 'textarea', 'Contará también con beneficios especiales de pasaporte vitalicio para toda la familia en el complejo turístico “Parque Acuático”.', null],
            ['parque_acuatico_contenido', 'pa.datos', 'Datos destacados', 'textarea', "32 ha|de extensión\nMisma altura|que el Country Club\nVitalicio|pasaporte familiar para socios", 'Uno por línea, con el formato: valor|descripción'],
            ['parque_acuatico_contenido', 'pa.ubicacion_titulo', 'Bloque 1: título', 'text', 'Un parque en plena naturaleza', null],
            ['parque_acuatico_contenido', 'pa.ubicacion_texto', 'Bloque 1: texto', 'textarea', 'Situado en el mismo cerro colindante al Country Club, a la misma altura, en un complejo turístico con una extensión de 32 hectáreas.', null],
            ['parque_acuatico_contenido', 'pa.ubicacion_imagen', 'Bloque 1: imagen', 'image', '/img/parque-acuatico/ubicacion.jpg', null],
            ['parque_acuatico_contenido', 'pa.complejo_titulo', 'Bloque 2: título', 'text', 'Parte de un gran complejo', null],
            ['parque_acuatico_contenido', 'pa.complejo_texto', 'Bloque 2: texto', 'textarea', 'Complejo turístico que, en conjunto con La Cumbre Resort Hotel y Villa Alemana, formará parte del atractivo del lugar.', null],
            ['parque_acuatico_contenido', 'pa.complejo_imagen', 'Bloque 2: imagen', 'image', '/img/parque-acuatico/galeria/parque-4.jpg', null],
            ['parque_acuatico_contenido', 'pa.galeria_titulo', 'Galería: título', 'text', 'Conoce el parque', null],
            ['parque_acuatico_contenido', 'pa.galeria_texto', 'Galería: texto', 'textarea', 'Piscinas, juegos y espacios verdes para disfrutar en familia.', null],
            ['parque_acuatico_contenido', 'pa.galeria', 'Galería: fotos', 'gallery', self::gallery('parque-acuatico/galeria/parque', range(1, 7)), null],
            ['parque_acuatico_contenido', 'pa.cta_titulo', 'Llamado final: título', 'text', 'Pasaporte vitalicio para tu familia', null],
            ['parque_acuatico_contenido', 'pa.cta_texto', 'Llamado final: texto', 'textarea', 'Siendo socio del Country Club Residencial, tu familia accede a beneficios especiales en el Parque Acuático.', null],
            ['parque_acuatico_contenido', 'pa.cta_boton', 'Llamado final: botón', 'text', 'Conocer el Country Club', null],
            ['parque_acuatico_contenido', 'pa.cta_enlace', 'Llamado final: enlace', 'url', '/country-club', null],

            // ══════════ PÁGINA: GALERÍA (/galeria) ══════════
            ['galeria_portada', 'gal.portada_imagen', 'Imagen de portada', 'image', '/img/galeria/foto-1.jpg', 'Imagen ancha y horizontal.'],
            ['galeria_portada', 'gal.portada_etiqueta', 'Etiqueta', 'text', 'Imágenes y videos', null],
            ['galeria_portada', 'gal.portada_titulo', 'Título', 'text', 'Galería', null],
            ['galeria_portada', 'gal.portada_subtitulo', 'Subtítulo', 'textarea', 'Recorre en imágenes y videos cada rincón de La Reserva del Ybytyruzu.', null],

            ['galeria_contenido', 'gal.fotos_titulo', 'Fotos: título', 'text', 'Pórticos de acceso', null],
            ['galeria_contenido', 'gal.fotos_texto', 'Fotos: texto', 'textarea', 'La bienvenida a La Reserva Country Club Residencial.', null],
            ['galeria_contenido', 'gal.fotos', 'Fotos', 'gallery', self::gallery('galeria/foto', range(1, 6)), null],
            ['galeria_contenido', 'gal.videos_titulo', 'Videos: título', 'text', 'Videos', null],
            ['galeria_contenido', 'gal.video1_titulo', 'Video 1: título', 'text', 'Paseo Alemán', null],
            ['galeria_contenido', 'gal.video1', 'Video 1', 'video', '/video/paseo-aleman.mp4', null],
            ['galeria_contenido', 'gal.video1_portada', 'Video 1: miniatura', 'image', '/img/home/paseo-aleman.jpg', 'Imagen que se ve antes de reproducir.'],
            ['galeria_contenido', 'gal.video2_titulo', 'Video 2: título', 'text', 'Pórticos de acceso', null],
            ['galeria_contenido', 'gal.video2', 'Video 2', 'video', '/video/porticos-acceso.mp4', null],
            ['galeria_contenido', 'gal.video2_portada', 'Video 2: miniatura', 'image', '/img/galeria/foto-4.jpg', 'Imagen que se ve antes de reproducir.'],
            ['galeria_contenido', 'gal.proyectos_titulo', 'Galerías por proyecto: título', 'text', 'Galerías por proyecto', null],

            // ══════════ PÁGINA: BLOG (/blog) ══════════
            ['blog', 'blog.portada_imagen', 'Imagen de portada', 'image', '/img/home/portada.png', 'Imagen ancha y horizontal.'],
            ['blog', 'blog.portada_etiqueta', 'Etiqueta', 'text', 'Novedades', null],
            ['blog', 'blog.portada_titulo', 'Título', 'text', 'Blog', null],
            ['blog', 'blog.portada_subtitulo', 'Subtítulo', 'textarea', 'Noticias, avances de obra y novedades de La Reserva del Ybytyruzu.', null],
            ['blog', 'blog.vacio_texto', 'Texto cuando no hay entradas', 'text', 'Muy pronto compartiremos novedades. ¡Vuelve a visitarnos!', null],

            // ── Pie de página ────────────────────────────────────────
            ['pie', 'pie.suscripcion_titulo', 'Suscripción: título', 'text', 'Suscripción', null],
            ['pie', 'pie.suscripcion_texto', 'Suscripción: texto', 'text', 'Recibe novedades y lanzamientos en tu correo.', null],
        ];

        foreach ($fields as $i => [$section, $key, $label, $type, $value, $help]) {
            $content = Content::firstOrNew(['key' => $key]);
            $content->fill([
                'section' => $section,
                'label' => $label,
                'type' => $type,
                'help' => $help,
                'sort' => ($i + 1) * 10,
            ]);

            if (! $content->exists || blank($content->value)) {
                $content->value = $value;
            }

            $content->save();
        }
    }

    /** JSON con las imágenes por defecto de una galería: /img/{prefix}-{n}.jpg */
    private static function gallery(string $prefix, array $numbers): string
    {
        return json_encode(array_map(fn ($i) => "/img/{$prefix}-{$i}.jpg", $numbers), JSON_UNESCAPED_SLASHES);
    }
}
