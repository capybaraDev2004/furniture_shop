# Hướng dẫn sử dụng tính năng Xác thực đăng nhập 2 lớp

## Tổng quan
Tính năng xác thực đăng nhập 2 lớp (2FA) giúp bảo mật tài khoản người dùng bằng cách gửi mã xác thực qua email mỗi khi đăng nhập.

## Các thành phần chính

### 1. Models
- **LoginVerification**: Lưu trữ thông tin mã xác thực
- **User**: Đã được cập nhật với quan hệ với LoginVerification

### 2. Services
- **LoginVerificationService**: Xử lý logic gửi mail và xác thực mã

### 3. Controllers
- **LoginController**: Đã được cập nhật để tích hợp xác thực 2FA

### 4. Views
- **login-verification.blade.php**: Trang nhập mã xác thực

### 5. Middleware
- **RequireLoginVerification**: Kiểm tra xác thực đăng nhập

## Cài đặt và cấu hình

### 1. Cấu hình Mail
Cập nhật file `.env` hiện tại của bạn với thông tin SMTP:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Furniture Shop"
```

**Lưu ý:** Bạn đã có file `.env` trong thư mục `furniture_shop`, chỉ cần cập nhật các thông tin mail trong file đó.

### 2. Chạy Migration
```bash
php artisan migrate
```

### 3. Đăng ký Middleware (nếu cần)
Thêm vào `app/Http/Kernel.php`:

```php
protected $routeMiddleware = [
    // ... other middlewares
    'login.verification' => \App\Http\Middleware\RequireLoginVerification::class,
];
```

## Cách hoạt động

### 1. Quy trình đăng nhập
1. User nhập email/password
2. Hệ thống xác thực thông tin đăng nhập
3. Gửi mã xác thực 6 số qua email
4. User nhập mã xác thực
5. Nếu đúng, user được đăng nhập thành công

### 2. Tính năng bảo mật
- Mã xác thực có hiệu lực trong 10 phút
- Mã chỉ có thể sử dụng 1 lần
- Tự động dọn dẹp mã đã hết hạn
- Lưu log IP và User Agent

## Sử dụng

### 1. Áp dụng middleware cho routes
```php
Route::middleware(['auth', 'login.verification'])->group(function () {
    // Các routes cần xác thực 2FA
});
```

### 2. Gửi mã xác thực thủ công
```php
use App\Services\LoginVerificationService;

$verificationService = app(LoginVerificationService::class);
$result = $verificationService->sendVerificationCode($user, $ipAddress, $userAgent);
```

### 3. Xác thực mã
```php
$result = $verificationService->verifyCode($userId, $code);
if ($result['success']) {
    // Xác thực thành công
}
```

## Dọn dẹp dữ liệu

### 1. Chạy command dọn dẹp
```bash
php artisan verification:cleanup
```

### 2. Lên lịch dọn dẹp tự động
Thêm vào `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    // Dọn dẹp mã xác thực cũ mỗi giờ
    $schedule->command('verification:cleanup --force')->hourly();
}
```

## Tùy chỉnh

### 1. Thay đổi thời gian hiệu lực
Trong `LoginVerification::generateCode()`:

```php
$expiresAt = now()->addMinutes(15); // Thay đổi từ 10 thành 15 phút
```

### 2. Thay đổi độ dài mã
Trong `LoginVerification::generateCode()`:

```php
$code = str_pad(random_int(0, 999999), 8, '0', STR_PAD_LEFT); // Thay đổi từ 6 thành 8 số
```

### 3. Tùy chỉnh template email
Chỉnh sửa file `resources/views/emails/login-verification.blade.php`

## Troubleshooting

### 1. Mail không gửi được
- Kiểm tra cấu hình SMTP trong `.env`
- Kiểm tra log trong `storage/logs/laravel.log`
- Đảm bảo queue worker đang chạy (nếu sử dụng queue)

### 2. Mã xác thực không hoạt động
- Kiểm tra thời gian hết hạn
- Kiểm tra xem mã đã được sử dụng chưa
- Kiểm tra log để debug

### 3. Session bị mất
- Kiểm tra cấu hình session trong `config/session.php`
- Đảm bảo session driver hoạt động đúng

## Bảo mật

### 1. Rate Limiting
Có thể thêm rate limiting cho việc gửi mã:

```php
Route::post('/login/verification/resend', [LoginController::class, 'resendCode'])
    ->middleware('throttle:3,1'); // Tối đa 3 lần trong 1 phút
```

### 2. IP Whitelist
Có thể thêm IP whitelist cho môi trường development:

```php
if (app()->environment('local')) {
    // Bỏ qua xác thực 2FA cho IP local
}
```

## Kết luận
Tính năng xác thực đăng nhập 2 lớp giúp tăng cường bảo mật cho ứng dụng. Hãy đảm bảo test kỹ trước khi triển khai production.
