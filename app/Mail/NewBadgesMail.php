<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * "Lencana baru" email to a parent (D-107): which of their children just got which badges.
 * Built and sent by App\Support\BadgeMail, right after the page has answered.
 */
class NewBadgesMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  list<array{id: int, name: string, badges: list<array{name: string, description: ?string}>}>  $children
     */
    public function __construct(
        public string $name,
        public array $children,
    ) {}

    public function envelope(): Envelope
    {
        $who = count($this->children) === 1 ? $this->children[0]['name'] : 'Anak Anda';

        return new Envelope(
            subject: $who.' mendapat lencana baru di BaliHabit!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new_badges',
            text: 'emails.new_badges_text',
            with: [
                // One child: straight to that child's Progress Anak; several: the page's own pick.
                'progressUrl' => url('/progress-anak'.(count($this->children) === 1 ? '?anak='.$this->children[0]['id'] : '')),
            ],
        );
    }
}
