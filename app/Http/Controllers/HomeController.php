<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\View\View;

/**
 * Portada. Es "invocable": solo tiene __invoke() porque solo hace una cosa.
 * En la ruta se escribe sin método: Route::get('/', HomeController::class).
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Las 3 próximas actividades. with() evita el problema N+1 (sesión 5).
        $activities = Activity::with(['category', 'organizer'])
            ->withCount('attendees')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->take(3)
            ->get();

        return view('home', compact('activities'));
    }
}
