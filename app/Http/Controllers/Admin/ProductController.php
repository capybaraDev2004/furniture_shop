<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Tìm kiếm theo tên
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
        }

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            if ($request->status === 'in_stock') {
                $query->where('stock', '>', 0);
            } elseif ($request->status === 'out_of_stock') {
                $query->where('stock', '<=', 0);
            }
        }

        // Lọc theo khoảng giá
        if ($request->filled('price_range')) {
            $priceRange = $request->price_range;
            if ($priceRange === '0-100000') {
                $query->where('original_price', '<=', 100000);
            } elseif ($priceRange === '100000-500000') {
                $query->whereBetween('original_price', [100000, 500000]);
            } elseif ($priceRange === '500000-1000000') {
                $query->whereBetween('original_price', [500000, 1000000]);
            } elseif ($priceRange === '1000000+') {
                $query->where('original_price', '>', 1000000);
            }
        }

        // Xử lý hiển thị tất cả trong 1 trang
        $perPage = $request->get('show_all') ? 1000 : 10;
        
        $products = $query->orderBy('created_at', 'desc')->paginate($perPage);
        
        // Lấy danh sách danh mục cho bộ lọc
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'original_price' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0|lt:original_price',
            'discount_percentage' => 'nullable|integer|min:0|max:100',
            'description' => 'nullable|string',
            'stock' => 'nullable|numeric|min:0',
            'image' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        
        // Tính toán discount_percentage nếu có discounted_price
        if ($request->filled('discounted_price') && $request->filled('original_price')) {
            $data['discount_percentage'] = round((($request->original_price - $request->discounted_price) / $request->original_price) * 100);
        }

        // Xử lý ảnh
        if ($request->filled('image')) {
            $data['image'] = $request->image;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được tạo thành công!');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'original_price' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0|lt:original_price',
            'discount_percentage' => 'nullable|integer|min:0|max:100',
            'description' => 'nullable|string',
            'stock' => 'nullable|numeric|min:0',
            'image' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        
        // Tính toán discount_percentage nếu có discounted_price
        if ($request->filled('discounted_price') && $request->filled('original_price')) {
            $data['discount_percentage'] = round((($request->original_price - $request->discounted_price) / $request->original_price) * 100);
        } else {
            $data['discount_percentage'] = null;
            $data['discounted_price'] = null;
        }

        // Xử lý ảnh
        if ($request->filled('image')) {
            $data['image'] = $request->image;
        }

        $product->update($data);

        // Kiểm tra nếu request là AJAX thì trả về JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Sản phẩm đã được cập nhật thành công!',
                'product' => $product->fresh()
            ]);
        }

        // Nếu không phải AJAX thì redirect như cũ
        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được cập nhật thành công!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được xóa thành công!');
    }
}
