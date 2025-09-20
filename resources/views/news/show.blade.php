@extends('layouts.app')

@section('title', $news->title)

@section('content')
<div class="news-detail-container">
    {{-- Breadcrumb --}}
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">
                            <i class="fas fa-home"></i>
                            Trang chủ
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('news.index') }}">
                            <i class="fas fa-newspaper"></i>
                            Tin tức
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $news->title }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="row">
            {{-- Nội dung chính --}}
            <div class="col-lg-8">
                <article class="news-article">
                    {{-- Header bài viết --}}
                    <div class="article-header">
                        <div class="article-meta">
                            <div class="meta-left">
                                <span class="article-type type-{{ $news->type }}">
                                    @if($news->type === 'trend')
                                        <i class="fas fa-chart-line"></i>
                                        Xu hướng
                                    @elseif($news->type === 'promotion')
                                        <i class="fas fa-gift"></i>
                                        Khuyến mãi
                                    @else
                                        <i class="fas fa-info-circle"></i>
                                        Tin tức
                                    @endif
                                </span>
                                <span class="article-date">
                                    <i class="fas fa-calendar"></i>
                                    {{ $news->formatted_published_at }}
                                </span>
                                <span class="article-views">
                                    <i class="fas fa-eye"></i>
                                    {{ $news->views }} lượt xem
                                </span>
                            </div>
                        </div>
                        
                        <h1 class="article-title">{{ $news->title }}</h1>
                        
                        <div class="article-excerpt">
                            {{ $news->excerpt }}
                        </div>
                    </div>

                    {{-- Ảnh đại diện --}}
                    @if($news->featured_image)
                        <div class="article-image">
                            @php $img = Str::startsWith($news->featured_image, ['http://','https://']) ? $news->featured_image : asset($news->featured_image); @endphp
                            <img src="{{ $img }}" alt="{{ $news->title }}" class="img-fluid" />
                        </div>
                    @endif

                    {{-- Nội dung bài viết --}}
                    <div class="article-content">
                        {!! $news->content !!}
                    </div>

                    {{-- Actions --}}
                    <div class="article-actions">
                        <div class="action-buttons">
                            <a href="{{ route('news.index') }}" class="back-btn">
                                <i class="fas fa-arrow-left"></i>
                                Quay lại danh sách
                            </a>
                            <button class="share-btn" onclick="shareArticle()">
                                <i class="fas fa-share-alt"></i>
                                Chia sẻ
                            </button>
                        </div>
                    </div>
                </article>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="news-sidebar">
                    {{-- Tin tức liên quan --}}
                    @if($relatedNews->count() > 0)
                        <div class="sidebar-widget">
                            <div class="widget-header">
                                <h3>
                                    <i class="fas fa-link"></i>
                                    Tin tức liên quan
                                </h3>
                            </div>
                            <div class="widget-content">
                                @foreach($relatedNews as $related)
                                    <div class="related-item">
                                        <div class="related-image">
                                            @if($related->featured_image)
                                                @php $img = Str::startsWith($related->featured_image, ['http://','https://']) ? $related->featured_image : asset($related->featured_image); @endphp
                                                <img src="{{ $img }}" alt="{{ $related->title }}" />
                                            @else
                                                <div class="placeholder-image">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="related-content">
                                            <h4>
                                                <a href="{{ route('news.show', $related->slug) }}">{{ $related->title }}</a>
                                            </h4>
                                            <div class="related-meta">
                                                <span class="related-date">
                                                    <i class="fas fa-calendar"></i>
                                                    {{ $related->formatted_published_at }}
                                                </span>
                                                <span class="related-views">
                                                    <i class="fas fa-eye"></i>
                                                    {{ $related->views }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Tin tức mới nhất --}}
                    @if($latestNews->count() > 0)
                        <div class="sidebar-widget">
                            <div class="widget-header">
                                <h3>
                                    <i class="fas fa-clock"></i>
                                    Tin tức mới nhất
                                </h3>
                            </div>
                            <div class="widget-content">
                                @foreach($latestNews as $latest)
                                    <div class="latest-item">
                                        <div class="latest-image">
                                            @if($latest->featured_image)
                                                @php $img = Str::startsWith($latest->featured_image, ['http://','https://']) ? $latest->featured_image : asset($latest->featured_image); @endphp
                                                <img src="{{ $img }}" alt="{{ $latest->title }}" />
                                            @else
                                                <div class="placeholder-image">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="latest-content">
                                            <h4>
                                                <a href="{{ route('news.show', $latest->slug) }}">{{ $latest->title }}</a>
                                            </h4>
                                            <div class="latest-meta">
                                                <span class="latest-date">
                                                    <i class="fas fa-calendar"></i>
                                                    {{ $latest->formatted_published_at }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Widget liên hệ --}}
                    <div class="sidebar-widget">
                        <div class="widget-header">
                            <h3>
                                <i class="fas fa-phone"></i>
                                Liên hệ tư vấn
                            </h3>
                        </div>
                        <div class="widget-content">
                            <div class="contact-info">
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <span>Hotline: 1900-xxxx</span>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <span>Email: support@noithatpremium.com</span>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM</span>
                                </div>
                            </div>
                            <a href="{{ route('shop.products.index') }}" class="contact-btn">
                                <i class="fas fa-shopping-cart"></i>
                                Xem sản phẩm
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
@php use Illuminate\Support\Str; @endphp
<style>
/* ==== News Detail Container ==== */
.news-detail-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

/* ==== Breadcrumb ==== */
.breadcrumb-section {
    background: #ffffff;
    padding: 1rem 0;
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 2rem;
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.breadcrumb-item a {
    color: #28a745;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #218838;
}

.breadcrumb-item.active {
    color: #6c757d;
    font-weight: 600;
}

/* ==== Article ==== */
.news-article {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    border: 2px solid #e9ecef;
    overflow: hidden;
    margin-bottom: 2rem;
}

.article-header {
    padding: 2rem 2rem 1rem 2rem;
    border-bottom: 2px solid #f8f9fa;
}

.article-meta {
    margin-bottom: 1.5rem;
}

.meta-left {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    align-items: center;
}

.article-type {
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 700;
    color: white;
    display: flex;
    align-items: center;
    gap: 0.5rem;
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

.article-date,
.article-views {
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.article-title {
    color: #212529;
    font-size: 2.2rem;
    font-weight: 800;
    line-height: 1.3;
    margin: 0 0 1rem 0;
}

.article-excerpt {
    color: #6c757d;
    font-size: 1.2rem;
    line-height: 1.6;
    font-weight: 500;
    font-style: italic;
}

.article-image {
    margin: 0;
}

.article-image img {
    width: 100%;
    height: auto;
    border-radius: 0;
}

.article-content {
    padding: 2rem;
    font-size: 1.1rem;
    line-height: 1.8;
    color: #495057;
}

.article-content h2 {
    color: #212529;
    font-size: 1.8rem;
    font-weight: 700;
    margin: 2rem 0 1rem 0;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e9ecef;
}

.article-content h3 {
    color: #212529;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 1.5rem 0 1rem 0;
}

.article-content p {
    margin-bottom: 1.5rem;
}

.article-content ul,
.article-content ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.article-content li {
    margin-bottom: 0.5rem;
}

.article-content strong {
    color: #28a745;
    font-weight: 700;
}

.article-actions {
    padding: 1.5rem 2rem 2rem 2rem;
    border-top: 2px solid #f8f9fa;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: space-between;
}

.back-btn,
.share-btn {
    padding: 12px 24px;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border: none;
    cursor: pointer;
}

.back-btn {
    background: #6c757d;
    color: white;
}

.back-btn:hover {
    background: #5a6268;
    color: white;
    transform: translateY(-2px);
}

.share-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
}

.share-btn:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-2px);
}

/* ==== Sidebar ==== */
.news-sidebar {
    position: sticky;
    top: 2rem;
}

.sidebar-widget {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    border: 2px solid #e9ecef;
    margin-bottom: 2rem;
    overflow: hidden;
}

.widget-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1.5rem;
    border-bottom: 2px solid #dee2e6;
}

.widget-header h3 {
    color: #212529;
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.widget-header h3 i {
    color: #28a745;
    background: #e8f5e8;
    padding: 8px;
    border-radius: 8px;
}

.widget-content {
    padding: 1.5rem;
}

/* ==== Related News ==== */
.related-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.related-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.related-image {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.placeholder-image {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 1.5rem;
}

.related-content {
    flex: 1;
}

.related-content h4 {
    margin: 0 0 0.5rem 0;
    font-size: 1rem;
    font-weight: 600;
    line-height: 1.4;
}

.related-content h4 a {
    color: #212529;
    text-decoration: none;
    transition: color 0.3s ease;
}

.related-content h4 a:hover {
    color: #28a745;
}

.related-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.8rem;
    color: #6c757d;
}

.related-meta span {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

/* ==== Latest News ==== */
.latest-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e9ecef;
}

.latest-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.latest-image {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.latest-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.latest-content {
    flex: 1;
}

.latest-content h4 {
    margin: 0 0 0.5rem 0;
    font-size: 0.9rem;
    font-weight: 600;
    line-height: 1.4;
}

.latest-content h4 a {
    color: #212529;
    text-decoration: none;
    transition: color 0.3s ease;
}

.latest-content h4 a:hover {
    color: #28a745;
}

.latest-meta {
    font-size: 0.8rem;
    color: #6c757d;
}

.latest-date {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

/* ==== Contact Widget ==== */
.contact-info {
    margin-bottom: 1.5rem;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    color: #495057;
    font-size: 0.9rem;
}

.contact-item i {
    color: #28a745;
    width: 20px;
    text-align: center;
}

.contact-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px 20px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
}

.contact-btn:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-2px);
    color: white;
}

/* ==== Responsive ==== */
@media (max-width: 768px) {
    .article-title {
        font-size: 1.8rem;
    }
    
    .article-content {
        padding: 1.5rem;
        font-size: 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .meta-left {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .news-sidebar {
        position: static;
        margin-top: 2rem;
    }
}

@media (max-width: 576px) {
    .article-title {
        font-size: 1.5rem;
    }
    
    .article-header {
        padding: 1.5rem 1.5rem 1rem 1.5rem;
    }
    
    .article-content {
        padding: 1rem;
    }
    
    .article-actions {
        padding: 1rem 1.5rem 1.5rem 1.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
function shareArticle() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $news->title }}',
            text: '{{ $news->excerpt }}',
            url: window.location.href
        });
    } else {
        // Fallback: copy URL to clipboard
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Đã sao chép link bài viết!');
        });
    }
}
</script>
@endpush
