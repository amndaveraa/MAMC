<?php

namespace App\Notifications;

use App\Models\AcademicReview;
use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewDecisionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Application $application,
        public AcademicReview $review,
        public ?string $newVersionNumber = null
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $latestVersion = $this->application->versions()->latest('id')->first();
        $category = $this->application->microCredentialType?->code ?? 'MC';
        $versionNumber = $this->newVersionNumber ?? $latestVersion?->version_number ?? "{$category} V1";
        $title = $latestVersion?->title ?? 'Untitled Proposal';

        $decisionLabel = match ($this->review->decision) {
            'support' => 'Support (Approved)',
            'revise' => 'Revise (Returned to Draft)',
            'not_support' => 'Not Support (Rejected)',
            default => ucwords(str_replace('_', ' ', $this->review->decision)),
        };

        $mail = (new MailMessage)
            ->subject("Review Decision ({$decisionLabel}): {$this->application->application_number}")
            ->greeting("Hello {$notifiable->name},")
            ->line("CODL has completed the Academic / Technical Review for your Micro-Credential application.")
            ->line("**Reference:** {$this->application->application_number}")
            ->line("**Title:** {$title}")
            ->line("**Category:** {$category}")
            ->line("**Decision:** {$decisionLabel}")
            ->line("**Version:** {$versionNumber}")
            ->line("**Reviewer:** {$this->review->reviewer_name_position}");

        if ($this->review->notes) {
            $mail->line("**Notes / Remarks:** {$this->review->notes}");
        }

        return $mail
            ->action('View Application', route('developer.applications.edit', $this->application))
            ->line('Thank you.');
    }
}