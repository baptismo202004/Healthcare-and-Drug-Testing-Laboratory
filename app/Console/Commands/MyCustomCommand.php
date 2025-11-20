<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TextBeeSMSService;

class MyCustomCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Run it like: php artisan sms:test 09171234567
     */
    protected $signature = 'sms:test {phone}';

    /**
     * The console command description.
     */
    protected $description = 'Send a test SMS via PhilSMS';

    /**
     * Execute the console command.
     */
    public function handle(TextBeeSMSService $smsService)
    {
        $phone = $this->argument('phone');
        $message = "This is a test SMS from Laravel using TextBee.";

        $response = $smsService->sendSMS($phone, $message);

        $this->info("SMS attempt done. Response: " . json_encode($response));
    }
}
