<?php

use Illuminate\Support\Facades\Broadcast;

// Kênh private cho từng user
Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Kênh public fallback (không cần auth) để đảm bảo nhận được trong môi trường dev nếu private bị chặn
// Lưu ý: chỉ dùng cho môi trường phát triển

// Kênh public cho tất cả admin bắt sự kiện tin nhắn mới từ khách gửi
// Dev only


