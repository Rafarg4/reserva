<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('site.home');
    }

    public function countryClub(): View
    {
        return view('site.country-club');
    }

    public function laCumbre(): View
    {
        return view('site.la-cumbre');
    }

    public function parqueAcuatico(): View
    {
        return view('site.parque-acuatico');
    }

    public function galeria(): View
    {
        return view('site.galeria');
    }

    public function contact(Request $request): RedirectResponse
    {
        // Campo trampa para bots: los humanos no lo ven, así que debe venir vacío.
        if ($this->isBot($request, 'contacto')) {
            return $this->backTo('contacto')->with('contact_ok', true);
        }

        $data = $request->validateWithBag('contact', [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:5000'],
        ], [], [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'subject' => 'asunto',
            'message' => 'mensaje',
        ]);

        ContactMessage::create([...$data, 'ip' => $request->ip()]);

        return $this->backTo('contacto')->with('contact_ok', true);
    }

    public function subscribe(Request $request): RedirectResponse
    {
        if ($this->isBot($request, 'suscripcion')) {
            return $this->backTo('suscripcion')->with('subscribe_ok', true);
        }

        $data = $request->validateWithBag('subscribe', [
            'email' => ['required', 'email', 'max:255'],
        ], [], ['email' => 'email']);

        Subscriber::firstOrCreate(['email' => mb_strtolower($data['email'])]);

        return $this->backTo('suscripcion')->with('subscribe_ok', true);
    }

    /**
     * Detecta envíos de robots con un campo invisible que las personas no completan.
     * Usa un nombre que los navegadores no autocompletan (antes "website" se autocompletaba).
     */
    private function isBot(Request $request, string $form): bool
    {
        if (blank($request->input('zx_confirmacion'))) {
            return false;
        }

        Log::info("Formulario de {$form} descartado por el filtro anti-bots.", ['ip' => $request->ip()]);

        return true;
    }

    /**
     * Vuelve a la página desde donde se envió el formulario (solo si es de este mismo sitio).
     */
    private function backTo(string $fragment): RedirectResponse
    {
        $previous = strtok(url()->previous(), '#');
        $sameSite = parse_url($previous, PHP_URL_HOST) === request()->getHost();

        return redirect()->to(($sameSite ? $previous : route('home')).'#'.$fragment);
    }
}
