@extends('layouts.admin')

@section('title', 'Quản lý tin tức')

@section('content')
<div class="admin-news-container">
    {{-- Header --}}
    <div class="admin-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-newspaper"></i>
                Quản lý tin tức
            </h1>
            <p class="page-subtitle">Quản lý và xuất bản tin tức cho website</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.news.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i>
                Thêm tin tức mới
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="filters-section">
        <form method="get" action="" class="filters-form">
            <div class="filter-group">
                <label class="filter-label">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" 
                       placeholder="Tìm kiếm theo tiêu đề..." 
                       value="{{ $request->search ?? '' }}" />
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Trạng thái</label>
                <select name="status" class="form-control">
                    <option value="">Tất cả trạng thái</option>
                    <option value="draft" {{ ($request->status ?? '') === 'draft' ? 'selected' : '' }}>Bản nháp</option>
                    <option value="published" {{ ($request->status ?? '') === 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Loại tin tức</label>
                <select name="type" class="form-control">
                    <option value="">Tất cả loại</option>
                    <option value="trend" {{ ($request->type ?? '') === 'trend' ? 'selected' : '' }}>Xu hướng</option>
                    <option value="promotion" {{ ($request->type ?? '') === 'promotion' ? 'selected' : '' }}>Khuyến mãi</option>
                    <option value="general" {{ ($request->type ?? '') === 'general' ? 'selected' : '' }}>Tin tức chung</option>
                </select>
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Tìm kiếm
                </button>
                <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                    <i class="fas fa-undo"></i>
                    Làm mới
                </a>
            </div>
        </form>
    </div>

    {{-- News List --}}
    <div class="news-list-section">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tiêu đề</th>
                        <th>Loại</th>
                        <th>Trạng thái</th>
                        <th>Lượt xem</th>
                        <th>Ngày tạo</th>
                        <th>Ngày xuất bản</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $article)
                        <tr>
                            <td>{{ $article->id }}</td>
                            <td>
                                @php
                                    $thumb = $article->featured_image
                                        ? (\Illuminate\Support\Str::startsWith($article->featured_image, ['http://','https://'])
                                            ? $article->featured_image
                                            : asset($article->featured_image))
                                        : null;
                                @endphp
                                @if($thumb)
                                    <img src="{{ $thumb }}" alt="{{ $article->title }}" class="news-thumb" style="height: 200px; width: 300px;"/>
                                @else
                                    <div class="news-thumb placeholder d-flex align-items-center justify-content-center"><i class="fas fa-image text-muted"></i></div>
                                @endif
                            </td>
                            <td>
                                <div class="news-title-cell">
                                    <strong>{{ $article->title }}</strong>
                                    <small class="text-muted d-block">{{ Str::limit($article->excerpt, 80) }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-type type-{{ $article->type }}" style="color: #212529 !important;">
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
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-status status-{{ $article->status }}" style="color: #212529 !important;">
                                    @if($article->status === 'published')
                                        <i class="fas fa-check-circle"></i>
                                        Đã xuất bản
                                    @else
                                        <i class="fas fa-edit"></i>
                                        Bản nháp
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="views-count">
                                    <i class="fas fa-eye"></i>
                                    {{ $article->views }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $article->formatted_created_at }}</small>
                            </td>
                            <td>
                                @if($article->published_at)
                                    <small class="text-success">{{ $article->formatted_published_at }}</small>
                                @else
                                    <small class="text-muted">Chưa xuất bản</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <a href="{{ route('news.show', $article->slug) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Xem trước" 
                                       target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.news.edit', $article->id) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $article->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa tin tức này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger" 
                                                title="Xóa">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="empty-state">
                                    <i class="fas fa-newspaper"></i>
                                    <h4>Chưa có tin tức nào</h4>
                                    <p>Hãy tạo tin tức đầu tiên để bắt đầu!</p>
                                    <a href="{{ route('admin.news.create') }}" class="btn btn-success">
                                        <i class="fas fa-plus"></i>
                                        Thêm tin tức mới
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($news->hasPages())
            <div class="pagination-wrapper">
                {{ $news->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.admin-news-container {
    padding: 2rem;
    background: #f8f9fa;
    min-height: 100vh;
}

.admin-header {
    background: #ffffff;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.page-title {
    color: #212529;
    font-size: 2rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.page-title i {
    color: #28a745;
    background: #e8f5e8;
    padding: 12px;
    border-radius: 10px;
}

.page-subtitle {
    color: #6c757d;
    margin: 0;
    font-size: 1.1rem;
}

.filters-section {
    background: #ffffff;
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.filters-form {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-label {
    color: #495057;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.filter-actions {
    display: flex;
    gap: 0.5rem;
}

.news-list-section {
    background: #ffffff;
    border-radius: 15px;
    padding: 0;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.table {
    margin: 0;
}

.table thead th {
    background: #f8f9fa;
    border: none;
    padding: 1.5rem 1rem;
    font-weight: 700;
    color: #495057;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    padding: 1.5rem 1rem;
    border: none;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.news-thumb {
    width: 56px; /* làm nhỏ gọn: vài chục px */
    height: 36px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 6px rgba(0,0,0,0.06);
}

.news-thumb.placeholder {
    width: 56px;
    height: 36px;
    background: #f5f7fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
}

.table tbody tr:hover {
    background: #f8fff9;
}

.news-title-cell strong {
    color: #212529;
    font-size: 1rem;
    font-weight: 600;
}

.badge-type {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #212529 !important;
}

.badge-type i {
    color: #212529 !important;
}

.type-trend {
    background: linear-gradient(135deg, #fd7e14 0%, #ff8c00 100%);
    color: #212529 !important;
}

.type-promotion {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: #212529 !important;
}

.type-general {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: #212529 !important;
}

.badge-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #212529 !important;
}

.badge-status i {
    color: #212529 !important;
}

.status-published {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: #212529 !important;
}

.status-draft {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
    color: #212529 !important;
}

.views-count {
    color: #6c757d;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

.action-buttons .btn {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 0.9rem;
}

.empty-state {
    padding: 3rem 2rem;
    text-align: center;
    color: #6c757d;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

.empty-state h4 {
    color: #495057;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.empty-state p {
    margin-bottom: 1.5rem;
}

.pagination-wrapper {
    padding: 1.5rem;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.pagination-wrapper .pagination {
    justify-content: center;
    margin: 0;
}

.pagination-wrapper .page-link {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    color: #28a745;
    font-weight: 600;
    margin: 0 2px;
    padding: 0.75rem 1rem;
}

.pagination-wrapper .page-link:hover {
    background: #28a745;
    border-color: #28a745;
    color: white;
}

.pagination-wrapper .page-item.active .page-link {
    background: #28a745;
    border-color: #28a745;
    color: white;
}

@media (max-width: 768px) {
    .admin-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .filters-form {
        grid-template-columns: 1fr;
    }
    
    .filter-actions {
        justify-content: center;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.25rem;
    }
}
</style>
@endpush
