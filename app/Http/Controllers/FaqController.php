<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display FAQ page for customers
     */
    public function index(Request $request)
    {
        $query = Faq::active()->ordered();

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                  ->orWhere('answer', 'like', "%{$search}%");
            });
        }

        $faqs = $query->get();
        
        // Nhóm theo danh mục
        $faqsByCategory = $faqs->groupBy('category');

        // Thống kê
        $stats = [
            'total_faqs' => $faqs->count(),
            'categories' => $faqsByCategory->map(function ($items) {
                return $items->count();
            })
        ];

        return view('faqs.index', compact('faqs', 'faqsByCategory', 'stats'));
    }

    /**
     * Tăng lượt xem FAQ khi click vào câu hỏi
     */
    public function incrementView(Request $request)
    {
        $faqId = $request->input('faq_id');
        
        if (!$faqId) {
            return response()->json(['success' => false, 'message' => 'FAQ ID không hợp lệ']);
        }

        $faq = Faq::find($faqId);
        
        if (!$faq) {
            return response()->json(['success' => false, 'message' => 'FAQ không tồn tại']);
        }

        // Tăng lượt xem
        $faq->incrementViews();

        return response()->json([
            'success' => true, 
            'message' => 'Đã tăng lượt xem',
            'new_views' => $faq->views
        ]);
    }
}