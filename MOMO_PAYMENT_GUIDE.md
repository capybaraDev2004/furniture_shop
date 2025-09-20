# Hướng dẫn sử dụng chức năng thanh toán MOMO

## Cấu hình đã hoàn thành:

### 1. Database
- ✅ Bảng `payments` đã được cập nhật với các trường cần thiết cho MOMO
- ✅ Model `Payment` đã được cập nhật với quan hệ và methods
- ✅ Model `Order` đã có quan hệ với `Payment`

### 2. Service & Controller
- ✅ `MOMOPaymentService` - Xử lý logic thanh toán MOMO
- ✅ `PaymentController` - API endpoints cho MOMO
- ✅ `OrderController` - Hỗ trợ tạo đơn hàng với MOMO

### 3. Routes
- ✅ `POST /payment/momo/init` - Khởi tạo thanh toán MOMO
- ✅ `GET /payment/momo/callback` - Xử lý callback từ MOMO
- ✅ `POST /payment/momo/ipn` - Xử lý IPN từ MOMO
- ✅ `GET /payment/status` - Kiểm tra trạng thái thanh toán

### 4. Frontend
- ✅ Cart page đã được cập nhật để hỗ trợ MOMO payment
- ✅ JavaScript xử lý redirect đến MOMO khi chọn thanh toán MOMO

### 5. Configuration
- ✅ File `config/momo.php` với cấu hình MOMO
- ✅ Biến môi trường trong `.env`

## Cách test chức năng:

### 1. Thêm sản phẩm vào giỏ hàng
- Đăng nhập với tài khoản user
- Thêm sản phẩm vào giỏ hàng
- Vào trang giỏ hàng

### 2. Chọn thanh toán MOMO
- Chọn phương thức thanh toán "Ví điện tử MOMO"
- Điền thông tin giao hàng
- Click "Đặt Hàng Ngay"

### 3. Quy trình thanh toán
- Hệ thống sẽ tạo đơn hàng với status "pending"
- Tạo payment record với status "pending"
- Redirect đến trang thanh toán MOMO
- Sau khi thanh toán thành công/thất bại, MOMO sẽ gọi callback
- Hệ thống cập nhật trạng thái đơn hàng và payment

### 4. Quản lý tồn kho
- ✅ Khi thanh toán thành công: Trừ tồn kho sản phẩm
- ✅ Khi thanh toán thất bại: Hoàn lại tồn kho
- ✅ Khi hủy đơn hàng: Hoàn lại tồn kho

## Lưu ý quan trọng:

1. **Môi trường Test**: Đang sử dụng MOMO sandbox
2. **URLs**: Cần cập nhật URLs trong `.env` khi deploy production
3. **Logs**: Tất cả hoạt động được ghi log trong `storage/logs/laravel.log`
4. **Security**: Đã có validation và signature verification

## Các trường hợp xử lý:

- ✅ Thanh toán thành công
- ✅ Thanh toán thất bại  
- ✅ Signature không hợp lệ
- ✅ Đơn hàng không tồn tại
- ✅ User không có quyền truy cập
- ✅ Lỗi kết nối MOMO API

Chức năng thanh toán MOMO đã được tích hợp hoàn chỉnh!
