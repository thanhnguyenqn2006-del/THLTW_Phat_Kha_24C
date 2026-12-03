-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 06:41 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `thltw_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `position` varchar(50) NOT NULL DEFAULT 'home_slider',
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `image`, `link`, `position`, `sort_order`, `is_active`, `starts_at`, `ends_at`, `created_at`, `updated_at`) VALUES
(1, 'Bộ Sưu Tập Phòng Khách Bắc Âu 2026', 'Giảm đến 20% cho dòng Sofa gỗ sồi & vải nỉ cao cấp', '/images/banners/banner-phong-khach-bac-au.jpg', '/products?category=phong-khach', 'home_slider', 1, 1, '2026-11-15 21:03:47', '2027-02-28 21:03:47', '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(2, 'Không Gian Ngủ Chuẩn Resort', 'Giường gỗ óc chó & tủ quần áo thiết kế tối giản', '/images/banners/banner-phong-ngu.jpg', '/products?category=phong-ngu', 'home_slider', 2, 1, '2026-11-20 21:03:47', '2027-02-28 21:03:47', '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(3, 'Góc Làm Việc Chuẩn Công Thái Học', 'Bàn nâng hạ thông minh & ghế Ergonomic bảo hành 3 năm', '/images/banners/banner-phong-lam-viec.jpg', '/products?category=phong-lam-viec', 'home_slider', 3, 1, '2026-11-25 21:03:47', '2027-01-31 21:03:47', '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(4, 'Ưu Đãi Bàn Ăn Gia Đình Cuối Tuần', 'Nhập mã CHAOBAN500K giảm ngay 500.000đ', '/images/banners/banner-phong-an-promo.jpg', '/products?category=phong-an-bep', 'home_promo', 1, 1, '2026-11-27 21:03:47', '2026-12-31 21:03:47', '2026-11-30 21:03:47', '2026-11-30 21:03:47');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Nhà Xinh', 'nha-xinh', '/images/brands/nha-xinh.png', 'Thương hiệu nội thất Việt Nam cao cấp với thiết kế tinh tế.', 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(2, 'MOHO', 'moho', '/images/brands/moho.png', 'Nội thất gỗ chuẩn xuất khẩu, an toàn cho sức khỏe.', 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(3, 'JYSK', 'jysk', '/images/brands/jysk.png', 'Phong cách sống và nội thất Bắc Âu đến từ Đan Mạch.', 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(4, 'Baya', 'baya', '/images/brands/baya.png', 'Giải pháp nội thất hiện đại, tối ưu cho căn hộ đô thị.', 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(5, 'Index Living Mall', 'index-living-mall', '/images/brands/index.png', 'Nội thất thông minh đa năng phong cách châu Á.', 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(6, 'Ergolife', 'ergolife', '/images/brands/ergolife.png', 'Chuyên gia bàn nâng hạ và ghế công thái học văn phòng.', 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47');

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
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `session_id`, `coupon_id`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, 1, '2026-11-30 21:03:51', '2026-11-30 21:03:51'),
(2, 3, NULL, NULL, '2026-11-30 21:03:51', '2026-11-30 21:03:51');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `unit_price`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 1, 3190000.00, '2026-11-30 21:03:51', '2026-11-30 21:03:51'),
(2, 1, 3, 2, 4650000.00, '2026-11-30 21:03:51', '2026-11-30 21:03:51'),
(3, 2, 14, 1, 4890000.00, '2026-11-30 21:03:51', '2026-11-30 21:03:51');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `image`, `description`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Phòng khách', 'phong-khach', '/images/categories/phong-khach.jpg', 'Sofa, bàn trà, kệ tivi và ghế thư giãn cho không gian tiếp khách.', 1, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(2, NULL, 'Phòng ngủ', 'phong-ngu', '/images/categories/phong-ngu.jpg', 'Giường ngủ, tủ quần áo, tab đầu giường và bàn trang điểm.', 2, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(3, NULL, 'Phòng ăn & Bếp', 'phong-an-bep', '/images/categories/phong-an-bep.jpg', 'Bộ bàn ăn gỗ tự nhiên, ghế ăn và tủ bếp tiện nghi.', 3, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(4, NULL, 'Phòng làm việc', 'phong-lam-viec', '/images/categories/phong-lam-viec.jpg', 'Bàn làm việc, ghế công thái học và kệ sách hiện đại.', 4, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(5, NULL, 'Đèn & Trang trí', 'den-trang-tri', '/images/categories/den-trang-tri.jpg', 'Đèn cây, đèn thả trần, gương đứng và thảm trải sàn.', 5, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(6, 1, 'Sofa & Ghế thư giãn', 'sofa-ghe-thu-gian', '/images/categories/sofa-ghe-thu-gian.jpg', 'Sofa & Ghế thư giãn', 1, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(7, 1, 'Bàn trà & Kệ tivi', 'ban-tra-ke-tivi', '/images/categories/ban-tra-ke-tivi.jpg', 'Bàn trà & Kệ tivi', 2, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(8, 2, 'Giường ngủ', 'giuong-ngu', '/images/categories/giuong-ngu.jpg', 'Giường ngủ', 1, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(9, 2, 'Tủ quần áo & Bàn trang điểm', 'tu-quan-ao-ban-trang-diem', '/images/categories/tu-quan-ao-ban-trang-diem.jpg', 'Tủ quần áo & Bàn trang điểm', 2, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(10, 3, 'Bộ bàn ăn', 'bo-ban-an', '/images/categories/bo-ban-an.jpg', 'Bộ bàn ăn', 1, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(11, 3, 'Ghế ăn', 'ghe-an', '/images/categories/ghe-an.jpg', 'Ghế ăn', 2, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(12, 4, 'Bàn làm việc & Kệ sách', 'ban-lam-viec-ke-sach', '/images/categories/ban-lam-viec-ke-sach.jpg', 'Bàn làm việc & Kệ sách', 1, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(13, 4, 'Ghế công thái học', 'ghe-cong-thai-hoc', '/images/categories/ghe-cong-thai-hoc.jpg', 'Ghế công thái học', 2, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','processing','resolved') NOT NULL DEFAULT 'new',
  `admin_note` text DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `user_id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `admin_note`, `replied_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Đặng Vũ Thành Phát', 'phat@noithat.vn', '0912345678', 'Tư vấn kích thước Sofa Oslo cho phòng khách 18m2', 'Nhờ shop tư vấn giúp mẫu Sofa Oslo 2m6 có thể đổi góc chữ L sang bên trái không ạ?', 'resolved', 'Đã gọi điện tư vấn khách chọn góc trái, hỗ trợ đặt hàng mẫu SF-OSLO-260.', '2026-11-28 21:03:54', '2026-11-30 21:03:54', '2026-11-30 21:03:54'),
(2, NULL, 'Lê Thảo Vy', 'thaovy@gmail.com', '0987654321', 'Báo giá combo nội thất căn hộ 2 phòng ngủ', 'Mình cần báo giá trọn bộ giường ngủ, tủ áo và bộ bàn ăn 6 ghế giao về Bình Thạnh.', 'processing', 'Đang lên bảng báo giá chi tiết kèm mã giảm 10%.', NULL, '2026-11-30 21:03:54', '2026-11-30 21:03:54'),
(3, NULL, 'Phạm Quốc Bảo', 'quocbao@gmail.com', '0977112233', 'Hỏi thời gian nhập lại hàng Đèn Cây Minimal', 'Cho mình hỏi mẫu Đèn Cây Đứng Chao Vải Minimal khi nào có hàng lại vậy shop?', 'new', NULL, NULL, '2026-11-30 21:03:54', '2026-11-30 21:03:54');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percent','fixed') NOT NULL DEFAULT 'fixed',
  `discount_value` decimal(15,2) NOT NULL,
  `max_discount_amount` decimal(15,2) DEFAULT NULL,
  `min_order_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `usage_limit` int(10) UNSIGNED DEFAULT NULL,
  `used_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `name`, `description`, `discount_type`, `discount_value`, `max_discount_amount`, `min_order_amount`, `usage_limit`, `used_count`, `starts_at`, `ends_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'NOITHAT10', 'Giảm 10% đơn nội thất từ 3 triệu', 'Áp dụng giảm 10% tối đa 1.500.000đ cho đơn hàng từ 3.000.000đ trở lên.', 'percent', 10.00, 1500000.00, 3000000.00, 200, 12, '2026-11-20 21:03:51', '2027-02-28 21:03:51', 1, '2026-11-30 21:03:51', '2026-11-30 21:03:51'),
(2, 'CHAOBAN500K', 'Giảm ngay 500.000đ cho đơn từ 5 triệu', 'Ưu đãi khách hàng mới mua sắm nội thất từ 5.000.000đ.', 'fixed', 500000.00, NULL, 5000000.00, 100, 8, '2026-11-25 21:03:51', '2027-01-31 21:03:51', 1, '2026-11-30 21:03:51', '2026-11-30 21:03:51'),
(3, 'FREESHIP200', 'Hỗ trợ vận chuyển 200.000đ', 'Giảm 200.000đ phí giao hàng cho đơn từ 2.000.000đ.', 'fixed', 200000.00, NULL, 2000000.00, NULL, 25, '2026-11-10 21:03:51', '2027-05-31 21:03:51', 1, '2026-11-30 21:03:51', '2026-11-30 21:03:51'),
(4, 'HETHAN2025', 'Mã khuyến mãi cũ đã hết hạn', 'Mã dùng để kiểm thử điều kiện hết hạn.', 'fixed', 300000.00, NULL, 1000000.00, 50, 50, '2026-05-31 21:03:51', '2026-11-20 21:03:51', 0, '2026-11-30 21:03:51', '2026-11-30 21:03:51');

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
(4, '2026_12_01_090001_add_profile_fields_to_users_table', 1),
(5, '2026_12_01_090002_create_banners_table', 1),
(6, '2026_12_01_090003_create_categories_table', 1),
(7, '2026_12_01_090004_create_brands_table', 1),
(8, '2026_12_01_090005_create_products_table', 1),
(9, '2026_12_01_090006_create_product_images_table', 1),
(10, '2026_12_01_090007_create_coupons_table', 1),
(11, '2026_12_01_090008_create_carts_table', 1),
(12, '2026_12_01_090009_create_cart_items_table', 1),
(13, '2026_12_01_090010_create_orders_table', 1),
(14, '2026_12_01_090011_create_order_items_table', 1),
(15, '2026_12_01_090012_create_topics_table', 1),
(16, '2026_12_01_090013_create_posts_table', 1),
(17, '2026_12_01_090014_create_pages_table', 1),
(18, '2026_12_01_090015_create_contacts_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_code` varchar(50) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `shipping_address` varchar(500) NOT NULL,
  `note` text DEFAULT NULL,
  `payment_method` enum('cod','bank_transfer','vnpay','momo') NOT NULL DEFAULT 'cod',
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `status` enum('pending','confirmed','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
  `subtotal` decimal(15,2) NOT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `shipping_fee` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(15,2) NOT NULL,
  `cancel_reason` text DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `coupon_id`, `coupon_code`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `note`, `payment_method`, `payment_status`, `status`, `subtotal`, `discount_amount`, `shipping_fee`, `total_amount`, `cancel_reason`, `cancelled_at`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20261201-0001', 2, 2, 'CHAOBAN500K', 'Đặng Vũ Thành Phát', 'phat@noithat.vn', '0912345678', '45 Lê Văn Việt, TP. Thủ Đức, TP.HCM', 'Giao giờ hành chính, gọi trước 30 phút.', 'bank_transfer', 'paid', 'completed', 19090000.00, 500000.00, 0.00, 18590000.00, NULL, NULL, '2026-11-16 21:03:51', '2026-11-16 21:03:51'),
(2, 'ORD-20261201-0002', 3, NULL, NULL, 'Lê Duy Kha', 'kha@noithat.vn', '0923456789', '88 Võ Văn Ngân, TP. Thủ Đức, TP.HCM', 'Lắp đặt tận phòng giúp mình.', 'cod', 'unpaid', 'shipping', 12580000.00, 0.00, 150000.00, 12730000.00, NULL, NULL, '2026-11-25 21:03:51', '2026-11-25 21:03:51'),
(3, 'ORD-20261201-0003', 4, 1, 'NOITHAT10', 'Nguyễn Minh Anh', 'minhanh@gmail.com', '0934567890', '210 Hai Bà Trưng, Quận 1, TP.HCM', NULL, 'vnpay', 'paid', 'confirmed', 10500000.00, 1050000.00, 0.00, 9450000.00, NULL, NULL, '2026-11-28 21:03:51', '2026-11-28 21:03:51'),
(4, 'ORD-20261201-0004', 2, 3, 'FREESHIP200', 'Đặng Vũ Thành Phát', 'phat@noithat.vn', '0912345678', '45 Lê Văn Việt, TP. Thủ Đức, TP.HCM', 'Đơn chờ xác nhận để kiểm thử hủy đơn.', 'cod', 'unpaid', 'pending', 13080000.00, 200000.00, 200000.00, 13080000.00, NULL, NULL, '2026-11-29 21:03:51', '2026-11-29 21:03:51'),
(5, 'ORD-20261201-0005', 5, NULL, NULL, 'Trần Hoàng Nam', 'hoangnam@gmail.com', '0945678901', '15 Phan Xích Long, Phú Nhuận, TP.HCM', NULL, 'momo', 'refunded', 'cancelled', 3980000.00, 0.00, 50000.00, 4030000.00, 'Khách đổi sang kích thước tủ lớn hơn.', '2026-11-24 21:03:51', '2026-11-23 21:03:51', '2026-11-23 21:03:51');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_thumbnail` varchar(255) DEFAULT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_thumbnail`, `unit_price`, `quantity`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Sofa Góc L Vải Nỉ Bắc Âu Oslo 2m6', '/images/products/sofa-goc-l-vai-ni-bac-au-oslo-2m6-1.jpg', 15900000.00, 1, 15900000.00, '2026-11-16 21:03:51', '2026-11-16 21:03:51'),
(2, 1, 4, 'Bàn Trà Tròn Mặt Đá Ceramic Chân Sắt', '/images/products/ban-tra-tron-mat-da-ceramic-chan-sat-1.jpg', 3190000.00, 1, 3190000.00, '2026-11-16 21:03:51', '2026-11-16 21:03:51'),
(3, 2, 12, 'Bàn Làm Việc Nâng Hạ Điện Thông Minh Dual Motor', '/images/products/ban-lam-viec-nang-ha-dien-thong-minh-dual-motor-1.jpg', 7690000.00, 1, 7690000.00, '2026-11-25 21:03:51', '2026-11-25 21:03:51'),
(4, 2, 14, 'Ghế Công Thái Học Lưới Thoáng Khí AeroPro V2', '/images/products/ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2-1.jpg', 4890000.00, 1, 4890000.00, '2026-11-25 21:03:51', '2026-11-25 21:03:51'),
(5, 3, 10, 'Bộ Bàn Ăn 6 Ghế Gỗ Cao Su Tự Nhiên Dalat', '/images/products/bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat-1.jpg', 10500000.00, 1, 10500000.00, '2026-11-28 21:03:51', '2026-11-28 21:03:51'),
(6, 4, 6, 'Giường Ngủ Gỗ Sồi Tự Nhiên Vline 1m8x2m', '/images/products/giuong-ngu-go-soi-tu-nhien-vline-1m8x2m-1.jpg', 9490000.00, 1, 9490000.00, '2026-11-29 21:03:51', '2026-11-29 21:03:51'),
(7, 4, 9, 'Bàn Trang Điểm Kèm Gương Đèn LED Cảm Ứng', '/images/products/ban-trang-diem-kem-guong-den-led-cam-ung-1.jpg', 3590000.00, 1, 3590000.00, '2026-11-29 21:03:51', '2026-11-29 21:03:51'),
(8, 5, 13, 'Kệ Sách 5 Tầng Khung Thép Phối Gỗ Skagen', '/images/products/ke-sach-5-tang-khung-thep-phoi-go-skagen-1.jpg', 1990000.00, 2, 3980000.00, '2026-11-23 21:03:51', '2026-11-23 21:03:51');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `content`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Giới thiệu về Nội Thất PhatKha', 'gioi-thieu', '<h2>Nội Thất PhatKha - Kiến Tạo Không Gian Sống Hiện Đại</h2><p>Chúng tôi cung cấp các sản phẩm nội thất phòng khách, phòng ngủ, phòng ăn và góc làm việc với chất liệu gỗ tự nhiên chuẩn xuất khẩu, bảo hành từ 24 đến 36 tháng.</p><p>Showroom: 120 Nguyễn Thị Minh Khai, Quận 3, TP.HCM.</p>', 1, '2026-11-30 21:03:54', '2026-11-30 21:03:54'),
(2, 'Chính sách đổi trả & Bảo hành', 'chinh-sach-doi-tra', '<h2>Chính sách đổi trả trong 7 ngày</h2><p>Khách hàng được hỗ trợ đổi trả miễn phí trong vòng 7 ngày nếu sản phẩm bị lỗi kỹ thuật từ nhà sản xuất, nứt vỡ do vận chuyển hoặc giao sai mẫu.</p><p>Bảo hành kết cấu khung gỗ 24 tháng, phụ kiện ray trượt và piston nâng hạ 36 tháng.</p>', 1, '2026-11-30 21:03:54', '2026-11-30 21:03:54'),
(3, 'Hướng dẫn mua hàng & Thanh toán', 'huong-dan-mua-hang', '<h2>Quy trình đặt hàng trực tuyến</h2><ol><li>Tìm kiếm và chọn sản phẩm nội thất phù hợp.</li><li>Kiểm tra tồn kho và thêm vào giỏ hàng.</li><li>Nhập thông tin giao nhận, áp dụng mã giảm giá (nếu có).</li><li>Chọn thanh toán COD, chuyển khoản ngân hàng hoặc ví điện tử.</li></ol>', 1, '2026-11-30 21:03:54', '2026-11-30 21:03:54'),
(4, 'Chính sách giao hàng & Lắp đặt', 'chinh-sach-giao-hang', '<h2>Giao hàng và lắp đặt tận nơi</h2><p>Miễn phí giao hàng và lắp đặt nội thành TP.HCM cho đơn hàng từ 5.000.000đ. Thời gian giao hàng từ 1 - 3 ngày làm việc.</p>', 1, '2026-11-30 21:03:54', '2026-11-30 21:03:54');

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
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `topic_id` bigint(20) UNSIGNED DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `topic_id`, `author_id`, `title`, `slug`, `thumbnail`, `excerpt`, `content`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '5 Kinh Nghiệm Chọn Sofa Góc Chữ L Chuẩn Cho Căn Hộ Chung Cư', '5-kinh-nghiem-chon-sofa-goc-chu-l-cho-chung-cu', '/images/posts/5-kinh-nghiem-chon-sofa-goc-chu-l-cho-chung-cu.jpg', 'Cách đo đạc diện tích phòng khách, chọn chất liệu vải nỉ hay da và kiểm tra khung gỗ sồi trước khi đặt mua.', '<p>Sofa chữ L là lựa chọn hàng đầu giúp tối ưu góc chết trong phòng khách chung cư. Trước khi mua, bạn cần đo chiều dài tường, chừa lối đi tối thiểu 75cm và kiểm tra thang máy khi vận chuyển.</p><p>Ngoài ra, nên ưu tiên đệm mút D40 có độ đàn hồi cao và vải nỉ chống thấm nếu nhà có trẻ nhỏ.</p>', 1, '2026-11-18 21:03:54', '2026-11-18 21:03:54', '2026-11-18 21:03:54'),
(2, 2, 1, 'Phong Cách Japandi 2026: Sự Giao Thoa Giữa Tối Giản Nhật Và Bắc Âu', 'phong-cach-japandi-2026-giao-thoa-nhat-bac-au', '/images/posts/phong-cach-japandi-2026-giao-thoa-nhat-bac-au.jpg', 'Tông gỗ sáng ấm áp kết hợp đường nét thanh mảnh đang trở thành xu hướng nội thất được yêu thích nhất.', '<p>Japandi kết hợp tính công năng gọn gàng của Scandinavian với sự tĩnh tại mộc mạc của Wabi-Sabi Nhật Bản. Các món đồ đặc trưng gồm sofa chân gỗ thấp, bàn trà tròn đá tự nhiên và đèn cây linen ánh sáng ấm.</p>', 1, '2026-11-22 21:03:54', '2026-11-22 21:03:54', '2026-11-22 21:03:54'),
(3, 1, 1, 'Cách Chọn Bàn Nâng Hạ & Ghế Công Thái Học Bảo Vệ Cột Sống', 'cach-chon-ban-nang-ha-va-ghe-cong-thai-hoc', '/images/posts/cach-chon-ban-nang-ha-va-ghe-cong-thai-hoc.jpg', 'Gợi ý thông số chiều cao bàn, độ tựa lưng lumbar và khoảng cách màn hình cho dân văn phòng làm việc tại nhà.', '<p>Ngồi liên tục nhiều giờ dễ gây đau mỏi thắt lưng và cổ vai gáy. Việc luân phiên đứng - ngồi mỗi 45 phút trên bàn nâng hạ Dual Motor kết hợp ghế lưới công thái học có tựa đầu 3D giúp giảm áp lực cột sống đáng kể.</p>', 1, '2026-11-25 21:03:54', '2026-11-25 21:03:54', '2026-11-25 21:03:54'),
(4, 3, 1, 'Hướng Dẫn Vệ Sinh Và Bảo Quản Nội Thất Gỗ Sồi Luôn Bền Đẹp', 'huong-dan-ve-sinh-noi-that-go-soi-ben-dep', '/images/posts/huong-dan-ve-sinh-noi-that-go-soi-ben-dep.jpg', 'Những lưu ý về độ ẩm, ánh nắng trực tiếp và dung dịch lau chùi an toàn cho bề mặt gỗ phủ PU.', '<p>Tránh đặt giường hoặc kệ tivi gỗ sồi sát cửa sổ nắng gắt trực tiếp trong thời gian dài. Chỉ cần dùng khăn microfiber ẩm vắt ráo để lau bụi định kỳ và dùng lót ly khi đặt đồ uống nóng lên mặt bàn.</p>', 1, '2026-11-27 21:03:54', '2026-11-27 21:03:54', '2026-11-27 21:03:54'),
(5, 2, 1, 'Gợi Ý Phối Màu Bàn Ăn Gỗ Cho Không Gian Bếp Ấm Cúng', 'goi-y-phoi-mau-ban-an-go-cho-khong-gian-bep', '/images/posts/goi-y-phoi-mau-ban-an-go-cho-khong-gian-bep.jpg', 'Chọn bàn ăn gỗ tự nhiên 4 ghế hay 6 ghế và cách kết hợp đèn thả trần tạo điểm nhấn.', '<p>Với gia đình 4-6 thành viên, bộ bàn ăn 1m6 gỗ cao su màu nâu óc chó phối cùng ghế nệm màu kem hoặc xám nhạt giúp không gian bếp vừa sạch sẽ vừa sang trọng.</p>', 1, '2026-11-29 21:03:54', '2026-11-29 21:03:54', '2026-11-29 21:03:54');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `sale_price` decimal(15,2) DEFAULT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `sold_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `sku`, `thumbnail`, `short_description`, `description`, `price`, `sale_price`, `stock`, `sold_count`, `is_featured`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 6, 1, 'Sofa Góc L Vải Nỉ Bắc Âu Oslo 2m6', 'sofa-goc-l-vai-ni-bac-au-oslo-2m6', 'SF-OSLO-260', '/images/products/sofa-goc-l-vai-ni-bac-au-oslo-2m6-1.jpg', 'Sofa góc chữ L khung gỗ sồi tự nhiên kết hợp nệm mút D40 bọc vải nỉ chống thấm.', 'Kích thước: D260 x R165 x C82 cm. Khung gỗ sồi Nga đã qua tẩm sấy chống mối mọt, chân gỗ tiện tròn thanh thoát. Nệm ngồi đàn hồi cao không xẹp lún, vỏ gối tựa có khóa kéo dễ tháo giặt.', 18500000.00, 15900000.00, 12, 48, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(2, 6, 1, 'Sofa Băng Da Bò Ý 3 Chỗ Milan', 'sofa-bang-da-bo-y-3-cho-milan', 'SF-MILAN-3S', '/images/products/sofa-bang-da-bo-y-3-cho-milan-1.jpg', 'Sofa băng 3 chỗ bọc da bò thật nhập khẩu, tay vịn bo tròn sang trọng.', 'Kích thước: D220 x R95 x C85 cm. Da bò tiếp xúc mềm mại thoáng khí, khung gỗ dầu kết hợp lò xo túi độc lập mang lại cảm giác êm ái tối đa.', 28900000.00, 25500000.00, 6, 22, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(3, 6, 3, 'Ghế Armchair Thư Giãn Gỗ Sồi Aarhus', 'ghe-armchair-thu-gian-go-soi-aarhus', 'AC-AARHUS-01', '/images/products/ghe-armchair-thu-gian-go-soi-aarhus-1.jpg', 'Ghế bành đọc sách phong cách Đan Mạch, khung gỗ sồi nguyên khối.', 'Kích thước: R68 x S75 x C78 cm. Độ ngả lưng 105 độ ôm sát cột sống, phù hợp đặt phòng khách hoặc góc ban công phòng ngủ.', 5400000.00, 4650000.00, 18, 65, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(4, 7, 2, 'Bàn Trà Tròn Mặt Đá Ceramic Chân Sắt', 'ban-tra-tron-mat-da-ceramic-chan-sat', 'BT-CER-80', '/images/products/ban-tra-tron-mat-da-ceramic-chan-sat-1.jpg', 'Mặt đá Ceramic vân mây chống trầy xước, chịu nhiệt tốt, chân thép sơn tĩnh điện.', 'Đường kính 80cm, cao 42cm. Chống ố cà phê, lau chùi dễ dàng. Thiết kế 2 tầng tiện lợi để sách báo và điều khiển tivi.', 3800000.00, 3190000.00, 25, 92, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(5, 7, 2, 'Kệ Tivi Gỗ Sồi Tự Nhiên Vienna 1m8', 'ke-tivi-go-soi-tu-nhien-vienna-1m8', 'KT-VIENNA-180', '/images/products/ke-tivi-go-soi-tu-nhien-vienna-1m8-1.jpg', 'Kệ tivi 1m8 với 2 ngăn kéo ray giảm chấn và khoang giữa rộng rãi.', 'Kích thước: D180 x R40 x C48 cm. Chất liệu gỗ cao su kết hợp veneer sồi đạt chuẩn CARB-P2 an toàn, mặt sau có lỗ đi dây gọn gàng.', 6900000.00, 5950000.00, 10, 37, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(6, 8, 2, 'Giường Ngủ Gỗ Sồi Tự Nhiên Vline 1m8x2m', 'giuong-ngu-go-soi-tu-nhien-vline-1m8x2m', 'GN-VLINE-180', '/images/products/giuong-ngu-go-soi-tu-nhien-vline-1m8x2m-1.jpg', 'Giường ngủ kích thước King 1m8x2m chắc chắn, đầu giường nghiêng êm khi tựa lưng.', 'Kích thước lọt lòng 180 x 200 cm. Thang giường thép hộp chịu lực đến 400kg, sơn PU 5 lớp giữ vân gỗ tự nhiên bền màu.', 11200000.00, 9490000.00, 9, 54, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(7, 8, 4, 'Giường Bọc Nỉ Đầu Giường Nệm Êm Cozy 1m6', 'giuong-boc-ni-dau-giuong-nem-em-cozy-1m6', 'GN-COZY-160', '/images/products/giuong-boc-ni-dau-giuong-nem-em-cozy-1m6-1.jpg', 'Giường Queen 1m6x2m bọc vải bố xám trung tính, có hộc kéo chứa đồ gầm giường.', 'Tối ưu diện tích cho căn hộ chung cư với 2 hộc kéo lớn dưới gầm giường để chăn ga gối mùa đông.', 9800000.00, NULL, 7, 19, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(8, 9, 5, 'Tủ Quần Áo 4 Cánh Kính Khung Nhôm Sang Trọng', 'tu-quan-ao-4-canh-kinh-khung-nhom-sang-trong', 'TQ-LUX-4D', '/images/products/tu-quan-ao-4-canh-kinh-khung-nhom-sang-trong-1.jpg', 'Tủ áo cao cấp rộng 1m8 với cánh kính cường lực màu trà và đèn LED cảm biến.', 'Kích thước: R180 x S60 x C220 cm. Thùng tủ MDF lõi xanh chống ẩm An Cường, bản lề giảm chấn Hafele.', 16800000.00, 14900000.00, 4, 15, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(9, 9, 4, 'Bàn Trang Điểm Kèm Gương Đèn LED Cảm Ứng', 'ban-trang-diem-kem-guong-den-led-cam-ung', 'BTD-LED-100', '/images/products/ban-trang-diem-kem-guong-den-led-cam-ung-1.jpg', 'Bàn trang điểm rộng 100cm, gương tròn LED 3 chế độ ánh sáng kèm đôn ngồi.', 'Gồm 2 ngăn kéo chia ô đựng mỹ phẩm, mặt bàn phủ Melamine chống trầy, tặng kèm ghế đôn bọc nhung.', 4200000.00, 3590000.00, 14, 41, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(10, 10, 2, 'Bộ Bàn Ăn 6 Ghế Gỗ Cao Su Tự Nhiên Dalat', 'bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat', 'BA-DALAT-6G', '/images/products/bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat-1.jpg', 'Bộ bàn ăn 1m6 gồm 1 bàn và 6 ghế nệm simili êm ái, tông màu nâu óc chó ấm cúng.', 'Kích thước bàn: D160 x R80 x C75 cm. Cạnh bàn bo tròn an toàn cho gia đình có trẻ nhỏ.', 12400000.00, 10500000.00, 11, 63, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(11, 11, 3, 'Ghế Ăn Gỗ Tần Bì Lưng Cong Wishbone', 'ghe-an-go-tan-bi-lung-cong-wishbone', 'GA-WISH-01', '/images/products/ghe-an-go-tan-bi-lung-cong-wishbone-1.jpg', 'Ghế ăn chữ Y biểu tượng Bắc Âu, mặt ngồi đan dây cói giấy bền bỉ.', 'Trọng lượng nhẹ 4.5kg nhưng chịu tải lên tới 130kg, phù hợp cả bàn ăn gia đình lẫn quán cafe.', 1850000.00, 1550000.00, 30, 120, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(12, 12, 6, 'Bàn Làm Việc Nâng Hạ Điện Thông Minh Dual Motor', 'ban-lam-viec-nang-ha-dien-thong-minh-dual-motor', 'BLV-SMART-140', '/images/products/ban-lam-viec-nang-ha-dien-thong-minh-dual-motor-1.jpg', 'Bàn nâng hạ 2 động cơ êm ái, nhớ 4 vị trí độ cao từ 65cm đến 128cm.', 'Mặt bàn gỗ tre ép 140x70 cm, cảm biến chống va chạm an toàn, tải trọng nâng 120kg.', 8900000.00, 7690000.00, 8, 34, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(13, 12, 3, 'Kệ Sách 5 Tầng Khung Thép Phối Gỗ Skagen', 'ke-sach-5-tang-khung-thep-phoi-go-skagen', 'KS-SKAGEN-5T', '/images/products/ke-sach-5-tang-khung-thep-phoi-go-skagen-1.jpg', 'Kệ trang trí và để sách 5 tầng phong cách Industrial, lắp ráp nhanh trong 15 phút.', 'Kích thước: R80 x S32 x C175 cm. Khung sắt hộp 20x20 sơn tĩnh điện mờ chống gỉ.', 2450000.00, 1990000.00, 2, 57, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(14, 13, 6, 'Ghế Công Thái Học Lưới Thoáng Khí AeroPro V2', 'ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2', 'GCTH-AERO-V2', '/images/products/ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2-1.jpg', 'Tựa lưng 2 mảnh tự động đỡ thắt lưng, kê tay 4D, ngả lưng 135 độ kèm gác chân.', 'Lưới Wintex Hàn Quốc đàn hồi cao không bí nóng, piston Class-4 đạt chuẩn BIFMA, chân hợp kim nhôm đúc.', 5600000.00, 4890000.00, 15, 84, 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL),
(15, 5, 4, 'Đèn Cây Đứng Chao Vải Chân Gỗ Sồi Minimal', 'den-cay-dung-chao-vai-chan-go-soi-minimal', 'DC-MINIMAL-01', '/images/products/den-cay-dung-chao-vai-chan-go-soi-minimal-1.jpg', 'Đèn cây đứng cao 1m55 ánh sáng vàng ấm 3000K, công tắc đạp chân tiện lợi.', 'Thân gỗ sồi tự nhiên kết hợp chao vải linen tản sáng dịu mắt cho phòng khách và phòng ngủ.', 1650000.00, 1290000.00, 0, 73, 0, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `alt_text`, `is_primary`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, '/images/products/sofa-goc-l-vai-ni-bac-au-oslo-2m6-1.jpg', 'Sofa Góc L Vải Nỉ Bắc Âu Oslo 2m6 - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(2, 1, '/images/products/sofa-goc-l-vai-ni-bac-au-oslo-2m6-2.jpg', 'Sofa Góc L Vải Nỉ Bắc Âu Oslo 2m6 - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(3, 1, '/images/products/sofa-goc-l-vai-ni-bac-au-oslo-2m6-3.jpg', 'Sofa Góc L Vải Nỉ Bắc Âu Oslo 2m6 - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(4, 2, '/images/products/sofa-bang-da-bo-y-3-cho-milan-1.jpg', 'Sofa Băng Da Bò Ý 3 Chỗ Milan - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(5, 2, '/images/products/sofa-bang-da-bo-y-3-cho-milan-2.jpg', 'Sofa Băng Da Bò Ý 3 Chỗ Milan - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(6, 2, '/images/products/sofa-bang-da-bo-y-3-cho-milan-3.jpg', 'Sofa Băng Da Bò Ý 3 Chỗ Milan - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(7, 3, '/images/products/ghe-armchair-thu-gian-go-soi-aarhus-1.jpg', 'Ghế Armchair Thư Giãn Gỗ Sồi Aarhus - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(8, 3, '/images/products/ghe-armchair-thu-gian-go-soi-aarhus-2.jpg', 'Ghế Armchair Thư Giãn Gỗ Sồi Aarhus - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(9, 3, '/images/products/ghe-armchair-thu-gian-go-soi-aarhus-3.jpg', 'Ghế Armchair Thư Giãn Gỗ Sồi Aarhus - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(10, 4, '/images/products/ban-tra-tron-mat-da-ceramic-chan-sat-1.jpg', 'Bàn Trà Tròn Mặt Đá Ceramic Chân Sắt - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(11, 4, '/images/products/ban-tra-tron-mat-da-ceramic-chan-sat-2.jpg', 'Bàn Trà Tròn Mặt Đá Ceramic Chân Sắt - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(12, 4, '/images/products/ban-tra-tron-mat-da-ceramic-chan-sat-3.jpg', 'Bàn Trà Tròn Mặt Đá Ceramic Chân Sắt - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(13, 5, '/images/products/ke-tivi-go-soi-tu-nhien-vienna-1m8-1.jpg', 'Kệ Tivi Gỗ Sồi Tự Nhiên Vienna 1m8 - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(14, 5, '/images/products/ke-tivi-go-soi-tu-nhien-vienna-1m8-2.jpg', 'Kệ Tivi Gỗ Sồi Tự Nhiên Vienna 1m8 - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(15, 5, '/images/products/ke-tivi-go-soi-tu-nhien-vienna-1m8-3.jpg', 'Kệ Tivi Gỗ Sồi Tự Nhiên Vienna 1m8 - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(16, 6, '/images/products/giuong-ngu-go-soi-tu-nhien-vline-1m8x2m-1.jpg', 'Giường Ngủ Gỗ Sồi Tự Nhiên Vline 1m8x2m - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(17, 6, '/images/products/giuong-ngu-go-soi-tu-nhien-vline-1m8x2m-2.jpg', 'Giường Ngủ Gỗ Sồi Tự Nhiên Vline 1m8x2m - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(18, 6, '/images/products/giuong-ngu-go-soi-tu-nhien-vline-1m8x2m-3.jpg', 'Giường Ngủ Gỗ Sồi Tự Nhiên Vline 1m8x2m - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(19, 7, '/images/products/giuong-boc-ni-dau-giuong-nem-em-cozy-1m6-1.jpg', 'Giường Bọc Nỉ Đầu Giường Nệm Êm Cozy 1m6 - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(20, 7, '/images/products/giuong-boc-ni-dau-giuong-nem-em-cozy-1m6-2.jpg', 'Giường Bọc Nỉ Đầu Giường Nệm Êm Cozy 1m6 - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(21, 7, '/images/products/giuong-boc-ni-dau-giuong-nem-em-cozy-1m6-3.jpg', 'Giường Bọc Nỉ Đầu Giường Nệm Êm Cozy 1m6 - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(22, 8, '/images/products/tu-quan-ao-4-canh-kinh-khung-nhom-sang-trong-1.jpg', 'Tủ Quần Áo 4 Cánh Kính Khung Nhôm Sang Trọng - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(23, 8, '/images/products/tu-quan-ao-4-canh-kinh-khung-nhom-sang-trong-2.jpg', 'Tủ Quần Áo 4 Cánh Kính Khung Nhôm Sang Trọng - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(24, 8, '/images/products/tu-quan-ao-4-canh-kinh-khung-nhom-sang-trong-3.jpg', 'Tủ Quần Áo 4 Cánh Kính Khung Nhôm Sang Trọng - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(25, 9, '/images/products/ban-trang-diem-kem-guong-den-led-cam-ung-1.jpg', 'Bàn Trang Điểm Kèm Gương Đèn LED Cảm Ứng - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(26, 9, '/images/products/ban-trang-diem-kem-guong-den-led-cam-ung-2.jpg', 'Bàn Trang Điểm Kèm Gương Đèn LED Cảm Ứng - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(27, 9, '/images/products/ban-trang-diem-kem-guong-den-led-cam-ung-3.jpg', 'Bàn Trang Điểm Kèm Gương Đèn LED Cảm Ứng - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(28, 10, '/images/products/bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat-1.jpg', 'Bộ Bàn Ăn 6 Ghế Gỗ Cao Su Tự Nhiên Dalat - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(29, 10, '/images/products/bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat-2.jpg', 'Bộ Bàn Ăn 6 Ghế Gỗ Cao Su Tự Nhiên Dalat - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(30, 10, '/images/products/bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat-3.jpg', 'Bộ Bàn Ăn 6 Ghế Gỗ Cao Su Tự Nhiên Dalat - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(31, 11, '/images/products/ghe-an-go-tan-bi-lung-cong-wishbone-1.jpg', 'Ghế Ăn Gỗ Tần Bì Lưng Cong Wishbone - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(32, 11, '/images/products/ghe-an-go-tan-bi-lung-cong-wishbone-2.jpg', 'Ghế Ăn Gỗ Tần Bì Lưng Cong Wishbone - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(33, 11, '/images/products/ghe-an-go-tan-bi-lung-cong-wishbone-3.jpg', 'Ghế Ăn Gỗ Tần Bì Lưng Cong Wishbone - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(34, 12, '/images/products/ban-lam-viec-nang-ha-dien-thong-minh-dual-motor-1.jpg', 'Bàn Làm Việc Nâng Hạ Điện Thông Minh Dual Motor - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(35, 12, '/images/products/ban-lam-viec-nang-ha-dien-thong-minh-dual-motor-2.jpg', 'Bàn Làm Việc Nâng Hạ Điện Thông Minh Dual Motor - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(36, 12, '/images/products/ban-lam-viec-nang-ha-dien-thong-minh-dual-motor-3.jpg', 'Bàn Làm Việc Nâng Hạ Điện Thông Minh Dual Motor - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(37, 13, '/images/products/ke-sach-5-tang-khung-thep-phoi-go-skagen-1.jpg', 'Kệ Sách 5 Tầng Khung Thép Phối Gỗ Skagen - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(38, 13, '/images/products/ke-sach-5-tang-khung-thep-phoi-go-skagen-2.jpg', 'Kệ Sách 5 Tầng Khung Thép Phối Gỗ Skagen - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(39, 13, '/images/products/ke-sach-5-tang-khung-thep-phoi-go-skagen-3.jpg', 'Kệ Sách 5 Tầng Khung Thép Phối Gỗ Skagen - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(40, 14, '/images/products/ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2-1.jpg', 'Ghế Công Thái Học Lưới Thoáng Khí AeroPro V2 - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(41, 14, '/images/products/ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2-2.jpg', 'Ghế Công Thái Học Lưới Thoáng Khí AeroPro V2 - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(42, 14, '/images/products/ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2-3.jpg', 'Ghế Công Thái Học Lưới Thoáng Khí AeroPro V2 - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(43, 15, '/images/products/den-cay-dung-chao-vai-chan-go-soi-minimal-1.jpg', 'Đèn Cây Đứng Chao Vải Chân Gỗ Sồi Minimal - Góc nhìn 1', 1, 1, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(44, 15, '/images/products/den-cay-dung-chao-vai-chan-go-soi-minimal-2.jpg', 'Đèn Cây Đứng Chao Vải Chân Gỗ Sồi Minimal - Góc nhìn 2', 0, 2, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(45, 15, '/images/products/den-cay-dung-chao-vai-chan-go-soi-minimal-3.jpg', 'Đèn Cây Đứng Chao Vải Chân Gỗ Sồi Minimal - Góc nhìn 3', 0, 3, '2026-11-30 21:03:47', '2026-11-30 21:03:47');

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

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `topics`
--

INSERT INTO `topics` (`id`, `name`, `slug`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Kinh nghiệm chọn nội thất', 'kinh-nghiem-chon-noi-that', 'Hướng dẫn chọn kích thước, chất liệu và bố trí đồ nội thất hợp lý.', 1, 1, '2026-11-30 21:03:54', '2026-11-30 21:03:54'),
(2, 'Xu hướng thiết kế 2026', 'xu-huong-thiet-ke-2026', 'Cập nhật phong cách Scandinavian, Japandi và tối giản hiện đại.', 2, 1, '2026-11-30 21:03:54', '2026-11-30 21:03:54'),
(3, 'Bảo quản & Chăm sóc gỗ', 'bao-quan-cham-soc-go', 'Mẹo vệ sinh sofa vải nỉ, da bò và giữ độ bền cho đồ gỗ tự nhiên.', 3, 1, '2026-11-30 21:03:54', '2026-11-30 21:03:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('member','admin') NOT NULL DEFAULT 'member',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `avatar`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên Nội Thất', 'admin@noithat.vn', '0901234567', '120 Nguyễn Thị Minh Khai, Quận 3, TP.HCM', NULL, '2026-11-30 21:03:46', '$2y$12$hDcWkvDrGhTkk6GoZFmTuu1NVHnj0f1aM1vhc731cU7T6H5M16U6W', 'admin', 1, NULL, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(2, 'Đặng Vũ Thành Phát', 'phat@noithat.vn', '0912345678', '45 Lê Văn Việt, TP. Thủ Đức, TP.HCM', NULL, '2026-11-30 21:03:47', '$2y$12$fQl6K3UOtmuTTZ8vWYnoEeaWqKYhuUfmCQfXuJ7Hs/q5Wt.mLwprm', 'member', 1, NULL, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(3, 'Lê Duy Kha', 'kha@noithat.vn', '0923456789', '88 Võ Văn Ngân, TP. Thủ Đức, TP.HCM', NULL, '2026-11-30 21:03:47', '$2y$12$IX1X/JV0Hxpl9eEGWfHMOuxMhO1p/LDHKunLynXWBEza3.Lbbw0dW', 'member', 1, NULL, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(4, 'Nguyễn Minh Anh', 'minhanh@gmail.com', '0934567890', '210 Hai Bà Trưng, Quận 1, TP.HCM', NULL, '2026-11-30 21:03:47', '$2y$12$SEOGiO8NxBxL64b0njzlcufsIyrVLtFKfjLfExGRNX6HWpqKFGPYG', 'member', 1, NULL, '2026-11-30 21:03:47', '2026-11-30 21:03:47'),
(5, 'Trần Hoàng Nam', 'hoangnam@gmail.com', '0945678901', '15 Phan Xích Long, Phú Nhuận, TP.HCM', NULL, '2026-11-30 21:03:47', '$2y$12$3xEQ09IDT0OJQ.rY4D/VxOmZZcBLEYbd0VZqQ1PWnhVA7kwkbI7fO', 'member', 1, NULL, '2026-11-30 21:03:47', '2026-11-30 21:03:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `banners_position_is_active_sort_order_index` (`position`,`is_active`,`sort_order`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`),
  ADD KEY `brands_is_active_index` (`is_active`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_coupon_id_foreign` (`coupon_id`),
  ADD KEY `carts_session_id_index` (`session_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cart_items_cart_id_product_id_unique` (`cart_id`,`product_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`),
  ADD KEY `categories_is_active_is_featured_sort_order_index` (`is_active`,`is_featured`,`sort_order`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_user_id_foreign` (`user_id`),
  ADD KEY `contacts_status_created_at_index` (`status`,`created_at`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`),
  ADD KEY `coupons_is_active_starts_at_ends_at_index` (`is_active`,`starts_at`,`ends_at`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`),
  ADD KEY `orders_coupon_id_foreign` (`coupon_id`),
  ADD KEY `orders_user_id_status_index` (`user_id`,`status`),
  ADD KEY `orders_status_index` (`status`),
  ADD KEY `orders_created_at_index` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_order_id_index` (`order_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`),
  ADD KEY `pages_is_active_index` (`is_active`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `posts_author_id_foreign` (`author_id`),
  ADD KEY `posts_topic_id_is_published_index` (`topic_id`,`is_published`),
  ADD KEY `posts_is_published_published_at_index` (`is_published`,`published_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_is_active_index` (`category_id`,`is_active`),
  ADD KEY `products_brand_id_is_active_index` (`brand_id`,`is_active`),
  ADD KEY `products_is_active_is_featured_index` (`is_active`,`is_featured`),
  ADD KEY `products_price_index` (`price`),
  ADD KEY `products_sale_price_index` (`sale_price`),
  ADD KEY `products_sold_count_index` (`sold_count`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_sort_order_index` (`product_id`,`sort_order`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `topics_slug_unique` (`slug`),
  ADD KEY `topics_is_active_sort_order_index` (`is_active`,`sort_order`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_is_active_index` (`role`,`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `topics`
--
ALTER TABLE `topics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `posts_topic_id_foreign` FOREIGN KEY (`topic_id`) REFERENCES `topics` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

