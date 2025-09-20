-- Dữ liệu mẫu cho bảng FAQs
-- Chạy migration trước: php artisan migrate

INSERT INTO faqs (question, answer, category, sort_order, is_active, views, created_at, updated_at) VALUES

-- FAQ Chung
('Website này có uy tín không?', 'Chúng tôi là cửa hàng nội thất uy tín với hơn 10 năm kinh nghiệm trong ngành. Tất cả sản phẩm đều được bảo hành chính hãng và có chứng nhận chất lượng.', 'general', 1, 1, 0, NOW(), NOW()),

('Làm thế nào để liên hệ với cửa hàng?', 'Bạn có thể liên hệ với chúng tôi qua:\n- Hotline: 0123 456 789\n- Email: info@furniture-shop.com\n- Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM\n- Giờ làm việc: 8:00 - 22:00 (Thứ 2 - Chủ nhật)', 'general', 2, 1, 0, NOW(), NOW()),

('Cửa hàng có showroom không?', 'Có, chúng tôi có showroom rộng 2000m² tại 123 Đường ABC, Quận XYZ, TP.HCM. Showroom mở cửa từ 8:00 - 22:00 hàng ngày để khách hàng có thể trải nghiệm trực tiếp các sản phẩm.', 'general', 3, 1, 0, NOW(), NOW()),

-- FAQ Vận chuyển
('Phí vận chuyển là bao nhiêu?', 'Phí vận chuyển được tính theo khoảng cách:\n- Nội thành TP.HCM: Miễn phí cho đơn hàng từ 2 triệu\n- Tỉnh lân cận: 50,000 - 100,000 VNĐ\n- Miền Nam: 100,000 - 200,000 VNĐ\n- Miền Bắc/Trung: 200,000 - 500,000 VNĐ', 'shipping', 1, 1, 0, NOW(), NOW()),

('Thời gian giao hàng là bao lâu?', 'Thời gian giao hàng:\n- Nội thành TP.HCM: 1-2 ngày làm việc\n- Tỉnh lân cận: 2-3 ngày làm việc\n- Miền Nam: 3-5 ngày làm việc\n- Miền Bắc/Trung: 5-7 ngày làm việc\n\n*Thời gian có thể thay đổi tùy theo tình hình thời tiết và giao thông', 'shipping', 2, 1, 0, NOW(), NOW()),

('Có hỗ trợ lắp đặt tại nhà không?', 'Có, chúng tôi cung cấp dịch vụ lắp đặt chuyên nghiệp:\n- Phí lắp đặt: 200,000 - 500,000 VNĐ (tùy sản phẩm)\n- Thợ lắp đặt có kinh nghiệm và chứng chỉ\n- Bảo hành lắp đặt 12 tháng\n- Hỗ trợ tư vấn thiết kế không gian', 'shipping', 3, 1, 0, NOW(), NOW()),

-- FAQ Thanh toán
('Có những phương thức thanh toán nào?', 'Chúng tôi hỗ trợ các phương thức thanh toán:\n- Thanh toán khi nhận hàng (COD)\n- Chuyển khoản ngân hàng\n- Thanh toán qua thẻ ATM/Visa/Mastercard\n- Ví điện tử: MoMo, ZaloPay, VNPay\n- Trả góp 0% lãi suất (áp dụng điều kiện)', 'payment', 1, 1, 0, NOW(), NOW()),

('Có được trả góp không?', 'Có, chúng tôi hỗ trợ trả góp với các gói:\n- Trả góp 0% lãi suất trong 6 tháng\n- Trả góp 0% lãi suất trong 12 tháng (áp dụng điều kiện)\n- Hỗ trợ trả góp qua các ngân hàng đối tác\n- Thủ tục đơn giản, phê duyệt nhanh', 'payment', 2, 1, 0, NOW(), NOW()),

('Khi nào tôi cần thanh toán?', 'Thời gian thanh toán:\n- COD: Thanh toán khi nhận hàng\n- Chuyển khoản: Trong vòng 24h sau khi đặt hàng\n- Thẻ/Ví điện tử: Thanh toán ngay khi đặt hàng\n- Trả góp: Thanh toán đợt đầu khi nhận hàng', 'payment', 3, 1, 0, NOW(), NOW()),

-- FAQ Sản phẩm
('Sản phẩm có bảo hành không?', 'Tất cả sản phẩm đều có bảo hành:\n- Nội thất gỗ: Bảo hành 24 tháng\n- Nội thất kim loại: Bảo hành 12 tháng\n- Phụ kiện: Bảo hành 6 tháng\n- Bảo hành miễn phí sửa chữa và thay thế linh kiện', 'product', 1, 1, 0, NOW(), NOW()),

('Có thể đổi trả sản phẩm không?', 'Chính sách đổi trả:\n- Đổi trả trong vòng 7 ngày nếu sản phẩm còn nguyên vẹn\n- Hoàn tiền 100% nếu sản phẩm lỗi từ nhà sản xuất\n- Phí vận chuyển đổi trả do khách hàng chịu\n- Không áp dụng cho sản phẩm đã lắp đặt', 'product', 2, 1, 0, NOW(), NOW()),

('Sản phẩm có xuất xứ từ đâu?', 'Sản phẩm của chúng tôi:\n- 70% sản xuất tại Việt Nam\n- 20% nhập khẩu từ Malaysia, Thái Lan\n- 10% nhập khẩu từ châu Âu\n- Tất cả đều có chứng nhận chất lượng và xuất xứ rõ ràng', 'product', 3, 1, 0, NOW(), NOW()),

-- FAQ Hỗ trợ
('Làm sao để đăng ký thành viên?', 'Đăng ký thành viên rất đơn giản:\n1. Click vào "Đăng ký" trên trang chủ\n2. Điền thông tin cá nhân\n3. Xác nhận email\n4. Hoàn thành!\n\nThành viên sẽ được:\n- Giảm giá 5% cho tất cả sản phẩm\n- Tích điểm đổi quà\n- Nhận thông tin khuyến mãi sớm nhất', 'support', 1, 1, 0, NOW(), NOW()),

('Có chương trình khuyến mãi nào không?', 'Chúng tôi thường xuyên có các chương trình:\n- Giảm giá 20% cho khách hàng mới\n- Combo giảm giá khi mua nhiều sản phẩm\n- Khuyến mãi theo mùa và dịp lễ\n- Chương trình tích điểm đổi quà\n- Giảm giá cho khách hàng VIP', 'support', 2, 1, 0, NOW(), NOW()),

('Làm sao để theo dõi đơn hàng?', 'Theo dõi đơn hàng:\n1. Đăng nhập tài khoản\n2. Vào "Đơn hàng của tôi"\n3. Click vào mã đơn hàng để xem chi tiết\n4. Hoặc gọi hotline: 0123 456 789\n\nChúng tôi sẽ cập nhật trạng thái đơn hàng qua SMS và email.', 'support', 3, 1, 0, NOW(), NOW());
