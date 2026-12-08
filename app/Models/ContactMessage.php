<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Sesión 6 · Reto contacto. Tabla contact_messages.
 * read_at (sesión 7): fecha de lectura, null = no leído.
 */
#[Fillable(['name', 'email', 'subject', 'message', 'read_at'])]
class ContactMessage extends Model
{
    /** Valores permitidos para el asunto → etiqueta que se ve en el <select>. */
    public const SUBJECTS = [
        'duda' => 'Duda',
        'propuesta' => 'Propuesta',
        'incidencia' => 'Incidencia',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime', // para poder hacer ->diffForHumans(): "leído hace 5 min"
        ];
    }
}
