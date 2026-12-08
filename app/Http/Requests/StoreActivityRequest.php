<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Sesión 7 · Form Request: saca la validación del controlador.
 * Creada con: php artisan make:request StoreActivityRequest
 *
 * Laravel la ejecuta solo, antes de entrar en store():
 *   1. authorize()  → ¿puede hacerlo? (false = 403)
 *   2. rules()      → si falla, vuelve al formulario con los errores
 */
class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        // ⚠️ make:request genera "return false" → todo daría 403. De momento, todos pueden.
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:20'],
            'location' => ['required', 'string', 'max:120'],
            'starts_at' => ['required', 'date', 'after:now'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ];
    }

    /** Mensajes personalizados (antes, 2.º argumento de validate()). */
    public function messages(): array
    {
        return [
            'starts_at.after' => 'La actividad tiene que programarse en el futuro.',
        ];
    }

    /** Nombres de los campos en los mensajes (antes, 3.er argumento de validate()). */
    public function attributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descripción',
            'location' => 'lugar',
            'starts_at' => 'fecha de inicio',
            'capacity' => 'plazas',
            'category_id' => 'categoría',
        ];
    }
}
