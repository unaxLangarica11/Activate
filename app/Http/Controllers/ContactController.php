<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Sesión 6 · Reto "Formulario de contacto".
 */
class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact.create', [
            'subjects' => ContactMessage::SUBJECTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            // 1) Reglas
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email'],
                // Rule::in: solo los valores permitidos. "hackeo" → error
                'subject' => ['required', Rule::in(array_keys(ContactMessage::SUBJECTS))],
                'message' => ['required', 'string', 'min:20', 'max:2000'],
                'privacy' => ['accepted'], // casilla marcada
            ],
            // 2) Mensajes personalizados
            [
                'privacy.accepted' => 'Debes aceptar la política de privacidad.',
            ],
            // 3) Nombres de los campos en los mensajes ("El campo nombre es obligatorio")
            [
                'name' => 'nombre',
                'email' => 'correo electrónico',
                'subject' => 'asunto',
                'message' => 'mensaje',
                'privacy' => 'política de privacidad',
            ],
        );

        // privacy se valida pero NO se guarda: no es una columna de la tabla.
        ContactMessage::create(Arr::except($validated, 'privacy'));

        return redirect()->route('contact.create')
            ->with('success', 'Gracias por tu mensaje. Te responderemos pronto.');
    }
}
