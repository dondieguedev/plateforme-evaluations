<?php

namespace App\Mail;

use App\Models\Participation;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewAttemptAuthorizedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Quiz          $quiz,
        public readonly User          $student,
        public readonly int           $attemptNumber,
        public readonly string        $authorizedByName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle tentative autorisée : ' . $this->quiz->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.new-attempt-authorized',
            with: [
                'quiz'             => $this->quiz,
                'student'          => $this->student,
                'attemptNumber'    => $this->attemptNumber,
                'authorizedByName' => $this->authorizedByName,
                'quizUrl'          => route('participant.quizzes.show', $this->quiz),
            ],
        );
    }
}
