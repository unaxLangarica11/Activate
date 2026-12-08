{{-- Mensaje flash: se guarda en la sesión con ->with('success', '...') y solo dura una petición --}}
@if (session('success'))
    <div class="flash flash--success" role="status">{{ session('success') }}</div>
@endif
