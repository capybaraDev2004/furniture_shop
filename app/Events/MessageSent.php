<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Message $message;

    public function __construct(Message $message)
    {
        $this->message = $message->load(['sender:id,name,avatar', 'receiver:id,name,avatar']);
    }

    public function broadcastOn(): array
    {
        // Phát lên cả kênh private và kênh public (dự phòng nếu auth private lỗi)
        return [
            new PrivateChannel('user.' . $this->message->receiver_id),
            new Channel('public-user.' . $this->message->receiver_id),
            new Channel('public-admins'), // tất cả admin cùng nhận để xử lý hội thoại đang mở
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}


