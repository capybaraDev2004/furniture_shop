<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Hiển thị trang báo cáo tổng quan
     */
    public function index(Request $request)
    {
        // Lấy tham số lọc từ request và chuyển đổi định dạng ngày
        $dateFrom = $this->convertDateFormat($request->get('date_from', Carbon::now('Asia/Ho_Chi_Minh')->subDays(30)->format('Y-m-d')));
        $dateTo = $this->convertDateFormat($request->get('date_to', Carbon::now('Asia/Ho_Chi_Minh')->format('Y-m-d')));
        $period = $request->get('period', 'daily'); // daily, monthly, yearly

        // Thống kê tổng quan
        $stats = $this->getGeneralStats($dateFrom, $dateTo);
        
        // Thống kê doanh thu theo thời gian
        $revenueStats = $this->getRevenueStats($dateFrom, $dateTo, $period);
        
        // Thống kê doanh thu theo danh mục
        $categoryStats = $this->getCategoryRevenueStats($dateFrom, $dateTo);
        
        // Thống kê đơn hàng theo trạng thái
        $orderStatusStats = $this->getOrderStatusStats($dateFrom, $dateTo);
        
        // Thống kê phương thức thanh toán
        $paymentMethodStats = $this->getPaymentMethodStats($dateFrom, $dateTo);

        return view('admin.report.index', compact(
            'stats', 
            'revenueStats', 
            'categoryStats', 
            'orderStatusStats',
            'paymentMethodStats',
            'dateFrom',
            'dateTo',
            'period'
        ));
    }

    /**
     * Chuyển đổi định dạng ngày từ dd/mm/yyyy sang yyyy-mm-dd
     */
    private function convertDateFormat($date)
    {
        // Nếu đã là định dạng yyyy-mm-dd thì giữ nguyên
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }
        
        // Nếu là định dạng dd/mm/yyyy thì chuyển đổi
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
            $parts = explode('/', $date);
            return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        }
        
        // Mặc định trả về ngày hiện tại theo timezone Việt Nam
        return Carbon::now('Asia/Ho_Chi_Minh')->format('Y-m-d');
    }

    /**
     * Lấy thống kê tổng quan
     */
    private function getGeneralStats($dateFrom, $dateTo)
    {
        // Chuyển đổi ngày sang timezone Việt Nam và thêm thời gian
        $startDate = Carbon::parse($dateFrom . ' 00:00:00')->setTimezone('Asia/Ho_Chi_Minh');
        $endDate = Carbon::parse($dateTo . ' 23:59:59')->setTimezone('Asia/Ho_Chi_Minh');
        
        // Tính doanh thu từ các đơn hàng đã thanh toán (paid) và có trạng thái processing hoặc delivered
        $revenueOrders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_paid', true)
            ->whereIn('status', ['processing', 'delivered']);
            
        // Tổng đơn hàng trong khoảng thời gian
        $totalOrdersInPeriod = Order::whereBetween('created_at', [$startDate, $endDate]);
            
        return [
            'total_users' => User::count(),
            'total_orders' => $totalOrdersInPeriod->count(),
            'total_revenue' => $revenueOrders->sum('total'),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'avg_order_value' => $revenueOrders->avg('total') ?? 0,
        ];
    }

    /**
     * Lấy thống kê doanh thu theo thời gian
     */
    private function getRevenueStats($dateFrom, $dateTo, $period)
    {
        // Chuyển đổi ngày sang timezone Việt Nam và thêm thời gian
        $startDate = Carbon::parse($dateFrom . ' 00:00:00')->setTimezone('Asia/Ho_Chi_Minh');
        $endDate = Carbon::parse($dateTo . ' 23:59:59')->setTimezone('Asia/Ho_Chi_Minh');
        
        // Tính doanh thu từ các đơn hàng đã thanh toán và có trạng thái processing hoặc delivered
        $query = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_paid', true)
            ->whereIn('status', ['processing', 'delivered']);

        switch ($period) {
            case 'daily':
                $data = $query->selectRaw('DATE(created_at) as period, SUM(total) as revenue, COUNT(*) as orders')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get()
                    ->map(function($item) {
                        $item->formatted_period = Carbon::parse($item->period)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y');
                        return $item;
                    });
                break;
            case 'monthly':
                $data = $query->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(total) as revenue, COUNT(*) as orders')
                    ->groupBy('year', 'month')
                    ->orderBy('year')
                    ->orderBy('month')
                    ->get()
                    ->map(function($item) {
                        $item->formatted_period = sprintf('%02d/%d', $item->month, $item->year);
                        return $item;
                    });
                break;
            case 'yearly':
                $data = $query->selectRaw('YEAR(created_at) as period, SUM(total) as revenue, COUNT(*) as orders')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get()
                    ->map(function($item) {
                        $item->formatted_period = $item->period;
                        return $item;
                    });
                break;
            default:
                $data = collect();
        }

        return $data;
    }

    /**
     * Lấy thống kê doanh thu theo danh mục
     */
    private function getCategoryRevenueStats($dateFrom, $dateTo)
    {
        // Chuyển đổi ngày sang timezone Việt Nam và thêm thời gian
        $startDate = Carbon::parse($dateFrom . ' 00:00:00')->setTimezone('Asia/Ho_Chi_Minh');
        $endDate = Carbon::parse($dateTo . ' 23:59:59')->setTimezone('Asia/Ho_Chi_Minh');
        
        return OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.is_paid', true)
            ->whereIn('orders.status', ['processing', 'delivered'])
            ->selectRaw('categories.name as category_name, SUM(order_items.subtotal) as revenue, COUNT(DISTINCT orders.id) as orders')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('revenue')
            ->get();
    }

    /**
     * Lấy thống kê đơn hàng theo trạng thái
     */
    private function getOrderStatusStats($dateFrom, $dateTo)
    {
        // Chuyển đổi ngày sang timezone Việt Nam và thêm thời gian
        $startDate = Carbon::parse($dateFrom . ' 00:00:00')->setTimezone('Asia/Ho_Chi_Minh');
        $endDate = Carbon::parse($dateTo . ' 23:59:59')->setTimezone('Asia/Ho_Chi_Minh');
        
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('status, COUNT(*) as count, SUM(CASE WHEN is_paid = 1 AND status IN ("processing", "delivered") THEN total ELSE 0 END) as revenue')
            ->groupBy('status')
            ->get();
    }

    /**
     * Lấy thống kê phương thức thanh toán
     */
    private function getPaymentMethodStats($dateFrom, $dateTo)
    {
        // Chuyển đổi ngày sang timezone Việt Nam và thêm thời gian
        $startDate = Carbon::parse($dateFrom . ' 00:00:00')->setTimezone('Asia/Ho_Chi_Minh');
        $endDate = Carbon::parse($dateTo . ' 23:59:59')->setTimezone('Asia/Ho_Chi_Minh');
        
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_paid', true)
            ->whereIn('status', ['processing', 'delivered'])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->get();
    }

    /**
     * API endpoint để lấy dữ liệu cho biểu đồ
     */
    public function getChartData(Request $request)
    {
        $dateFrom = $this->convertDateFormat($request->get('date_from', Carbon::now('Asia/Ho_Chi_Minh')->subDays(30)->format('Y-m-d')));
        $dateTo = $this->convertDateFormat($request->get('date_to', Carbon::now('Asia/Ho_Chi_Minh')->format('Y-m-d')));
        $period = $request->get('period', 'daily');
        $chartType = $request->get('chart_type', 'revenue');

        switch ($chartType) {
            case 'revenue':
                $data = $this->getRevenueStats($dateFrom, $dateTo, $period);
                break;
            case 'category':
                $data = $this->getCategoryRevenueStats($dateFrom, $dateTo);
                break;
            case 'orders':
                $data = $this->getOrderStatusStats($dateFrom, $dateTo);
                break;
            default:
                $data = collect();
        }

        return response()->json($data);
    }
}
