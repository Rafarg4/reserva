@php
    $phones = preg_split('/\s*[–—,\-]\s*(?=\d)/u', (string) content('contacto.telefonos'), -1, PREG_SPLIT_NO_EMPTY);
    $address = content('contacto.direccion');
    $hasContactErrors = $errors->contact->any();
@endphp

{{-- ═══════════════ CONTACTO ═══════════════ --}}
<section class="section contact" id="contacto">
    <div class="container contact-grid">
        <div class="contact-form-card reveal">
            <span class="eyebrow">Contacto</span>
            <h2 {{ editable('contacto.titulo') }}>{{ content('contacto.titulo', 'Formulario para consultas') }}</h2>
            @if (content('contacto.subtitulo'))<p class="muted" {{ editable('contacto.subtitulo') }}>{{ content('contacto.subtitulo') }}</p>@endif

            @if (session('contact_ok'))
                <div class="form-success-box">
                    <x-admin.icon name="check-circle" :size="22" />
                    <div>
                        <strong>¡Mensaje enviado!</strong>
                        <p>Gracias por escribirnos, te responderemos a la brevedad.</p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="contact-form" novalidate>
                @csrf
                <div class="hp" aria-hidden="true"><label>No completar <input type="text" name="zx_confirmacion" value="" tabindex="-1" autocomplete="one-time-code" data-lpignore="true" data-1p-ignore data-form-type="other"></label></div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="c-name">Tu nombre</label>
                        <input type="text" id="c-name" name="name" value="{{ old('name') }}" required maxlength="120" @class(['invalid' => $errors->contact->has('name')])>
                        @error('name', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-field">
                        <label for="c-email">Tu correo electrónico</label>
                        <input type="email" id="c-email" name="email" value="{{ $hasContactErrors ? old('email') : '' }}" required @class(['invalid' => $errors->contact->has('email')])>
                        @error('email', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-field">
                    <label for="c-subject">Asunto</label>
                    <input type="text" id="c-subject" name="subject" value="{{ old('subject') }}" required maxlength="160" @class(['invalid' => $errors->contact->has('subject')])>
                    @error('subject', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field">
                    <label for="c-message">Tu mensaje <span class="optional">(opcional)</span></label>
                    <textarea id="c-message" name="message" rows="5" maxlength="5000">{{ old('message') }}</textarea>
                    @error('message', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    Enviar consulta <x-admin.icon name="send" :size="18" />
                </button>
            </form>
        </div>

        <div class="contact-info">
            <div class="info-card reveal">
                <span class="info-icon"><x-admin.icon name="map-pin" :size="22" /></span>
                <div>
                    <h3 {{ editable('contacto.oficina_titulo') }}>{{ content('contacto.oficina_titulo', 'Encuéntranos en la oficina') }}</h3>
                    <p {{ editable('contacto.direccion') }}>{{ $address }}</p>
                    @if ($address)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" rel="noopener" class="link-arrow">
                            Cómo llegar <x-admin.icon name="arrow-right" :size="15" />
                        </a>
                    @endif
                </div>
            </div>

            <div class="info-card reveal">
                <span class="info-icon"><x-admin.icon name="phone" :size="22" /></span>
                <div>
                    <h3>Contacto</h3>
                    @if (content('contacto.nombre'))<p {{ editable('contacto.nombre') }}>{{ content('contacto.nombre') }}</p>@endif
                    <div class="phone-list" {{ editable('contacto.telefonos', modal: true) }}>
                        @foreach ($phones as $phone)
                            <a href="tel:{{ preg_replace('/\D/', '', $phone) }}">{{ trim($phone) }}</a>
                        @endforeach
                    </div>
                    @if (content('contacto.email'))
                        <a href="mailto:{{ content('contacto.email') }}">{{ content('contacto.email') }}</a>
                    @endif
                </div>
            </div>

            <div class="info-card reveal">
                <span class="info-icon"><x-admin.icon name="heart" :size="22" /></span>
                <div>
                    <h3>Nuestras redes</h3>
                    <p>Síguenos y entérate de todas las novedades.</p>
                    <div class="social-buttons">
                        @if (content('general.facebook'))
                            <a href="{{ content('general.facebook') }}" target="_blank" rel="noopener" class="social-btn fb" {{ editable_link('general.facebook') }}><x-admin.icon name="facebook" :size="18" /> Facebook</a>
                        @endif
                        @if (content('general.whatsapp'))
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', content('general.whatsapp')) }}" target="_blank" rel="noopener" class="social-btn wa" {{ editable('general.whatsapp', modal: true) }}><x-admin.icon name="message-circle" :size="18" /> WhatsApp</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($hasContactErrors)
    @push('scripts')
        <script>document.addEventListener('DOMContentLoaded', function () { document.getElementById('contacto').scrollIntoView(); });</script>
    @endpush
@endif
