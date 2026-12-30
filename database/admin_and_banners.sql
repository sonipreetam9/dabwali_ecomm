-- ==========================================================
-- Admin Role + Default Admin Insert + Dynamic Home Banners
-- Run this in phpMyAdmin AFTER importing schema_and_seed.sql
-- ==========================================================

-- ----------------------------------------------------------
-- 1. Add is_admin column to users table (Skip if already added)
-- ----------------------------------------------------------
ALTER TABLE `users`
ADD COLUMN `is_admin` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=Admin, 0=Customer' AFTER `pincode`;

-- ----------------------------------------------------------
-- 2. Admin User INSERT Query
-- Email: admin@example.com | Password: password
-- ----------------------------------------------------------
INSERT INTO `users`
(`name`, `email`, `phone`, `address`, `city`, `pincode`, `is_admin`, `password`, `created_at`, `updated_at`)
VALUES
(
  'Super Admin',
  'admin@example.com',
  '9876543210',
  'Head Office, Main Grain Market Road',
  'Hisar',
  '125001',
  1,
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  NOW(),
  NOW()
)
ON DUPLICATE KEY UPDATE `is_admin` = 1;

-- ----------------------------------------------------------
-- 3. Create Home Banners Table
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `banners`;

CREATE TABLE `banners` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `badge_text` VARCHAR(120) NULL COMMENT 'Small top badge e.g. 100% Farm Fresh',
  `title` VARCHAR(200) NOT NULL,
  `subtitle` VARCHAR(500) NULL,
  `button_text` VARCHAR(80) NULL DEFAULT 'Shop Now',
  `button_link` VARCHAR(255) NULL DEFAULT '/products',
  `secondary_button_text` VARCHAR(80) NULL,
  `secondary_button_link` VARCHAR(255) NULL,
  `image` VARCHAR(255) NOT NULL,
  `bg_theme` ENUM('green', 'amber', 'earth', 'dark') NOT NULL DEFAULT 'green',
  `sort_order` INT NOT NULL DEFAULT 1,
  `status` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Hidden',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `banners_status_sort_index` (`status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 4. Insert 5 Sample Home Page Banners
-- ----------------------------------------------------------
INSERT INTO `banners`
(`badge_text`, `title`, `subtitle`, `button_text`, `button_link`, `secondary_button_text`, `secondary_button_link`, `image`, `bg_theme`, `sort_order`, `status`)
VALUES
(
  '100% Farm Fresh & Unadulterated',
  'Shudh Chakki Atta, Bajra & A2 Desi Ghee',
  'Freshly ground on order in 500 g, 1 kg, 2 kg, 5 kg & 1 ltr packs. Add to cart and confirm directly on WhatsApp.',
  'Shop Now',
  '/products',
  'Our Purity Promise',
  '/about',
  'https://placehold.co/640x420/F5EFE6/2E6F40?text=Pure+Atta+%26+Desi+Ghee',
  'green',
  1,
  1
),
(
  'Wood-Pressed Lakdi Ghani',
  'Kachi Ghani Mustard Oil & Pure Spices',
  'Zero chemicals, zero heat refining. Authentic aroma and traditional nutrition delivered right to your doorstep.',
  'Explore Oils & Ghee',
  '/products?unit=ltr',
  'Bulk Inquiry',
  '/contact',
  'https://placehold.co/640x420/FFF7E6/B8860B?text=Kachi+Ghani+Oil+%26+Spices',
  'amber',
  2,
  1
),
(
  'Vedic Bilona Process',
  'Pure A2 Gir Cow Desi Ghee (1 ltr Glass Jar)',
  'Hand-churned curd bilona ghee with rich danedar texture and traditional golden aroma.',
  'Buy Desi Ghee',
  '/category/pure-desi-ghee',
  'View All Packs',
  '/products',
  'https://placehold.co/640x420/FFF4E0/C97A16?text=A2+Bilona+Cow+Ghee',
  'earth',
  3,
  1
),
(
  'Winter & Daily Nutrition',
  'Fresh Stone-Ground Haryana Bajra Atta',
  'Milled in small weekly batches from clean sun-dried pearl millet grains in 1 kg & 2 kg packs.',
  'Shop Bajra Flour',
  '/category/millet-bajra-flour',
  'Contact Us',
  '/contact',
  'https://placehold.co/640x420/EEF5E6/55721B?text=Fresh+Desi+Bajra+Atta',
  'green',
  4,
  1
),
(
  'Monthly Kitchen Combo',
  'Bulk Order Discounts on 5 kg Atta & Oil Packs',
  'Order your full monthly ration directly on WhatsApp with fast home delivery across Haryana.',
  'Order on WhatsApp',
  '/products?unit=kg',
  'Contact Team',
  '/contact',
  'https://placehold.co/640x420/E8ECEA/162E1E?text=Monthly+Ration+Packs',
  'dark',
  5,
  1
);
