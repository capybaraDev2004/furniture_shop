-- SQL tạo bảng tin tức
CREATE TABLE `news` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `excerpt` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `featured_image` VARCHAR(255) NULL,
  `type` ENUM('trend', 'promotion', 'general') NOT NULL DEFAULT 'general',
  `status` ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
  `views` INT NOT NULL DEFAULT 0,
  `published_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `news_status_published_at_index` (`status`, `published_at`),
  KEY `news_type_index` (`type`),
  KEY `news_slug_index` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu cho tin tức
INSERT INTO `news` (`title`, `slug`, `excerpt`, `content`, `featured_image`, `type`, `status`, `views`, `published_at`, `created_at`, `updated_at`) VALUES
('Xu hướng thiết kế giường tủ hiện đại năm 2025', 'xu-huong-thiet-ke-giuong-tu-hien-dai-nam-2025', 'Khám phá những xu hướng thiết kế giường tủ mới nhất năm 2025, từ phong cách tối giản đến thiết kế thông minh tích hợp công nghệ.', '<h2>Xu hướng thiết kế giường tủ năm 2025</h2>

<p>Năm 2025 đánh dấu sự chuyển mình mạnh mẽ trong thiết kế nội thất, đặc biệt là dòng sản phẩm giường tủ. Dưới đây là những xu hướng nổi bật:</p>

<h3>1. Phong cách tối giản (Minimalist)</h3>
<p>Thiết kế tối giản tiếp tục thống trị thị trường với những đường nét sạch sẽ, màu sắc trung tính và không gian mở. Giường tủ được thiết kế với các đường thẳng đơn giản, loại bỏ các chi tiết trang trí phức tạp.</p>

<h3>2. Tích hợp công nghệ thông minh</h3>
<p>Các sản phẩm giường tủ hiện đại được tích hợp đèn LED, cổng sạc USB, hệ thống điều khiển ánh sáng và thậm chí là loa Bluetooth tích hợp.</p>

<h3>3. Vật liệu bền vững</h3>
<p>Xu hướng sử dụng gỗ tái chế, vật liệu composite thân thiện môi trường và các chất liệu tự nhiên như tre, nứa đang được ưa chuộng.</p>

<h3>4. Thiết kế đa chức năng</h3>
<p>Giường tủ không chỉ là nơi nghỉ ngơi mà còn tích hợp nhiều chức năng như tủ quần áo, bàn làm việc, kệ sách và không gian lưu trữ thông minh.</p>

<p><strong>Kết luận:</strong> Xu hướng thiết kế giường tủ năm 2025 tập trung vào sự tiện lợi, bền vững và tích hợp công nghệ, mang lại trải nghiệm sống hiện đại và thoải mái cho người dùng.</p>', 'news/giuong-tu-hien-dai-2025.jpg', 'trend', 'published', 156, '2025-01-20 10:00:00', NOW(), NOW()),

('Khuyến mãi lớn - Giảm giá 30% toàn bộ sản phẩm giường tủ', 'khuyen-mai-lon-giam-gia-30-toan-bo-san-pham-giuong-tu', 'Chương trình khuyến mãi đặc biệt với mức giảm giá lên đến 30% cho tất cả sản phẩm giường tủ trong tháng 2/2025.', '<h2>Chương trình khuyến mãi đặc biệt tháng 2/2025</h2>

<p>Nội Thất Premium trân trọng gửi đến quý khách hàng chương trình khuyến mãi lớn nhất trong năm:</p>

<h3>🎉 Giảm giá 30% toàn bộ sản phẩm giường tủ</h3>

<p><strong>Thời gian áp dụng:</strong> 01/02/2025 - 28/02/2025</p>

<h3>Điều kiện áp dụng:</h3>
<ul>
<li>Áp dụng cho tất cả sản phẩm giường tủ trong cửa hàng</li>
<li>Không áp dụng kèm với các chương trình khuyến mãi khác</li>
<li>Áp dụng cho cả mua trực tiếp và đặt hàng online</li>
<li>Số lượng có hạn, ưu tiên khách hàng đặt trước</li>
</ul>

<h3>Ưu đãi đặc biệt:</h3>
<ul>
<li>Miễn phí vận chuyển trong nội thành</li>
<li>Miễn phí lắp đặt tại nhà</li>
<li>Bảo hành 2 năm cho tất cả sản phẩm</li>
<li>Tặng kèm bộ ga gối cao cấp trị giá 500.000 VNĐ</li>
</ul>

<h3>Cách thức tham gia:</h3>
<ol>
<li>Đến trực tiếp cửa hàng hoặc đặt hàng online</li>
<li>Mã khuyến mãi: <strong>GIUONGTU30</strong></li>
<li>Nhập mã khi thanh toán để được giảm giá</li>
<li>Nhận hàng và tận hưởng không gian sống mới</li>
</ol>

<p><strong>Liên hệ ngay:</strong> Hotline 1900-xxxx hoặc đến trực tiếp cửa hàng để được tư vấn miễn phí!</p>', 'news/khuyen-mai-giuong-tu.jpg', 'promotion', 'published', 89, '2025-01-25 14:30:00', NOW(), NOW()),

('Hướng dẫn chọn giường tủ phù hợp với không gian phòng ngủ', 'huong-dan-chon-giuong-tu-phu-hop-voi-khong-gian-phong-ngu', 'Bí quyết chọn giường tủ phù hợp với diện tích và phong cách phòng ngủ của bạn để tạo không gian sống lý tưởng.', '<h2>Hướng dẫn chọn giường tủ phù hợp</h2>

<p>Việc chọn giường tủ phù hợp với không gian phòng ngủ là yếu tố quan trọng quyết định đến sự thoải mái và tính thẩm mỹ của căn phòng. Dưới đây là hướng dẫn chi tiết:</p>

<h3>1. Đo đạc không gian</h3>
<p>Trước khi chọn giường tủ, bạn cần đo chính xác:</p>
<ul>
<li>Chiều dài và chiều rộng phòng ngủ</li>
<li>Chiều cao trần nhà</li>
<li>Vị trí cửa sổ và cửa ra vào</li>
<li>Không gian cho các đồ nội thất khác</li>
</ul>

<h3>2. Chọn kích thước phù hợp</h3>
<p><strong>Phòng ngủ nhỏ (dưới 12m²):</strong></p>
<ul>
<li>Giường đơn hoặc giường đôi nhỏ</li>
<li>Tủ quần áo tích hợp</li>
<li>Thiết kế đa chức năng</li>
</ul>

<p><strong>Phòng ngủ trung bình (12-20m²):</strong></p>
<ul>
<li>Giường đôi tiêu chuẩn</li>
<li>Tủ quần áo riêng biệt</li>
<li>Kệ trang trí hoặc bàn trang điểm</li>
</ul>

<p><strong>Phòng ngủ lớn (trên 20m²):</strong></p>
<ul>
<li>Giường đôi lớn hoặc giường King</li>
<li>Tủ quần áo lớn</li>
<li>Khu vực nghỉ ngơi riêng</li>
</ul>

<h3>3. Chọn phong cách thiết kế</h3>
<p><strong>Phong cách hiện đại:</strong> Đường nét sạch sẽ, màu sắc trung tính</p>
<p><strong>Phong cách cổ điển:</strong> Chi tiết trang trí tinh xảo, gỗ tự nhiên</p>
<p><strong>Phong cách Scandinavian:</strong> Thiết kế tối giản, ánh sáng tự nhiên</p>

<h3>4. Lưu ý về chất liệu</h3>
<ul>
<li><strong>Gỗ tự nhiên:</strong> Bền đẹp, thân thiện môi trường</li>
<li><strong>Gỗ công nghiệp:</strong> Giá thành hợp lý, dễ bảo quản</li>
<li><strong>Kim loại:</strong> Hiện đại, dễ vệ sinh</li>
</ul>

<h3>5. Mẹo trang trí</h3>
<ul>
<li>Sử dụng màu sắc hài hòa</li>
<li>Tạo điểm nhấn với đèn trang trí</li>
<li>Sắp xếp đồ đạc gọn gàng</li>
<li>Thêm cây xanh để tạo không khí trong lành</li>
</ul>

<p><strong>Kết luận:</strong> Việc chọn giường tủ phù hợp không chỉ đảm bảo tính thẩm mỹ mà còn tạo không gian sống thoải mái và tiện nghi cho bạn và gia đình.</p>', 'news/huong-dan-chon-giuong-tu.jpg', 'general', 'published', 234, '2025-01-15 09:15:00', NOW(), NOW()),

('Công nghệ mới trong sản xuất nội thất - Tương lai của ngành', 'cong-nghe-moi-trong-san-xuat-noi-that-tuong-lai-cua-nganh', 'Khám phá những công nghệ tiên tiến đang được áp dụng trong sản xuất nội thất, từ AI đến IoT và in 3D.', '<h2>Công nghệ mới trong sản xuất nội thất</h2>

<p>Ngành sản xuất nội thất đang trải qua cuộc cách mạng công nghệ với những đổi mới đột phá:</p>

<h3>1. Trí tuệ nhân tạo (AI) trong thiết kế</h3>
<p>AI giúp tối ưu hóa quá trình thiết kế:</p>
<ul>
<li>Phân tích xu hướng và sở thích khách hàng</li>
<li>Tự động tạo ra các mẫu thiết kế phù hợp</li>
<li>Tối ưu hóa không gian sử dụng</li>
<li>Dự đoán nhu cầu thị trường</li>
</ul>

<h3>2. Internet of Things (IoT)</h3>
<p>Nội thất thông minh tích hợp IoT:</p>
<ul>
<li>Giường điều chỉnh nhiệt độ tự động</li>
<li>Tủ quần áo có hệ thống quản lý quần áo</li>
<li>Đèn tự động điều chỉnh theo ánh sáng</li>
<li>Hệ thống an ninh tích hợp</li>
</ul>

<h3>3. In 3D và sản xuất kỹ thuật số</h3>
<p>Công nghệ in 3D mở ra khả năng:</p>
<ul>
<li>Tạo ra các chi tiết phức tạp</li>
<li>Sản xuất theo yêu cầu cá nhân</li>
<li>Giảm chất thải trong sản xuất</li>
<li>Tăng tốc độ sản xuất</li>
</ul>

<h3>4. Vật liệu thông minh</h3>
<p>Những vật liệu mới với tính năng đặc biệt:</p>
<ul>
<li>Gỗ tự phục hồi</li>
<li>Vật liệu thay đổi màu sắc theo nhiệt độ</li>
<li>Chất liệu chống vi khuẩn</li>
<li>Vật liệu cách âm thông minh</li>
</ul>

<h3>5. Thực tế ảo (VR) và Thực tế tăng cường (AR)</h3>
<p>Ứng dụng trong trải nghiệm khách hàng:</p>
<ul>
<li>Xem trước nội thất trong không gian thực</li>
<li>Thiết kế phòng ảo</li>
<li>Trải nghiệm mua sắm từ xa</li>
<li>Hướng dẫn lắp đặt trực quan</li>
</ul>

<h3>Tác động đến ngành công nghiệp</h3>
<p>Những công nghệ này đang:</p>
<ul>
<li>Tăng hiệu quả sản xuất</li>
<li>Giảm chi phí sản xuất</li>
<li>Cải thiện chất lượng sản phẩm</li>
<li>Tạo ra trải nghiệm khách hàng tốt hơn</li>
</ul>

<p><strong>Tương lai:</strong> Ngành nội thất sẽ tiếp tục phát triển với sự tích hợp sâu hơn của công nghệ, tạo ra những sản phẩm thông minh và bền vững hơn.</p>', 'news/cong-nghe-noi-that.jpg', 'trend', 'published', 178, '2025-01-10 16:45:00', NOW(), NOW()),

('Chương trình tri ân khách hàng - Ưu đãi đặc biệt cuối năm', 'chuong-trinh-tri-an-khach-hang-uu-dai-dac-biet-cuoi-nam', 'Chương trình tri ân khách hàng với nhiều ưu đãi hấp dẫn và quà tặng giá trị cho những khách hàng thân thiết.', '<h2>Chương trình tri ân khách hàng cuối năm</h2>

<p>Nội Thất Premium xin gửi lời cảm ơn chân thành đến tất cả khách hàng đã tin tưởng và đồng hành cùng chúng tôi trong suốt thời gian qua.</p>

<h3>🎁 Ưu đãi đặc biệt cho khách hàng VIP</h3>

<p><strong>Điều kiện tham gia:</strong></p>
<ul>
<li>Khách hàng đã mua sắm từ 3 lần trở lên</li>
<li>Tổng giá trị đơn hàng từ 5.000.000 VNĐ</li>
<li>Thành viên chương trình khách hàng thân thiết</li>
</ul>

<h3>Quà tặng và ưu đãi:</h3>

<p><strong>1. Giảm giá 25% cho đơn hàng tiếp theo</strong></p>
<ul>
<li>Áp dụng cho tất cả sản phẩm</li>
<li>Không giới hạn số lượng</li>
<li>Có thể tích lũy với các chương trình khác</li>
</ul>

<p><strong>2. Miễn phí vận chuyển và lắp đặt</strong></p>
<ul>
<li>Trong phạm vi toàn quốc</li>
<li>Bao gồm cả dịch vụ bảo hành</li>
<li>Hỗ trợ 24/7</li>
</ul>

<p><strong>3. Quà tặng cao cấp</strong></p>
<ul>
<li>Bộ ga gối cao cấp trị giá 800.000 VNĐ</li>
<li>Thảm trang trí phòng ngủ</li>
<li>Đèn ngủ LED thông minh</li>
<li>Gói tư vấn thiết kế miễn phí</li>
</ul>

<h3>Chương trình đặc biệt:</h3>

<p><strong>Khách hàng mới:</strong></p>
<ul>
<li>Giảm giá 15% cho đơn hàng đầu tiên</li>
<li>Tặng kèm bộ phụ kiện trang trí</li>
<li>Tư vấn thiết kế miễn phí</li>
</ul>

<p><strong>Khách hàng giới thiệu:</strong></p>
<ul>
<li>Nhận hoa hồng 5% giá trị đơn hàng</li>
<li>Quà tặng cho cả người giới thiệu và được giới thiệu</li>
<li>Ưu đãi đặc biệt cho đơn hàng tiếp theo</li>
</ul>

<h3>Cách thức tham gia:</h3>
<ol>
<li>Đăng ký tham gia chương trình tại cửa hàng</li>
<li>Nhận mã ưu đãi qua email/SMS</li>
<li>Sử dụng mã khi mua sắm</li>
<li>Tận hưởng các ưu đãi và quà tặng</li>
</ol>

<p><strong>Thời gian áp dụng:</strong> 01/12/2024 - 31/01/2025</p>

<p><strong>Liên hệ:</strong> Hotline 1900-xxxx hoặc email support@noithatpremium.com</p>

<p>Cảm ơn quý khách đã tin tưởng và chọn Nội Thất Premium làm người bạn đồng hành trong việc tạo dựng không gian sống lý tưởng!</p>', 'news/tri-an-khach-hang.jpg', 'promotion', 'published', 145, '2025-01-05 11:20:00', NOW(), NOW());
