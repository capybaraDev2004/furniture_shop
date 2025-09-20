@extends('layouts.app')

@section('title', 'Tin tức')

@section('content')
<div class="news-container">
    {{-- Header Section --}}
    <div class="news-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="header-content">
                        <h1 class="page-title">
                            <i class="fas fa-newspaper"></i>
                            Tin tức & Xu hướng
                        </h1>
                        <p class="page-subtitle">Cập nhật những tin tức mới nhất về xu hướng nội thất và các chương trình khuyến mãi hấp dẫn</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="header-actions">
                        {{-- Thanh tìm kiếm --}}
                        <div class="search-container">
                            <form method="get" action="">
                                <div class="search-wrapper">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="text" name="search" class="search-input" 
                                           placeholder="Tìm kiếm tin tức..." 
                                           value="{{ $request->search ?? '' }}" />
                                    <button type="submit" class="search-btn">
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
        {{-- Bộ lọc --}}
        <div class="filters-section">
            <div class="filters-wrapper">
                <form method="get" action="" class="filters-form">
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-filter"></i>
                            Loại tin tức
                        </label>
                        <select name="type" class="filter-select">
                            <option value="">Tất cả loại</option>
                            <option value="trend" {{ ($request->type ?? '') === 'trend' ? 'selected' : '' }}>Xu hướng</option>
                            <option value="promotion" {{ ($request->type ?? '') === 'promotion' ? 'selected' : '' }}>Khuyến mãi</option>
                            <option value="general" {{ ($request->type ?? '') === 'general' ? 'selected' : '' }}>Tin tức chung</option>
                        </select>
                    </div>
                    <button type="submit" class="apply-filter-btn">
                        <i class="fas fa-check"></i>
                        Áp dụng
                    </button>
                </form>
            </div>
        </div>

        {{-- Thống kê nhanh --}}
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card stat-total">
                    <div class="stat-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $stats['total'] }}</h3>
                        <p class="stat-label">Tổng tin tức</p>
                    </div>
                </div>
                
                <div class="stat-card stat-trend">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $stats['trends'] }}</h3>
                        <p class="stat-label">Xu hướng</p>
                    </div>
                </div>
                
                <div class="stat-card stat-promotion">
                    <div class="stat-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $stats['promotions'] }}</h3>
                        <p class="stat-label">Khuyến mãi</p>
                    </div>
                </div>
                
                <div class="stat-card stat-general">
                    <div class="stat-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $stats['general'] }}</h3>
                        <p class="stat-label">Tin tức chung</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Danh sách tin tức --}}
        <div class="news-list-section">
            <div class="news-header-bar">
                <div class="news-title">
                    <h3>
                        <i class="fas fa-list"></i>
                        Danh sách tin tức
                    </h3>
                </div>
                <div class="news-summary">
                    <span>Hiển thị {{ $news->firstItem() ?? 0 }}-{{ $news->lastItem() ?? 0 }} 
                    trong tổng số {{ $news->total() }} tin tức</span>
                </div>
            </div>
            
            <div class="news-grid">
                @forelse($news as $article)
                    <div class="news-card">
                        <div class="news-image">
                            @if($article->featured_image)
                                {{-- Nếu là URL ngoài thì dùng trực tiếp, ngược lại dùng asset nội bộ --}}
                                @php $img = Str::startsWith($article->featured_image, ['http://','https://']) ? $article->featured_image : asset($article->featured_image); @endphp
                                <img src="{{ $img }}" alt="{{ $article->title }}" />
                            @else
                                <div class="placeholder-image">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                            <div class="news-type-badge type-{{ $article->type }}">
                                @if($article->type === 'trend')
                                    <i class="fas fa-chart-line"></i>
                                    Xu hướng
                                @elseif($article->type === 'promotion')
                                    <i class="fas fa-gift"></i>
                                    Khuyến mãi
                                @else
                                    <i class="fas fa-info-circle"></i>
                                    Tin tức
                                @endif
                            </div>
                        </div>
                        
                        <div class="news-content">
                            <div class="news-meta">
                                <span class="news-date">
                                    <i class="fas fa-calendar"></i>
                                    {{ $article->formatted_published_at }}
                                </span>
                                <span class="news-views">
                                    <i class="fas fa-eye"></i>
                                    {{ $article->views }} lượt xem
                                </span>
                            </div>
                            
                            <h4 class="news-title">
                                <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                            </h4>
                            
                            <p class="news-excerpt">{{ $article->excerpt }}</p>
                            
                            <div class="news-actions">
                                <a href="{{ route('news.show', $article->slug) }}" class="read-more-btn">
                                    <i class="fas fa-arrow-right"></i>
                                    Đọc tiếp
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h4>Chưa có tin tức nào</h4>
                        <p>Hiện tại chưa có tin tức nào phù hợp với tiêu chí tìm kiếm của bạn.</p>
                    </div>
                @endforelse
            </div>

            {{-- Phân trang --}}
            @if($news->hasPages())
                <div class="pagination-section">
                    <div class="pagination-info">
                        <span>Hiển thị {{ $news->firstItem() ?? 0 }}-{{ $news->lastItem() ?? 0 }} 
                        trong tổng số {{ $news->total() }} tin tức</span>
                    </div>
                    <div class="pagination-wrapper">
                        {{ $news->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
@php use Illuminate\Support\Str; @endphp
<style>
/* ==== News Container ==== */
.news-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

/* ==== Header Section ==== */
.news-header {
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

/* ==== Search ==== */
.search-container {
    width: 100%;
    max-width: 400px;
}

.search-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    overflow: hidden;
}

.search-wrapper:hover {
    border-color: #28a745;
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.2);
}

.search-icon {
    position: absolute;
    left: 20px;
    color: #28a745;
    font-size: 1.1rem;
    z-index: 10;
}

.search-input {
    flex: 1;
    height: 50px;
    border: none;
    padding: 0 60px 0 50px;
    font-size: 1rem;
    color: #495057;
    background: transparent;
    font-weight: 500;
}

.search-input:focus {
    outline: none;
}

.search-btn {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: translateY(-50%) scale(1.1);
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
}

/* ==== Filters ==== */
.filters-section {
    margin-bottom: 2rem;
}

.filters-wrapper {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    padding: 1.5rem;
    border: 2px solid #e9ecef;
}

.filters-form {
    display: flex;
    align-items: end;
    gap: 1rem;
}

.filter-group {
    flex: 1;
}

.filter-label {
    color: #495057;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filter-label i {
    color: #28a745;
}

.filter-select {
    width: 100%;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    color: #495057;
    background: #ffffff;
    transition: all 0.3s ease;
}

.filter-select:hover {
    border-color: #28a745;
}

.filter-select:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
    outline: none;
}

.apply-filter-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.apply-filter-btn:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-2px);
}

/* ==== Stats ==== */
.stats-section {
    margin-bottom: 2rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.stat-card {
    background: #ffffff;
    border-radius: 15px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: white;
}

.stat-total .stat-icon {
    background: linear-gradient(135deg, #6f42c1 0%, #5a2d91 100%);
}

.stat-trend .stat-icon {
    background: linear-gradient(135deg, #fd7e14 0%, #ff8c00 100%);
}

.stat-promotion .stat-icon {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.stat-general .stat-icon {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 2rem;
    font-weight: 800;
    margin: 0;
    color: #212529;
    line-height: 1;
}

.stat-label {
    margin: 0.25rem 0 0 0;
    color: #6c757d;
    font-weight: 600;
    font-size: 0.9rem;
}

/* ==== News List ==== */
.news-list-section {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    border: 2px solid #e9ecef;
}

.news-header-bar {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1.5rem 2rem;
    border-bottom: 2px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.news-title h3 {
    color: #212529;
    font-size: 1.3rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.news-title h3 i {
    color: #28a745;
    background: #e8f5e8;
    padding: 8px;
    border-radius: 8px;
}

.news-summary {
    color: #6c757d;
    font-size: 1rem;
    font-weight: 500;
    background: #ffffff;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    padding: 2rem;
}

.news-card {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    border: 2px solid #e9ecef;
    overflow: hidden;
    transition: all 0.3s ease;
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.news-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.news-card:hover .news-image img {
    transform: scale(1.05);
}

.placeholder-image {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 3rem;
}

.news-type-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 700;
    color: white;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.type-trend {
    background: linear-gradient(135deg, #fd7e14 0%, #ff8c00 100%);
}

.type-promotion {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.type-general {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

.news-content {
    padding: 1.5rem;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: #6c757d;
}

.news-meta span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.news-title h4 {
    margin: 0 0 1rem 0;
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1.4;
}

.news-title a {
    color: #212529;
    text-decoration: none;
    transition: color 0.3s ease;
}

.news-title a:hover {
    color: #28a745;
}

.news-excerpt {
    color: #6c757d;
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.news-actions {
    display: flex;
    justify-content: flex-end;
}

.read-more-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.read-more-btn:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-2px);
    color: white;
}

/* ==== Empty State ==== */
.empty-state {
    grid-column: 1 / -1;
    padding: 4rem 2rem;
    text-align: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 15px;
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
    margin-bottom: 0;
    font-size: 1.1rem;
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
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    background: #ffffff;
}

.pagination-wrapper .page-link:hover {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-color: #28a745;
    color: white;
    transform: translateY(-2px);
}

.pagination-wrapper .page-item.active .page-link {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-color: #28a745;
    color: white;
}

/* ==== Responsive ==== */
@media (max-width: 768px) {
    .news-header {
        padding: 2rem 0;
    }
    
    .page-title {
        font-size: 2.2rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filters-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .news-header-bar {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .news-grid {
        grid-template-columns: 1fr;
        padding: 1rem;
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
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-card {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .stat-number {
        font-size: 1.8rem;
    }
}
</style>
@endpush
