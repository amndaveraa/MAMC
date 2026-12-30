<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Notifications\Notification;

class StatusChanged extends Notification
{
    public function __construct(private Application $application, private string $message)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'application_id' => $this->application->id,
            'message' => "{$this->application->application_number} {$this->message}.",
        ];
    }
}
