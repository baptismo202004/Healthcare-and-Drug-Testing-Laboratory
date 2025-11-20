<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendRescheduleEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $patientName;
    public string $patientEmail;
    public string $appointmentDateTime;
    public string $baseReference;

    /**
     * Create a new job instance.
     */
    public function __construct(string $patientName, string $patientEmail, string $appointmentDateTime, string $baseReference)
    {
        $this->patientName = $patientName;
        $this->patientEmail = $patientEmail;
        $this->appointmentDateTime = $appointmentDateTime;
        $this->baseReference = $baseReference;
        $this->onQueue('emails');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $data = [
            'patient_name' => $this->patientName,
            'appointmentDateTime' => $this->appointmentDateTime,
            'base_reference' => $this->baseReference,
        ];

        try {
            Mail::send('emails.appointment_rescheduled', $data, function ($message) {
                $message->to($this->patientEmail, $this->patientName)
                        ->subject('Appointment Rescheduled - HealthCare Diagnostic');
            });
        } catch (\Throwable $e) {
            // swallow errors; queue will retry depending on config
        }
    }
}
