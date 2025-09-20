@extends('layouts.admin')

@section('title', 'Dashboard')

@php use Illuminate\Support\Str; @endphp

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-tachometer-alt text-primary"></i> Dashboard</h1>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.chat') }}" target="_blank" class="btn btn-success">
                <i class="fas fa-comments me-2"></i>Chat khách hàng
            </a>
            <div class="text-muted">Chào mừng bạn trở lại, {{ Auth::user()->name }}!</div>
        </div>
    </div>

    <!-- Thống kê tổng quan -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-boxes fa-2x text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($stats['total_products']) }}</h4>
                            <p class="text-muted mb-0">Tổng sản phẩm</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-tags fa-2x text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($stats['total_categories']) }}</h4>
                            <p class="text-muted mb-0">Danh mục</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-users fa-2x text-info"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($stats['total_users']) }}</h4>
                            <p class="text-muted mb-0">Người dùng</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-shopping-cart fa-2x text-warning"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($stats['total_orders']) }}</h4>
                            <p class="text-muted mb-0">Đơn hàng</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê FAQ -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-secondary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-question-circle fa-2x text-secondary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($stats['total_faqs']) }}</h4>
                            <p class="text-muted mb-0">Tổng FAQ</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê doanh thu -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-opacity-10 p-3 rounded">
                                <i class="fas fa-calendar-day fa-2x text-danger"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($revenueStats['today_revenue']) }} VNĐ</h4>
                            <p class="text-muted mb-0">Doanh thu hôm nay</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-calendar-alt fa-2x text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($revenueStats['month_revenue']) }} VNĐ</h4>
                            <p class="text-muted mb-0">Doanh thu tháng này</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-calendar fa-2x text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($revenueStats['year_revenue']) }} VNĐ</h4>
                            <p class="text-muted mb-0">Doanh thu năm này</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-chart-line fa-2x text-warning"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">{{ number_format($revenueStats['total_revenue']) }} VNĐ</h4>
                            <p class="text-muted mb-0">Tổng doanh thu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nút truy cập báo cáo -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="mb-3"><i class="fas fa-chart-bar text-primary"></i> Báo cáo & Thống kê chi tiết</h5>
                    <p class="text-muted mb-3">Xem báo cáo chi tiết về doanh thu, đơn hàng và phân tích theo thời gian</p>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-chart-line me-2"></i>Xem báo cáo chi tiết
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sản phẩm gần đây -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-boxes text-primary"></i> Sản phẩm gần đây</h5>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                    </div>
                </div>
                <div class="card-body">
                    @if($stats['recent_products']->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($stats['recent_products'] as $product)
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        @if($product->image)
                                            @if(filter_var($product->image, FILTER_VALIDATE_URL))
                                                <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                                     class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                                     class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $product->name }}</h6>
                                        <small class="text-muted">{{ number_format($product->current_price) }} VNĐ</small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Chưa có sản phẩm nào</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Danh mục gần đây -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-tags text-success"></i> Danh mục gần đây</h5>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-success">Xem tất cả</a>
                    </div>
                </div>
                <div class="card-body">
                    @if($stats['recent_categories']->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($stats['recent_categories'] as $category)
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="bg-success bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-tag text-success"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $category->name }}</h6>
                                        <small class="text-muted">{{ $category->products_count }} sản phẩm</small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('admin.categories.edit', $category) }}" 
                                           class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Chưa có danh mục nào</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Doanh thu theo danh mục -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-chart-pie text-warning"></i> Doanh thu theo danh mục</h5>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-warning">Xem chi tiết</a>
                    </div>
                </div>
                <div class="card-body">
                    @if($categoryRevenueStats->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($categoryRevenueStats as $category)
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="bg-warning bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-tag text-warning"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $category->category_name }}</h6>
                                        <small class="text-muted">{{ number_format($category->revenue) }} VNĐ</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Chưa có dữ liệu doanh thu</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Đơn hàng gần đây -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-receipt text-info"></i> Đơn hàng gần đây</h5>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-info">Xem tất cả</a>
                    </div>
                </div>
                <div class="card-body">
                    @if(($stats['recent_orders'] ?? collect())->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Khách hàng</th>
                                        <th class="text-end">Tổng tiền</th>
                                        <th class="text-end">Trạng thái</th>
                                        <th class="text-end">Ngày tạo</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($stats['recent_orders'] as $o)
                                    <tr>
                                        <td>#{{ $o->id }}</td>
                                        <td>{{ $o->user?->name ?? 'N/A' }}</td>
                                        <td class="text-end">{{ number_format($o->total, 0, ',', '.') }} VNĐ</td>
                                        <td class="text-end">
                                            <span class="badge bg-{{ $o->status === 'pending' ? 'warning' : ($o->status === 'paid' ? 'info' : ($o->status === 'confirmed' ? 'primary' : ($o->status === 'shipping' ? 'secondary' : ($o->status === 'delivered' ? 'success' : 'danger'))) ) }}">
                                                {{ strtoupper($o->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end">{{ $o->created_at?->format('d/m/Y H:i') }}</td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.show', $o->id) }}">Chi tiết</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Chưa có đơn hàng nào</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tin tức gần đây -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-newspaper text-primary"></i> Tin tức gần đây</h5>
                        <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                    </div>
                </div>
                <div class="card-body">
                    @if(($stats['recent_news'] ?? collect())->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($stats['recent_news'] as $news)
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        @if($news->featured_image)
                                            @if(filter_var($news->featured_image, FILTER_VALIDATE_URL))
                                                <img src="{{ $news->featured_image }}" alt="{{ $news->title }}" 
                                                     class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <img src="{{ asset($news->featured_image) }}" alt="{{ $news->title }}" 
                                                     class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                        @else
                                            <div class="bg-primary bg-opacity-10 rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-newspaper text-primary"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ Str::limit($news->title, 40) }}</h6>
                                        <small class="text-muted">
                                            <i class="fas fa-eye me-1"></i>{{ $news->views }} lượt xem
                                            <span class="mx-2">•</span>
                                            <i class="fas fa-calendar me-1"></i>{{ $news->created_at?->format('d/m/Y') }}
                                        </small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('admin.news.edit', $news) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Chưa có tin tức nào</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- FAQ gần đây -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-question-circle text-primary"></i> FAQ gần đây</h5>
                        <a href="{{ route('admin.faqs.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                    </div>
                </div>
                <div class="card-body">
                    @if(($stats['recent_faqs'] ?? collect())->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($stats['recent_faqs'] as $faq)
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="bg-primary bg-opacity-10 rounded d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <i class="fas fa-question-circle text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ Str::limit($faq->question, 40) }}</h6>
                                        <small class="text-muted">
                                            <i class="fas fa-eye me-1"></i>{{ $faq->views }} lượt xem
                                            <span class="mx-2">•</span>
                                            <i class="fas fa-calendar me-1"></i>{{ $faq->created_at?->format('d/m/Y') }}
                                        </small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('admin.faqs.edit', $faq) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Chưa có FAQ nào</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection