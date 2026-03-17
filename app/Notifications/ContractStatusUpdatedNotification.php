<?php

namespace App\Notifications;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class ContractStatusUpdatedNotification extends Notification
{
    use Queueable;

    public $contract;
    public $action;

    /**
     * Create a new notification instance.
     */
    public function __construct(Contract $contract, string $action)
    {
        $this->contract = $contract;
        $this->action = $action;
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
        $roomName = $this->contract->bed ? $this->contract->bed->room->room_number : 'N/A';
        $messages = [
            'approved' => "Đơn đăng ký phòng {$roomName} của bạn đã được duyệt.",
            'rejected' => "Đơn đăng ký phòng {$roomName} của bạn đã bị từ chối.",
            'cancelled' => "Hợp đồng phòng {$roomName} của bạn đã kết thúc."
        ];

        return [
            'title' => 'Cập nhật Hợp đồng',
            'message' => $messages[$this->action] ?? "Trạng thái hợp đồng phòng {$roomName} đã thay đổi.",
            'url' => route('student.contracts.index'),
        ];
    }
}
