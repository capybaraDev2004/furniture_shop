<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đang chuyển hướng...</title>
    <meta http-equiv="refresh" content="3;url={{ $redirect_url }}">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .redirect-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        
        .icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .success-icon {
            color: #28a745;
        }
        
        .error-icon {
            color: #dc3545;
        }
        
        .message {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: #333;
            line-height: 1.5;
        }
        
        .redirect-info {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }
        
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .manual-link {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 25px;
            transition: background 0.3s;
        }
        
        .manual-link:hover {
            background: #5a6fd8;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="redirect-container">
        @if($type === 'success')
            <div class="icon success-icon">✅</div>
            <div class="message">{{ $message }}</div>
        @else
            <div class="icon error-icon">❌</div>
            <div class="message">{{ $message }}</div>
        @endif
        
        <div class="spinner"></div>
        <div class="redirect-info">
            Đang chuyển hướng tự động trong 3 giây...
        </div>
        
        <a href="{{ $redirect_url }}" class="manual-link">
            Nhấn vào đây nếu không tự động chuyển hướng
        </a>
    </div>

    <script>
        // Redirect ngay lập tức bằng JavaScript
        setTimeout(function() {
            window.location.href = '{{ $redirect_url }}';
        }, 1000);
        
        // Redirect ngay lập tức nếu user click vào trang
        document.addEventListener('click', function() {
            window.location.href = '{{ $redirect_url }}';
        });
    </script>
</body>
</html>
