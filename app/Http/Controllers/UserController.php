<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

/**
 * Sesión 5 · Reto "Perfil del organizador".
 */
class UserController extends Controller
{
    public function show(User $user): View
    {
        // Actividades futuras que organiza
        $activities = $user->organizedActivities()
            ->with(['category', 'organizer'])
            ->withCount('attendees')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        // A cuántas se ha apuntado: un COUNT en SQL, sin traer las actividades
        $joinedActivitiesCount = $user->joinedActivities()->count();

        return view('users.show', compact('user', 'activities', 'joinedActivitiesCount'));
    }
}
