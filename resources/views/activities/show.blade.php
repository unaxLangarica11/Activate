{{-- :title con dos puntos → le pasamos una variable, no un texto fijo --}}
<x-layout :title="$activity->title">
    <p><a href="{{ route('activities.index') }}">← Volver al listado</a></p>

    <p>
        <a href="{{ route('categories.show', $activity->category) }}" class="activity-card__category">
            {{ $activity->category->name }}
        </a>
    </p>

    <h1>{{ $activity->title }}</h1>

    <article>
        <p>{{ $activity->description }}</p>

        <ul>
            <li><strong>Lugar:</strong> {{ $activity->location }}</li>
            <li><strong>Fecha:</strong> {{ $activity->starts_at->translatedFormat('l j \d\e F, H:i') }}</li>
            <li>
                <strong>Organiza:</strong>
                <a href="{{ route('users.show', $activity->organizer) }}">{{ $activity->organizer->name }}</a>
            </li>
        </ul>
    </article>

    {{-- Sesión 7: Editar es un ENLACE (GET, solo muestra un formulario).
         Borrar es un FORMULARIO (modifica datos) con @csrf y @method('DELETE'). --}}
    <div class="actions">
        <a href="{{ route('activities.edit', $activity) }}" role="button">Editar</a>

        <form method="POST" action="{{ route('activities.destroy', $activity) }}"
            onsubmit="return confirm('¿Seguro que quieres borrar esta actividad?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Borrar</button>
        </form>
    </div>

    <h2>Asistentes</h2>

    <p>👥 Inscritos: {{ $activity->attendees->count() }} / {{ $activity->capacity }}</p>

    {{-- @forelse: como @foreach, pero con un caso @empty si la lista está vacía --}}
    <ul>
        @forelse ($activity->attendees as $attendee)
            <li>
                {{ $attendee->name }}
                <small>(desde {{ $attendee->pivot->created_at->diffForHumans() }})</small>
            </li>
        @empty
            <li>Todavía no hay nadie inscrito.</li>
        @endforelse
    </ul>
</x-layout>
