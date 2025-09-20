<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\News;
use App\Models\Faq;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Thống kê cơ bản
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'total_orders' => Order::count(),
            'total_faqs' => Faq::count(),
            'recent_products' => Product::latest()->take(5)->get(),
            'recent_categories' => Category::withCount('products')->latest()->take(5)->get(),
            'recent_orders' => Order::with('user')->latest()->take(5)->get(),
            'recent_news' => News::latest()->take(5)->get(),
            'recent_faqs' => Faq::latest()->take(5)->get(),
        ];

        // Thống kê doanh thu
        $revenueStats = $this->getRevenueStats();
        
        // Thống kê doanh thu theo danh mục
        $categoryRevenueStats = $this->getCategoryRevenueStats();

        return view('admin.dashboard', compact('stats', 'revenueStats', 'categoryRevenueStats'));
    }

    /**
     * Lấy thống kê doanh thu tổng quan
     */
    private function getRevenueStats()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $thisYear = Carbon::now()->startOfYear();

        return [
            'today_revenue' => Order::whereDate('created_at', $today)
                ->where('status', 'delivered')
                ->sum('total'),
            'month_revenue' => Order::where('created_at', '>=', $thisMonth)
                ->where('status', 'delivered')
                ->sum('total'),
            'year_revenue' => Order::where('created_at', '>=', $thisYear)
                ->where('status', 'delivered')
                ->sum('total'),
            'total_revenue' => Order::where('status', 'delivered')
                ->sum('total'),
        ];
    }

    /**
     * Lấy thống kê doanh thu theo danh mục
     */
    private function getCategoryRevenueStats()
    {
        return OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.status', 'delivered')
            ->selectRaw('categories.name as category_name, SUM(order_items.subtotal) as revenue')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();
    }
}