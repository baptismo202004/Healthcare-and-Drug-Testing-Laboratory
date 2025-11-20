<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendStaffOtpEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $name;
    public string $email;
    public string $otp;
    public string $verifyUrl;

    /**
     * Create a new job instance.
     */
    public function __construct(string $name, string $email, string $otp, string $verifyUrl)
    {
        $this->name = $name;
        $this->email = $email;
        $this->otp = $otp;
        $this->verifyUrl = $verifyUrl;
        $this->onQueue('emails');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $data = [
            'name' => $this->name,
            'otp'  => $this->otp,
            'verifyUrl' => $this->verifyUrl,
        ];

        try {
            Mail::send('emails.staff_otp', $data, function ($message) {
                $message->to($this->email, $this->name)
                        ->subject('Your Staff Account OTP');
            });
        } catch (\Throwable $e) {
            // allow queue to handle failures/retries
        }
    }
}
