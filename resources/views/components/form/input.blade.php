{{-- Sesión 6 · Extra: campo de formulario reutilizable.
     Uso: <x-form.input name="email" label="Correo" type="email" /> --}}
@props(['name', 'label', 'type' => 'text'])

<label for="{{ $name }}">{{ $label }}</label>
<input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}"
    @error($name) aria-invalid="true" @enderror
    {{ $attributes }}>
@error($name)
    <small class="field-error">{{ $message }}</small>
@enderror
