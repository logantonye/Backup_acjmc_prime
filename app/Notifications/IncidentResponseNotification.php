<?php

namespace App\Notifications;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IncidentResponseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Incident $incident, public string $responseMessage)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $reporterName = trim(($this->incident->first_name ?? '') . ' ' . ($this->incident->last_name ?? '')) ?: 'there';
        
        return (new MailMessage)
            ->subject('Incident Report Follow-up')
            ->greeting("Hello {$reporterName},")
            ->line('Thank you for submitting an incident report to the Administration of Criminal Justice Monitoring Committee.')
            ->line('**Here is a quick recap of the details we received:**')
            ->line("**Location:** {$this->incident->location}")
            ->line("**Occurred on:** " . ($this->incident->happened_at?->format('F j, Y g:i A') ?? 'Not provided'))
            ->line('**Your description:**')
            ->line($this->incident->description)
            ->line('**Our response:**')
            ->line($this->responseMessage)
            ->line('Please keep this message for your records. If you have further information or follow-up questions, reply to this email and we will continue assisting you.')
            ->salutation('Regards,' . "\n" . 'ACJMC Support Team');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
