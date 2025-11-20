<?php

namespace App\Mail;

use App\Models\LabResult;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class LabResultMail extends Mailable
{
    use Queueable, SerializesModels;

    public $labResult;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(LabResult $labResult)
    {
        $this->labResult = $labResult;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $attachmentPath = Storage::disk('public')->path($this->labResult->file_path);
        $fileName = basename($this->labResult->file_path);

        return $this->subject('Your Lab Result from HealthCare Diagnostic')
                    ->markdown('emails.lab_result')
                    ->attach($attachmentPath, [
                        'as' => $fileName,
                        'mime' => 'application/pdf',
                    ]);
    }
}
