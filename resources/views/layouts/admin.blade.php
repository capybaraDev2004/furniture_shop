<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>@yield('title', 'Admin Dashboard') - Furniture Shop</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
	<style>
		.sidebar {
			min-height: calc(100vh - 56px);
			background: #f8f9fa;
		}
		.sidebar .nav-link {
			color: #495057;
			border-radius: 0.375rem;
			margin: 0.125rem 0;
		}
		.sidebar .nav-link:hover,
		.sidebar .nav-link.active {
			background-color: #e9ecef;
			color: #0d6efd;
		}
		.sidebar .nav-link i {
			width: 20px;
		}
		.main-content {
			background: #ffffff;
		}
		.navbar-brand {
			font-weight: 600;
		}
		.card {
			border: none;
			box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
		}
		.card-header {
			background-color: #f8f9fa;
			border-bottom: 1px solid #dee2e6;
		}
	</style>
</head>
<body>
	<!-- Top Navigation -->
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<div class="container-fluid">
			<a class="navbar-brand" href="{{ route('admin.dashboard') }}">
				<i class="fas fa-cogs me-2"></i> Admin Panel
			</a>
			
			<div class="navbar-nav ms-auto">
				<a class="nav-link" href="{{ route('shop.home') }}" target="_blank">
					<i class="fas fa-external-link-alt me-1"></i> Xem trang chủ
				</a>
				<a class="nav-link" href="{{ route('admin.chat') }}" target="_blank">
					<i class="fas fa-comments me-1"></i> Chat khách hàng
				</a>
				<div class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
						<i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
					</a>
					<ul class="dropdown-menu dropdown-menu-end">
						<li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
							<i class="fas fa-tachometer-alt me-2"></i> Dashboard
						</a></li>
						<li><hr class="dropdown-divider"></li>
						<li>
							<a class="dropdown-item text-danger" href="{{ route('logout') }}" 
							   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
								<i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</nav>

	<div class="container-fluid">
		<div class="row">
			<!-- Sidebar -->
			<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
				<div class="position-sticky pt-3">
					<ul class="nav flex-column">
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
							   href="{{ route('admin.dashboard') }}">
								<i class="fas fa-tachometer-alt"></i>
								Dashboard
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" 
							   href="{{ route('admin.products.index') }}">
								<i class="fas fa-boxes"></i>
								Quản lý sản phẩm
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" 
							   href="{{ route('admin.categories.index') }}">
								<i class="fas fa-tags"></i>
								Quản lý danh mục
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}" 
							   href="{{ route('admin.news.index') }}">
								<i class="fas fa-newspaper"></i>
								Quản lý tin tức
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}" 
							   href="{{ route('admin.faqs.index') }}">
								<i class="fas fa-question-circle"></i>
								Quản lý FAQ
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" 
							   href="{{ route('admin.reviews.index') }}">
								<i class="fas fa-star"></i>
								Quản lý đánh giá
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" 
							   href="{{ route('admin.orders.index') }}">
								<i class="fas fa-receipt"></i>
								Quản lý đơn hàng
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" 
							   href="{{ route('admin.users.index') }}">
								<i class="fas fa-users"></i>
								Quản lý người dùng
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" 
							   href="{{ route('admin.reports.index') }}">
								<i class="fas fa-chart-bar"></i>
								Báo cáo & Thống kê
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="{{ route('shop.home') }}" target="_blank">
								<i class="fas fa-store"></i>
								Xem cửa hàng
							</a>
						</li>
					</ul>
				</div>
			</nav>

			<!-- Main content -->
			<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
				<div class="py-4">
					@if(session('success'))
						<div class="alert alert-success alert-dismissible fade show" role="alert">
							{{ session('success') }}
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						</div>
					@endif
					@if(session('error'))
						<div class="alert alert-danger alert-dismissible fade show" role="alert">
							{{ session('error') }}
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						</div>
					@endif

					@yield('content')
				</div>
			</main>
		</div>
	</div>

	<!-- Logout Form -->
	<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
		@csrf
	</form>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
	@stack('scripts')
</body>
</html>