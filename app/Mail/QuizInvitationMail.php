<?php

namespace App\Mail;

use App\Models\Quiz;
use App\Models\QuizInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuizInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Quiz           $quiz,
        public readonly QuizInvitation $invitation,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation à passer l\'évaluation : ' . $this->quiz->title,
        );
    }

    public function content(): Content
    {
        // Le lien embarque le token de l'invitation pour rediriger directement
        // vers le quiz apres connexion Google
        $loginUrl = route('login', ['invitation' => $this->invitation->token]);

        return new Content(
            markdown: 'emails.quiz-invitation',
            with: [
                'quiz'       => $this->quiz,
                'invitation' => $this->invitation,
                'loginUrl'   => $loginUrl,
            ],
        );
    }
}
