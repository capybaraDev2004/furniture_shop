@extends('layouts.app')

@section('title', 'Câu hỏi thường gặp')

@section('content')
<div class="faq-page">
    {{-- Header --}}
    <div class="faq-header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">
                    <i class="fas fa-question-circle"></i>
                    Câu hỏi thường gặp
                </h1>
                <p class="page-subtitle">Tìm câu trả lời cho những thắc mắc phổ biến</p>
            </div>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="faq-search-section">
        <div class="container">
            <div class="search-container">
                <form method="get" action="{{ route('faqs.index') }}" class="search-form">
                    <div class="search-group">
                        <input type="text" 
                               name="search" 
                               class="form-control search-input" 
                               placeholder="Tìm kiếm câu hỏi hoặc câu trả lời..." 
                               value="{{ $request->search ?? '' }}">
                        <button type="submit" class="btn btn-search">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    
                    <div class="filter-group">
                        <select name="category" class="form-control filter-select">
                            <option value="">Tất cả danh mục</option>
                            <option value="general" {{ ($request->category ?? '') === 'general' ? 'selected' : '' }}>Chung</option>
                            <option value="shipping" {{ ($request->category ?? '') === 'shipping' ? 'selected' : '' }}>Vận chuyển</option>
                            <option value="payment" {{ ($request->category ?? '') === 'payment' ? 'selected' : '' }}>Thanh toán</option>
                            <option value="product" {{ ($request->category ?? '') === 'product' ? 'selected' : '' }}>Sản phẩm</option>
                            <option value="support" {{ ($request->category ?? '') === 'support' ? 'selected' : '' }}>Hỗ trợ</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="faq-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $stats['total_faqs'] }}</h3>
                        <p>Tổng câu hỏi</p>
                    </div>
                </div>
                @foreach($stats['categories'] as $category => $count)
                    <div class="stat-item">
                        <div class="stat-icon category-{{ $category }}">
                            <i class="fas fa-{{ $category === 'general' ? 'info-circle' : ($category === 'shipping' ? 'truck' : ($category === 'payment' ? 'credit-card' : ($category === 'product' ? 'box' : 'headset'))) }}"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $count }}</h3>
                            <p>
                                {{
                                    $category === 'general' ? 'Chung' : (
                                    $category === 'shipping' ? 'Vận chuyển' : (
                                    $category === 'payment' ? 'Thanh toán' : (
                                    $category === 'product' ? 'Sản phẩm' : 'Hỗ trợ')))
                                }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- FAQ Content --}}
    <div class="faq-content">
        <div class="container">
            @if($faqsByCategory->count() > 0)
                @foreach($faqsByCategory as $category => $categoryFaqs)
                    <div class="faq-category">
                        <h2 class="category-title">
                            <i class="fas fa-{{ $category === 'general' ? 'info-circle' : ($category === 'shipping' ? 'truck' : ($category === 'payment' ? 'credit-card' : ($category === 'product' ? 'box' : 'headset'))) }}"></i>
                            {{
                                $category === 'general' ? 'Chung' : (
                                $category === 'shipping' ? 'Vận chuyển' : (
                                $category === 'payment' ? 'Thanh toán' : (
                                $category === 'product' ? 'Sản phẩm' : 'Hỗ trợ')))
                            }}
                            <span class="count-badge">{{ $categoryFaqs->count() }}</span>
                        </h2>
                        
                        <div class="faq-list">
                            @foreach($categoryFaqs as $faq)
                                <div class="faq-item">
                                    <div class="faq-question" onclick="toggleFaq({{ $faq->id }})">
                                        <h3>{{ $faq->question }}</h3>
                                        <i class="fas fa-chevron-down toggle-icon" id="icon-{{ $faq->id }}"></i>
                                    </div>
                                    <div class="faq-answer" id="answer-{{ $faq->id }}">
                                        <div class="answer-content">
                                            {!! nl2br(e($faq->answer)) !!}
                                        </div>
                                        <div class="faq-meta">
                                            <small>
                                                <i class="fas fa-eye"></i> <span id="views-{{ $faq->id }}">{{ $faq->views }}</span> lượt xem
                                                <span class="mx-2">•</span>
                                                <i class="fas fa-calendar"></i> {{ $faq->created_at->format('d/m/Y') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>Không tìm thấy FAQ nào</h3>
                    <p>Hãy thử tìm kiếm với từ khóa khác hoặc chọn danh mục khác</p>
                    <a href="{{ route('faqs.index') }}" class="btn btn-primary">
                        <i class="fas fa-refresh"></i>
                        Xem tất cả FAQ
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Contact Support --}}
    <div class="contact-support">
        <div class="container">
            <div class="support-card">
                <div class="support-content">
                    <h3><i class="fas fa-headset"></i> Không tìm thấy câu trả lời?</h3>
                    <p>Liên hệ với chúng tôi để được hỗ trợ tốt nhất</p>
                </div>
                <div class="support-actions">
                    <a href="tel:0123456789" class="btn btn-outline-primary-outline">
                        <i class="fas fa-phone-alt"></i>
                        Gọi ngay
                    </a>
                    <a href="mailto:support@example.com" class="btn btn-primary-outline">
                        <i class="fas fa-envelope-open-text"></i>
                        Email hỗ trợ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.faq-page {
    background: #f8f9fa;
    min-height: 100vh;
}

.faq-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 4rem 0;
    text-align: center;
}

.page-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
}

.page-title i {
    background: rgba(255, 255, 255, 0.2);
    padding: 1rem;
    border-radius: 15px;
}

.page-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin: 0;
}

.faq-search-section {
    background: white;
    padding: 2rem 0;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.search-container {
    max-width: 800px;
    margin: 0 auto;
}

.search-form {
    display: flex;
    gap: 1rem;
    align-items: end;
}

.search-group {
    flex: 1;
    position: relative;
}

.search-input {
    padding: 1rem 1.5rem;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    font-size: 1rem;
    width: 100%;
}

.search-input:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
}

.btn-search {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    background: #28a745;
    border: none;
    color: white;
    padding: 0.75rem 1rem;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.btn-search:hover {
    background: #218838;
}

.filter-select {
    padding: 1rem 1.5rem;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    font-size: 1rem;
    min-width: 200px;
}

.filter-select:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
}

.faq-stats {
    background: white;
    padding: 2rem 0;
    border-bottom: 1px solid #e9ecef;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 15px;
    transition: all 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.stat-icon.category-general {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
}

.stat-icon.category-shipping {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

.stat-icon.category-payment {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.stat-icon.category-product {
    background: linear-gradient(135deg, #fd7e14 0%, #ff8c00 100%);
}

.stat-icon.category-support {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.stat-content h3 {
    font-size: 2rem;
    font-weight: 700;
    color: #212529;
    margin: 0;
}

.stat-content p {
    color: #6c757d;
    margin: 0;
    font-weight: 500;
}

.faq-content {
    padding: 3rem 0;
}

.faq-category {
    margin-bottom: 3rem;
}

.category-title {
    color: #212529;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    padding-bottom: 1rem;
    border-bottom: 3px solid #28a745;
}

.category-title i {
    background: #28a745;
    color: white;
    padding: 0.75rem;
    border-radius: 10px;
}

.count-badge {
    background: #28a745;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.9rem;
    font-weight: 600;
}

.faq-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.faq-item {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item:hover {
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
}

.faq-question {
    padding: 1.5rem;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.faq-question:hover {
    background: #e9ecef;
}

.faq-question h3 {
    color: #212529;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    flex: 1;
}

.toggle-icon {
    color: #28a745;
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.faq-item.active .toggle-icon {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0 1.5rem;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item.active .faq-answer {
    padding: 1.5rem;
    max-height: 500px;
}

.answer-content {
    color: #495057;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.faq-meta {
    padding-top: 1rem;
    border-top: 1px solid #e9ecef;
    color: #6c757d;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #6c757d;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

.empty-state h3 {
    color: #495057;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.empty-state p {
    margin-bottom: 2rem;
}

.contact-support {
    background: white;
    padding: 3rem 0;
    border-top: 1px solid #e9ecef;
}

.support-card {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.support-content h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.support-content p {
    margin: 0;
    opacity: 0.9;
}

.support-actions {
    display: flex;
    gap: 1rem;
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn-primary-outline {
    background: white;
    color: #28a745;
    border: 2px solid white;
}

.btn-primary-outline:hover {
    background: transparent;
    color: white;
}

.btn-outline-primary-outline {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.btn-outline-primary-outline:hover {
    background: white;
    color: #28a745;
}

@media (max-width: 768px) {
    .page-title {
        font-size: 2rem;
        flex-direction: column;
    }
    
    .search-form {
        flex-direction: column;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .support-card {
        flex-direction: column;
        gap: 1.5rem;
        text-align: center;
    }
    
    .support-actions {
        flex-direction: column;
        width: 100%;
    }
}
</style>
@endpush

@push('scripts')
<script>
function toggleFaq(faqId) {
    const faqItem = document.querySelector(`#answer-${faqId}`).closest('.faq-item');
    const icon = document.getElementById(`icon-${faqId}`);
    
    if (faqItem.classList.contains('active')) {
        faqItem.classList.remove('active');
    } else {
        // Đóng tất cả FAQ khác
        document.querySelectorAll('.faq-item.active').forEach(item => {
            item.classList.remove('active');
        });
        // Mở FAQ hiện tại
        faqItem.classList.add('active');
        
        // Tăng lượt xem khi mở FAQ lần đầu
        incrementFaqViews(faqId);
    }
}

function incrementFaqViews(faqId) {
    fetch('{{ route("faqs.increment-view") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            faq_id: faqId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Cập nhật số lượt xem trên giao diện
            const viewsElement = document.getElementById(`views-${faqId}`);
            if (viewsElement) {
                viewsElement.textContent = data.new_views;
            }
        }
    })
    .catch(error => {
        console.error('Lỗi khi tăng lượt xem:', error);
    });
}
</script>
@endpush
