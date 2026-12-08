<x-layout title="Mensajes de contacto">
    <h1>Mensajes de contacto</h1>

    <p>Tienes <strong>{{ $unreadCount }}</strong> mensajes sin leer.</p>

    @if ($messages->isEmpty())
        <p>Todavía no ha llegado ningún mensaje.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>De</th>
                    <th>Asunto</th>
                    <th>Recibido</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($messages as $message)
                    {{-- @class: añade la clase "unread" solo si no está leído --}}
                    <tr @class(['unread' => $message->read_at === null])>
                        <td><a href="{{ route('contact-messages.show', $message) }}">{{ $message->name }}</a></td>
                        <td>{{ $message->subject }}</td>
                        <td>{{ $message->created_at->diffForHumans() }}</td>
                        <td>
                            @if ($message->read_at)
                                Leído {{ $message->read_at->diffForHumans() }}
                            @else
                                <strong>No leído</strong>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $messages->links() }}
    @endif
</x-layout>
