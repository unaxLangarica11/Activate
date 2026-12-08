<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Sesión 6 · Reto formulario de contacto + Sesión 7 · Reto mensajes de contacto.
 */
class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ane Etxeberria',
            'email' => 'ane@example.com',
            'subject' => 'propuesta',
            'message' => 'Me gustaría proponer un taller de fotografía.',
            'privacy' => '1',
        ], $overrides);
    }

    // ---------- Formulario (sesión 6) ----------

    public function test_contact_form_is_shown(): void
    {
        $this->get(route('contact.create'))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="privacy"', false);
    }

    public function test_valid_message_is_stored_without_privacy(): void
    {
        $this->post(route('contact.store'), $this->validPayload())
            ->assertRedirect(route('contact.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'ane@example.com', 'subject' => 'propuesta']);
        $this->assertArrayNotHasKey('privacy', ContactMessage::sole()->getAttributes());
    }

    public function test_unknown_subject_is_rejected(): void
    {
        $this->post(route('contact.store'), $this->validPayload(['subject' => 'hackeo']))
            ->assertSessionHasErrors('subject');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_privacy_must_be_accepted(): void
    {
        $this->post(route('contact.store'), $this->validPayload(['privacy' => null]))
            ->assertSessionHasErrors(['privacy' => 'Debes aceptar la política de privacidad.']);
    }

    public function test_message_length_is_validated(): void
    {
        $this->post(route('contact.store'), $this->validPayload(['message' => 'Corto']))
            ->assertSessionHasErrors('message');

        $this->post(route('contact.store'), $this->validPayload(['message' => str_repeat('a', 2001)]))
            ->assertSessionHasErrors('message');
    }

    public function test_old_input_is_kept_including_the_select(): void
    {
        $this->from(route('contact.create'))
            ->followingRedirects()
            ->post(route('contact.store'), $this->validPayload(['email' => 'no-es-un-email']))
            ->assertSee('value="no-es-un-email"', false)
            ->assertSee('value="propuesta" selected', false);
    }

    // ---------- Mensajes (sesión 7) ----------

    private function createMessage(): ContactMessage
    {
        return ContactMessage::create([
            'name' => 'Ane',
            'email' => 'ane@example.com',
            'subject' => 'duda',
            'message' => 'Un mensaje de prueba con más de veinte caracteres.',
        ]);
    }

    public function test_messages_list_shows_unread_count(): void
    {
        $this->createMessage();
        $this->createMessage();

        $this->get(route('contact-messages.index'))
            ->assertOk()
            ->assertSee('<strong>2</strong> mensajes sin leer', false);
    }

    public function test_message_detail_is_shown(): void
    {
        $message = $this->createMessage();

        $this->get(route('contact-messages.show', $message))
            ->assertOk()
            ->assertSee('ane@example.com');
    }

    public function test_message_is_marked_as_read_with_patch(): void
    {
        $message = $this->createMessage();

        $this->patch(route('contact-messages.update', $message))
            ->assertRedirect(route('contact-messages.index'));

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_message_is_deleted(): void
    {
        $message = $this->createMessage();

        $this->delete(route('contact-messages.destroy', $message))
            ->assertRedirect(route('contact-messages.index'));

        $this->assertDatabaseCount('contact_messages', 0);
    }
}
