<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Trang chat của khách: mặc định chat với admin đầu tiên
    public function customer()
    {
        $user = Auth::user();
        $admin = User::where('is_admin', true)->orderBy('id')->first();
        $partner = $admin;

        // Lấy toàn bộ lịch sử giữa user và TẤT CẢ admin (đảm bảo không sót tin)
        $adminIds = User::where('is_admin', true)->pluck('id');
        $messages = Message::where(function ($q) use ($user, $adminIds) {
                $q->where(function ($qq) use ($user, $adminIds) {
                    $qq->where('sender_id', $user->id)->whereIn('receiver_id', $adminIds);
                })->orWhere(function ($qq) use ($user, $adminIds) {
                    $qq->whereIn('sender_id', $adminIds)->where('receiver_id', $user->id);
                });
            })
            ->orderBy('created_at', 'asc')
            ->take(500)
            ->get();

        return view('chat.customer', compact('partner', 'messages'));
    }

    // Trang admin: danh sách khách + chọn chat
    public function admin(Request $request)
    {
        $customers = User::where('is_admin', false)->orderBy('name')->get(['id','name','email','avatar']);
        $selectedId = (int) $request->get('user_id');
        $partner = $selectedId ? User::find($selectedId) : null;
        $messages = collect();

        if ($partner) {
            // Lấy lịch sử giữa KH được chọn và TẤT CẢ admin (để không bỏ lỡ tin cũ gửi bởi admin khác)
            $adminIds = User::where('is_admin', true)->pluck('id');
            $messages = Message::where(function ($q) use ($adminIds, $partner) {
                    $q->where(function ($qq) use ($adminIds, $partner) {
                        $qq->whereIn('sender_id', $adminIds)->where('receiver_id', $partner->id);
                    })->orWhere(function ($qq) use ($adminIds, $partner) {
                        $qq->where('sender_id', $partner->id)->whereIn('receiver_id', $adminIds);
                    });
                })
                ->orderBy('created_at', 'desc')
                ->take(100)
                ->get()
                ->sortBy('created_at')
                ->values();
        }

        return view('admin.chat.index', compact('customers', 'partner', 'messages'));
    }

    // Gửi tin nhắn
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => (int) $request->receiver_id,
            'content' => (string) $request->input('content'),
        ]);

        // Broadcast realtime
        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Đã gửi',
            'data' => $message->load('sender:id,name,avatar')
        ]);
    }
}


