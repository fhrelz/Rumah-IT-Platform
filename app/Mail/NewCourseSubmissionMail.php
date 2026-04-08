<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\CourseSubmission;

class NewCourseSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $submission;

    // Terima data pengajuan saat email dibuat
    public function __construct(CourseSubmission $submission)
    {
        $this->submission = $submission;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Rumah IT] Pengajuan Materi Baru: ' . $this->submission->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.course_submission', // Nama file view email
        );
    }
}