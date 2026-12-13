-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th12 13, 2026 lúc 09:52 AM
-- Phiên bản máy phục vụ: 10.11.14-MariaDB-cll-lve
-- Phiên bản PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `dxmxiiem_nhom9`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `books`
--

CREATE TABLE `books` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `publisher` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `original_price` int(10) UNSIGNED DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preview_content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_quantity` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('draft','published','hidden') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `customer_tiers`
--

CREATE TABLE `customer_tiers` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_spending` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `discount_percent` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Đang đổ dữ liệu cho bảng `customer_tiers`
--

INSERT INTO `customer_tiers` (`id`, `code`, `name`, `min_spending`, `discount_percent`, `description`, `created_at`, `updated_at`) VALUES
(1, 'regular', 'Khách hàng thường', 0, 0, 'Khách hàng mới hoặc chưa đạt điều kiện VIP', '2026-12-13 02:43:22', '2026-12-13 02:43:22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `member_point_transactions`
--

CREATE TABLE `member_point_transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `points` int(11) NOT NULL,
  `transaction_type` enum('earned','spent','adjusted') NOT NULL DEFAULT 'earned',
  `source_type` varchar(30) NOT NULL,
  `source_id` int(10) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `order_code` varchar(32) NOT NULL,
  `status` enum('pending','confirmed','shipping','delivered','completed','cancel_requested','return_requested','return_shipping','returned','return_rejected','cancelled') NOT NULL DEFAULT 'pending',
  `subtotal` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `shipping_fee` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `discount_amount` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `voucher_code` varchar(50) DEFAULT NULL,
  `total` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `shipping_name` varchar(120) NOT NULL,
  `shipping_email` varchar(190) NOT NULL,
  `shipping_phone` varchar(30) NOT NULL,
  `shipping_address` varchar(255) NOT NULL,
  `cancel_reason` text DEFAULT NULL,
  `cancel_requested_at` datetime DEFAULT NULL,
  `return_reason` text DEFAULT NULL,
  `return_image` varchar(255) DEFAULT NULL,
  `return_requested_at` datetime DEFAULT NULL,
  `return_review_reason` text DEFAULT NULL,
  `return_reviewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) UNSIGNED NOT NULL,
  `book_title` varchar(255) NOT NULL,
  `unit_price` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `line_total` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_status_history`
--

CREATE TABLE `order_status_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `from_status` enum('pending','confirmed','shipping','delivered','completed','cancel_requested','return_requested','return_shipping','returned','return_rejected','cancelled') DEFAULT NULL,
  `to_status` enum('pending','confirmed','shipping','delivered','completed','cancel_requested','return_requested','return_shipping','returned','return_rejected','cancelled') NOT NULL,
  `changed_by` int(10) UNSIGNED DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `payments`
--

CREATE TABLE `payments` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `method` enum('cod','bank_transfer','momo','vnpay','zalopay') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `status` enum('pending','processing','paid','failed','cancelled','refunded') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `amount` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `transaction_code` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`provider_response`)),
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `status` enum('published','hidden') NOT NULL DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `is_secret` tinyint(1) NOT NULL DEFAULT 0,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `is_secret`, `updated_by`, `created_at`, `updated_at`) VALUES
(15, 'SHOP_PHONE', '0349869157', 0, 2, '2026-11-12 10:24:23', '2026-11-16 09:10:52'),
(16, 'SHOP_EMAIL', 'admin@mocban.com', 0, 2, '2026-11-12 10:24:23', '2026-11-16 09:10:52'),
(17, 'SHIPPING_FEE', '35000', 0, 2, '2026-11-12 10:24:23', '2026-11-16 09:10:52'),
(47, 'PAYOS_CLIENT_ID', 'enc:s:TXGSsjeLLN0DpHW1mOeBeRBOMKH9s4SaMZh7iIyB84iINZS/oUEy0xBwGacSlj7IZD3CSbHIxoIJZKzZ1jSSexTm8HWC2tl093igGQ==', 1, 2, '2026-11-12 10:31:54', '2026-12-01 09:52:37'),
(48, 'PAYOS_API_KEY', 'enc:s:joh26DZGsc6Aw+A8Mx5I7rGXeIljUKSb1qYbxy3+8mIa6duuVLuJMoty1rkmkSaseYR9sX3unN+E87z93WWIl3uJpUR4kps2ItzBWA==', 1, 2, '2026-11-12 10:31:54', '2026-12-01 09:52:37'),
(49, 'PAYOS_CHECKSUM_KEY', 'enc:s:0gtTPvoac8GUHl/ife2sgibJ52PbDPJScfdjtnuqIbim8+90z9jM0tGjBtQgu14+8YExxCVZ9JJX6tThEofEEdV4/vsUB0CGELQrqvDxPICDVfOA4GXJuWkO8cbLX1mDs6+NNKxzQys=', 1, 2, '2026-11-12 10:31:54', '2026-12-01 09:52:37'),
(89, 'GOOGLE_CLIENT_ID', 'enc:s:UEJRPfIFai1z1WHh13UvB3mngfNfl3YSe7T/Cnr1kfhm4FyXIab7ds85kapRSBGwKf8CpuNaIG8f48hPT400A96rD39AE0RrUMsIakh0ZCs3CDlbUZ+9Ng6IhN351WIkVtoLUyhL26Y9A8js38Hrug==', 1, 2, '2026-11-17 10:41:43', '2026-12-01 09:52:37'),
(90, 'GOOGLE_CLIENT_SECRET', 'enc:s:LGEzPHbw7oDfSo3JU2rTLvHmO2d7e94vL0KOuIJtwYq1+dBIx3Mka5epYBhP/PKSWqtzTwChGNSAcnv3HpQzFSm9eSHUOdjve3eW', 1, 2, '2026-11-17 10:41:43', '2026-12-01 09:52:37'),
(91, 'GOOGLE_REDIRECT_URI', 'https://nhom9.khagnguyen.cv/auth/google/callback', 0, 2, '2026-11-17 10:41:43', '2026-12-13 02:33:25'),
(101, 'MAIL_FROM', 'admin@kmsdev.id.vn', 0, 2, '2026-11-19 09:34:39', '2026-11-19 09:34:39'),
(102, 'MAIL_FROM_NAME', 'Nhà sách BookFlower', 0, 2, '2026-11-19 09:34:39', '2026-12-13 02:49:13'),
(103, 'MAIL_SMTP_HOST', 'smtp.tino.vn', 0, 2, '2026-11-19 09:34:39', '2026-11-19 09:48:27'),
(104, 'MAIL_SMTP_PORT', '587', 0, 2, '2026-11-19 09:34:39', '2026-11-19 09:34:39'),
(105, 'MAIL_SMTP_USERNAME', 'admin@kmsdev.id.vn', 0, 2, '2026-11-19 09:34:39', '2026-11-19 09:48:27'),
(106, 'MAIL_SMTP_PASSWORD', 'enc:s:GWVv34gQjj0grHl0CfskrhO1WnfzUTYsnOH8iiZs++9iFU4xPqoStjdkHhsXd1KY5ULjO+uhD+w=', 1, 2, '2026-11-19 09:34:39', '2026-12-01 09:52:37'),
(107, 'MAIL_SMTP_ENCRYPTION', 'tls', 0, 2, '2026-11-19 09:34:39', '2026-11-19 09:34:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `wallet_balance` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `purchase_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` datetime DEFAULT NULL,
  `email_verification_token_hash` char(64) DEFAULT NULL,
  `email_verification_expires_at` datetime DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `google_id` varchar(100) DEFAULT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `customer_tier_id` int(10) UNSIGNED NOT NULL,
  `referral_code` varchar(20) DEFAULT NULL,
  `referred_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `wallet_balance`, `purchase_blocked`, `email_verified_at`, `email_verification_token_hash`, `email_verification_expires_at`, `password_hash`, `google_id`, `role`, `customer_tier_id`, `referral_code`, `referred_by`, `created_at`, `updated_at`) VALUES
(1, 'Khang Nguyễn', 'nguyendaikhang2000@gmail.com', '+84349869157', 'Thôn Khuốc, Long Hưng, Hưng Yên', 0, 0, '2026-12-13 09:44:32', NULL, NULL, '$2y$10$JswhsD3iykXpiHM3JyAqWOZNdjIGUPdMeN4kGSZlhHiuKxepczhMi', '100179391177546630685', 'admin', 1, 'MB000001', NULL, '2026-12-13 02:44:32', '2026-12-13 02:51:57'),
(2, 'khang dev', 'khangdz9828@gmail.com', NULL, NULL, 0, 0, '2026-12-13 09:51:10', NULL, NULL, '$2y$10$gYbtI6bgcPiDP29nBEHTteFairSKhKgUyZgtJPajjG.B.eo4xZXVS', '113618590065881606186', 'customer', 1, 'MB000002', NULL, '2026-12-13 02:51:10', '2026-12-13 02:51:10'),
(3, 'khang mèo', 'khangdz9838@gmail.com', NULL, NULL, 0, 0, '2026-12-13 09:51:24', NULL, NULL, '$2y$10$RRLQukkDcGIMxxO.6nnuM.Piw3xSkSPaE.QKpsed1/6CUnsGbyXK6', '101238692133997095885', 'customer', 1, 'MB000003', NULL, '2026-12-13 02:51:24', '2026-12-13 02:51:24');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `label` varchar(50) NOT NULL,
  `recipient_name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` enum('percent','fixed') NOT NULL,
  `value` int(10) UNSIGNED NOT NULL,
  `min_order_amount` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `starts_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `usage_limit` int(10) UNSIGNED DEFAULT NULL,
  `used_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `amount` int(11) NOT NULL,
  `balance_after` int(10) UNSIGNED NOT NULL,
  `transaction_type` enum('admin_adjustment','order_payment','refund') NOT NULL DEFAULT 'admin_adjustment',
  `description` varchar(255) NOT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Dữ liệu danh mục và sách mẫu thực tế cho BookFlower
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Văn học', 'van-hoc', 'Văn học Việt Nam và thế giới'),
(2, 'Kinh tế', 'kinh-te', 'Kinh doanh, quản trị và tài chính'),
(3, 'Kỹ năng sống', 'ky-nang-song', 'Tư duy, thói quen và phát triển cá nhân'),
(4, 'Công nghệ thông tin', 'cong-nghe-thong-tin', 'Lập trình, dữ liệu và công nghệ'),
(5, 'Truyện tranh', 'truyen-tranh', 'Manga và truyện tranh dành cho nhiều độ tuổi'),
(6, 'Thiếu nhi', 'thieu-nhi', 'Sách khám phá và nuôi dưỡng trí tưởng tượng cho trẻ em'),
(7, 'Ngoại ngữ', 'ngoai-ngu', 'Sách học tiếng Anh và các ngoại ngữ phổ biến'),
(8, 'Sách giáo khoa', 'sach-giao-khoa', 'Sách giáo khoa và tài liệu học tập phổ thông');

INSERT INTO `books`
(`id`, `category_id`, `title`, `slug`, `author`, `publisher`, `price`, `original_price`, `description`, `preview_content`, `cover`, `stock_quantity`, `status`)
VALUES
(1, 1, 'Dế Mèn phiêu lưu ký', 'de-men-phieu-luu-ky', 'Tô Hoài', 'Nhà xuất bản Kim Đồng', 65000, 78000, 'Hành trình trưởng thành của Dế Mèn qua những chuyến phiêu lưu và bài học về tình bạn.', NULL, NULL, 25, 'published'),
(2, 1, 'Mắt biếc', 'mat-biec', 'Nguyễn Nhật Ánh', 'Nhà xuất bản Trẻ', 99000, 120000, 'Câu chuyện trong trẻo về tuổi thơ, tình bạn và một mối tình nhiều day dứt.', NULL, NULL, 18, 'published'),
(3, 1, 'Nhà giả kim', 'nha-gia-kim', 'Paulo Coelho', 'Nhã Nam', 79000, 95000, 'Một chàng chăn cừu lên đường đi tìm kho báu và khám phá ước mơ của chính mình.', NULL, NULL, 30, 'published'),
(4, 1, 'Tuổi thơ dữ dội', 'tuoi-tho-du-doi', 'Phùng Quán', 'Nhà xuất bản Kim Đồng', 125000, 150000, 'Câu chuyện cảm động về những thiếu niên tham gia kháng chiến và giữ trọn lòng dũng cảm.', NULL, NULL, 12, 'published'),
(5, 2, 'Tư duy nhanh và chậm', 'tu-duy-nhanh-va-cham', 'Daniel Kahneman', 'Nhà xuất bản Thế Giới', 159000, 195000, 'Giải thích cách con người suy nghĩ, ra quyết định và mắc sai lầm trong đời sống.', NULL, NULL, 14, 'published'),
(6, 2, 'Cha giàu cha nghèo', 'cha-giau-cha-ngheo', 'Robert T. Kiyosaki', 'Nhà xuất bản Trẻ', 119000, 145000, 'Những bài học nền tảng về tư duy tài chính và cách nhìn nhận đồng tiền.', NULL, NULL, 20, 'published'),
(7, 2, 'Chiến lược đại dương xanh', 'chien-luoc-dai-duong-xanh', 'W. Chan Kim và Renée Mauborgne', 'Nhà xuất bản Lao Động', 135000, 165000, 'Các nguyên tắc xây dựng không gian thị trường mới và tạo lợi thế cạnh tranh.', NULL, NULL, 10, 'published'),
(8, 3, 'Đắc nhân tâm', 'dac-nhan-tam', 'Dale Carnegie', 'Nhà xuất bản Tổng hợp Thành phố Hồ Chí Minh', 86000, 105000, 'Những nguyên tắc giao tiếp giúp xây dựng quan hệ tích cực và thấu hiểu người khác.', NULL, NULL, 32, 'published'),
(9, 3, 'Atomic Habits', 'atomic-habits', 'James Clear', 'Nhà xuất bản Thế Giới', 129000, 159000, 'Phương pháp thay đổi nhỏ mỗi ngày để hình thành thói quen tốt và bền vững.', NULL, NULL, 24, 'published'),
(10, 3, '7 thói quen hiệu quả', '7-thoi-quen-hieu-qua', 'Stephen R. Covey', 'Nhà xuất bản Tổng hợp Thành phố Hồ Chí Minh', 135000, 165000, 'Bảy nguyên tắc giúp mỗi người sống chủ động, làm việc hiệu quả và hợp tác tốt hơn.', NULL, NULL, 16, 'published'),
(11, 4, 'Clean Code', 'clean-code', 'Robert C. Martin', 'Prentice Hall', 249000, 295000, 'Các nguyên tắc và thực hành để viết mã nguồn rõ ràng, dễ đọc và dễ bảo trì.', NULL, NULL, 8, 'published'),
(12, 4, 'Python Crash Course', 'python-crash-course', 'Eric Matthes', 'No Starch Press', 289000, 340000, 'Giáo trình thực hành Python từ nền tảng đến xây dựng ứng dụng nhỏ.', NULL, NULL, 9, 'published'),
(13, 4, 'Giải thuật và lập trình', 'giai-thuat-va-lap-trinh', 'Lê Minh Hoàng', 'Nhà xuất bản Giáo dục Việt Nam', 155000, 185000, 'Tài liệu rèn luyện tư duy giải thuật và kỹ năng giải bài toán bằng lập trình.', NULL, NULL, 15, 'published'),
(14, 5, 'Doraemon - Tập 1', 'doraemon-tap-1', 'Fujiko F. Fujio', 'Nhà xuất bản Kim Đồng', 22000, 25000, 'Những câu chuyện hài hước, ấm áp giữa Nobita, Doraemon và các bạn bè.', NULL, NULL, 45, 'published'),
(15, 5, 'Thám tử lừng danh Conan - Tập 1', 'tham-tu-lung-danh-conan-tap-1', 'Gosho Aoyama', 'Nhà xuất bản Kim Đồng', 25000, 28000, 'Kudo Shinichi bị teo nhỏ và bắt đầu hành trình phá giải những vụ án bí ẩn.', NULL, NULL, 35, 'published'),
(16, 6, 'Hoàng tử bé', 'hoang-tu-be', 'Antoine de Saint-Exupéry', 'Nhà xuất bản Kim Đồng', 69000, 85000, 'Tác phẩm giàu chất thơ về tình bạn, tình yêu và cách nhìn thế giới của trẻ thơ.', NULL, NULL, 22, 'published'),
(17, 6, 'Charlie và nhà máy sô-cô-la', 'charlie-va-nha-may-so-co-la', 'Roald Dahl', 'Nhà xuất bản Kim Đồng', 89000, 105000, 'Chuyến tham quan kỳ diệu của Charlie trong nhà máy sô-cô-la bí ẩn.', NULL, NULL, 17, 'published'),
(18, 7, 'English Grammar in Use', 'english-grammar-in-use', 'Raymond Murphy', 'Cambridge University Press', 215000, 250000, 'Tài liệu ngữ pháp tiếng Anh thực hành dành cho người học trình độ trung cấp.', NULL, NULL, 13, 'published'),
(19, 7, 'Oxford Word Skills Basic', 'oxford-word-skills-basic', 'Ruth Gairns và Stuart Redman', 'Oxford University Press', 189000, 225000, 'Từ vựng tiếng Anh theo chủ đề với bài tập thực hành dành cho người mới bắt đầu.', NULL, NULL, 11, 'published'),
(20, 8, 'Toán 10 - Kết nối tri thức với cuộc sống', 'toan-10-ket-noi-tri-thuc-voi-cuoc-song', 'Bộ Giáo dục và Đào tạo', 'Nhà xuất bản Giáo dục Việt Nam', 28000, 32000, 'Sách giáo khoa Toán lớp 10 theo chương trình giáo dục phổ thông mới.', NULL, NULL, 40, 'published');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_books_category` (`category_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `customer_tiers`
--
ALTER TABLE `customer_tiers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Chỉ mục cho bảng `member_point_transactions`
--
ALTER TABLE `member_point_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_member_points_source` (`user_id`,`source_type`,`source_id`),
  ADD KEY `idx_member_points_user_created` (`user_id`,`created_at`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_book` (`book_id`);

--
-- Chỉ mục cho bảng `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_status_history_user` (`changed_by`),
  ADD KEY `idx_order_status_history_order` (`order_id`,`created_at`);

--
-- Chỉ mục cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `idx_password_reset_tokens_user` (`user_id`),
  ADD KEY `idx_password_reset_tokens_expires` (`expires_at`);

--
-- Chỉ mục cho bảng `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD UNIQUE KEY `transaction_code` (`transaction_code`),
  ADD KEY `idx_payments_status` (`status`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reviews_user_book` (`user_id`,`book_id`),
  ADD KEY `fk_reviews_book` (`book_id`);

--
-- Chỉ mục cho bảng `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `fk_system_settings_user` (`updated_by`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `uq_users_referral_code` (`referral_code`),
  ADD UNIQUE KEY `uq_users_google_id` (`google_id`),
  ADD KEY `fk_users_customer_tier` (`customer_tier_id`),
  ADD KEY `fk_users_referred_by` (`referred_by`),
  ADD KEY `idx_users_email_verification_token` (`email_verification_token_hash`);

--
-- Chỉ mục cho bảng `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_addresses_user_default` (`user_id`,`is_default`);

--
-- Chỉ mục cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Chỉ mục cho bảng `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_wallet_transactions_user_created` (`user_id`,`created_at`),
  ADD KEY `fk_wallet_transactions_creator` (`created_by`);

--
-- Chỉ mục cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wishlists_user_book` (`user_id`,`book_id`),
  ADD KEY `idx_wishlists_book` (`book_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `books`
--
ALTER TABLE `books`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `customer_tiers`
--
ALTER TABLE `customer_tiers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `member_point_transactions`
--
ALTER TABLE `member_point_transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `member_point_transactions`
--
ALTER TABLE `member_point_transactions`
  ADD CONSTRAINT `fk_member_points_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD CONSTRAINT `fk_order_status_history_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_status_history_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `fk_password_reset_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `fk_system_settings_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_customer_tier` FOREIGN KEY (`customer_tier_id`) REFERENCES `customer_tiers` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_users_referred_by` FOREIGN KEY (`referred_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `fk_user_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `fk_wallet_transactions_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wallet_transactions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `fk_wishlists_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wishlists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
