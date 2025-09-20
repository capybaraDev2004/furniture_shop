@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@php use Illuminate\Support\Str; @endphp

@section('content')
<div class="orders-management-container">
    {{-- Header Section hiện đại --}}
    <div class="orders-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="header-content">
                        <h1 class="page-title">
                            <i class="fas fa-shopping-bag"></i>
                            Quản lý đơn hàng
                        </h1>
                        <p class="page-subtitle">Theo dõi và quản lý tất cả đơn hàng của bạn một cách dễ dàng</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="header-actions">
                        {{-- Thanh tìm kiếm hiện đại --}}
                        <div class="modern-search-container">
                            <form class="modern-search-form" method="get" action="">
                                {{-- Giữ lại các tham số bộ lọc khi tìm kiếm --}}
                                @if($status)
                                    <input type="hidden" name="status" value="{{ $status }}">
                                @endif
                                @if($priceRange)
                                    <input type="hidden" name="price_range" value="{{ $priceRange }}">
                                @endif
                                @if($dateFrom)
                                    <input type="hidden" name="date_from" value="{{ $dateFrom }}">
                                @endif
                                @if($dateTo)
                                    <input type="hidden" name="date_to" value="{{ $dateTo }}">
                                @endif
                                
                                <div class="search-input-wrapper">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="text" name="q" class="modern-search-input" 
                                           placeholder="Tìm kiếm đơn hàng..." 
                                           value="{{ $q ?? '' }}" />
                                    <button type="submit" class="search-submit-btn">
                                        <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        {{-- Bộ lọc nâng cao hiện đại --}}
        <div class="advanced-filters-section">
            <div class="filters-toggle">
                <button class="filters-toggle-btn" id="filtersToggle">
                    <i class="fas fa-sliders-h"></i>
                    <span>Bộ lọc nâng cao</span>
                    <i class="fas fa-chevron-down toggle-icon"></i>
                </button>
            </div>
            
            <div class="filters-panel" id="filtersPanel">
                <form method="get" action="" class="advanced-filters-form">
                    {{-- Giữ lại giá trị tìm kiếm khi áp dụng bộ lọc --}}
                    @if($q)
                        <input type="hidden" name="q" value="{{ $q }}">
                    @endif
                    
                    <div class="filters-grid">
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-info-circle"></i>
                                Trạng thái đơn hàng
                            </label>
                            <select name="status" class="modern-select">
                                <option value="">Tất cả trạng thái</option>
                                <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Chờ thanh toán</option>
                                <option value="processing" {{ ($status ?? '') === 'processing' ? 'selected' : '' }}>Đã thanh toán</option>
                                <option value="confirmed" {{ ($status ?? '') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                                <option value="shipping" {{ ($status ?? '') === 'shipping' ? 'selected' : '' }}>Đang giao</option>
                                <option value="delivered" {{ ($status ?? '') === 'delivered' ? 'selected' : '' }}>Đã giao</option>
                                <option value="cancelled" {{ ($status ?? '') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-money-bill-wave"></i>
                                Khoảng giá
                            </label>
                            <select name="price_range" class="modern-select">
                                <option value="">Tất cả mức giá</option>
                                <option value="0-100000" {{ ($priceRange ?? '') === '0-100000' ? 'selected' : '' }}>Dưới 100k</option>
                                <option value="100000-500000" {{ ($priceRange ?? '') === '100000-500000' ? 'selected' : '' }}>100k - 500k</option>
                                <option value="500000-1000000" {{ ($priceRange ?? '') === '500000-1000000' ? 'selected' : '' }}>500k - 1M</option>
                                <option value="1000000+" {{ ($priceRange ?? '') === '1000000+' ? 'selected' : '' }}>Trên 1M</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-calendar-alt"></i>
                                Từ ngày
                            </label>
                            <div class="date-input-container">
                                <input type="text" name="date_from" class="modern-date-input" 
                                       placeholder="dd/mm/yyyy" value="{{ $dateFrom ?? '' }}" readonly />
                                <i class="fas fa-calendar date-picker-icon"></i>
                            </div>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-calendar-check"></i>
                                Đến ngày
                            </label>
                            <div class="date-input-container">
                                <input type="text" name="date_to" class="modern-date-input" 
                                       placeholder="dd/mm/yyyy" value="{{ $dateTo ?? '' }}" readonly />
                                <i class="fas fa-calendar date-picker-icon"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="filters-actions">
                        <button type="submit" class="apply-filters-btn">
                            <i class="fas fa-filter"></i>
                            Áp dụng bộ lọc
                        </button>
                        <a href="{{ route('orders.index') }}" class="reset-filters-btn">
                            <i class="fas fa-undo"></i>
                            Làm mới
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Thống kê nhanh hiện đại --}}
        <div class="stats-overview">
            <div class="stats-grid">
                <div class="stat-card stat-pending">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $orders->where('status', 'pending')->count() }}</h3>
                        <p class="stat-label">Chờ thanh toán</p>
                    </div>
                </div>
                
                <div class="stat-card stat-processing">
                    <div class="stat-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $orders->where('status', 'processing')->count() }}</h3>
                        <p class="stat-label">Đã thanh toán</p>
                    </div>
                </div>
                
                <div class="stat-card stat-shipping">
                    <div class="stat-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $orders->where('status', 'shipping')->count() }}</h3>
                        <p class="stat-label">Đang giao</p>
                    </div>
                </div>
                
                <div class="stat-card stat-delivered">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $orders->where('status', 'delivered')->count() }}</h3>
                        <p class="stat-label">Đã giao</p>
                    </div>
                </div>
                
                <div class="stat-card stat-total">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $orders->total() }}</h3>
                        <p class="stat-label">Tổng đơn hàng</p>
                    </div>
                </div>

                <div class="stat-card stat-cancelled">
                    <div class="stat-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $orders->where('status', 'cancelled')->count() }}</h3>
                        <p class="stat-label">Đã hủy</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Danh sách đơn hàng hiện đại --}}
        <div class="orders-list-section">
            <div class="orders-header-bar">
                <div class="orders-title">
                    <h3>
                        <i class="fas fa-list"></i>
                        Danh sách đơn hàng
                    </h3>
                </div>
                <div class="orders-summary">
                    <span>Hiển thị {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }} 
                    trong tổng số {{ $orders->total() }} đơn hàng</span>
                </div>
            </div>
            
            <div class="orders-table-container">
                <table class="modern-orders-table">
                    <thead>
                        <tr>
                            <th>
                                <i class="fas fa-hashtag"></i>
                                Mã đơn
                            </th>
                            <th>
                                <i class="fas fa-user"></i>
                                Khách hàng
                            </th>
                            <th>
                                <i class="fas fa-money-bill-wave"></i>
                                Thành tiền
                            </th>
                            <th>
                                <i class="fas fa-info-circle"></i>
                                Trạng thái
                            </th>
                            <th>
                                <i class="fas fa-calendar"></i>
                                Ngày đặt
                            </th>
                            <th class="text-center">
                                <i class="fas fa-cogs"></i>
                                Thao tác
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $o)
                            <tr class="order-row">
                                <td>
                                    <div class="order-id">
                                        <span class="order-number">#{{ $o->id }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-name">
                                            <i class="fas fa-user-circle"></i>
                                            <strong>{{ $o->receiver_name ?? 'N/A' }}</strong>
                                        </div>
                                        <div class="customer-address">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span>{{ Str::limit($o->address ?? 'N/A', 50) }}</span>
                                        </div>
                                        @if($o->phone)
                                            <div class="customer-phone">
                                                <i class="fas fa-phone"></i>
                                                <span>{{ $o->phone }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="order-amount">
                                        <span class="amount-value">{{ number_format($o->total, 0, ',', '.') }}</span>
                                        <span class="currency">VNĐ</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="order-status">
                                        <span class="status-badge status-{{ $o->status }}">
                                            @if($o->status === 'pending')
                                                <i class="fas fa-clock"></i>
                                                Chờ thanh toán
                                            @elseif($o->status === 'processing')
                                                <i class="fas fa-check"></i>
                                                Đã thanh toán
                                            @elseif($o->status === 'confirmed')
                                                <i class="fas fa-check"></i>
                                                Đã xác nhận
                                            @elseif($o->status === 'shipping')
                                                <i class="fas fa-truck"></i>
                                                Đang giao
                                            @elseif($o->status === 'delivered')
                                                <i class="fas fa-check-circle"></i>
                                                Đã giao
                                            @elseif($o->status === 'cancelled')
                                                <i class="fas fa-times"></i>
                                                Hủy đơn
                                            @else
                                                <i class="fas fa-info-circle"></i>
                                                {{ ucfirst($o->status) }}
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="order-date">
                                        <div class="date-main">{{ $o->created_at?->format('d/m/Y') }}</div>
                                        <div class="date-time">{{ $o->created_at?->format('H:i') }}</div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="action-buttons">
                                        <a class="view-order-btn" 
                                           href="{{ route('orders.show', $o->id) }}"
                                           title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                            Chi tiết
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-shopping-bag"></i>
                                        </div>
                                        <h4>Chưa có đơn hàng nào</h4>
                                        <p>Bạn chưa thực hiện đơn hàng nào. Hãy mua sắm ngay!</p>
                                        <a href="{{ route('shop.products.index') }}" class="shop-now-btn">
                                            <i class="fas fa-shopping-cart"></i>
                                            Mua sắm ngay
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Phân trang hiện đại --}}
            @if($orders->hasPages())
                <div class="pagination-section">
                    <div class="pagination-info">
                        <span>Hiển thị {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }} 
                        trong tổng số {{ $orders->total() }} đơn hàng</span>
                    </div>
                    <div class="pagination-wrapper">
                        {{ $orders->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<style>
/* ==== Orders Management Container - Thiết kế hiện đại ==== */
.orders-management-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

/* ==== Header Section ==== */
.orders-header {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    padding: 3rem 0;
    margin-bottom: 2rem;
    border-bottom: 3px solid #e9ecef;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.page-title {
    color: #212529;
    font-size: 2.8rem;
    font-weight: 800;
    margin: 0 0 1rem 0;
    display: flex;
    align-items: center;
    gap: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.page-title i {
    color: #28a745;
    background: linear-gradient(135deg, #e8f5e8 0%, #d4edda 100%);
    padding: 1rem;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
}

.page-subtitle {
    color: #6c757d;
    font-size: 1.2rem;
    margin: 0;
    font-weight: 500;
    line-height: 1.6;
}

.header-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
}

/* ==== Modern Search ==== */
.modern-search-container {
    width: 100%;
    max-width: 450px;
}

.modern-search-form {
    position: relative;
}

.search-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
}

.search-input-wrapper:hover {
    border-color: #28a745;
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.2);
    transform: translateY(-2px);
}

.search-input-wrapper:focus-within {
    border-color: #28a745;
    box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.15), 0 6px 20px rgba(40, 167, 69, 0.2);
}

.search-icon {
    position: absolute;
    left: 20px;
    color: #28a745;
    font-size: 1.2rem;
    z-index: 10;
}

.modern-search-input {
    flex: 1;
    height: 55px;
    border: none;
    padding: 0 60px 0 50px;
    font-size: 1.1rem;
    color: #495057;
    background: transparent;
    font-weight: 500;
}

.modern-search-input:focus {
    outline: none;
}

.modern-search-input::placeholder {
    color: #6c757d;
    font-weight: 500;
}

.search-submit-btn {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.search-submit-btn:hover {
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
}

/* ==== Advanced Filters ==== */
.advanced-filters-section {
    margin-bottom: 2rem;
}

.filters-toggle {
    margin-bottom: 1rem;
}

.filters-toggle-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    width: 100%;
    justify-content: center;
}

.filters-toggle-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
}

.toggle-icon {
    transition: transform 0.3s ease;
}

.filters-toggle-btn.active .toggle-icon {
    transform: rotate(180deg);
}

.filters-panel {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    padding: 2rem;
    margin-bottom: 1rem;
    border: 2px solid #e9ecef;
    display: none;
    position: relative;
    z-index: 10;
}

.filters-panel.active {
    display: block !important;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-label {
    color: #495057;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filter-label i {
    color: #28a745;
}

.modern-select {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.875rem 1rem;
    font-size: 1rem;
    color: #495057;
    background: #ffffff;
    transition: all 0.3s ease;
    font-weight: 500;
}

.modern-select:hover {
    border-color: #28a745;
    background: #f8fff9;
}

.modern-select:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
    outline: none;
}

.date-input-container {
    position: relative;
}

.modern-date-input {
    width: 100%;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.875rem 1rem 0.875rem 2.5rem;
    font-size: 1rem;
    color: #495057;
    background: #ffffff;
    transition: all 0.3s ease;
    font-weight: 500;
}

.modern-date-input:hover {
    border-color: #28a745;
    background: #f8fff9;
}

.modern-date-input:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
    outline: none;
}

.date-picker-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #28a745;
    font-size: 1rem;
    pointer-events: none;
}

.filters-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
}

.apply-filters-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 0.875rem 2rem;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.apply-filters-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
}

.reset-filters-btn {
    background: #ffffff;
    color: #495057;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.875rem 2rem;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.reset-filters-btn:hover {
    background: #f8f9fa;
    border-color: #28a745;
    color: #28a745;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* ==== Stats Overview ==== */
.stats-overview {
    margin-bottom: 2rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    background: #ffffff;
    border-radius: 15px;
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #28a745, #20c997);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
}

.stat-icon i {
    font-size: 1.8rem;
    color: white;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.stat-pending .stat-icon {
    background: linear-gradient(135deg, #fd7e14 0%, #ff8c00 100%);
}

.stat-processing .stat-icon {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.stat-shipping .stat-icon {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.stat-delivered .stat-icon {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.stat-total .stat-icon {
    background: linear-gradient(135deg, #6f42c1 0%, #5a2d91 100%);
}

.stat-cancelled .stat-icon {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 3rem;
    font-weight: 800;
    margin: 0;
    color: #212529;
    line-height: 1;
}

.stat-label {
    margin: 0.5rem 0 0 0;
    color: #6c757d;
    font-weight: 600;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ==== Orders List ==== */
.orders-list-section {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    border: 2px solid #e9ecef;
}

.orders-header-bar {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1.5rem 2rem;
    border-bottom: 2px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.orders-title h3 {
    color: #212529;
    font-size: 1.3rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.orders-title h3 i {
    color: #28a745;
    background: #e8f5e8;
    padding: 8px;
    border-radius: 8px;
}

.orders-summary {
    color: #6c757d;
    font-size: 1rem;
    font-weight: 500;
    background: #ffffff;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.orders-table-container {
    overflow-x: auto;
}

.modern-orders-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}

.modern-orders-table thead th {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: none;
    padding: 1.5rem 2rem;
    font-weight: 700;
    color: #495057;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-bottom: 2px solid #dee2e6;
}

.modern-orders-table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #e9ecef;
}

.modern-orders-table tbody tr:hover {
    background: linear-gradient(135deg, #f8fff9 0%, #e8f5e8 100%);
    transform: scale(1.01);
}

.modern-orders-table tbody td {
    padding: 1.5rem 2rem;
    border: none;
    vertical-align: middle;
}

.order-id .order-number {
    font-weight: 800;
    color: #212529;
    font-size: 1.2rem;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ==== Customer Info Styles ==== */
.customer-info {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.customer-name {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    font-weight: 600;
    color: #212529;
}

.customer-name i {
    color: #28a745;
    font-size: 1.1rem;
}

.customer-address {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: #6c757d;
    line-height: 1.4;
}

.customer-address i {
    color: #dc3545;
    font-size: 0.9rem;
    margin-top: 2px;
    flex-shrink: 0;
}

.customer-phone {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: #495057;
}

.customer-phone i {
    color: #007bff;
    font-size: 0.9rem;
}

.order-amount .amount-value {
    font-weight: 800;
    color: #28a745;
    font-size: 1.2rem;
}

.order-amount .currency {
    color: #6c757d;
    font-size: 0.9rem;
    margin-left: 4px;
    font-weight: 600;
}

.status-badge {
    padding: 10px 20px;
    border-radius: 30px;
    font-size: 0.9rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.status-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
}

.status-pending {
    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
    color: #212529;
    border-color: #fbbf24;
}

.status-processing {
    background: linear-gradient(135deg, #d1ecf1 0%, #a8e6cf 100%);
    color: #212529;
    border-color: #28a745;
}

.status-confirmed {
    background: linear-gradient(135deg, #d1ecf1 0%, #a8e6cf 100%);
    color: #212529;
    border-color: #3b82f6;
}

.status-shipping {
    background: linear-gradient(135deg, #d4edda 0%, #b8e6b8 100%);
    color: #212529;
    border-color: #10b981;
}

.status-delivered {
    background: linear-gradient(135deg, #d1e7dd 0%, #a8e6cf 100%);
    color: #212529;
    border-color: #059669;
}

.status-cancelled {
    background: linear-gradient(135deg, #f8d7da 0%, #ffb3ba 100%);
    color: #212529;
    border-color: #ef4444;
}

.order-date .date-main {
    font-weight: 700;
    color: #212529;
    font-size: 1.1rem;
}

.order-date .date-time {
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 500;
}

.view-order-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 0.9rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.view-order-btn:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    color: white;
}

/* ==== Empty State ==== */
.empty-state {
    padding: 4rem 2rem;
    text-align: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.empty-icon {
    color: #6c757d;
    font-size: 4rem;
    margin-bottom: 1.5rem;
    opacity: 0.7;
}

.empty-state h4 {
    color: #495057;
    font-weight: 700;
    margin-bottom: 1rem;
    font-size: 1.5rem;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 2rem;
    font-size: 1.1rem;
}

.shop-now-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
}

.shop-now-btn:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    color: white;
}

/* ==== Pagination ==== */
.pagination-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-top: 2px solid #dee2e6;
    padding: 1.5rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pagination-info {
    color: #6c757d;
    font-size: 1rem;
    font-weight: 500;
    background: #ffffff;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.pagination-wrapper .pagination {
    gap: 0.5rem;
}

.pagination-wrapper .page-link {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    color: #28a745;
    font-weight: 700;
    padding: 0.875rem 1.25rem;
    transition: all 0.3s ease;
    background: #ffffff;
}

.pagination-wrapper .page-link:hover {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-color: #28a745;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.pagination-wrapper .page-item.active .page-link {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-color: #28a745;
    color: white;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

/* ==== Responsive Design ==== */
@media (max-width: 768px) {
    .orders-header {
        padding: 2rem 0;
    }
    
    .page-title {
        font-size: 2.2rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .filters-actions {
        flex-direction: column;
    }
    
    .orders-header-bar {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .modern-orders-table thead th,
    .modern-orders-table tbody td {
        padding: 1rem 0.75rem;
    }
    
    .customer-info {
        gap: 0.25rem;
    }
    
    .customer-name {
        font-size: 0.9rem;
    }
    
    .customer-address,
    .customer-phone {
        font-size: 0.8rem;
    }
    
    .pagination-section {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.8rem;
    }
    
    .header-actions {
        justify-content: center;
        margin-top: 1rem;
    }
    
    .modern-search-container {
        max-width: 100%;
    }
    
    .stat-card {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .stat-number {
        font-size: 2.5rem;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.vi.min.js"></script>
<script>
$(document).ready(function() {
    // Khởi tạo date picker cho các ô ngày
    $('.modern-date-input').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true,
        language: 'vi',
        clearBtn: true,
        orientation: 'bottom auto'
    });
    
    // Xử lý sự kiện click vào icon calendar
    $('.date-picker-icon').click(function() {
        $(this).siblings('.modern-date-input').focus();
    });
    
    // Toggle bộ lọc nâng cao
    $('#filtersToggle').click(function(e) {
        e.preventDefault();
        console.log('Toggle clicked');
        
        $(this).toggleClass('active');
        $('#filtersPanel').toggleClass('active');
        
        console.log('Panel active:', $('#filtersPanel').hasClass('active'));
        console.log('Button active:', $(this).hasClass('active'));
    });
    
    // Tự động mở bộ lọc nếu có giá trị được chọn
    @if($status || $priceRange || $dateFrom || $dateTo)
        $('#filtersToggle').addClass('active');
        $('#filtersPanel').addClass('active');
    @endif
});
</script>
@endpush
