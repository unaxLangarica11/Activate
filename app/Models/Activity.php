<?php

namespace App\Models;

use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Modelo Eloquent: la clase representa la tabla "activities", cada objeto una fila.
 *
 * #[Fillable]: campos que se pueden rellenar en bloque con create()/update().
 * user_id NO está: así nadie puede colarlo desde el formulario.
 */
#[Fillable(['category_id', 'title', 'description', 'location', 'starts_at', 'capacity'])]
class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasFactory;

    /**
     * Casts: starts_at pasa de texto a objeto fecha (Carbon), para poder hacer
     * $activity->starts_at->translatedFormat(...) o ->diffForHumans().
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
        ];
    }

    /** N:1 → cada actividad pertenece a una categoría (columna category_id). */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** N:1 → quien la organiza. La columna es user_id, no organizer_id: hay que indicarla. */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** N:M → usuarios inscritos, a través de la tabla pivote activity_user. */
    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
