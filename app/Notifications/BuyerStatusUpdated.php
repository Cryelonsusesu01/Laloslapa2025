<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuyerStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public $buyer;
    public $newStatus;
    public $reason;

    public function __construct($buyer, $newStatus, $reason = null)
    {
        $this->buyer = $buyer;
        $this->newStatus = $newStatus;
        $this->reason = $reason;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $subject = $this->getEmailSubject();

        return (new MailMessage)
            ->subject($subject)
            ->greeting('Hello ' . $this->buyer->name . '!')
            ->line($this->getStatusMessage())
            ->lineIf($this->reason, 'Reason: ' . $this->reason)
            ->action('Visit Our Store', url('/'))
            ->line('If you have any questions, please contact our support team.')
            ->salutation('Best Regards,<br>' . config('app.name'));
    }

    public function toArray($notifiable)
    {
        return [
            'buyer_id' => $this->buyer->id,
            'buyer_name' => $this->buyer->name,
            'old_status' => $this->buyer->getOriginal('status'),
            'new_status' => $this->newStatus,
            'reason' => $this->reason,
            'updated_at' => now(),
            'updated_by' => auth()->user()->name ?? 'System',
            'message' => $this->getStatusMessage()
        ];
    }

    private function getEmailSubject()
    {
        $subjects = [
            'active' => 'Your Account Has Been Activated',
            'inactive' => 'Your Account Status Has Been Updated',
            'suspended' => 'Important: Your Account Has Been Suspended'
        ];

        return $subjects[$this->newStatus] ?? 'Account Status Update';
    }

    private function getStatusMessage()
    {
        $messages = [
            'active' => 'Your account has been activated. You can now place orders and access all features.',
            'inactive' => 'Your account has been marked as inactive. You can still browse but some features may be limited.',
            'suspended' => 'Your account has been suspended. You cannot place orders or access certain features.'
        ];

        return $messages[$this->newStatus] ?? 'Your account status has been updated.';
    }
}
