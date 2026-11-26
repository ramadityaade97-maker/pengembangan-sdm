<?php

namespace Tests\Feature;

use App\Mail\CollaborationRequestReceived;
use App\Models\CollaborationRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

/**
 * The /kolaborasi form forwards every stored submission to the team inbox.
 *
 * phpunit.xml pins KOLLABORASI_MAIL_TO and puts KOLLABORASI_MAILER on the
 * array transport, so nothing here opens a socket to smtp.gmail.com and the
 * recipient does not depend on a developer's local .env.
 */
class CollaborationMailTest extends TestCase
{
    use RefreshDatabase;

    private const VALID = [
        'name' => 'Rina Wulandari',
        'organisation' => 'Dinas SDM Kota Denpasar',
        'email' => 'rina@contoh.go.id',
        'phone' => '087865309966',
        'message' => 'Kami membutuhkan Diklat Jabatan untuk 40 aparatur pada kuartal depan.',
    ];

    public function test_a_submission_is_emailed_to_the_configured_recipient(): void
    {
        Mail::fake();

        $this->post('/kolaborasi', self::VALID)
            ->assertRedirect(route('kolaborasi'));

        Mail::assertSent(CollaborationRequestReceived::class, function (CollaborationRequestReceived $mail): bool {
            $mail
                ->assertHasTo('tim@contoh.test')
                ->assertHasSubject('Pengajuan kolaborasi: Rina Wulandari — Dinas SDM Kota Denpasar');

            // Answering in Gmail reaches the applicant, not the sender.
            $mail->assertHasReplyTo('rina@contoh.go.id');

            return true;
        });
    }

    public function test_the_email_body_carries_the_submission(): void
    {
        Mail::fake();

        $this->post('/kolaborasi', self::VALID);

        Mail::assertSent(CollaborationRequestReceived::class, function (CollaborationRequestReceived $mail): bool {
            // Rendering here is what proves the Blade template exists and every
            // field it touches is present on the stored row.
            $mail
                ->assertSeeInHtml('Dinas SDM Kota Denpasar')
                ->assertSeeInHtml('087865309966')
                ->assertSeeInHtml('Kami membutuhkan Diklat Jabatan')
                ->assertSeeInHtml('collaboration_requests');

            return true;
        });
    }

    public function test_a_mail_failure_still_stores_the_submission_and_confirms_it(): void
    {
        // A missing App Password or a Gmail outage arrives here as a thrown
        // transport error. The visitor must not be the one who finds out.
        Log::spy();
        Mail::shouldReceive('mailer')->andThrow(new RuntimeException('SMTP down.'));

        $response = $this->post('/kolaborasi', self::VALID);

        $response->assertRedirect(route('kolaborasi'));
        $response->assertSessionHas('status', 'sent');

        $this->assertDatabaseHas('collaboration_requests', [
            'name' => self::VALID['name'],
            'email' => self::VALID['email'],
        ]);

        Log::shouldHaveReceived('warning');
    }

    public function test_no_email_is_attempted_when_no_recipient_is_configured(): void
    {
        Mail::fake();

        config(['mail.collaboration.to' => '']);

        $this->post('/kolaborasi', self::VALID)
            ->assertRedirect(route('kolaborasi'));

        Mail::assertNothingSent();
        $this->assertSame(1, CollaborationRequest::count());
    }
}
