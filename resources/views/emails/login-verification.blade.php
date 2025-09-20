<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực đăng nhập</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 500px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .header {   
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 8px;
        }
        .verification-code {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 18px;
            border-radius: 8px;
            text-align: center;
            margin: 25px 0;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .info-section {
            background-color: #f8f9fa;
            padding: 18px;
            border-radius: 8px;
            margin: 18px 0;
        }
        .info-item {
            margin: 8px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
            font-size: 14px;
        }
        .info-value {
            color: #6c757d;
            font-size: 14px;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 13px;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 12px;
            border-radius: 6px;
            margin: 18px 0;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🪑 Furniture Shop</div>
            <h2>Mã xác thực đăng nhập</h2>
        </div>

        <p>Xin chào <strong>{{ $userName }}</strong>,</p>
        
        <p>Chúng tôi nhận được yêu cầu đăng nhập vào tài khoản của bạn. Để hoàn tất quá trình đăng nhập, vui lòng sử dụng mã xác thực dưới đây:</p>

        <div class="verification-code">
            {{ $verificationCode }}
        </div>

        <div class="info-section">
            <div class="info-item">
                <span class="info-label">Thời gian yêu cầu:</span>
                <span class="info-value">{{ $loginTime }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Mã có hiệu lực trong:</span>
                <span class="info-value">10 phút</span>
            </div>
        </div>

        <div class="warning">
            <strong>⚠️ Lưu ý quan trọng:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Không chia sẻ mã này với bất kỳ ai</li>
                <li>Mã chỉ có hiệu lực trong 10 phút</li>
                <li>Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email này</li>
            </ul>
        </div>

        <p>Nếu bạn gặp vấn đề hoặc cần hỗ trợ, vui lòng liên hệ với chúng tôi.</p>

        <div class="footer">
            <p>Trân trọng,<br>
            <strong>Đội ngũ Furniture Shop</strong></p>
            <p>Email này được gửi tự động, vui lòng không trả lời.</p>
        </div>
    </div>
</body>
</html>
