<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Hiển thị danh sách danh mục
     */
    public function index()
    {
        $categories = Category::withCount('products')
            ->latest()
            ->paginate(15);
        
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Hiển thị form tạo danh mục mới
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Lưu danh mục mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string|max:800',
            'slug' => 'nullable|string|max:800|unique:categories|regex:/^[a-z0-9-]+$/',
        ], [
            'name.required' => 'Tên danh mục là bắt buộc',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự',
            'name.unique' => 'Tên danh mục đã tồn tại',
            'description.max' => 'Mô tả không được vượt quá 800 ký tự',
            'slug.unique' => 'Slug đã tồn tại',
            'slug.regex' => 'Slug chỉ được chứa chữ cái thường, số và dấu gạch ngang',
        ]);

        // Tự động tạo slug nếu không có
        $slug = $request->slug ?: Str::slug($request->name);

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Đã tạo danh mục "' . $request->name . '" thành công!');
    }

    /**
     * Hiển thị form chỉnh sửa danh mục
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Cập nhật danh mục
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id),
            ],
            'description' => 'nullable|string|max:800',
            'slug' => [
                'nullable',
                'string',
                'max:800',
                Rule::unique('categories')->ignore($category->id),
                'regex:/^[a-z0-9-]+$/',
            ],
        ], [
            'name.required' => 'Tên danh mục là bắt buộc',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự',
            'name.unique' => 'Tên danh mục đã tồn tại',
            'description.max' => 'Mô tả không được vượt quá 800 ký tự',
            'slug.unique' => 'Slug đã tồn tại',
            'slug.regex' => 'Slug chỉ được chứa chữ cái thường, số và dấu gạch ngang',
        ]);

        // Tự động tạo slug nếu không có
        $slug = $request->slug ?: Str::slug($request->name);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Đã cập nhật danh mục "' . $request->name . '" thành công!');
    }

    /**
     * Xóa danh mục
     */
    public function destroy(Category $category)
    {
        $categoryName = $category->name;
        
        // Kiểm tra xem danh mục có sản phẩm không
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Không thể xóa danh mục "' . $categoryName . '" vì có sản phẩm liên quan!');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Đã xóa danh mục "' . $categoryName . '" thành công!');
    }

    /**
     * API để lấy danh sách danh mục (cho AJAX)
     */
    public function getCategories()
    {
        $categories = Category::select('id', 'name', 'slug')
            ->orderBy('name')
            ->get();
        
        return response()->json($categories);
    }
}

