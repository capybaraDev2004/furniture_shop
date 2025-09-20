<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Hiển thị danh sách tin tức
     */
    public function index(Request $request)
    {
        $query = News::published();

        // Tìm kiếm theo từ khóa
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Lọc theo loại tin tức
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Sắp xếp theo ngày xuất bản mới nhất
        $news = $query->latest('published_at')->paginate(6);

        // Lấy thống kê
        $stats = [
            'total' => News::published()->count(),
            'trends' => News::published()->where('type', 'trend')->count(),
            'promotions' => News::published()->where('type', 'promotion')->count(),
            'general' => News::published()->where('type', 'general')->count(),
        ];

        return view('news.index', compact('news', 'stats'));
    }

    /**
     * Hiển thị chi tiết tin tức
     */
    public function show($slug)
    {
        $news = News::published()->where('slug', $slug)->firstOrFail();
        
        // Tăng lượt xem
        $news->incrementViews();

        // Lấy tin tức liên quan
        $relatedNews = $news->relatedNews(3);

        // Lấy tin tức mới nhất
        $latestNews = News::published()
                          ->where('id', '!=', $news->id)
                          ->latest('published_at')
                          ->limit(4)
                          ->get();

        return view('news.show', compact('news', 'relatedNews', 'latestNews'));
    }
}
