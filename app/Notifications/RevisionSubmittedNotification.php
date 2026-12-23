<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RevisionSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(public Application $application)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $latestVersion = $this->application->versions()->latest('id')->first();
        $category = $this->application->microCredentialType?->code ?? 'MC';
        $versionNumber = $latestVersion?->version_number ?? "{$category} V1";
        $title = $latestVersion?->title ?? 'Untitled Proposal';

        return (new MailMessage)
            ->subject("Revised Application Submitted: {$this->application->application_number} ({$versionNumber})")
            ->greeting("Hello {$notifiable->name},")
            ->line("A revised Micro-Credential application has been submitted for CODL Academic / Technical Review.")
            ->line("**Reference:** {$this->application->application_number}")
            ->line("**Title:** {$title}")
            ->line("**Category:** {$category}")
            ->line("**Version:** {$versionNumber}")
            ->line("**Submitted By:** {$this->application->user?->name}")
            ->action('Review Application', route('admin.reviews.show', $this->application))
            ->line('Thank you.');
    }
}