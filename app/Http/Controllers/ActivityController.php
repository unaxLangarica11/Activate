<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;
use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controlador de recurso: las 7 acciones de Route::resource('activities', ...).
 *
 *   GET     /activities                 index    listado
 *   GET     /activities/create          create   formulario de alta
 *   POST    /activities                 store    guardar el alta
 *   GET     /activities/{activity}      show     detalle
 *   GET     /activities/{activity}/edit edit     formulario de edición
 *   PUT     /activities/{activity}      update   guardar la edición
 *   DELETE  /activities/{activity}      destroy  borrar
 */
class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = Activity::with(['category', 'organizer']) // eager loading: sin N+1
            ->withCount('attendees')                              // crea $activity->attendees_count
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();                                  // conserva ?page= y otros parámetros

        return view('activities.index', compact('activities'));
    }

    public function create(): View
    {
        return view('activities.create', [
            // Actividad vacía y sin guardar: así $activity existe siempre en _form.blade.php
            'activity' => new Activity(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * StoreActivityRequest valida ANTES de entrar aquí. Si falla, Laravel
     * vuelve al formulario con los errores y este método ni se ejecuta.
     */
    public function store(StoreActivityRequest $request): RedirectResponse
    {
        // ⚠️ Provisional: hasta la sesión 8 (login) organiza siempre el usuario demo.
        $organizer = User::where('email', 'demo@activate.test')->firstOrFail();

        // validated(): solo los campos con reglas. Nunca $request->all().
        $activity = $organizer->organizedActivities()->create($request->validated());

        // Patrón POST/Redirect/GET + mensaje flash: F5 ya no duplica la actividad.
        return redirect()->route('activities.show', $activity)
            ->with('success', 'Actividad publicada.');
    }

    /**
     * Route model binding: {activity} en la URL → Laravel hace Activity::findOrFail($id).
     */
    public function show(Activity $activity): View
    {
        // load() = eager loading de un modelo que ya tenemos.
        $activity->load(['category', 'organizer', 'attendees']);

        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity): View
    {
        return view('activities.edit', [
            'activity' => $activity,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateActivityRequest $request, Activity $activity): RedirectResponse
    {
        $activity->update($request->validated());

        return redirect()->route('activities.show', $activity)
            ->with('success', 'Actividad actualizada.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        // Las inscripciones (activity_user) se borran solas: cascadeOnDelete en la migración.
        $activity->delete();

        return redirect()->route('activities.index')
            ->with('success', 'Actividad eliminada.');
    }
}
