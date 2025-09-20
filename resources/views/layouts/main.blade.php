<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nội Thất Premium')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Header Styles */
        .header-section {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #1976d2, #1565c0);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .brand-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a1a;
        }
        
        .nav-link {
            color: #1a1a1a !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: #1976d2 !important;
            transform: translateY(-2px);
        }
        
        .utility-icon {
            width: 40px;
            height: 40px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            transition: all 0.3s ease;
        }
        
        .utility-icon:hover {
            background: #1976d2;
            color: white;
            transform: scale(1.1);
        }
        
        .badge-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Hero Section */
        .hero-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .category-tag {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }
        
        .hero-title .text-primary {
            background: linear-gradient(135deg, #1976d2, #1565c0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-description {
            font-size: 1.1rem;
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 2rem;
            max-width: 500px;
        }
        
        .hero-buttons .btn {
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .hero-buttons .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .hero-image-placeholder {
            height: 450px;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-image-placeholder::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
            animation: shine 3s infinite;
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .image-icon-wrapper {
            width: 120px;
            height: 120px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #6c757d;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        /* Products Section */
        .products-section {
            padding: 5rem 0;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1rem;
        }
        
        .section-description {
            font-size: 1.1rem;
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto 3rem;
            line-height: 1.6;
        }
        
        .search-filter-bar {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 3rem;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-left: 3rem;
            border-radius: 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .search-box input:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
        }
        
        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        .category-tabs .btn {
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .category-tabs .btn:hover {
            transform: translateY(-2px);
        }
        
        .view-options .btn {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .view-options .btn:hover {
            transform: scale(1.1);
        }
        
        .view-options .btn.active {
            background: #1976d2;
            color: white;
            border-color: #1976d2;
        }
        
        /* Product Cards */
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: none;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .product-image {
            height: 280px;
            position: relative;
            overflow: hidden;
        }
        
        .image-placeholder {
            height: 100%;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #6c757d;
        }
        
        .discount-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
        }
        
        .discount-badge .badge {
            background: linear-gradient(135deg, #dc3545, #c82333);
            border-radius: 20px;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 0.75rem;
            line-height: 1.4;
        }
        
        .product-rating {
            margin-bottom: 1rem;
        }
        
        .stars {
            color: #ffc107;
            font-size: 0.9rem;
        }
        
        .product-price {
            margin-bottom: 1.5rem;
        }
        
        .current-price {
            color: #1976d2;
            font-weight: 700;
        }
        
        .original-price {
            color: #6c757d;
            text-decoration: line-through;
        }
        
        .product-features ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .product-features li {
            margin-bottom: 0.5rem;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .product-features i {
            color: #28a745;
            margin-right: 0.5rem;
        }
        
        .product-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .product-actions .btn {
            flex: 1;
            border-radius: 12px;
            font-weight: 500;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .product-actions .btn:hover {
            transform: translateY(-2px);
        }
        
        /* About Section */
        .about-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }
        
        .about-tag {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        
        .about-title {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }
        
        .about-title .text-primary {
            background: linear-gradient(135deg, #1976d2, #1565c0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .about-description {
            font-size: 1.1rem;
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 2rem;
            max-width: 500px;
        }
        
        .stats-row {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            min-width: 140px;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .iso-badge {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            min-width: 220px;
        }
        
        .iso-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #ffc107, #ff9800);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: white;
            font-size: 1.2rem;
        }
        
        .iso-title {
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 0.25rem;
        }
        
        .iso-subtitle {
            color: #6c757d;
            font-size: 0.8rem;
        }
        
        .about-image-placeholder {
            height: 450px;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .about-image-placeholder::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
            animation: shine 3s infinite;
        }
        
        /* Contact Section */
        .contact-section {
            padding: 5rem 0;
        }
        
        .contact-tag {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        
        .contact-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1rem;
        }
        
        .contact-description {
            font-size: 1.1rem;
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto 3rem;
            line-height: 1.6;
        }
        
        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: 100%;
            transition: all 0.3s ease;
            border: none;
        }
        
        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .contact-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .contact-card:hover .contact-icon {
            transform: scale(1.1);
        }
        
        .contact-card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 0.75rem;
        }
        
        .contact-card-subtitle {
            color: #6c757d;
            margin-bottom: 1rem;
        }
        
        .contact-info {
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        /* Footer */
        .footer-section {
            background: linear-gradient(135deg, #1976d2, #1565c0);
            color: white;
            padding: 4rem 0 2rem;
        }
        
        .footer-brand .logo-icon {
            width: 40px;
            height: 40px;
            background: white;
            color: #1976d2;
            font-size: 1rem;
        }
        
        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: white;
            transform: translateX(5px);
        }
        
        .social-icon {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .social-icon:hover {
            background: white;
            color: #1976d2;
            transform: scale(1.1);
        }
        
        /* Features Section */
        .features-section {
            background: white;
            padding: 4rem 0;
        }
        
        .feature-item {
            padding: 2rem 1rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateY(-10px);
        }
        
        .feature-icon {
            margin-bottom: 1.5rem;
        }
        
        .feature-icon i {
            font-size: 3rem;
        }
        
        .feature-item h5 {
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 1rem;
        }
        
        .feature-item p {
            color: #6c757d;
            margin: 0;
        }
        
        /* Utility Classes */
        .bg-light-blue {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        }
        
        .bg-light-green {
            background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
        }
        
        .bg-light-orange {
            background: linear-gradient(135deg, #fff3e0, #ffcc02);
        }
        
        .text-primary {
            color: #1976d2 !important;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1976d2, #1565c0);
            border: none;
            box-shadow: 0 4px 15px rgba(25, 118, 210, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1565c0, #0d47a1);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(25, 118, 210, 0.4);
        }
        
        .btn-outline-dark {
            border: 2px solid #1a1a1a;
            color: #1a1a1a;
            background: transparent;
            transition: all 0.3s ease;
        }
        
        .btn-outline-dark:hover {
            background: #1a1a1a;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-outline-secondary {
            border: 2px solid #6c757d;
            color: #6c757d;
            background: transparent;
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title,
            .about-title,
            .contact-title {
                font-size: 2rem;
            }
            
            .hero-image-placeholder,
            .about-image-placeholder {
                height: 300px;
                margin-top: 2rem;
            }
            
            .stats-row {
                flex-direction: column;
                align-items: center;
            }
            
            .stat-card {
                min-width: 200px;
            }
            
            .category-tabs {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .category-tabs .btn {
                margin-bottom: 0.5rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-buttons .btn {
                width: 100%;
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding: 0 10px;
            }
            
            .search-filter-bar {
                padding: 1.5rem;
            }
            
            .product-info {
                padding: 1rem;
            }
            
            .product-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    @yield('content')
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Active navigation highlighting
        const navLinks = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('section[id]');
        
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });
        
        // Product card hover effects
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Search functionality
        const searchInput = document.querySelector('.search-box input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const productCards = document.querySelectorAll('.product-card');
                
                productCards.forEach(card => {
                    const productName = card.querySelector('.product-name').textContent.toLowerCase();
                    if (productName.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
        
        // Category filter functionality
        document.querySelectorAll('.category-tabs .btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.category-tabs .btn').forEach(b => b.classList.remove('btn-primary'));
                document.querySelectorAll('.category-tabs .btn').forEach(b => b.classList.add('btn-outline-secondary'));
                
                // Add active class to clicked button
                this.classList.remove('btn-outline-secondary');
                this.classList.add('btn-primary');
                
                // Filter products based on category
                const category = this.textContent.toLowerCase();
                const productCards = document.querySelectorAll('.product-card');
                
                if (category.includes('tất cả')) {
                    productCards.forEach(card => card.style.display = 'block');
                } else {
                    productCards.forEach(card => {
                        const productCategory = card.querySelector('.category-tag')?.textContent.toLowerCase();
                        if (productCategory && productCategory.includes(category.split(' ')[0])) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                }
            });
        });
        
        // View toggle functionality
        document.querySelectorAll('.view-options .btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.view-options .btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const isGrid = this.querySelector('.fa-th');
                const productGrid = document.querySelector('.row');
                
                if (isGrid) {
                    productGrid.classList.remove('list-view');
                    productGrid.classList.add('g-4');
                } else {
                    productGrid.classList.add('list-view');
                    productGrid.classList.remove('g-4');
                }
            });
        });
    </script>
</body>
</html>
