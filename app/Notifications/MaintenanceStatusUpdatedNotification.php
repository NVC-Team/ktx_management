<?php

namespace App\Notifications;

use App\Models\MaintenanceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MaintenanceStatusUpdatedNotification extends Notification
{
    use Queueable;

    public $maintenanceRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(MaintenanceRequest $maintenanceRequest)
    {
        $this->maintenanceRequest = $maintenanceRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $statusMap = [
            'pending' => 'Chờ xử lý',
            'processing' => 'Đang xử lý',
            'resolved' => 'Đã hoàn thành'
        ];
        $statusText = $statusMap[$this->maintenanceRequest->status] ?? $this->maintenanceRequest->status;

        return [
            'title' => 'Cập nhật yêu cầu sửa chữa',
            'message' => "Yêu cầu '{$this->maintenanceRequest->title}' đã chuyển sang: {$statusText}",
            'url' => route('student.maintenance.index'),
        ];
    }
}
