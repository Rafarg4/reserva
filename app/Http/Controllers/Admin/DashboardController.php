<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Content;
use App\Models\Subscriber;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Secciones', 'icon' => 'layers', 'color' => '', 'value' => Content::query()->distinct()->count('section')],
                ['label' => 'Campos editables', 'icon' => 'file-text', 'color' => 'green', 'value' => Content::query()->count()],
                ['label' => 'Mensajes sin leer', 'icon' => 'inbox', 'color' => 'rose', 'value' => ContactMessage::query()->unread()->count()],
                ['label' => 'Suscriptores', 'icon' => 'mail', 'color' => 'amber', 'value' => Subscriber::query()->count()],
            ],
            'recent' => Content::query()->latest('updated_at')->limit(6)->get(),
            'messages' => ContactMessage::query()->latest()->limit(5)->get(),
        ]);
    }
}
