<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Route model binding: la ruta es /categories/{category:slug}, así que
     * Laravel busca la categoría por su slug y, si no existe, devuelve 404 solo.
     */
    public function show(Category $category): View
    {
        $activities = $category->activities()
            ->with(['category', 'organizer'])
            ->withCount('attendees')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        return view('categories.show', compact('category', 'activities'));
    }
}
