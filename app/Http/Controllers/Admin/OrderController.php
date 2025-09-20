<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        // Chặn truy cập nếu không phải admin
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->is_admin) {
                abort(403);
            }
            return $next($request);
        });
    }

    // Danh sách đơn hàng (mới nhất trước)
    public function index(Request $request)
    {
        // Lọc theo trạng thái + từ khóa tìm kiếm + trạng thái thanh toán
        $status = $request->query('status');
        $paymentStatus = $request->query('payment_status');
        $q = trim((string) $request->query('q', ''));
        $perPage = $request->query('per_page', 12);

        $orders = Order::with(['user'])
            ->when($status, function ($qBuilder) use ($status) {
                $qBuilder->where('status', $status);
            })
            ->when($paymentStatus, function ($qBuilder) use ($paymentStatus) {
                $qBuilder->where('payment_status', $paymentStatus);
            })
            ->when($q !== '', function ($qBuilder) use ($q) {
                // Tìm theo ID, người nhận, điện thoại, địa chỉ, tên sản phẩm
                $kw = '%'.$q.'%';
                $qBuilder->where(function ($sub) use ($q, $kw) {
                    $sub->where('id', (int) $q) // nếu là số sẽ match ID
                        ->orWhere('receiver_name', 'like', $kw)
                        ->orWhere('phone', 'like', $kw)
                        ->orWhere('address', 'like', $kw)
                        ->orWhereHas('items.product', function ($q2) use ($kw) {
                            $q2->where('name', 'like', $kw);
                        });
                });
            })
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        // Chỉ dùng 4 trạng thái theo yêu cầu
        $availableStatuses = ['pending','shipping','delivered','cancelled'];
        
        // Các hình thức thanh toán mới
        $paymentMethods = ['COD', 'MOMO', 'VNPAY'];

        return view('admin.orders.index', compact('orders', 'availableStatuses', 'status', 'q', 'paymentMethods'));
    }

    // Chi tiết một đơn hàng
    public function show(Order $order)
    {
        // Load đầy đủ dữ liệu để hiển thị sản phẩm và ảnh
        $order->load([
            'user', 
            'items.product.category' // Load cả category để hiển thị tên danh mục
        ]);
        
        $availableStatuses = ['pending','shipping','delivered','cancelled'];
        $paymentMethods = ['COD', 'MOMO', 'VNPAY'];
        
        return view('admin.orders.show', compact('order', 'availableStatuses', 'paymentMethods'));
    }

    // Cập nhật trạng thái đơn hàng (PATCH)
    public function updateStatus(Request $request, Order $order)
    {
        // validate chỉ 4 trạng thái
        $request->validate([
            'status' => 'required|string|in:pending,shipping,delivered,cancelled',
        ]);

        // Nếu đơn đã delivered/cancelled thì không cho đổi sang trạng thái khác
        if (in_array($order->status, ['delivered', 'cancelled'], true) && $order->status !== $request->status) {
            return back()->with('error', 'Đơn hàng đã hoàn tất/đã hủy, không thể cập nhật.');
        }

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    // Cập nhật thông tin thanh toán (PATCH)
    public function updatePayment(Request $request, Order $order)
    {
        // Kiểm tra xem có chỉ cập nhật payment_status không (từ quick update)
        if ($request->has('payment_status') && !$request->has('payment_method')) {
            $request->validate([
                'payment_status' => 'required|string|in:pending,paid,failed',
            ]);
            
            // Đồng bộ is_paid với payment_status
            $isPaid = $request->payment_status === 'paid';
            
            $order->update([
                'payment_status' => $request->payment_status,
                'is_paid' => $isPaid,
            ]);
        } else {
            // Cập nhật đầy đủ thông tin thanh toán
            $request->validate([
                'payment_method' => 'required|string|in:COD,MOMO,VNPAY',
                'payment_status' => 'required|string|in:pending,paid,failed',
            ]);

            // Đồng bộ is_paid với payment_status
            $isPaid = $request->payment_status === 'paid';

            $order->update([
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status,
                'is_paid' => $isPaid,
            ]);
        }

        return back()->with('success', 'Cập nhật thông tin thanh toán thành công!');
    }
}