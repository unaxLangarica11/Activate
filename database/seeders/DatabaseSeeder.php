<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Rellena la BD con datos de prueba.
 * Se ejecuta con: php artisan migrate:fresh --seed  (borra todo, migra y siembra)
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Crear las categorías
        $categoryNames = ['Taller', 'Charla', 'Excursión', 'Deporte', 'Hackathon'];
        $categories = [];

        foreach ($categoryNames as $name) {
            $category = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
            $categories[] = $category;
        }

        // 2. Crear usuarios: el demo (organiza lo que se publica desde el formulario) y 10 más
        $demo = User::factory()->create([
            'name' => 'Usuario Demo',
            'email' => 'demo@activate.test',
        ]);

        $users = User::factory(10)->create();
        $users->push($demo);

        // 3. Crear actividades futuras. recycle(): reutiliza usuarios y categorías que ya existen
        $activities = Activity::factory(24)
            ->recycle($users)
            ->recycle($categories)
            ->create();

        // 4. Crear actividades pasadas (state past() de la factory)
        Activity::factory(6)
            ->past()
            ->recycle($users)
            ->recycle($categories)
            ->create();

        // 5. Asignar asistentes a cada actividad
        foreach ($activities as $activity) {
            // Usuarios que no son quien organiza la actividad
            $availableUsers = [];
            foreach ($users as $user) {
                if ($user->id != $activity->user_id) {
                    $availableUsers[] = $user->id;
                }
            }

            // Entre 0 y 6 asistentes al azar
            $numberOfAttendees = rand(0, 6);
            $attendees = collect($availableUsers)->random($numberOfAttendees);

            // attach(): guarda filas en la tabla pivote activity_user
            $activity->attendees()->attach($attendees);
        }

        // 6. Categoría sin actividades, para ver el mensaje de "no hay actividades"
        Category::create(['name' => 'Cultura', 'slug' => 'cultura']);
    }
}
