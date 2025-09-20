@extends('layouts.admin')

@section('title', 'Báo cáo & Thống kê')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-chart-bar text-primary"></i> Báo cáo & Thống kê</h1>
            <p class="text-muted mb-0">Doanh thu chỉ tính các đơn hàng đã thanh toán và đang xử lý/đã giao</p>
        </div>
        <div class="text-muted" id="currentDateTime">{{ Carbon\Carbon::now()->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</div>
    </div>

    <!-- Bộ lọc thời gian -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3" id="filterForm">
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Từ ngày</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" id="date_from" name="date_from" 
                               value="{{ Carbon\Carbon::parse($dateFrom)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y') }}" 
                               placeholder="dd/mm/yyyy" readonly required>
                        <span class="input-group-text">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Đến ngày</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" id="date_to" name="date_to" 
                               value="{{ Carbon\Carbon::parse($dateTo)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y') }}" 
                               placeholder="dd/mm/yyyy" readonly required>
                        <span class="input-group-text">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="period" class="form-label">Chu kỳ</label>
                    <select class="form-select" id="period" name="period">
                        <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Theo ngày</option>
                        <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Theo tháng</option>
                        <option value="yearly" {{ $period == 'yearly' ? 'selected' : '' }}>Theo năm</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter"></i> Lọc
                    </button>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-refresh"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Thống kê tổng quan -->
    <div class="row g-4 mb-4">
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <h4 class="mb-1">{{ number_format($stats['total_users']) }}</h4>
                    <p class="text-muted mb-0">Tổng người dùng</p>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-shopping-cart fa-2x text-success"></i>
                    </div>
                    <h4 class="mb-1">{{ number_format($stats['total_orders']) }}</h4>
                    <p class="text-muted mb-0">Tổng đơn hàng</p>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-dollar-sign fa-2x text-warning"></i>
                    </div>
                    <h4 class="mb-1">{{ number_format($stats['total_revenue']) }} VNĐ</h4>
                    <p class="text-muted mb-0">Doanh thu thực tế (đã giao)</p>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-boxes fa-2x text-info"></i>
                    </div>
                    <h4 class="mb-1">{{ number_format($stats['total_products']) }}</h4>
                    <p class="text-muted mb-0">Tổng sản phẩm</p>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-secondary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-tags fa-2x text-secondary"></i>
                    </div>
                    <h4 class="mb-1">{{ number_format($stats['total_categories']) }}</h4>
                    <p class="text-muted mb-0">Tổng danh mục</p>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-chart-line fa-2x text-danger"></i>
                    </div>
                    <h4 class="mb-1">{{ number_format($stats['avg_order_value']) }} VNĐ</h4>
                    <p class="text-muted mb-0">Giá trị TB/đơn (đã giao)</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Biểu đồ doanh thu theo thời gian -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-chart-line text-primary"></i> Doanh thu thực tế theo thời gian</h5>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary chart-period-btn" data-period="daily">Ngày</button>
                            <button type="button" class="btn btn-sm btn-outline-primary chart-period-btn" data-period="monthly">Tháng</button>
                            <button type="button" class="btn btn-sm btn-outline-primary chart-period-btn" data-period="yearly">Năm</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ doanh thu theo danh mục -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie text-success"></i> Doanh thu thực tế theo danh mục</h5>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ đơn hàng theo trạng thái -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar text-warning"></i> Đơn hàng theo trạng thái</h5>
                </div>
                <div class="card-body">
                    <canvas id="orderStatusChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ phương thức thanh toán -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-credit-card text-success"></i> Phương thức thanh toán</h5>
                </div>
                <div class="card-body">
                    <canvas id="paymentMethodChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Bảng chi tiết doanh thu theo danh mục -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-table text-info"></i> Chi tiết doanh thu thực tế theo danh mục</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Danh mục</th>
                                    <th class="text-end">Doanh thu thực tế</th>
                                    <th class="text-end">Số đơn (đã thanh toán)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categoryStats as $category)
                                <tr>
                                    <td>{{ $category->category_name }}</td>
                                    <td class="text-end">{{ number_format($category->revenue) }} VNĐ</td>
                                    <td class="text-end">{{ number_format($category->orders) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Không có dữ liệu</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Flatpickr Vietnamese -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/vn.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Khởi tạo đồng hồ real-time
    initRealTimeClock();
    
    // Khởi tạo datepicker
    initDatePicker();
    
    // Khởi tạo các biểu đồ
    initRevenueChart();
    initCategoryChart();
    initOrderStatusChart();
    initPaymentMethodChart();
    
    // Xử lý nút chuyển đổi chu kỳ
    document.querySelectorAll('.chart-period-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Cập nhật class active
            document.querySelectorAll('.chart-period-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Cập nhật biểu đồ
            updateRevenueChart(this.dataset.period);
        });
    });
    
    // Đặt nút active mặc định
    document.querySelector(`[data-period="{{ $period }}"]`).classList.add('active');
});

// Khởi tạo đồng hồ real-time với timezone Việt Nam
function initRealTimeClock() {
    function updateDateTime() {
        const now = new Date();
        const vietnamTime = now.toLocaleString('vi-VN', {
            timeZone: 'Asia/Ho_Chi_Minh',
            day: '2-digit',
            month: '2-digit', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        document.getElementById('currentDateTime').textContent = vietnamTime;
    }
    
    // Cập nhật ngay lập tức
    updateDateTime();
    
    // Cập nhật mỗi phút
    setInterval(updateDateTime, 60000);
}

// Khởi tạo datepicker với định dạng Việt Nam
function initDatePicker() {
    flatpickr(".datepicker", {
        dateFormat: "d/m/Y",
        locale: "vn",
        allowInput: true,
        clickOpens: true,
        placeholder: "dd/mm/yyyy",
        showMonths: 1,
        maxDate: "today",
        onChange: function(selectedDates, dateStr, instance) {
            // Cập nhật giá trị input
            instance.input.value = dateStr;
        }
    });
    
    // Xử lý submit form để chuyển đổi ngày từ dd/mm/yyyy sang yyyy-mm-dd
    document.getElementById('filterForm').addEventListener('submit', function(e) {
        const dateFromInput = document.getElementById('date_from');
        const dateToInput = document.getElementById('date_to');
        
        // Chuyển đổi ngày từ dd/mm/yyyy sang yyyy-mm-dd
        if (dateFromInput.value) {
            const parts = dateFromInput.value.split('/');
            if (parts.length === 3) {
                dateFromInput.value = parts[2] + '-' + parts[1].padStart(2, '0') + '-' + parts[0].padStart(2, '0');
            }
        }
        
        if (dateToInput.value) {
            const parts = dateToInput.value.split('/');
            if (parts.length === 3) {
                dateToInput.value = parts[2] + '-' + parts[1].padStart(2, '0') + '-' + parts[0].padStart(2, '0');
            }
        }
    });
}

// Biểu đồ doanh thu theo thời gian
let revenueChart;
function initRevenueChart() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    const data = @json($revenueStats);
    const labels = data.map(item => {
        @if($period == 'daily')
            return item.formatted_period || new Date(item.period).toLocaleDateString('vi-VN', {timeZone: 'Asia/Ho_Chi_Minh'});
        @elseif($period == 'monthly')
            return item.formatted_period || `${item.month}/${item.year}`;
        @else
            return item.formatted_period || item.period;
        @endif
    });
    
    const revenues = data.map(item => item.revenue);
    const orders = data.map(item => item.orders);
    
    revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu thực tế (VNĐ)',
                data: revenues,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                yAxisID: 'y'
            }, {
                label: 'Số đơn hàng',
                data: orders,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Thời gian'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Doanh thu thực tế (VNĐ)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Số đơn hàng'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
}

// Biểu đồ doanh thu theo danh mục
let categoryChart;
function initCategoryChart() {
    const ctx = document.getElementById('categoryChart').getContext('2d');
    
    const data = @json($categoryStats);
    const labels = data.map(item => item.category_name);
    const revenues = data.map(item => item.revenue);
    
    categoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: revenues,
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF',
                    '#FF9F40',
                    '#FF6384',
                    '#C9CBCF'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return context.label + ': ' + value.toLocaleString('vi-VN') + ' VNĐ (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
}

// Biểu đồ đơn hàng theo trạng thái
let orderStatusChart;
function initOrderStatusChart() {
    const ctx = document.getElementById('orderStatusChart').getContext('2d');
    
    const data = @json($orderStatusStats);
    const labels = data.map(item => {
        const statusMap = {
            'pending': 'Chờ xử lý',
            'processing': 'Đang xử lý',
            'delivered': 'Đã giao',
            'cancelled': 'Đã hủy',
            'shipping': 'Đang giao'
        };
        return statusMap[item.status] || item.status;
    });
    const counts = data.map(item => item.count);
    const revenues = data.map(item => item.revenue);
    
    orderStatusChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Số đơn hàng',
                data: counts,
                backgroundColor: [
                    'rgba(255, 206, 86, 0.8)',  // pending - vàng
                    'rgba(54, 162, 235, 0.8)',   // processing - xanh dương
                    'rgba(75, 192, 192, 0.8)',   // delivered - xanh lá
                    'rgba(255, 99, 132, 0.8)',   // cancelled - đỏ
                    'rgba(153, 102, 255, 0.8)'   // shipping - tím
                ],
                borderColor: [
                    'rgba(255, 206, 86, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Số đơn hàng'
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        afterLabel: function(context) {
                            const index = context.dataIndex;
                            const revenue = revenues[index];
                            return 'Doanh thu thực tế: ' + revenue.toLocaleString('vi-VN') + ' VNĐ';
                        }
                    }
                }
            }
        }
    });
}

// Biểu đồ phương thức thanh toán
let paymentMethodChart;
function initPaymentMethodChart() {
    const ctx = document.getElementById('paymentMethodChart').getContext('2d');
    
    const data = @json($paymentMethodStats);
    const labels = data.map(item => {
        const methodMap = {
            'momo': 'MoMo',
            'cod': 'Thanh toán khi nhận hàng',
            'bank_transfer': 'Chuyển khoản ngân hàng',
            'credit_card': 'Thẻ tín dụng'
        };
        return methodMap[item.payment_method] || item.payment_method;
    });
    const counts = data.map(item => item.count);
    const revenues = data.map(item => item.revenue);
    
    paymentMethodChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                label: 'Số đơn hàng',
                data: counts,
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB', 
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF'
                ],
                borderColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56', 
                    '#4BC0C0',
                    '#9966FF'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            const index = context.dataIndex;
                            const revenue = revenues[index];
                            return context.label + ': ' + value + ' đơn (' + percentage + '%) - ' + revenue.toLocaleString('vi-VN') + ' VNĐ';
                        }
                    }
                }
            }
        }
    });
}

// Cập nhật biểu đồ doanh thu khi thay đổi chu kỳ
function updateRevenueChart(period) {
    const url = new URL(window.location);
    url.searchParams.set('period', period);
    
    fetch(`{{ route('admin.reports.chart-data') }}?${url.searchParams.toString()}&chart_type=revenue`)
        .then(response => response.json())
        .then(data => {
            const labels = data.map(item => {
                if (period === 'daily') {
                    return item.formatted_period || new Date(item.period).toLocaleDateString('vi-VN', {timeZone: 'Asia/Ho_Chi_Minh'});
                } else if (period === 'monthly') {
                    return item.formatted_period || `${item.month}/${item.year}`;
                } else {
                    return item.formatted_period || item.period;
                }
            });
            
            revenueChart.data.labels = labels;
            revenueChart.data.datasets[0].data = data.map(item => item.revenue);
            revenueChart.data.datasets[1].data = data.map(item => item.orders);
            revenueChart.update();
        })
        .catch(error => console.error('Error:', error));
}
</script>
@endsection
