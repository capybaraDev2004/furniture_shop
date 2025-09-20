-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 04:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `furniture_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `province_id` int(11) NOT NULL,
  `province_name` varchar(255) NOT NULL,
  `district_id` int(11) NOT NULL,
  `district_name` varchar(255) NOT NULL,
  `ward_id` int(11) NOT NULL,
  `ward_name` varchar(255) NOT NULL,
  `street_address` text NOT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `is_default` tinyint(4) NOT NULL DEFAULT 0,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `full_name`, `phone`, `province_id`, `province_name`, `district_id`, `district_name`, `ward_id`, `ward_name`, `street_address`, `postal_code`, `is_default`, `note`, `created_at`, `updated_at`) VALUES
(3, 19, 'nguyễn tiến toán', '0352135115', 1, 'Thành phố Hà Nội', 21, 'Quận Bắc Từ Liêm', 620, 'Phường Phúc Diễn', '195/7', '620', 1, NULL, '2025-09-19 12:09:41', '2025-09-19 12:09:41');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(6, 19, '2025-09-19 12:08:48', '2025-09-19 12:08:48');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(33, 6, 4, 2, 185000.00, '2025-09-19 12:08:51', '2025-09-19 12:44:17'),
(37, 6, 1, 1, 1000000.00, '2025-09-19 14:08:33', '2025-09-19 14:08:33');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(800) DEFAULT NULL,
  `slug` varchar(800) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Giường gỗ', NULL, 'giuong-go', '2025-08-14 23:32:07', '2025-08-21 20:03:18'),
(2, 'Tủ quần áo', NULL, 'tu-quan-ao', '2025-08-14 23:32:07', '2025-08-21 20:02:39'),
(3, 'Combo Giường + Tủ', NULL, 'combo-giuong-tu', '2025-08-14 23:32:07', '2025-08-21 20:02:47'),
(4, 'giường Châu Âu', NULL, 'giuong-chau-au', '2025-08-21 20:03:41', '2025-08-21 20:03:41'),
(5, 'Giường Ngủ', 'Các loại giường ngủ cao cấp, thiết kế hiện đại', 'giuong-ngu', '2025-08-22 21:17:27', '2025-08-22 21:17:27'),
(6, 'Tủ Quần Áo', 'Tủ quần áo đa năng, tiết kiệm không gian', 'tu-quan-ao', '2025-08-22 21:17:27', '2025-08-22 21:17:27'),
(7, 'Tủ Bếp', 'Tủ bếp thông minh, thiết kế tiện dụng', 'tu-bep', '2025-08-22 21:17:27', '2025-08-22 21:17:27'),
(8, 'Tủ Trang Trí', 'Tủ trang trí, kệ sách đa dạng mẫu mã', 'tu-trang-tri', '2025-08-22 21:17:27', '2025-08-22 21:17:27'),
(11, 'Giường Ngủ', 'Các loại giường ngủ cao cấp, thiết kế hiện đại', 'giuong-ngu', '2025-09-19 03:23:05', '2025-09-19 03:23:05'),
(12, 'Tủ Quần Áo', 'Tủ quần áo đa năng, tiết kiệm không gian', 'tu-quan-ao', '2025-09-19 03:23:05', '2025-09-19 03:23:05'),
(13, 'Tủ Bếp', 'Tủ bếp thông minh, thiết kế tiện dụng', 'tu-bep', '2025-09-19 03:23:05', '2025-09-19 03:23:05'),
(14, 'Bàn Ghế', 'Bàn ghế ăn, bàn làm việc chất lượng cao', 'ban-ghe', '2025-09-19 03:23:05', '2025-09-19 03:23:05'),
(15, 'Sofa', 'Sofa phòng khách, sofa góc đẹp mắt', 'sofa', '2025-09-19 03:23:05', '2025-09-19 03:23:05'),
(16, 'Tủ Trang Trí', 'Tủ trang trí, kệ sách đa dạng mẫu mã', 'tu-trang-tri', '2025-09-19 03:23:05', '2025-09-19 03:23:05');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'general',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `views` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `views`, `created_at`, `updated_at`) VALUES
(1, 'Website này có uy tín không?', 'Chúng tôi là cửa hàng nội thất uy tín với hơn 10 năm kinh nghiệm trong ngành. Tất cả sản phẩm đều được bảo hành chính hãng và có chứng nhận chất lượng.', 'general', 1, 1, 8, '2025-09-17 18:57:57', '2025-09-18 09:32:47'),
(2, 'Làm thế nào để liên hệ với cửa hàng?', 'Bạn có thể liên hệ với chúng tôi qua:\n- Hotline: 0123 456 789\n- Email: info@furniture-shop.com\n- Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM\n- Giờ làm việc: 8:00 - 22:00 (Thứ 2 - Chủ nhật)', 'general', 2, 1, 6, '2025-09-17 18:57:57', '2025-09-18 09:33:59'),
(3, 'Cửa hàng có showroom không?', 'Có, chúng tôi có showroom rộng 2000m² tại 123 Đường ABC, Quận XYZ, TP.HCM. Showroom mở cửa từ 8:00 - 22:00 hàng ngày để khách hàng có thể trải nghiệm trực tiếp các sản phẩm.', 'general', 3, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(4, 'Phí vận chuyển là bao nhiêu?', 'Phí vận chuyển được tính theo khoảng cách:\n- Nội thành TP.HCM: Miễn phí cho đơn hàng từ 2 triệu\n- Tỉnh lân cận: 50,000 - 100,000 VNĐ\n- Miền Nam: 100,000 - 200,000 VNĐ\n- Miền Bắc/Trung: 200,000 - 500,000 VNĐ', 'shipping', 1, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(5, 'Thời gian giao hàng là bao lâu?', 'Thời gian giao hàng:\n- Nội thành TP.HCM: 1-2 ngày làm việc\n- Tỉnh lân cận: 2-3 ngày làm việc\n- Miền Nam: 3-5 ngày làm việc\n- Miền Bắc/Trung: 5-7 ngày làm việc\n\n*Thời gian có thể thay đổi tùy theo tình hình thời tiết và giao thông', 'shipping', 2, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(6, 'Có hỗ trợ lắp đặt tại nhà không?', 'Có, chúng tôi cung cấp dịch vụ lắp đặt chuyên nghiệp:\n- Phí lắp đặt: 200,000 - 500,000 VNĐ (tùy sản phẩm)\n- Thợ lắp đặt có kinh nghiệm và chứng chỉ\n- Bảo hành lắp đặt 12 tháng\n- Hỗ trợ tư vấn thiết kế không gian', 'shipping', 3, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(7, 'Có những phương thức thanh toán nào?', 'Chúng tôi hỗ trợ các phương thức thanh toán:\n- Thanh toán khi nhận hàng (COD)\n- Chuyển khoản ngân hàng\n- Thanh toán qua thẻ ATM/Visa/Mastercard\n- Ví điện tử: MoMo, ZaloPay, VNPay\n- Trả góp 0% lãi suất (áp dụng điều kiện)', 'payment', 1, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(8, 'Có được trả góp không?', 'Có, chúng tôi hỗ trợ trả góp với các gói:\n- Trả góp 0% lãi suất trong 6 tháng\n- Trả góp 0% lãi suất trong 12 tháng (áp dụng điều kiện)\n- Hỗ trợ trả góp qua các ngân hàng đối tác\n- Thủ tục đơn giản, phê duyệt nhanh', 'payment', 2, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(9, 'Khi nào tôi cần thanh toán?', 'Thời gian thanh toán:\n- COD: Thanh toán khi nhận hàng\n- Chuyển khoản: Trong vòng 24h sau khi đặt hàng\n- Thẻ/Ví điện tử: Thanh toán ngay khi đặt hàng\n- Trả góp: Thanh toán đợt đầu khi nhận hàng', 'payment', 3, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(10, 'Sản phẩm có bảo hành không?', 'Tất cả sản phẩm đều có bảo hành:\n- Nội thất gỗ: Bảo hành 24 tháng\n- Nội thất kim loại: Bảo hành 12 tháng\n- Phụ kiện: Bảo hành 6 tháng\n- Bảo hành miễn phí sửa chữa và thay thế linh kiện', 'product', 1, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(11, 'Có thể đổi trả sản phẩm không?', 'Chính sách đổi trả:\n- Đổi trả trong vòng 7 ngày nếu sản phẩm còn nguyên vẹn\n- Hoàn tiền 100% nếu sản phẩm lỗi từ nhà sản xuất\n- Phí vận chuyển đổi trả do khách hàng chịu\n- Không áp dụng cho sản phẩm đã lắp đặt', 'product', 2, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(12, 'Sản phẩm có xuất xứ từ đâu?', 'Sản phẩm của chúng tôi:\n- 70% sản xuất tại Việt Nam\n- 20% nhập khẩu từ Malaysia, Thái Lan\n- 10% nhập khẩu từ châu Âu\n- Tất cả đều có chứng nhận chất lượng và xuất xứ rõ ràng', 'product', 3, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(13, 'Làm sao để đăng ký thành viên?', 'Đăng ký thành viên rất đơn giản:\n1. Click vào \"Đăng ký\" trên trang chủ\n2. Điền thông tin cá nhân\n3. Xác nhận email\n4. Hoàn thành!\n\nThành viên sẽ được:\n- Giảm giá 5% cho tất cả sản phẩm\n- Tích điểm đổi quà\n- Nhận thông tin khuyến mãi sớm nhất', 'support', 1, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(14, 'Có chương trình khuyến mãi nào không?', 'Chúng tôi thường xuyên có các chương trình:\n- Giảm giá 20% cho khách hàng mới\n- Combo giảm giá khi mua nhiều sản phẩm\n- Khuyến mãi theo mùa và dịp lễ\n- Chương trình tích điểm đổi quà\n- Giảm giá cho khách hàng VIP', 'support', 2, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57'),
(15, 'Làm sao để theo dõi đơn hàng?', 'Theo dõi đơn hàng:\n1. Đăng nhập tài khoản\n2. Vào \"Đơn hàng của tôi\"\n3. Click vào mã đơn hàng để xem chi tiết\n4. Hoặc gọi hotline: 0123 456 789\n\nChúng tôi sẽ cập nhật trạng thái đơn hàng qua SMS và email.', 'support', 3, 1, 0, '2025-09-17 18:57:57', '2025-09-17 18:57:57');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(6, 19, 4, '2025-09-19 12:08:53', '2025-09-19 12:08:53');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_verifications`
--

CREATE TABLE `login_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `verification_code` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_verifications`
--

INSERT INTO `login_verifications` (`id`, `user_id`, `verification_code`, `expires_at`, `ip_address`, `user_agent`, `is_used`, `created_at`, `updated_at`) VALUES
(26, 17, 'GOOGLE_OAUTH', '2025-09-19 18:47:13', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 1, '2025-09-19 11:47:13', '2025-09-19 11:47:13'),
(29, 19, '611572', '2025-09-19 19:05:34', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, '2025-09-19 11:55:34', '2025-09-19 11:55:34'),
(30, 19, '757980', '2025-09-19 19:07:29', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, '2025-09-19 11:57:29', '2025-09-19 11:57:29'),
(31, 19, '834488', '2025-09-19 19:15:21', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, '2025-09-19 12:05:21', '2025-09-19 12:05:21'),
(32, 19, '223159', '2025-09-19 19:15:39', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 1, '2025-09-19 12:05:39', '2025-09-19 12:05:53'),
(33, 20, 'GOOGLE_OAUTH', '2025-09-19 19:19:15', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 1, '2025-09-19 12:19:15', '2025-09-19 12:19:15'),
(34, 17, 'GOOGLE_OAUTH', '2025-09-19 21:11:21', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 1, '2025-09-19 14:11:21', '2025-09-19 14:11:21');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `receiver_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_15_055355_create_categories_table', 1),
(5, '2025_08_15_055359_create_products_table', 1),
(6, '2025_08_15_055402_create_orders_table', 1),
(7, '2025_08_15_055406_create_order_items_table', 1),
(10, '2025_08_15_055409_create_payments_table', 2),
(11, '2025_08_26_000000_add_contact_to_orders', 3),
(12, '2025_01_27_000001_create_news_table', 4),
(13, '2025_09_17_000000_create_favorites_table', 4),
(14, '2025_09_18_013757_create_faqs_table', 5),
(15, '2025_09_18_082933_add_google_fields_to_users_table', 6),
(16, '2025_09_18_120000_create_messages_table', 7),
(17, '2025_09_18_150000_create_addresses_table', 8),
(18, '2025_09_19_013920_add_momo_fields_to_payments_table', 9),
(20, '2025_09_19_021310_add_payment_fields_to_orders_table_if_not_exists', 10),
(21, '2025_09_19_030017_add_momo_fields_to_orders_table', 11),
(22, '2025_09_19_101732_add_stock_to_products_table', 12),
(23, '2025_09_19_105200_create_reviews_table', 13);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `type` enum('trend','promotion','general') NOT NULL DEFAULT 'general',
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `views` int(11) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `type`, `status`, `views`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'Xu hướng thiết kế giường tủ hiện đại năm 2025', 'xu-huong-thiet-ke-giuong-tu-hien-dai-nam-2025', 'Khám phá những xu hướng thiết kế giường tủ mới nhất năm 2025, từ phong cách tối giản đến thiết kế thông minh tích hợp công nghệ.', '<h2>Xu hướng thiết kế giường tủ năm 2025</h2>\r\n\r\n<p>Năm 2025 đánh dấu sự chuyển mình mạnh mẽ trong thiết kế nội thất, đặc biệt là dòng sản phẩm giường tủ. Dưới đây là những xu hướng nổi bật:</p>\r\n\r\n<h3>1. Phong cách tối giản (Minimalist)</h3>\r\n<p>Thiết kế tối giản tiếp tục thống trị thị trường với những đường nét sạch sẽ, màu sắc trung tính và không gian mở. Giường tủ được thiết kế với các đường thẳng đơn giản, loại bỏ các chi tiết trang trí phức tạp.</p>\r\n\r\n<h3>2. Tích hợp công nghệ thông minh</h3>\r\n<p>Các sản phẩm giường tủ hiện đại được tích hợp đèn LED, cổng sạc USB, hệ thống điều khiển ánh sáng và thậm chí là loa Bluetooth tích hợp.</p>\r\n\r\n<h3>3. Vật liệu bền vững</h3>\r\n<p>Xu hướng sử dụng gỗ tái chế, vật liệu composite thân thiện môi trường và các chất liệu tự nhiên như tre, nứa đang được ưa chuộng.</p>\r\n\r\n<h3>4. Thiết kế đa chức năng</h3>\r\n<p>Giường tủ không chỉ là nơi nghỉ ngơi mà còn tích hợp nhiều chức năng như tủ quần áo, bàn làm việc, kệ sách và không gian lưu trữ thông minh.</p>\r\n\r\n<p><strong>Kết luận:</strong> Xu hướng thiết kế giường tủ năm 2025 tập trung vào sự tiện lợi, bền vững và tích hợp công nghệ, mang lại trải nghiệm sống hiện đại và thoải mái cho người dùng.</p>', 'images/news/1758130564_image_3.jpg', 'trend', 'published', 157, '2025-01-20 03:00:00', '2025-09-17 16:49:11', '2025-09-17 10:36:05'),
(2, 'Khuyến mãi lớn - Giảm giá 30% toàn bộ sản phẩm giường tủ', 'khuyen-mai-lon-giam-gia-30-toan-bo-san-pham-giuong-tu', 'Chương trình khuyến mãi đặc biệt với mức giảm giá lên đến 30% cho tất cả sản phẩm giường tủ trong tháng 2/2025.', '<h2>Chương trình khuyến mãi đặc biệt tháng 2/2025</h2>\r\n\r\n<p>Nội Thất Premium trân trọng gửi đến quý khách hàng chương trình khuyến mãi lớn nhất trong năm:</p>\r\n\r\n<h3>🎉 Giảm giá 30% toàn bộ sản phẩm giường tủ</h3>\r\n\r\n<p><strong>Thời gian áp dụng:</strong> 01/02/2025 - 28/02/2025</p>\r\n\r\n<h3>Điều kiện áp dụng:</h3>\r\n<ul>\r\n<li>Áp dụng cho tất cả sản phẩm giường tủ trong cửa hàng</li>\r\n<li>Không áp dụng kèm với các chương trình khuyến mãi khác</li>\r\n<li>Áp dụng cho cả mua trực tiếp và đặt hàng online</li>\r\n<li>Số lượng có hạn, ưu tiên khách hàng đặt trước</li>\r\n</ul>\r\n\r\n<h3>Ưu đãi đặc biệt:</h3>\r\n<ul>\r\n<li>Miễn phí vận chuyển trong nội thành</li>\r\n<li>Miễn phí lắp đặt tại nhà</li>\r\n<li>Bảo hành 2 năm cho tất cả sản phẩm</li>\r\n<li>Tặng kèm bộ ga gối cao cấp trị giá 500.000 VNĐ</li>\r\n</ul>\r\n\r\n<h3>Cách thức tham gia:</h3>\r\n<ol>\r\n<li>Đến trực tiếp cửa hàng hoặc đặt hàng online</li>\r\n<li>Mã khuyến mãi: <strong>GIUONGTU30</strong></li>\r\n<li>Nhập mã khi thanh toán để được giảm giá</li>\r\n<li>Nhận hàng và tận hưởng không gian sống mới</li>\r\n</ol>\r\n\r\n<p><strong>Liên hệ ngay:</strong> Hotline 1900-xxxx hoặc đến trực tiếp cửa hàng để được tư vấn miễn phí!</p>', 'news/khuyen-mai-giuong-tu.jpg', 'promotion', 'published', 90, '2025-01-25 07:30:00', '2025-09-17 16:49:11', '2025-09-19 12:49:19'),
(3, 'Hướng dẫn chọn giường tủ phù hợp với không gian phòng ngủ', 'huong-dan-chon-giuong-tu-phu-hop-voi-khong-gian-phong-ngu', 'Bí quyết chọn giường tủ phù hợp với diện tích và phong cách phòng ngủ của bạn để tạo không gian sống lý tưởng.', '<h2>Hướng dẫn chọn giường tủ phù hợp</h2>\r\n\r\n<p>Việc chọn giường tủ phù hợp với không gian phòng ngủ là yếu tố quan trọng quyết định đến sự thoải mái và tính thẩm mỹ của căn phòng. Dưới đây là hướng dẫn chi tiết:</p>\r\n\r\n<h3>1. Đo đạc không gian</h3>\r\n<p>Trước khi chọn giường tủ, bạn cần đo chính xác:</p>\r\n<ul>\r\n<li>Chiều dài và chiều rộng phòng ngủ</li>\r\n<li>Chiều cao trần nhà</li>\r\n<li>Vị trí cửa sổ và cửa ra vào</li>\r\n<li>Không gian cho các đồ nội thất khác</li>\r\n</ul>\r\n\r\n<h3>2. Chọn kích thước phù hợp</h3>\r\n<p><strong>Phòng ngủ nhỏ (dưới 12m²):</strong></p>\r\n<ul>\r\n<li>Giường đơn hoặc giường đôi nhỏ</li>\r\n<li>Tủ quần áo tích hợp</li>\r\n<li>Thiết kế đa chức năng</li>\r\n</ul>\r\n\r\n<p><strong>Phòng ngủ trung bình (12-20m²):</strong></p>\r\n<ul>\r\n<li>Giường đôi tiêu chuẩn</li>\r\n<li>Tủ quần áo riêng biệt</li>\r\n<li>Kệ trang trí hoặc bàn trang điểm</li>\r\n</ul>\r\n\r\n<p><strong>Phòng ngủ lớn (trên 20m²):</strong></p>\r\n<ul>\r\n<li>Giường đôi lớn hoặc giường King</li>\r\n<li>Tủ quần áo lớn</li>\r\n<li>Khu vực nghỉ ngơi riêng</li>\r\n</ul>\r\n\r\n<h3>3. Chọn phong cách thiết kế</h3>\r\n<p><strong>Phong cách hiện đại:</strong> Đường nét sạch sẽ, màu sắc trung tính</p>\r\n<p><strong>Phong cách cổ điển:</strong> Chi tiết trang trí tinh xảo, gỗ tự nhiên</p>\r\n<p><strong>Phong cách Scandinavian:</strong> Thiết kế tối giản, ánh sáng tự nhiên</p>\r\n\r\n<h3>4. Lưu ý về chất liệu</h3>\r\n<ul>\r\n<li><strong>Gỗ tự nhiên:</strong> Bền đẹp, thân thiện môi trường</li>\r\n<li><strong>Gỗ công nghiệp:</strong> Giá thành hợp lý, dễ bảo quản</li>\r\n<li><strong>Kim loại:</strong> Hiện đại, dễ vệ sinh</li>\r\n</ul>\r\n\r\n<h3>5. Mẹo trang trí</h3>\r\n<ul>\r\n<li>Sử dụng màu sắc hài hòa</li>\r\n<li>Tạo điểm nhấn với đèn trang trí</li>\r\n<li>Sắp xếp đồ đạc gọn gàng</li>\r\n<li>Thêm cây xanh để tạo không khí trong lành</li>\r\n</ul>\r\n\r\n<p><strong>Kết luận:</strong> Việc chọn giường tủ phù hợp không chỉ đảm bảo tính thẩm mỹ mà còn tạo không gian sống thoải mái và tiện nghi cho bạn và gia đình.</p>', 'news/huong-dan-chon-giuong-tu.jpg', 'general', 'published', 234, '2025-01-15 02:15:00', '2025-09-17 16:49:11', '2025-09-17 16:49:11'),
(4, 'Công nghệ mới trong sản xuất nội thất - Tương lai của ngành', 'cong-nghe-moi-trong-san-xuat-noi-that-tuong-lai-cua-nganh', 'Khám phá những công nghệ tiên tiến đang được áp dụng trong sản xuất nội thất, từ AI đến IoT và in 3D.', '<h2>Công nghệ mới trong sản xuất nội thất</h2>\r\n\r\n<p>Ngành sản xuất nội thất đang trải qua cuộc cách mạng công nghệ với những đổi mới đột phá:</p>\r\n\r\n<h3>1. Trí tuệ nhân tạo (AI) trong thiết kế</h3>\r\n<p>AI giúp tối ưu hóa quá trình thiết kế:</p>\r\n<ul>\r\n<li>Phân tích xu hướng và sở thích khách hàng</li>\r\n<li>Tự động tạo ra các mẫu thiết kế phù hợp</li>\r\n<li>Tối ưu hóa không gian sử dụng</li>\r\n<li>Dự đoán nhu cầu thị trường</li>\r\n</ul>\r\n\r\n<h3>2. Internet of Things (IoT)</h3>\r\n<p>Nội thất thông minh tích hợp IoT:</p>\r\n<ul>\r\n<li>Giường điều chỉnh nhiệt độ tự động</li>\r\n<li>Tủ quần áo có hệ thống quản lý quần áo</li>\r\n<li>Đèn tự động điều chỉnh theo ánh sáng</li>\r\n<li>Hệ thống an ninh tích hợp</li>\r\n</ul>\r\n\r\n<h3>3. In 3D và sản xuất kỹ thuật số</h3>\r\n<p>Công nghệ in 3D mở ra khả năng:</p>\r\n<ul>\r\n<li>Tạo ra các chi tiết phức tạp</li>\r\n<li>Sản xuất theo yêu cầu cá nhân</li>\r\n<li>Giảm chất thải trong sản xuất</li>\r\n<li>Tăng tốc độ sản xuất</li>\r\n</ul>\r\n\r\n<h3>4. Vật liệu thông minh</h3>\r\n<p>Những vật liệu mới với tính năng đặc biệt:</p>\r\n<ul>\r\n<li>Gỗ tự phục hồi</li>\r\n<li>Vật liệu thay đổi màu sắc theo nhiệt độ</li>\r\n<li>Chất liệu chống vi khuẩn</li>\r\n<li>Vật liệu cách âm thông minh</li>\r\n</ul>\r\n\r\n<h3>5. Thực tế ảo (VR) và Thực tế tăng cường (AR)</h3>\r\n<p>Ứng dụng trong trải nghiệm khách hàng:</p>\r\n<ul>\r\n<li>Xem trước nội thất trong không gian thực</li>\r\n<li>Thiết kế phòng ảo</li>\r\n<li>Trải nghiệm mua sắm từ xa</li>\r\n<li>Hướng dẫn lắp đặt trực quan</li>\r\n</ul>\r\n\r\n<h3>Tác động đến ngành công nghiệp</h3>\r\n<p>Những công nghệ này đang:</p>\r\n<ul>\r\n<li>Tăng hiệu quả sản xuất</li>\r\n<li>Giảm chi phí sản xuất</li>\r\n<li>Cải thiện chất lượng sản phẩm</li>\r\n<li>Tạo ra trải nghiệm khách hàng tốt hơn</li>\r\n</ul>\r\n\r\n<p><strong>Tương lai:</strong> Ngành nội thất sẽ tiếp tục phát triển với sự tích hợp sâu hơn của công nghệ, tạo ra những sản phẩm thông minh và bền vững hơn.</p>', 'news/cong-nghe-noi-that.jpg', 'trend', 'published', 178, '2025-01-10 09:45:00', '2025-09-17 16:49:11', '2025-09-17 16:49:11'),
(5, 'Chương trình tri ân khách hàng - Ưu đãi đặc biệt cuối năm', 'chuong-trinh-tri-an-khach-hang-uu-dai-dac-biet-cuoi-nam', 'Chương trình tri ân khách hàng với nhiều ưu đãi hấp dẫn và quà tặng giá trị cho những khách hàng thân thiết.', '<h2>Chương trình tri ân khách hàng cuối năm</h2>\r\n\r\n<p>Nội Thất Premium xin gửi lời cảm ơn chân thành đến tất cả khách hàng đã tin tưởng và đồng hành cùng chúng tôi trong suốt thời gian qua.</p>\r\n\r\n<h3>🎁 Ưu đãi đặc biệt cho khách hàng VIP</h3>\r\n\r\n<p><strong>Điều kiện tham gia:</strong></p>\r\n<ul>\r\n<li>Khách hàng đã mua sắm từ 3 lần trở lên</li>\r\n<li>Tổng giá trị đơn hàng từ 5.000.000 VNĐ</li>\r\n<li>Thành viên chương trình khách hàng thân thiết</li>\r\n</ul>\r\n\r\n<h3>Quà tặng và ưu đãi:</h3>\r\n\r\n<p><strong>1. Giảm giá 25% cho đơn hàng tiếp theo</strong></p>\r\n<ul>\r\n<li>Áp dụng cho tất cả sản phẩm</li>\r\n<li>Không giới hạn số lượng</li>\r\n<li>Có thể tích lũy với các chương trình khác</li>\r\n</ul>\r\n\r\n<p><strong>2. Miễn phí vận chuyển và lắp đặt</strong></p>\r\n<ul>\r\n<li>Trong phạm vi toàn quốc</li>\r\n<li>Bao gồm cả dịch vụ bảo hành</li>\r\n<li>Hỗ trợ 24/7</li>\r\n</ul>\r\n\r\n<p><strong>3. Quà tặng cao cấp</strong></p>\r\n<ul>\r\n<li>Bộ ga gối cao cấp trị giá 800.000 VNĐ</li>\r\n<li>Thảm trang trí phòng ngủ</li>\r\n<li>Đèn ngủ LED thông minh</li>\r\n<li>Gói tư vấn thiết kế miễn phí</li>\r\n</ul>\r\n\r\n<h3>Chương trình đặc biệt:</h3>\r\n\r\n<p><strong>Khách hàng mới:</strong></p>\r\n<ul>\r\n<li>Giảm giá 15% cho đơn hàng đầu tiên</li>\r\n<li>Tặng kèm bộ phụ kiện trang trí</li>\r\n<li>Tư vấn thiết kế miễn phí</li>\r\n</ul>\r\n\r\n<p><strong>Khách hàng giới thiệu:</strong></p>\r\n<ul>\r\n<li>Nhận hoa hồng 5% giá trị đơn hàng</li>\r\n<li>Quà tặng cho cả người giới thiệu và được giới thiệu</li>\r\n<li>Ưu đãi đặc biệt cho đơn hàng tiếp theo</li>\r\n</ul>\r\n\r\n<h3>Cách thức tham gia:</h3>\r\n<ol>\r\n<li>Đăng ký tham gia chương trình tại cửa hàng</li>\r\n<li>Nhận mã ưu đãi qua email/SMS</li>\r\n<li>Sử dụng mã khi mua sắm</li>\r\n<li>Tận hưởng các ưu đãi và quà tặng</li>\r\n</ol>\r\n\r\n<p><strong>Thời gian áp dụng:</strong> 01/12/2024 - 31/01/2025</p>\r\n\r\n<p><strong>Liên hệ:</strong> Hotline 1900-xxxx hoặc email support@noithatpremium.com</p>\r\n\r\n<p>Cảm ơn quý khách đã tin tưởng và chọn Nội Thất Premium làm người bạn đồng hành trong việc tạo dựng không gian sống lý tưởng!</p>', 'news/tri-an-khach-hang.jpg', 'promotion', 'published', 149, '2025-01-05 04:20:00', '2025-09-17 16:49:11', '2025-09-17 10:35:33'),
(6, 'Bắt được tên trộm tình dục', 'bat-duoc-ten-trom-tinh-duc', 'vào ngày 19/09/2025, CA phối hợp với CQĐP đã bắt thành công đối tượng híp dâm', 'vào ngày 19/09/2025, CA phối hợp với CQĐP đã bắt thành công đối tượng híp dâm.\r\n- đối tượng lẩn trốn tại mai dịch nhưng đã bị CA úp sọt khi đang giao cấu với trà bông cùng đồng phạm tâm memo\r\n- đối tượng khai học trước đấy từ 1 trong 5 trường thuộc tứ đại bổ túc', 'images/news/1758291167_quan_meme.jpg', 'trend', 'published', 2, '2025-09-19 07:12:00', '2025-09-19 14:12:47', '2025-09-19 14:14:37');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `receiver_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `is_paid` tinyint(1) NOT NULL DEFAULT 0,
  `momo_request_id` varchar(255) DEFAULT NULL,
  `momo_order_id` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `receiver_name`, `phone`, `address`, `total`, `status`, `payment_method`, `is_paid`, `momo_request_id`, `momo_order_id`, `payment_status`, `created_at`, `updated_at`) VALUES
(42, 19, 'nguyễn tiến toán', '0352135115', '195/7, Phường Phúc Diễn, Quận Bắc Từ Liêm, Thành phố Hà Nội 620', 1000000.00, 'pending', NULL, 0, NULL, NULL, 'pending', '2025-09-19 12:09:51', '2025-09-19 12:09:51');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `qty`, `price`, `subtotal`, `created_at`, `updated_at`) VALUES
(53, 42, 1, 1, 1000000.00, 1000000.00, '2025-09-19 12:09:51', '2025-09-19 12:09:51');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `method` varchar(255) NOT NULL DEFAULT '''''''cod''''''',
  `amount` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `original_price` decimal(10,2) NOT NULL,
  `discounted_price` decimal(10,2) DEFAULT NULL,
  `discount_percentage` tinyint(3) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `stock` double DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `original_price`, `discounted_price`, `discount_percentage`, `description`, `stock`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'Giường gỗ sồi Bắc Âu 1m6', 1000000.00, NULL, NULL, 'Thiết kế tối giản, vân gỗ sồi đẹp.', 97, 'https://images.unsplash.com/photo-1549187774-b4e9b0445b41?q=80&w=1200&auto=format&fit=crop', '2025-08-14 23:32:07', '2025-09-19 14:08:20'),
(2, 2, 'Tủ quần áo cửa lùa 2m', 120000.00, 100000.00, 17, 'Cửa lùa tiết kiệm diện tích, kính mờ.', -3, 'https://gotrangtri.vn/wp-content/uploads/2020/08/tu-ao-6.jpg', '2025-08-14 23:32:07', '2025-09-19 04:17:36'),
(4, 3, 'combo giường tủ', 200000.00, 185000.00, 8, 'combo giường tủ cao cấp', 4, 'https://noithatluongson.com.vn/wp-content/uploads/2024/03/Mau-giuong-lien-tu-GN38.png', '2025-08-15 21:02:09', '2025-09-19 04:17:22'),
(5, 1, 'Giường gỗ cao cấp 1', 5000000.00, 4500000.00, 10, 'Giường gỗ thiết kế sang trọng', 17, 'https://images.unsplash.com/photo-1549187774-b4e9b0445b41?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-09-19 14:05:31'),
(6, 1, 'Giường gỗ cổ điển', 5200000.00, 4700000.00, 10, 'Giường gỗ phong cách cổ điển', 13, 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-09-19 03:42:58'),
(7, 1, 'Giường gỗ đơn giản', 4800000.00, 4300000.00, 10, 'Giường gỗ thiết kế tối giản', 11, 'https://dogohiephien.vn/wp-content/uploads/2022/07/giuong-x-598x598.png', '2025-08-29 05:45:07', '2025-09-19 04:03:34'),
(8, 2, 'Tủ quần áo 4 cánh', 7000000.00, 6300000.00, 10, 'Tủ quần áo gỗ tự nhiên', 10, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(9, 2, 'Tủ quần áo cửa lùa', 6500000.00, 5900000.00, 9, 'Tủ quần áo tiết kiệm diện tích', 12, 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(10, 2, 'Tủ quần áo gỗ công nghiệp', 6000000.00, 5400000.00, 10, 'Tủ quần áo hiện đại', 14, 'https://noithatlamkinh.vn/wp-content/uploads/2023/05/import-placeholder-for-19888.jpg', '2025-08-29 05:45:07', '2025-08-29 05:05:59'),
(11, 3, 'Combo giường và tủ 1', 12000000.00, 10800000.00, 10, 'Combo giường và tủ hiện đại', 8, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(12, 3, 'Combo giường và tủ 2', 13000000.00, 11700000.00, 10, 'Combo tiện nghi', 6, 'https://shopdogothachthat.com/data/product/combo-phong-ngu-mau-moi-2022-a.jpg', '2025-08-29 05:45:07', '2025-08-29 05:07:32'),
(13, 3, 'Combo giường và tủ sang trọng', 14000000.00, 12600000.00, 10, 'Combo gỗ tự nhiên', 7, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQGGxbZD0G2Xsaa1BcGK1JVRJI603uFN14a6Q&s', '2025-08-29 05:45:07', '2025-08-29 05:12:59'),
(14, 4, 'Giường Châu Âu sang trọng', 15000000.00, 13500000.00, 10, 'Thiết kế phong cách Châu Âu', 6, 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(15, 4, 'Giường Châu Âu hiện đại', 15500000.00, 13950000.00, 10, 'Giường ngủ kiểu dáng mới', 5, 'https://sofakimphu.com/wp-content/uploads/2023/05/O1CN01W2Bqtf1nvCuLnzVk2_3842605151-0-cib.jpg', '2025-08-29 05:45:07', '2025-08-28 22:57:45'),
(16, 4, 'Giường Châu Âu tối giản', 14500000.00, 13050000.00, 10, 'Phong cách tối giản', 4, 'https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(17, 5, 'Giường ngủ gỗ sồi', 8000000.00, 7200000.00, 10, 'Giường ngủ gỗ sồi chắc chắn', 10, 'https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(18, 5, 'Giường ngủ giá rẻ', 7500000.00, 7000000.00, 7, 'Giường ngủ tiện nghi', 12, 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(19, 5, 'Giường ngủ thiết kế mới', 8200000.00, 7400000.00, 9, 'Thiết kế tinh tế', 8, 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(20, 6, 'Tủ quần áo mini', 5000000.00, 4500000.00, 10, 'Tủ quần áo nhỏ gọn', 9, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(21, 6, 'Tủ quần áo hiện đại', 6000000.00, 5400000.00, 10, 'Tủ quần áo gỗ MDF', 10, 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(22, 6, 'Tủ quần áo phong cách Bắc Âu', 6200000.00, 5600000.00, 10, 'Thiết kế tối giản', 7, 'https://noithatminhkhoi.com/upload/images/tu-quan-ao-phong-cach-bac-au-hien-dai.jpg', '2025-08-29 05:45:07', '2025-08-28 22:54:45'),
(23, 7, 'Tủ bếp gỗ tự nhiên', 10000000.00, 9000000.00, 10, 'Tủ bếp cao cấp', 5, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(24, 7, 'Tủ bếp gỗ công nghiệp', 9500000.00, 8550000.00, 10, 'Tủ bếp thiết kế hiện đại', 6, 'https://bizweb.dktcdn.net/100/195/946/files/3-40b0a9a8-2e50-461f-ba8a-c89cb96be3f3-208a583f-7001-4bef-a09b-dba896dd4be2.jpg?v=1624871319049', '2025-08-29 05:45:07', '2025-08-28 22:50:07'),
(25, 7, 'Tủ bếp mini', 9000000.00, 8100000.00, 10, 'Tủ bếp tiết kiệm diện tích', 8, 'https://noithatab.net/wp-content/uploads/2024/11/tu-bep-mini-nho-xinh-TB079.jpg', '2025-08-29 05:45:07', '2025-08-28 22:49:31'),
(26, 8, 'Tủ trang trí hiện đại', 6000000.00, 5400000.00, 10, 'Tủ trang trí phong cách hiện đại', 5, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-09-19 04:02:35'),
(27, 8, 'Tủ trang trí mini', 5500000.00, 4950000.00, 10, 'Tủ nhỏ gọn, tinh tế', 9, 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?q=80&w=1200&auto=format&fit=crop', '2025-08-29 05:45:07', '2025-08-29 05:45:07'),
(28, 8, 'Tủ trang trí cổ điển', 6500000.00, 5850000.00, 10, 'Tủ trang trí cổ điển', 6, 'https://noithatlongthanh.vn/upload1/images/tu-trang-tri-tan-co-dien-ket-hop-ke-tivi.jpg', '2025-08-29 05:45:07', '2025-08-28 22:47:50');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(10) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7ZoIrpYB1PwiG6pDdzx6Ch5qegaKK6wU1fJiXPAV', 17, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoia0dwNmY4bEJ5ODJ5ZXI5Y2dUalowc1lKcGh3akFmQUFKeERRMk04TCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9yZXBvcnRzIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTc7fQ==', 1758291311),
('fOQS5ouyTJ4PavJy7C5GEdimMIdQ5c7oQVA5T6DV', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibXgxeFVIYW9XVW0xbXVwaVYwS09nOTBLSFk3a2pGRmZtN083S3hXTyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1758284361),
('g6y7ZelmFVNtsC8ff7CLQpgprxBZeUaUDJvvUtz1', 19, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YToxMDp7czo2OiJfdG9rZW4iO3M6NDA6IktFUzRCUDV6NFJzT0x6cFE5NWhvNGpGRXNZdnRnQzAyemRwbm82YmkiO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjI2OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZmFxcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE5O3M6MzI6Im1vbW9fcGVuZGluZ19vcmRlcl8xOV8xNzU4Mjg0MzEzIjthOjc6e3M6MTA6ImNhcnRfaXRlbXMiO2E6MTp7aTowO2k6MzM7fXM6MTM6InJlY2VpdmVyX25hbWUiO3M6MjE6Im5ndXnhu4VuIHRp4bq/biB0b8OhbiI7czo1OiJwaG9uZSI7czoxMDoiMDM1MjEzNTExNSI7czo3OiJhZGRyZXNzIjtzOjgyOiIxOTUvNywgUGjGsOG7nW5nIFBow7pjIERp4buFbiwgUXXhuq1uIELhuq9jIFThu6sgTGnDqm0sIFRow6BuaCBwaOG7kSBIw6AgTuG7mWkgNjIwIjtzOjU6InRvdGFsIjtkOjE4NTAwMDtzOjE0OiJwYXltZW50X21ldGhvZCI7czo0OiJNT01PIjtzOjEwOiJjcmVhdGVkX2F0IjtPOjI1OiJJbGx1bWluYXRlXFN1cHBvcnRcQ2FyYm9uIjozOntzOjQ6ImRhdGUiO3M6MjY6IjIwMjUtMDktMTkgMTk6MTg6MzMuMzg3OTkzIjtzOjEzOiJ0aW1lem9uZV90eXBlIjtpOjM7czo4OiJ0aW1lem9uZSI7czoxNjoiQXNpYS9Ib19DaGlfTWluaCI7fX1zOjMyOiJtb21vX3BlbmRpbmdfb3JkZXJfMTlfMTc1ODI4NDQ4OCI7YTo3OntzOjEwOiJjYXJ0X2l0ZW1zIjthOjE6e2k6MDtpOjMzO31zOjEzOiJyZWNlaXZlcl9uYW1lIjtzOjIxOiJuZ3V54buFbiB0aeG6v24gdG/DoW4iO3M6NToicGhvbmUiO3M6MTA6IjAzNTIxMzUxMTUiO3M6NzoiYWRkcmVzcyI7czo4MjoiMTk1LzcsIFBoxrDhu51uZyBQaMO6YyBEaeG7hW4sIFF14bqtbiBC4bqvYyBU4burIExpw6ptLCBUaMOgbmggcGjhu5EgSMOgIE7hu5lpIDYyMCI7czo1OiJ0b3RhbCI7ZDoxODUwMDA7czoxNDoicGF5bWVudF9tZXRob2QiO3M6NDoiTU9NTyI7czoxMDoiY3JlYXRlZF9hdCI7TzoyNToiSWxsdW1pbmF0ZVxTdXBwb3J0XENhcmJvbiI6Mzp7czo0OiJkYXRlIjtzOjI2OiIyMDI1LTA5LTE5IDE5OjIxOjI4LjMzNTgzMiI7czoxMzoidGltZXpvbmVfdHlwZSI7aTozO3M6ODoidGltZXpvbmUiO3M6MTY6IkFzaWEvSG9fQ2hpX01pbmgiO319czozMjoibW9tb19wZW5kaW5nX29yZGVyXzE5XzE3NTgyODQ0OTkiO2E6Nzp7czoxMDoiY2FydF9pdGVtcyI7YToxOntpOjA7aTozMzt9czoxMzoicmVjZWl2ZXJfbmFtZSI7czoyMToibmd1eeG7hW4gdGnhur9uIHRvw6FuIjtzOjU6InBob25lIjtzOjEwOiIwMzUyMTM1MTE1IjtzOjc6ImFkZHJlc3MiO3M6ODI6IjE5NS83LCBQaMaw4budbmcgUGjDumMgRGnhu4VuLCBRdeG6rW4gQuG6r2MgVOG7qyBMacOqbSwgVGjDoG5oIHBo4buRIEjDoCBO4buZaSA2MjAiO3M6NToidG90YWwiO2Q6MTg1MDAwO3M6MTQ6InBheW1lbnRfbWV0aG9kIjtzOjQ6Ik1PTU8iO3M6MTA6ImNyZWF0ZWRfYXQiO086MjU6IklsbHVtaW5hdGVcU3VwcG9ydFxDYXJib24iOjM6e3M6NDoiZGF0ZSI7czoyNjoiMjAyNS0wOS0xOSAxOToyMTozOS42ODU5OTUiO3M6MTM6InRpbWV6b25lX3R5cGUiO2k6MztzOjg6InRpbWV6b25lIjtzOjE2OiJBc2lhL0hvX0NoaV9NaW5oIjt9fXM6MzI6Im1vbW9fcGVuZGluZ19vcmRlcl8xOV8xNzU4Mjg0Njc0IjthOjc6e3M6MTA6ImNhcnRfaXRlbXMiO2E6MTp7aTowO2k6MzM7fXM6MTM6InJlY2VpdmVyX25hbWUiO3M6MjE6Im5ndXnhu4VuIHRp4bq/biB0b8OhbiI7czo1OiJwaG9uZSI7czoxMDoiMDM1MjEzNTExNSI7czo3OiJhZGRyZXNzIjtzOjgyOiIxOTUvNywgUGjGsOG7nW5nIFBow7pjIERp4buFbiwgUXXhuq1uIELhuq9jIFThu6sgTGnDqm0sIFRow6BuaCBwaOG7kSBIw6AgTuG7mWkgNjIwIjtzOjU6InRvdGFsIjtkOjE4NTAwMDtzOjE0OiJwYXltZW50X21ldGhvZCI7czo0OiJNT01PIjtzOjEwOiJjcmVhdGVkX2F0IjtPOjI1OiJJbGx1bWluYXRlXFN1cHBvcnRcQ2FyYm9uIjozOntzOjQ6ImRhdGUiO3M6MjY6IjIwMjUtMDktMTkgMTk6MjQ6MzQuNjI5OTY4IjtzOjEzOiJ0aW1lem9uZV90eXBlIjtpOjM7czo4OiJ0aW1lem9uZSI7czoxNjoiQXNpYS9Ib19DaGlfTWluaCI7fX1zOjMyOiJtb21vX3BlbmRpbmdfb3JkZXJfMTlfMTc1ODI4NDkyMyI7YTo3OntzOjEwOiJjYXJ0X2l0ZW1zIjthOjE6e2k6MDtpOjMzO31zOjEzOiJyZWNlaXZlcl9uYW1lIjtzOjIxOiJuZ3V54buFbiB0aeG6v24gdG/DoW4iO3M6NToicGhvbmUiO3M6MTA6IjAzNTIxMzUxMTUiO3M6NzoiYWRkcmVzcyI7czo4MjoiMTk1LzcsIFBoxrDhu51uZyBQaMO6YyBEaeG7hW4sIFF14bqtbiBC4bqvYyBU4burIExpw6ptLCBUaMOgbmggcGjhu5EgSMOgIE7hu5lpIDYyMCI7czo1OiJ0b3RhbCI7ZDoxODUwMDA7czoxNDoicGF5bWVudF9tZXRob2QiO3M6NDoiTU9NTyI7czoxMDoiY3JlYXRlZF9hdCI7TzoyNToiSWxsdW1pbmF0ZVxTdXBwb3J0XENhcmJvbiI6Mzp7czo0OiJkYXRlIjtzOjI2OiIyMDI1LTA5LTE5IDE5OjI4OjQzLjg4NjcyMiI7czoxMzoidGltZXpvbmVfdHlwZSI7aTozO3M6ODoidGltZXpvbmUiO3M6MTY6IkFzaWEvSG9fQ2hpX01pbmgiO319czozMjoibW9tb19wZW5kaW5nX29yZGVyXzE5XzE3NTgyODUwOTQiO2E6Nzp7czoxMDoiY2FydF9pdGVtcyI7YToxOntpOjA7aTozMzt9czoxMzoicmVjZWl2ZXJfbmFtZSI7czoyMToibmd1eeG7hW4gdGnhur9uIHRvw6FuIjtzOjU6InBob25lIjtzOjEwOiIwMzUyMTM1MTE1IjtzOjc6ImFkZHJlc3MiO3M6ODI6IjE5NS83LCBQaMaw4budbmcgUGjDumMgRGnhu4VuLCBRdeG6rW4gQuG6r2MgVOG7qyBMacOqbSwgVGjDoG5oIHBo4buRIEjDoCBO4buZaSA2MjAiO3M6NToidG90YWwiO2Q6MTg1MDAwO3M6MTQ6InBheW1lbnRfbWV0aG9kIjtzOjQ6Ik1PTU8iO3M6MTA6ImNyZWF0ZWRfYXQiO086MjU6IklsbHVtaW5hdGVcU3VwcG9ydFxDYXJib24iOjM6e3M6NDoiZGF0ZSI7czoyNjoiMjAyNS0wOS0xOSAxOTozMTozNC45MzEwNzciO3M6MTM6InRpbWV6b25lX3R5cGUiO2k6MztzOjg6InRpbWV6b25lIjtzOjE2OiJBc2lhL0hvX0NoaV9NaW5oIjt9fX0=', 1758291297);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `role` varchar(100) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `google_id`, `avatar`, `is_admin`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(17, 'capybara Nguyễn', 'capybaranguyen2004@gmail.com', '2025-09-19 11:47:13', '$2y$12$fxk.FLzxP6AoJE9GO8YWne8y6bisiT0.r6LtOrd0F/TmZGYKrCGgW', '111686164600375041803', 'https://lh3.googleusercontent.com/a/ACg8ocIvCBnfk8XEAUdh1BiEXvm66fVaDffHZ9BLUYgjt4TpQ3vY=s96-c', 1, NULL, 'BmKZaZoJVEHfb7g1KIIVuu5LBdaiMYWkLCSNFxsRfWkomkfiLUeOIJ6992X5', '2025-09-19 11:47:13', '2025-09-19 11:47:13'),
(19, 'nguyễn tiến toán', 'nguyentientoan28022004@gmail.com', '2025-09-19 12:05:53', '$2y$12$2tmnrddkAhpAon7c5RNbsu.fIah0PLyIVeayKPtClWlq9Qe7wdhjm', NULL, NULL, 0, NULL, NULL, '2025-09-19 11:55:34', '2025-09-19 12:05:53'),
(20, 'Huy Ngô Quang', 'huyngoquang1978@gmail.com', '2025-09-19 12:19:15', '$2y$12$TDAlTJ9YDOnws1SqlvYO9eKJAmqNNgUbRgGIcqc.SF6X5tnZgQHpm', '113696733685962546971', 'https://lh3.googleusercontent.com/a/ACg8ocKRytKrzvYtUo0lPDkiV8hkuJb2DEcGu-6dB9Vnb6J1lW4PLA=s96-c', 0, NULL, 'kbuVm3HgGxbF13GX08HfJOg504f5GBw1qNNsWfbK4wVPcTVqttYx5TfVpcrZ', '2025-09-19 12:19:15', '2025-09-19 12:19:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_index` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faqs_category_is_active_index` (`category`,`is_active`),
  ADD KEY `faqs_sort_order_index` (`sort_order`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `favorites_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `favorites_user_id_foreign` (`user_id`),
  ADD KEY `favorites_product_id_foreign` (`product_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_verifications`
--
ALTER TABLE `login_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_sender_id_receiver_id_index` (`sender_id`,`receiver_id`),
  ADD KEY `messages_receiver_id_foreign` (`receiver_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_slug_unique` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_order_id_foreign` (`order_id`),
  ADD KEY `payments_status_payment_method_index` (`status`,`method`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reviews_user_id_product_id_order_id_unique` (`user_id`,`product_id`,`order_id`),
  ADD KEY `reviews_order_id_foreign` (`order_id`),
  ADD KEY `reviews_product_id_is_approved_index` (`product_id`,`is_approved`),
  ADD KEY `reviews_user_id_index` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_google_id_index` (`google_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_verifications`
--
ALTER TABLE `login_verifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `login_verifications`
--
ALTER TABLE `login_verifications`
  ADD CONSTRAINT `fk_login_verifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
