<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Sesiones 6 y 7 · Crear, editar y borrar actividades.
 * Se ejecutan con: php artisan test
 */
class ActivityFormTest extends TestCase
{
    use RefreshDatabase;

    private User $demoUser;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->demoUser = User::factory()->create(['email' => 'demo@activate.test']);
        $this->category = Category::factory()->create(['name' => 'Tecnología']);
    }

    /** Datos válidos de un formulario; $overrides cambia los que queramos. */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Taller de Git',
            'description' => 'Aprende a usar ramas, commits y pull requests.',
            'location' => 'Aula 101',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => '20',
            'category_id' => (string) $this->category->id,
        ], $overrides);
    }

    // ---------- Crear (sesión 6) ----------

    public function test_create_form_is_shown_with_csrf_token(): void
    {
        $this->get(route('activities.create'))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('Tecnología');
    }

    public function test_valid_activity_is_stored_and_redirects_with_flash(): void
    {
        $response = $this->post(route('activities.store'), $this->validPayload());

        $activity = Activity::sole();
        $response->assertRedirect(route('activities.show', $activity))
            ->assertSessionHas('success');

        $this->assertSame($this->demoUser->id, $activity->user_id);
        $this->get(route('activities.show', $activity))->assertSee('Actividad publicada.');
    }

    public function test_empty_form_returns_errors(): void
    {
        $this->from(route('activities.create'))
            ->post(route('activities.store'), [])
            ->assertRedirect(route('activities.create'))
            ->assertSessionHasErrors(['title', 'description', 'location', 'starts_at', 'capacity', 'category_id']);

        $this->assertDatabaseCount('activities', 0);
    }

    public function test_validation_messages_are_in_spanish(): void
    {
        $this->post(route('activities.store'), $this->validPayload(['title' => '']))
            ->assertSessionHasErrors(['title' => 'El campo título es obligatorio.']);
    }

    public function test_past_date_uses_the_custom_message(): void
    {
        $this->post(route('activities.store'), $this->validPayload(['starts_at' => '1990-01-01T10:00']))
            ->assertSessionHasErrors(['starts_at' => 'La actividad tiene que programarse en el futuro.']);
    }

    public function test_injected_user_id_is_ignored(): void
    {
        $otherUser = User::factory()->create();

        $this->post(route('activities.store'), $this->validPayload(['user_id' => $otherUser->id]));

        $this->assertSame($this->demoUser->id, Activity::sole()->user_id);
    }

    public function test_old_input_is_kept_after_a_failed_validation(): void
    {
        $this->from(route('activities.create'))
            ->followingRedirects()
            ->post(route('activities.store'), $this->validPayload(['title' => 'Git']))
            ->assertSee('value="Git"', false)
            ->assertSee('aria-invalid="true"', false);
    }

    // ---------- Editar y borrar (sesión 7) ----------

    public function test_edit_form_is_filled_with_the_activity(): void
    {
        $activity = Activity::factory()->for($this->category)->create(['title' => 'Charla de Laravel']);

        $this->get(route('activities.edit', $activity))
            ->assertOk()
            ->assertSee('value="Charla de Laravel"', false)
            ->assertSee('name="_method" value="PUT"', false);
    }

    public function test_activity_is_updated(): void
    {
        $activity = Activity::factory()->for($this->category)->create();

        $this->put(route('activities.update', $activity), $this->validPayload(['title' => 'Título cambiado']))
            ->assertRedirect(route('activities.show', $activity))
            ->assertSessionHas('success', 'Actividad actualizada.');

        $this->assertSame('Título cambiado', $activity->fresh()->title);
    }

    public function test_update_with_errors_keeps_the_activity_unchanged(): void
    {
        $activity = Activity::factory()->for($this->category)->create(['title' => 'Título original']);

        $this->put(route('activities.update', $activity), $this->validPayload(['title' => '']))
            ->assertSessionHasErrors('title');

        $this->assertSame('Título original', $activity->fresh()->title);
    }

    public function test_activity_is_deleted_with_its_attendees(): void
    {
        $activity = Activity::factory()->for($this->category)->create();
        $activity->attendees()->attach(User::factory()->create());

        $this->delete(route('activities.destroy', $activity))
            ->assertRedirect(route('activities.index'))
            ->assertSessionHas('success', 'Actividad eliminada.');

        $this->assertDatabaseCount('activities', 0);
        $this->assertDatabaseCount('activity_user', 0);
    }

    public function test_get_never_deletes(): void
    {
        $activity = Activity::factory()->for($this->category)->create();

        $this->get('/activities/'.$activity->id.'/delete')->assertNotFound();

        $this->assertDatabaseCount('activities', 1);
    }
}
