-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2026 at 08:30 AM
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
-- Database: `boss_web_home`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$Z1b8/NNIQh2lsvdwZDSChuEcrLDwQ6fLZyamX0A3XETK79nwPUVlG', '2026-04-29 05:33:00');

-- --------------------------------------------------------

--
-- Table structure for table `cms_content`
--

CREATE TABLE `cms_content` (
  `id` int(10) UNSIGNED NOT NULL,
  `module` varchar(64) NOT NULL,
  `title` varchar(500) NOT NULL DEFAULT '',
  `subtitle` varchar(500) NOT NULL DEFAULT '',
  `excerpt` text DEFAULT NULL,
  `body` longtext DEFAULT NULL,
  `media_type` enum('none','image','video') NOT NULL DEFAULT 'image',
  `image_path` varchar(512) DEFAULT NULL,
  `mobile_image_path` varchar(512) DEFAULT NULL,
  `video_url` varchar(1024) DEFAULT NULL,
  `tag` varchar(160) DEFAULT NULL,
  `link_url` varchar(1024) DEFAULT NULL,
  `year_label` varchar(64) DEFAULT NULL,
  `published_on` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_content`
--

INSERT INTO `cms_content` (`id`, `module`, `title`, `subtitle`, `excerpt`, `body`, `media_type`, `image_path`, `mobile_image_path`, `video_url`, `tag`, `link_url`, `year_label`, `published_on`, `is_featured`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'featured_initiatives', 'Infrastructure Development Projects', '', 'Overseeing major road and transport improvements in Chennai Central constituency', 'Overseeing major road and transport improvements in Chennai Central constituency', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 1, '2026-05-04 10:18:56', '2026-05-04 10:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(64) DEFAULT NULL,
  `query_type` varchar(120) DEFAULT NULL,
  `ward` varchar(120) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied','archived') NOT NULL DEFAULT 'new',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(120) NOT NULL,
  `setting_value` longtext NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'site', '{\"site_title\":\"Thiru. Dayanidhi Maran\",\"tagline\":\"Member of Parliament, Central Chennai\",\"nav_button_text\":\"Stay Updated\",\"nav_button_link\":\"#news\",\"footer_text\":\"Official website for constituency updates, speeches, initiatives, and public service information.\",\"copyright\":\"© 2026 Thiru. Dayanidhi Maran. All rights reserved.\"}', '2026-04-29 05:33:00'),
(2, 'hero', '{\"eyebrow\":\"Member of Parliament · Central Chennai\",\"title\":\"Together We Rise\",\"highlight\":\"Together We Lead\",\"description\":\"A dynamic public website where every homepage section and image can be updated by the admin team.\",\"button_text\":\"View Initiatives\",\"button_link\":\"#initiatives\",\"hero_image\":\"\",\"gallery_1\":\"\",\"gallery_2\":\"\",\"gallery_3\":\"\",\"gallery_4\":\"\"}', '2026-04-29 05:33:00'),
(3, 'stats', '[{\"value\":\"20+\",\"label\":\"Years of Service\"},{\"value\":\"2400 Cr+\",\"label\":\"Infrastructure Investment\"},{\"value\":\"300+\",\"label\":\"Projects Delivered\"},{\"value\":\"2x\",\"label\":\"Union Minister\"}]', '2026-04-29 05:33:00'),
(4, 'about', '{\"eyebrow\":\"About Dayanidhi Maran\",\"title\":\"A Record of Public Service\",\"quote\":\"Public service is a calling that must reach people in every street, ward, and neighborhood.\",\"paragraph_1\":\"This PHP version is powered by MySQL so the content can be updated from an admin page instead of editing HTML manually.\",\"paragraph_2\":\"The admin team can now manage homepage text, card entries, and uploaded images from one place.\",\"image\":\"\"}', '2026-04-29 05:33:00'),
(5, 'initiatives', '[{\"tag\":\"Infrastructure\",\"title\":\"Infrastructure Development Projects\",\"description\":\"Road, transit, drainage, and urban renewal projects across Central Chennai.\",\"date\":\"2026-06-29\",\"link\":\"#\",\"image\":\"\"},{\"tag\":\"Healthcare\",\"title\":\"Healthcare Initiatives\",\"description\":\"Improving hospitals, camps, and primary healthcare accessibility.\",\"date\":\"2026-06-20\",\"link\":\"#\",\"image\":\"\"},{\"tag\":\"Education\",\"title\":\"Education and Skill Development\",\"description\":\"Training centers, digital access, and youth-focused learning programs.\",\"date\":\"2026-06-10\",\"link\":\"#\",\"image\":\"\"}]', '2026-04-29 05:33:00'),
(6, 'news', '[{\"source\":\"The Hindu\",\"title\":\"Maran pushes for large-scale constituency development reforms.\",\"date\":\"2026-03-14\",\"link\":\"#\"},{\"source\":\"NDTV\",\"title\":\"Digital policy and local governance remain core talking points.\",\"date\":\"2026-03-10\",\"link\":\"#\"},{\"source\":\"Indian Express\",\"title\":\"Central Chennai projects continue to gather public attention.\",\"date\":\"2026-03-05\",\"link\":\"#\"},{\"source\":\"Times of India\",\"title\":\"Youth welfare and sports support gain momentum in the constituency.\",\"date\":\"2026-02-26\",\"link\":\"#\"}]', '2026-04-29 05:33:00'),
(7, 'speeches', '[{\"tag\":\"Parliament\",\"title\":\"Budget Session 2026 - Urban Development\",\"description\":\"Speech focused on infrastructure, public services, and urban planning.\",\"date\":\"2026-02-01\",\"link\":\"#\",\"image\":\"\"},{\"tag\":\"Parliament\",\"title\":\"Discussion on Digital Infrastructure\",\"description\":\"Advocating technology access and digital growth for local communities.\",\"date\":\"2026-01-26\",\"link\":\"#\",\"image\":\"\"},{\"tag\":\"Sports\",\"title\":\"Question Hour - Youth and Sports\",\"description\":\"Promoting sports access and youth opportunities in Chennai Central.\",\"date\":\"2026-01-22\",\"link\":\"#\",\"image\":\"\"}]', '2026-04-29 05:33:00'),
(8, 'press', '[{\"title\":\"New Metro Extension Proposal Submitted\",\"date\":\"2026-02-03\",\"link\":\"#\"},{\"title\":\"Healthcare Allocation for Chennai Central Announced\",\"date\":\"2026-01-30\",\"link\":\"#\"},{\"title\":\"Community Outreach Program Launched\",\"date\":\"2026-01-26\",\"link\":\"#\"},{\"title\":\"Ward-Level Grievance Meeting Expanded\",\"date\":\"2026-01-18\",\"link\":\"#\"},{\"title\":\"Education Support Drive Begins This Month\",\"date\":\"2026-01-10\",\"link\":\"#\"}]', '2026-04-29 05:33:00'),
(9, 'testimonials', '[{\"name\":\"Lakshmi Sundaram\",\"location\":\"Villivakkam\",\"quote\":\"The flyover changed our daily commute completely.\",\"image\":\"\"},{\"name\":\"Rajesh Kumar\",\"location\":\"Anna Nagar\",\"quote\":\"Local improvements gave our community fresh energy.\",\"image\":\"\"},{\"name\":\"Fatima Begum\",\"location\":\"Egmore\",\"quote\":\"Healthcare access improved in a meaningful way.\",\"image\":\"\"}]', '2026-04-29 05:33:00'),
(10, 'contact', '{\"heading\":\"Let\'s Talk\",\"description\":\"Use the contact form for public grievances, suggestions, media requests, or constituency support.\",\"email\":\"office@example.com\",\"phone\":\"+91 00000 00000\",\"office_address\":\"Central Chennai Office, Chennai, Tamil Nadu\",\"office_hours\":\"Monday to Saturday, 9 AM to 5 PM\"}', '2026-04-29 05:33:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cms_content`
--
ALTER TABLE `cms_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module_sort` (`module`,`is_active`,`sort_order`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status_created` (`status`,`created_at`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

-- --------------------------------------------------------

--
-- Table structure for table `seo_global`
--

CREATE TABLE `seo_global` (
  `id` int(11) NOT NULL,
  `site_title` varchar(255) DEFAULT NULL,
  `site_tagline` varchar(512) DEFAULT NULL,
  `google_site_verification` varchar(255) DEFAULT NULL,
  `bing_webmaster` varchar(255) DEFAULT NULL,
  `yandex_webmaster` varchar(255) DEFAULT NULL,
  `google_analytics_id` varchar(255) DEFAULT NULL,
  `google_tag_manager` varchar(255) DEFAULT NULL,
  `facebook_pixel` varchar(255) DEFAULT NULL,
  `global_canonical_url` varchar(1024) DEFAULT NULL,
  `social_image` varchar(1024) DEFAULT NULL,
  `facebook_app_id` varchar(255) DEFAULT NULL,
  `twitter_site` varchar(255) DEFAULT NULL,
  `twitter_creator` varchar(255) DEFAULT NULL,
  `site_keywords` text DEFAULT NULL,
  `robots_txt` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seo_global`
--

INSERT INTO `seo_global` (`id`, `site_title`, `site_tagline`, `google_site_verification`, `bing_webmaster`, `yandex_webmaster`, `google_analytics_id`, `google_tag_manager`, `facebook_pixel`, `global_canonical_url`, `social_image`, `facebook_app_id`, `twitter_site`, `twitter_creator`, `site_keywords`, `robots_txt`) VALUES
(1, 'Thiru. Dayanidhi Maran - MP', 'Member of Parliament, Central Chennai', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `seo_pages`
--

CREATE TABLE `seo_pages` (
  `id` int(11) NOT NULL,
  `page_slug` varchar(120) NOT NULL,
  `page_name` varchar(255) NOT NULL,
  `title_tag` varchar(60) DEFAULT NULL,
  `meta_description` varchar(160) DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `robots` varchar(255) DEFAULT 'index, follow',
  `sitemap_indexing` tinyint(1) NOT NULL DEFAULT 1,
  `page_canonical_url` varchar(1024) DEFAULT NULL,
  `og_title` varchar(60) DEFAULT NULL,
  `og_description` varchar(160) DEFAULT NULL,
  `og_image_url` varchar(1024) DEFAULT NULL,
  `og_type` varchar(50) DEFAULT 'website',
  `twitter_card` varchar(50) DEFAULT 'summary_large_image',
  `twitter_title` varchar(60) DEFAULT NULL,
  `twitter_description` varchar(160) DEFAULT NULL,
  `twitter_image` varchar(1024) DEFAULT NULL,
  `search_title` varchar(60) DEFAULT NULL,
  `search_description` varchar(160) DEFAULT NULL,
  `search_image_url` varchar(1024) DEFAULT NULL,
  `jsonld_schema` text DEFAULT NULL,
  `focus_keyphrase` varchar(255) DEFAULT NULL,
  `secondary_keywords` text DEFAULT NULL,
  `seo_score` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seo_pages`
--

INSERT INTO `seo_pages` (`id`, `page_slug`, `page_name`, `title_tag`, `meta_description`, `meta_keywords`, `robots`, `sitemap_indexing`, `page_canonical_url`, `og_title`, `og_description`, `og_image_url`, `og_type`, `twitter_card`, `twitter_title`, `twitter_description`, `twitter_image`, `search_title`, `search_description`, `search_image_url`, `jsonld_schema`, `focus_keyphrase`, `secondary_keywords`, `seo_score`) VALUES
(1, 'index', 'Home', NULL, NULL, NULL, 'index, follow', 1, NULL, NULL, NULL, NULL, 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(2, 'about-us', 'About Us', NULL, NULL, NULL, 'index, follow', 1, NULL, NULL, NULL, NULL, 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(3, 'speeches', 'Speeches', NULL, NULL, NULL, 'index, follow', 1, NULL, NULL, NULL, NULL, 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(4, 'portfolio', 'Portfolio', NULL, NULL, NULL, 'index, follow', 1, NULL, NULL, NULL, NULL, 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(5, 'work-as-MP', 'Work as MP', NULL, NULL, NULL, 'index, follow', 1, NULL, NULL, NULL, NULL, 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(6, 'press_kit', 'Press Kit', NULL, NULL, NULL, 'index, follow', 1, NULL, NULL, NULL, NULL, 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(7, 'Contact-us', 'Contact Us', NULL, NULL, NULL, 'index, follow', 1, NULL, NULL, NULL, NULL, 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cms_content`
--
ALTER TABLE `cms_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module_sort` (`module`,`is_active`,`sort_order`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status_created` (`status`,`created_at`);

--
-- Indexes for table `seo_global`
--
ALTER TABLE `seo_global`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seo_pages`
--
ALTER TABLE `seo_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_slug` (`page_slug`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cms_content`
--
ALTER TABLE `cms_content`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `seo_global`
--
ALTER TABLE `seo_global`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `seo_pages`
--
ALTER TABLE `seo_pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;
