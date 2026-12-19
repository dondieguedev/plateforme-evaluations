<?php

namespace App\Mail;

use App\Models\Quiz;
use App\Models\QuizCollaborator;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuizCollaboratorMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Quiz               $quiz,
        public readonly QuizCollaborator   $collaborator,
        public readonly string             $inviterName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation comme surveillant : ' . $this->quiz->title,
        );
    }

    public function content(): Content
    {
        $loginUrl = route('login', ['invitation' => $this->collaborator->token]);

        return new Content(
            markdown: 'emails.quiz-collaborator',
            with: [
                'quiz'        => $this->quiz,
                'collaborator'=> $this->collaborator,
                'inviterName' => $this->inviterName,
                'loginUrl'    => $loginUrl,
            ],
        );
    }
}
