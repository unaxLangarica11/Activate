<x-layout :title="'Mensaje de ' . $contactMessage->name">
    <p><a href="{{ route('contact-messages.index') }}">← Volver a los mensajes</a></p>

    <h1>Mensaje de {{ $contactMessage->name }}</h1>

    <article>
        <ul>
            <li><strong>Correo:</strong> {{ $contactMessage->email }}</li>
            <li><strong>Asunto:</strong> {{ $contactMessage->subject }}</li>
            <li><strong>Recibido:</strong> {{ $contactMessage->created_at->diffForHumans() }}</li>
            <li>
                <strong>Estado:</strong>
                @if ($contactMessage->read_at)
                    Leído {{ $contactMessage->read_at->diffForHumans() }}
                @else
                    No leído
                @endif
            </li>
        </ul>

        <p>{{ $contactMessage->message }}</p>
    </article>

    <div class="actions">
        {{-- Marcar como leído: PATCH (cambia un solo campo). Nunca con un enlace GET --}}
        @if ($contactMessage->read_at === null)
            <form method="POST" action="{{ route('contact-messages.update', $contactMessage) }}">
                @csrf
                @method('PATCH')
                <button type="submit">Marcar como leído</button>
            </form>
        @endif

        <form method="POST" action="{{ route('contact-messages.destroy', $contactMessage) }}"
            onsubmit="return confirm('¿Seguro que quieres borrar este mensaje?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Borrar</button>
        </form>
    </div>
</x-layout>
