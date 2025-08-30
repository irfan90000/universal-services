<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TransactionInfo extends Notification implements ShouldQueue
{
    use Queueable;

    private $transferId;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($transferId)
    {
        $this->transferId = $transferId;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)->attach(public_path("storage/pdf/{$notifiable->first_name}-{$this->transferId}.pdf"), [
            'as' => "{$notifiable->first_name}-{$this->transferId}.pdf",
            'mime' => 'application/pdf',
        ])->line('One of your invoices has been generate you can check in attachment!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
