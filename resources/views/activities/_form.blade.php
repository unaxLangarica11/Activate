{{-- Sesión 7 · Campos compartidos por create.blade.php y edit.blade.php.
     El guion bajo del nombre indica que es un trozo, no una página completa.

     old('campo', $porDefecto):
       - si la validación falló → lo que escribió el usuario
       - si no → el valor de la actividad (vacío al crear, el guardado al editar) --}}
@csrf

<label for="title">Título</label>
<input id="title" name="title" value="{{ old('title', $activity->title) }}"
    @error('title') aria-invalid="true" @enderror>
@error('title')
    <small class="field-error">{{ $message }}</small>
@enderror

<label for="description">Descripción</label>
{{-- En un textarea el valor va ENTRE las etiquetas --}}
<textarea id="description" name="description" rows="4"
    @error('description') aria-invalid="true" @enderror>{{ old('description', $activity->description) }}</textarea>
@error('description')
    <small class="field-error">{{ $message }}</small>
@enderror

<label for="location">Lugar</label>
<input id="location" name="location" value="{{ old('location', $activity->location) }}"
    @error('location') aria-invalid="true" @enderror>
@error('location')
    <small class="field-error">{{ $message }}</small>
@enderror

<div class="grid">
    <div>
        <label for="starts_at">Fecha</label>
        {{-- datetime-local necesita el formato 2026-12-02T16:00.
             ?-> : al crear, starts_at es null y así no da error --}}
        <input type="datetime-local" id="starts_at" name="starts_at"
            value="{{ old('starts_at', $activity->starts_at?->format('Y-m-d\TH:i')) }}"
            @error('starts_at') aria-invalid="true" @enderror>
        @error('starts_at')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="capacity">Plazas</label>
        <input type="number" id="capacity" name="capacity" min="1" max="500"
            value="{{ old('capacity', $activity->capacity) }}"
            @error('capacity') aria-invalid="true" @enderror>
        @error('capacity')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>
</div>

<label for="category_id">Categoría</label>
<select id="category_id" name="category_id" @error('category_id') aria-invalid="true" @enderror>
    <option value="">Elige una categoría…</option>
    @foreach ($categories as $category)
        {{-- El <select> envía el id, no el nombre --}}
        <option value="{{ $category->id }}"
            @selected(old('category_id', $activity->category_id) == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id')
    <small class="field-error">{{ $message }}</small>
@enderror
