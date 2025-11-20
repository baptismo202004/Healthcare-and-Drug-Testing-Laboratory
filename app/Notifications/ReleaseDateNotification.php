<?php

// app/Notifications/ReleaseDateNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReleaseDateNotification extends Notification
{
    use Queueable;

    protected $releaseDate;

    public function __construct($releaseDate)
    {
        $this->releaseDate = $releaseDate;
    }

    public function via($notifiable)
    {
        return ['sms']; // custom channel we'll make
    }

    public function toSms($notifiable)
    {
        return "Hello {$notifiable->name}, your lab results will be released on {$this->releaseDate}.";
    }
}
