<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    public function test_contact_page_can_be_rendered_by_a_guest(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Contactez-nous');
    }

    public function test_contact_form_sends_an_email(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'nom' => 'Awa Diallo',
            'email' => 'awa@example.test',
            'sujet' => 'Question sur les notes',
            'contenu' => 'Bonjour, comment consulter mes notes ?',
        ]);

        $response->assertRedirect(route('contact'))->assertSessionHas('status');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo(config('mail.contact_address'))
                && $mail->email === 'awa@example.test'
                && $mail->sujet === 'Question sur les notes';
        });
    }

    public function test_contact_form_rejects_invalid_data(): void
    {
        Mail::fake();

        $response = $this->from('/contact')->post('/contact', [
            'nom' => '',
            'email' => 'pas-un-email',
            'sujet' => '',
            'contenu' => '',
        ]);

        $response->assertRedirect('/contact')
            ->assertSessionHasErrors(['nom', 'email', 'sujet', 'contenu']);

        Mail::assertNothingSent();
    }
}
