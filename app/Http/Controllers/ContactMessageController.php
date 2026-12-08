<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Sesión 7 · Reto "Mensajes de contacto".
 * Recurso limitado a 4 acciones: index, show, update y destroy.
 *
 * ⚠️ La ruta es /contact-messages/{contact_message}, así que la variable
 * tiene que llamarse $contactMessage. Con otro nombre no funciona el binding.
 */
class ContactMessageController extends Controller
{
    public function index(): View
    {
        $messages = ContactMessage::latest()->paginate(10);
        $unreadCount = ContactMessage::whereNull('read_at')->count();

        return view('contact-messages.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $contactMessage): View
    {
        return view('contact-messages.show', compact('contactMessage'));
    }

    // Marcar como leído: guarda la fecha de ahora en read_at
    public function update(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->update(['read_at' => now()]);

        return redirect()->route('contact-messages.index')
            ->with('success', 'Mensaje marcado como leído.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()->route('contact-messages.index')
            ->with('success', 'Mensaje eliminado.');
    }
}
