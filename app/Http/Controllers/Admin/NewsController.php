<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Hiển thị danh sách tin tức trong admin
     */
    public function index(Request $request)
    {
        $query = News::query();

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Lọc theo loại
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $news = $query->latest()->paginate(10);

        return view('admin.news.index', compact('news'));
    }

    /**
     * Hiển thị form tạo tin tức mới
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * Lưu tin tức mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'type' => 'required|in:trend,promotion,general',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        // Tạo slug từ title
        $data['slug'] = Str::slug($request->title);
        
        // Xử lý upload ảnh
        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/news'), $imageName);
            $data['featured_image'] = 'images/news/' . $imageName;
        }

        // Xử lý ngày xuất bản
        if ($request->status === 'published' && !$request->published_at) {
            $data['published_at'] = now();
        }

        News::create($data);

        return redirect()->route('admin.news.index')
                        ->with('success', 'Tin tức đã được tạo thành công!');
    }

    /**
     * Hiển thị form chỉnh sửa tin tức
     */
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    /**
     * Cập nhật tin tức
     */
    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'type' => 'required|in:trend,promotion,general',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        // Tạo slug từ title
        $data['slug'] = Str::slug($request->title);
        
        // Xử lý upload ảnh mới
        if ($request->hasFile('featured_image')) {
            // Xóa ảnh cũ nếu có
            if ($news->featured_image && file_exists(public_path($news->featured_image))) {
                unlink(public_path($news->featured_image));
            }
            
            $image = $request->file('featured_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/news'), $imageName);
            $data['featured_image'] = 'images/news/' . $imageName;
        }

        // Xử lý ngày xuất bản
        if ($request->status === 'published' && !$request->published_at) {
            $data['published_at'] = $news->published_at ?: now();
        }

        $news->update($data);

        return redirect()->route('admin.news.index')
                        ->with('success', 'Tin tức đã được cập nhật thành công!');
    }

    /**
     * Xóa tin tức
     */
    public function destroy(News $news)
    {
        // Xóa ảnh nếu có
        if ($news->featured_image && file_exists(public_path($news->featured_image))) {
            unlink(public_path($news->featured_image));
        }

        $news->delete();

        return redirect()->route('admin.news.index')
                        ->with('success', 'Tin tức đã được xóa thành công!');
    }
}
