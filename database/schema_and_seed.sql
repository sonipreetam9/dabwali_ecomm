-- ==========================================================
-- Laravel 10 Organic / Desi Grocery E-Commerce Database Schema
-- Products: Atta, Bajra, Desi Ghee, Mustard Oil, Spices, etc.
-- Supports Weight & Packing Units (g, kg, ml, ltr, pcs)
-- ==========================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `contact_inquiries`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------
-- 1. Users Table
-- ----------------------------------------------------------
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `address` TEXT NULL,
  `city` VARCHAR(100) NULL,
  `pincode` VARCHAR(15) NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 2. Categories Table
-- ----------------------------------------------------------
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `image` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 3. Products Table (with Weight Value & Packing Unit)
-- ----------------------------------------------------------
CREATE TABLE `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `sku` VARCHAR(60) NULL,
  `short_description` VARCHAR(500) NULL,
  `description` LONGTEXT NULL,
  `weight_value` DECIMAL(10,2) NOT NULL COMMENT 'Numeric weight/volume e.g. 1, 2, 5, 500',
  `weight_unit` ENUM('g', 'kg', 'ml', 'ltr', 'pcs') NOT NULL DEFAULT 'kg' COMMENT 'Packing unit',
  `packing_label` VARCHAR(50) NOT NULL COMMENT 'Display label e.g. 5 kg, 500 g, 1 ltr',
  `mrp_price` DECIMAL(10,2) NOT NULL,
  `sale_price` DECIMAL(10,2) NOT NULL,
  `stock_qty` INT NOT NULL DEFAULT 50,
  `thumbnail` VARCHAR(255) NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_index` (`category_id`),
  KEY `products_weight_unit_index` (`weight_unit`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 4. Product Images Table (Multiple Images for Slider)
-- ----------------------------------------------------------
CREATE TABLE `product_images` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(200) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_index` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 5. Carts Table (Logged-in User Cart Items)
-- ----------------------------------------------------------
CREATE TABLE `carts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_product_unique` (`user_id`, `product_id`),
  KEY `carts_product_id_index` (`product_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 6. Contact Inquiries Table
-- ----------------------------------------------------------
CREATE TABLE `contact_inquiries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `subject` VARCHAR(200) NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================================
-- FAKE / SAMPLE DATA INSERTS (5+ Records Per Table)
-- Default Demo Login Password for all users: "password"
-- ==========================================================

-- 1. Insert 5 Users (password hash = 'password')
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `city`, `pincode`, `password`) VALUES
(1, 'Rajesh Sharma', 'rajesh@example.com', '9876543210', 'House No. 45, Sector 14, Main Market Road', 'Hisar', '125001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(2, 'Sunita Verma', 'sunita@example.com', '9812345678', 'Plot 12, Barnala Road, Near Grain Market', 'Sirsa', '125055', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(3, 'Amit Kumar', 'amit@example.com', '9729011223', 'Street 4, Model Town, Near Park', 'Karnal', '132001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(4, 'Pooja Rani', 'pooja@example.com', '9991122334', 'Ward No. 8, Civil Lines, Main Chowk', 'Kaithal', '136027', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(5, 'Vikram Singh', 'vikram@example.com', '9416099887', 'Flat 204, Green Valley Apartments', 'Rohtak', '124001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- 2. Insert 5 Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `description`, `status`) VALUES
(1, 'Chakki Fresh Atta', 'chakki-fresh-atta', 'https://placehold.co/600x450/2E6F40/FFFFFF?text=Chakki+Atta', 'Stone-ground MP Sharbati and organic whole wheat flour.', 1),
(2, 'Millet & Bajra Flour', 'millet-bajra-flour', 'https://placehold.co/600x450/6B8E23/FFFFFF?text=Bajra+%26+Millets', 'Freshly milled Bajra, Jowar, and Makki flour from local farms.', 1),
(3, 'Pure Desi Ghee', 'pure-desi-ghee', 'https://placehold.co/600x450/D9822B/FFFFFF?text=A2+Desi+Ghee', 'Traditional Bilona method A2 Cow and Buffalo Desi Ghee.', 1),
(4, 'Cold-Pressed Oils', 'cold-pressed-oils', 'https://placehold.co/600x450/B8860B/FFFFFF?text=Kachi+Ghani+Oil', 'Wood-pressed Kachi Ghani Mustard, Groundnut, and Sesame oils.', 1),
(5, 'Organic Pulses & Spices', 'organic-pulses-spices', 'https://placehold.co/600x450/8B4513/FFFFFF?text=Pulses+%26+Spices', 'Unpolished dals, haldi, dhaniya, and hand-pounded spices.', 1);

-- 3. Insert 5 Products (Covering kg, g, ltr, ml packing units)
INSERT INTO `products`
(`id`, `category_id`, `name`, `slug`, `sku`, `short_description`, `description`, `weight_value`, `weight_unit`, `packing_label`, `mrp_price`, `sale_price`, `stock_qty`, `thumbnail`, `is_featured`, `status`) VALUES
(1, 1, 'MP Sharbati Chakki Fresh Atta', 'mp-sharbati-chakki-fresh-atta-5kg', 'ATT-5KG-01',
 '100% pure stone-ground MP Sharbati wheat flour for soft rotis.',
 'Freshly milled on slow-speed stone chakki to lock natural fibre, sweetness, and nutrients. Zero maida and zero preservatives. Ideal for daily soft chapatis and parathas.',
 5.00, 'kg', '5 kg', 340.00, 295.00, 80,
 'https://placehold.co/700x700/2E6F40/FFFFFF?text=Sharbati+Atta+5+kg', 1, 1),

(2, 2, 'Desi Bajra Atta (Fresh Stone Ground)', 'desi-bajra-atta-2kg', 'BAJ-2KG-02',
 'Farm-fresh pearl millet flour rich in iron and natural fibre.',
 'Prepared from clean, sun-dried Haryana Bajra grains. Ground in small batches for authentic earthy aroma and maximum freshness.',
 2.00, 'kg', '2 kg', 180.00, 145.00, 65,
 'https://placehold.co/700x700/6B8E23/FFFFFF?text=Desi+Bajra+2+kg', 1, 1),

(3, 3, 'A2 Bilona Cow Desi Ghee', 'a2-bilona-cow-desi-ghee-1ltr', 'GHE-1L-03',
 'Hand-churned curd bilona A2 Gir Cow Desi Ghee in glass jar.',
 'Made using the Vedic bilona process from curd of grass-fed indigenous A2 cows. Rich danedar texture, golden colour, and pure traditional aroma.',
 1.00, 'ltr', '1 ltr', 1650.00, 1490.00, 40,
 'https://placehold.co/700x700/D9822B/FFFFFF?text=A2+Desi+Ghee+1+ltr', 1, 1),

(4, 4, 'Wood-Pressed Kachi Ghani Mustard Oil', 'wood-pressed-kachi-ghani-mustard-oil-1ltr', 'OIL-1L-04',
 'Cold-pressed black mustard oil with strong natural pungency.',
 'Extracted using traditional lakdi ghani without heat or chemicals. Naturally rich in Omega-3 and antioxidants—perfect for tadka, pickles, and everyday Indian cooking.',
 1.00, 'ltr', '1 ltr', 280.00, 240.00, 95,
 'https://placehold.co/700x700/B8860B/FFFFFF?text=Mustard+Oil+1+ltr', 1, 1),

(5, 5, 'Organic Haldi Powder (High Curcumin)', 'organic-haldi-powder-500g', 'SPC-500G-05',
 'Sun-dried Salem turmeric powder with rich colour and aroma.',
 'Single-origin turmeric roots cleaned, sun-dried, and cold-ground to preserve natural oils and curcumin content. No artificial colours or fillers.',
 500.00, 'g', '500 g', 220.00, 185.00, 120,
 'https://placehold.co/700x700/C97A16/FFFFFF?text=Organic+Haldi+500+g', 1, 1);

-- 4. Insert Product Images (3 images per product = 15 rows for multi-image slider)
INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`) VALUES
(1, 1, 'https://placehold.co/800x800/2E6F40/FFFFFF?text=Sharbati+Atta+5+kg+Front', 'MP Sharbati Atta 5 kg Front Pack', 1, 1),
(2, 1, 'https://placehold.co/800x800/3D8B52/FFFFFF?text=Chakki+Grinding+Texture', 'Stone Ground Flour Texture', 2, 0),
(3, 1, 'https://placehold.co/800x800/245732/FFFFFF?text=Nutrition+Info+5+kg', 'Nutrition & Packing Details', 3, 0),

(4, 2, 'https://placehold.co/800x800/6B8E23/FFFFFF?text=Desi+Bajra+2+kg+Front', 'Desi Bajra Atta 2 kg Pack', 1, 1),
(5, 2, 'https://placehold.co/800x800/7DA32C/FFFFFF?text=Fresh+Bajra+Grains', 'Cleaned Haryana Bajra Grains', 2, 0),
(6, 2, 'https://placehold.co/800x800/55721B/FFFFFF?text=Bajra+Roti+Ready', 'Fresh Bajra Flour Closeup', 3, 0),

(7, 3, 'https://placehold.co/800x800/D9822B/FFFFFF?text=A2+Desi+Ghee+1+ltr+Jar', 'A2 Bilona Cow Ghee 1 ltr Glass Jar', 1, 1),
(8, 3, 'https://placehold.co/800x800/E59A3E/FFFFFF?text=Danedar+Golden+Ghee', 'Pure Danedar Texture', 2, 0),
(9, 3, 'https://placehold.co/800x800/B86B1F/FFFFFF?text=Vedic+Bilona+Process', 'Traditional Bilona Churning', 3, 0),

(10, 4, 'https://placehold.co/800x800/B8860B/FFFFFF?text=Mustard+Oil+1+ltr+Bottle', 'Kachi Ghani Mustard Oil 1 ltr', 1, 1),
(11, 4, 'https://placehold.co/800x800/CFA025/FFFFFF?text=Wood+Pressed+Lakdi+Ghani', 'Wood Pressed Purity', 2, 0),
(12, 4, 'https://placehold.co/800x800/946B07/FFFFFF?text=Pure+Mustard+Seeds', 'Selected Black Mustard Seeds', 3, 0),

(13, 5, 'https://placehold.co/800x800/C97A16/FFFFFF?text=Organic+Haldi+500+g', 'Organic Haldi Powder 500 g', 1, 1),
(14, 5, 'https://placehold.co/800x800/DE932D/FFFFFF?text=High+Curcumin+Turmeric', 'Natural Golden Turmeric', 2, 0),
(15, 5, 'https://placehold.co/800x800/A36110/FFFFFF?text=Farm+Direct+Spices', 'Zip-Lock Fresh Pack', 3, 0);

-- 5. Insert 5 Cart Items (Sample cart data for testing)
INSERT INTO `carts` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(1, 1, 1, 2),
(2, 1, 3, 1),
(3, 2, 2, 3),
(4, 3, 4, 2),
(5, 4, 5, 1);

-- 6. Insert 5 Contact Inquiries
INSERT INTO `contact_inquiries` (`id`, `name`, `email`, `phone`, `subject`, `message`) VALUES
(1, 'Ramesh Gupta', 'ramesh@example.com', '9811223344', 'Bulk Atta Order', 'Please share wholesale price for 20 bags of 5 kg Sharbati Atta.'),
(2, 'Anita Joshi', 'anita@example.com', '9876112233', 'Desi Ghee Lab Report', 'Is your A2 Bilona Desi Ghee lab tested? I want to order 2 ltr.'),
(3, 'Manoj Yadav', 'manoj@example.com', '9728445566', 'Delivery in Hisar', 'Do you offer same-day home delivery in Sector 15 Hisar?'),
(4, 'Kavita Devi', 'kavita@example.com', '9992334455', 'Mustard Oil Tin', 'Do you also sell 5 ltr jar of Kachi Ghani Mustard Oil?'),
(5, 'Sandeep Malik', 'sandeep@example.com', '9416223311', 'Bajra Flour Freshness', 'When is the fresh batch of Bajra Atta milled every week?');
