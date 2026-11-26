<?php

namespace App\Mail;

use App\Models\CollaborationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * A copy of one /kolaborasi submission, delivered to the team's Gmail inbox.
 *
 * The row in collaboration_requests stays the destination of record — this
 * mail only makes a new submission visible without opening /pengajuan. Reply-To
 * is set to the applicant, so pressing "Reply" in Gmail reaches them directly
 * instead of their own message bouncing back to them.
 *
 * The recipient comes from config('mail.collaboration.to'); the controller
 * skips this class entirely when that address is empty.
 */
class CollaborationRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CollaborationRequest $pengajuan)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            to: [(string) config('mail.collaboration.to')],
            replyTo: [$this->pengajuan->email],
            subject: sprintf(
                'Pengajuan kolaborasi: %s — %s',
                $this->pengajuan->name,
                $this->pengajuan->organisation
            ),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.kolaborasi',
            with: [
                'pengajuan' => $this->pengajuan,
            ],
        );
    }
}
