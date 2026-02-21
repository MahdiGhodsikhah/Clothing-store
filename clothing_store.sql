-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 16, 2026 at 09:04 AM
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
-- Database: `clothing_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `brands_name` varchar(100) NOT NULL,
  `brands_img` varchar(255) NOT NULL,
  `brands_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `brands_name`, `brands_img`, `brands_created_at`) VALUES
(1, 'adidas', 'image/Brands/adidas.jpg', '2026-02-14 08:51:41'),
(2, 'gucci', 'image/Brands/gucci.jpg', '2026-02-14 08:52:37'),
(3, 'louis_vuitton', 'image/Brands/louis_vuitton.jpg', '2026-02-14 08:53:12'),
(4, 'nike', 'image/Brands/nike.jpg', '2026-02-14 08:53:26'),
(5, 'puma', 'image/Brands/puma.jpg', '2026-02-14 08:53:36'),
(6, 'zara', 'image/Brands/zara.jpg', '2026-02-14 08:53:49');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `category_img` varchar(255) NOT NULL,
  `category_button` varchar(100) NOT NULL,
  `category_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `category_img`, `category_button`, `category_created_at`) VALUES
(1, 'لباس‌های مردانه شیک', 'image/Category/show1.jpg', 'خرید کنید', '2026-02-14 08:58:42'),
(2, 'پوشاک زنانه ترند', 'image/Category/show2.jpg', 'خرید کنید', '2026-02-14 08:59:15'),
(3, 'اکسسوری‌های خاص', 'image/Category/show3.jpg', 'خرید کنید', '2026-02-14 08:59:32');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `text` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `text`, `image`, `created_at`) VALUES
(1, 2, 'این محصول رو من خریداری کردم و واقعا ازش راضی هستم', 'image/commentimage/cmt_2_1771093285.jpg', '2026-02-14 18:21:25'),
(2, 1, 'لطفا این محصول رو موجود کنید', 'image/commentimage/cmt_1_1771153706.png', '2026-02-15 11:08:26');

-- --------------------------------------------------------

--
-- Table structure for table `comment_likes`
--

CREATE TABLE `comment_likes` (
  `id` int(11) NOT NULL,
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comment_likes`
--

INSERT INTO `comment_likes` (`id`, `comment_id`, `user_id`, `created_at`) VALUES
(1, 1, 2, '2026-02-14 18:22:15');

-- --------------------------------------------------------

--
-- Table structure for table `comment_replies`
--

CREATE TABLE `comment_replies` (
  `id` int(11) NOT NULL,
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `news_name` varchar(100) NOT NULL,
  `news_img` varchar(255) NOT NULL,
  `news_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `news_name`, `news_img`, `news_created_at`) VALUES
(1, 'ترندهای پوشاک پاییز و زمستان', 'image/News/Blog-img1.webp', '2026-02-14 08:55:13'),
(2, 'چگونه استایل روزمره شیک داشته باشیم؟', 'image/News/Blog-img2.webp', '2026-02-14 08:55:48'),
(3, 'راهنمای انتخاب لباس مناسب فرم بدن', 'image/News/Blog-img3.webp', '2026-02-14 08:57:00');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `offers_name` varchar(100) NOT NULL,
  `offers_img` varchar(255) NOT NULL,
  `offers_subtitle` varchar(100) NOT NULL,
  `offers_description` varchar(255) NOT NULL,
  `offers_button` varchar(100) NOT NULL,
  `offers_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `offers_name`, `offers_img`, `offers_subtitle`, `offers_description`, `offers_button`, `offers_created_at`) VALUES
(1, 'پیشنهاد ویژه ما', 'image/Offers/offer2.png', 'تا ۵۰٪ تخفیف روی پوشاک فصل', 'جدیدترین کالکشن پوشاک زنانه و مردانه با تخفیف‌های استثنایی در اختیار شماست. کیفیت پارچه عالی، طراحی مدرن و قیمت مناسب را همزمان تجربه کنید. تمام محصولات دارای ضمانت کیفیت و امکان بازگشت کالا می‌باشند.', 'مشاوره استایل', '2026-02-14 12:31:29');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `products_name` varchar(100) NOT NULL,
  `products_img` varchar(255) NOT NULL,
  `products_price` int(11) DEFAULT NULL,
  `products_detail` varchar(255) NOT NULL,
  `products_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `products_discount_percent` int(11) DEFAULT 0,
  `products_discount_end` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `products_name`, `products_img`, `products_price`, `products_detail`, `products_created_at`, `products_discount_percent`, `products_discount_end`) VALUES
(2, 'هودی', 'image/Products/service-2.jpg', 1950000, 'هودی گرم و نرم با کاپشن دار، جنس دورس سه نخ داخل کرک‌دار، جیب کانگورویی بزرگ، آستین‌های Rib‌دار. ایده‌آل برای روزهای خنک پاییزی و زمستانی.', '2026-02-14 10:51:26', 0, NULL),
(3, 'کت و شلوار', 'image/Products/service-3.jpg', 4500000, 'ست رسمی کت و شلوار مردانه دو دکمه، پارچه فاستونی مرغوب ایتالیایی، دوخت دست‌ساز، فیت slim-fit مدرن. مناسب مجالس رسمی، جلسات کاری و عروسی.', '2026-02-14 10:51:26', 0, NULL),
(4, 'مانتو', 'image/Products/service-4.jpg', 2800000, 'مانتو بلند مجلسی با قد تا زیر زانو، پارچه کرپ مرغوب، آستین‌های کمی گشاد، یقه ایستاده شیک. مناسب مهمانی و استفاده روزمره رسمی.', '2026-02-14 10:51:26', 0, NULL),
(5, 'پیراهن زنانه', 'image/Products/service-5.jpg', 2350000, 'پیراهن آزاد و راحت زنانه با طرح گل‌دار ظریف، جنس حریر لخت و خنک، آستین سه‌ربع، یقه هفت. مناسب بهار و تابستان و استایل روزمره شیک.', '2026-02-14 10:51:26', 0, NULL),
(6, 'کاپشن', 'image/Products/service-6.jpg', 3900000, 'کاپشن ضدآب مردانه با کلاه قابل جدا شدن، آستر گرم پشمی، جیب‌های زیپ‌دار متعدد، زیپ YKK باکیفیت. مناسب فصل سرد و بارانی.', '2026-02-14 10:51:26', 0, NULL),
(7, 'شلوار جین', 'image/Products/service-7.jpg', 1750000, 'شلوار جین اسکینی مردانه با کشسانی مناسب، پارچه دنیم ژاپنی با کیفیت بالا، دوخت محکم، رنگ ثابت. فیت عالی روی بدن و راحتی طولانی‌مدت.', '2026-02-14 10:51:26', 0, NULL),
(8, 'اکسسوری', 'image/Products/service-8.jpg', 450000, 'ست اکسسوری شامل کمربند چرم طبیعی + ساعت مچی کلاسیک + عینک آفتابی UV400. طراحی مینیمال و شیک، مناسب استایل روزمره و رسمی.', '2026-02-14 10:51:26', 0, NULL),
(10, 'تیشرت', 'image/Products/product_1771160522.jpg', 2000000, '', '2026-02-15 13:02:02', 10, '2026-02-24 11:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `slider_name` varchar(100) NOT NULL,
  `slider_img` varchar(255) NOT NULL,
  `slider_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `slider_name`, `slider_img`, `slider_created_at`) VALUES
(1, 'slider1', 'image/Slider/slider1.jpg', '2026-02-14 09:31:03'),
(2, 'slider2', 'image/Slider/slider2.jpg', '2026-02-14 10:03:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `image`, `role`, `status`, `created_at`) VALUES
(1, 'مهدی', 'mahdi', 'mahdi@gmail.com', '123', 'image/Userimage/mahdi.jpg', 'admin', 1, '2026-02-14 12:41:38'),
(2, 'علی', 'ali', 'ali@gmail.com', '1234', 'image/Userimage/user_ali_1771073345.jpg', 'user', 1, '2026-02-14 12:49:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comment_likes`
--
ALTER TABLE `comment_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_like` (`comment_id`,`user_id`);

--
-- Indexes for table `comment_replies`
--
ALTER TABLE `comment_replies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `comment_likes`
--
ALTER TABLE `comment_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `comment_replies`
--
ALTER TABLE `comment_replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
