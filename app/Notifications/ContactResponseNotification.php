<?php

namespace App\Notifications;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactResponseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Contact $contact, public string $responseMessage)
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
        $contactName = $this->contact->name ?? 'there';
        
        return (new MailMessage)
            ->subject('Response from ACJMC')
            ->greeting("Hello {$contactName},")
            ->line('Thank you for contacting the Administration of Criminal Justice Monitoring Committee.')
            ->line('**We received your message:**')
            ->line($this->contact->message)
            ->line('**Our team has reviewed your request and shared the response below:**')
            ->line($this->responseMessage)
            ->line('If you have any additional questions or clarifications, please reply to this email and we will be happy to assist.')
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
