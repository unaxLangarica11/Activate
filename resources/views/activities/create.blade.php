<x-layout title="Nueva actividad">
    <h1>Nueva actividad</h1>

    {{-- novalidate: desactiva la validación del navegador para probar la del servidor --}}
    <form method="POST" action="{{ route('activities.store') }}" novalidate>
        @include('activities._form')

        <button type="submit">Publicar</button>
    </form>
</x-layout>
