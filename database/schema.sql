-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2026 at 08:12 AM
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
  `map_constituency` varchar(100) DEFAULT NULL,
  `map_period` varchar(100) DEFAULT NULL,
  `map_pin_x` float DEFAULT NULL,
  `map_pin_y` float DEFAULT NULL,
  `investment_label` varchar(100) DEFAULT NULL,
  `beneficiaries_label` varchar(100) DEFAULT NULL,
  `gallery_images` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_content`
--

INSERT INTO `cms_content` (`id`, `module`, `title`, `subtitle`, `excerpt`, `body`, `media_type`, `image_path`, `mobile_image_path`, `video_url`, `tag`, `link_url`, `year_label`, `published_on`, `is_featured`, `sort_order`, `map_constituency`, `map_period`, `map_pin_x`, `map_pin_y`, `investment_label`, `beneficiaries_label`, `is_active`, `created_at`, `updated_at`) VALUES
(7, 'featured_initiatives', 'Infrastructure Development Projects', '', 'Overseeing major road and transport improvements in Chennai Central constituency', '', 'image', 'Boss Website Assets/featured_initiatives/3d12fad5c054b89c.png', NULL, NULL, 'Infrastructure', NULL, NULL, '2026-01-28', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-05 08:25:43', '2026-05-05 08:25:43'),
(8, 'featured_initiatives', 'Healthcare Initiatives', '', 'Expanding primary healthcare access and establishing new medical facilities', '', 'image', 'Boss Website Assets/featured_initiatives/a74ea45184f0d8d9.png', NULL, NULL, 'Healthcare', NULL, NULL, '2026-01-25', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-05 08:26:41', '2026-05-05 08:26:41'),
(9, 'featured_initiatives', 'Education & Skill Development', '', 'Launching vocational training centers and digital literacy programs', '', 'image', 'Boss Website Assets/featured_initiatives/b4450dd00ea6495d.png', NULL, NULL, 'Education', NULL, NULL, '2026-01-20', 0, 3, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-05 08:27:34', '2026-05-05 08:27:34'),
(10, 'in_the_news', 'Maran’s push for Chennai metro expansion gains traction in Parliament...', 'The Hindu', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-14', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:00:12', '2026-05-06 05:00:12'),
(11, 'in_the_news', 'The telecom policy that changed rural India: A decade on from Maran’s bold deci...', 'NDTV', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-14', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:01:31', '2026-05-06 05:01:31'),
(12, 'in_the_news', 'Central Chennai sees record infrastructure spending under five-term Member of parlia...', 'The Indian Express', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-14', 0, 3, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:02:04', '2026-05-06 05:02:04'),
(13, 'in_the_news', 'Central Chennai sees record infrastructure spending under five-term Member of parlia...', 'The Indian Express', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-14', 0, 4, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:02:59', '2026-05-06 05:02:59'),
(17, 'press_release', 'New Metro Extension Proposal Submitted', '', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-03', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:12:50', '2026-05-06 05:12:50'),
(18, 'press_release', 'Healthcare Allocation for Chennai Central Announced', '', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-30', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:13:15', '2026-05-06 05:13:50'),
(19, 'press_release', 'Community Outreach Program Launched', '', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-26', 0, 3, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:14:07', '2026-05-06 05:14:07'),
(20, 'press_release', 'New Metro Extension Proposal Submitted', '', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-03', 0, 4, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:14:32', '2026-05-06 05:14:32'),
(21, 'press_release', 'Healthcare Allocation for Chennai Central Announced', '', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-30', 0, 5, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:14:56', '2026-05-06 05:14:56'),
(22, 'press_release', 'Community Outreach Program Launched', '', '', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-26', 0, 6, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:15:19', '2026-05-06 05:15:19'),
(23, 'sports_wing', 'Football club', '', 'Building a healthier, stronger Central Chennai through sports development and youth empowerment programs.', '', 'image', 'Boss Website Assets/sports_wing/7c602ad4ce6751f9.png', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:31:21', '2026-05-06 05:31:21'),
(24, 'sports_wing', 'Football club', '', 'Building a healthier, stronger Central Chennai through sports development and youth empowerment programs.', '', 'image', 'Boss Website Assets/sports_wing/f83ab11c62cfea66.png', NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:31:41', '2026-05-06 05:31:50'),
(25, 'video_testimonials', 'Lakshmi Sundaram', 'Villivakkam', 'The flyover changed our daily commute completely.', '“The flyover changed our daily commute completely.”', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:33:19', '2026-05-06 05:40:20'),
(26, 'video_testimonials', 'Rajesh Kumar', 'Anna Nagar', 'Tower Park renovation gave our community a new life.', '“Tower Park renovation gave our community a new life.”', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 3, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:33:52', '2026-05-06 05:40:58'),
(27, 'video_testimonials', 'Fatima Begum', 'Egmore', 'The hospital upgrade saved my father\'s life.', '“The hospital upgrade saved my father\'s life.”', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:34:12', '2026-05-06 05:40:43'),
(28, 'video_testimonials', 'Suresh Rajan', 'Thousand Lights', 'My children learned computers at the digital center.', '“My children learned computers at the digital center.”', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-06 05:34:57', '2026-05-06 05:40:06'),
(29, 'recognized_work', 'Digital India Champion Award', 'Ministry of Communications - Government of India', 'Awarded for catalyzing India’s telecom revolution and expanding mobile infrastructure to rural and semi-urban India during a pivotal decade.', '', 'image', NULL, NULL, NULL, NULL, NULL, '2006', NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:14:59', '2026-05-07 02:14:59'),
(30, 'recognized_work', 'Digital India Champion Award', 'Ministry of Communications - Government of India', 'Awarded for catalyzing India’s telecom revolution and expanding mobile infrastructure to rural and semi-urban India during a pivotal decade.', '', 'image', NULL, NULL, NULL, NULL, NULL, '2006', NULL, 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:15:38', '2026-05-07 02:15:38'),
(31, 'recognized_work', 'Digital India Champion Award', 'Ministry of Communications - Government of India', 'Awarded for catalyzing India’s telecom revolution and expanding mobile infrastructure to rural and semi-urban India during a pivotal decade.', '', 'image', NULL, NULL, NULL, NULL, NULL, '2006', NULL, 0, 3, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:16:08', '2026-05-07 02:16:08'),
(32, 'recognized_work', 'Digital India Champion Award', 'Ministry of Communications - Government of India', 'Awarded for catalyzing India’s telecom revolution and expanding mobile infrastructure to rural and semi-urban India during a pivotal decade.', '', 'image', NULL, NULL, NULL, NULL, NULL, '2006', NULL, 0, 4, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:16:41', '2026-05-07 02:16:41'),
(33, 'beyond_parliament', 'At the crease', '', 'His most committed sport - Tamil Nadu club circuit, still plays', '', 'image', NULL, NULL, NULL, 'Cricket', NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:21:26', '2026-05-07 02:21:26'),
(34, 'beyond_parliament', 'Sunday League', '', 'Weekend football - Where rank means nothing', '', 'image', NULL, NULL, NULL, 'Football', NULL, NULL, NULL, 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:21:59', '2026-05-07 02:21:59'),
(35, 'beyond_parliament', 'Marina at 5 am', '', 'A Jog along the shoreline, before the city wakes.', '', 'image', NULL, NULL, NULL, 'Walking', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:22:32', '2026-05-07 02:22:32'),
(36, 'voices_trust', 'Lakshmi Sundaram', 'Villivakkam', '“The flyover changed our daily commute completely.”', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:23:53', '2026-05-07 02:23:53'),
(37, 'voices_trust', 'Rajesh Kumar', 'Anna Nagar', '“Tower Park renovation gave our community a new life.”', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:24:34', '2026-05-07 02:24:34'),
(38, 'voices_trust', 'Fatima Begum', 'Egmore', '“The hospital upgrade saved my father\'s life.”', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 3, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:25:10', '2026-05-07 02:25:10'),
(40, 'voices_trust', 'Suresh Rajan', 'Thousand Lights', '“My children learned computers at the digital center.”', '', 'image', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 4, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:27:34', '2026-05-07 02:27:34'),
(41, 'featured_projects', 'Inner Ring Road - Perambur to Royapuram Stretch', '₹ 780 Cr', '4-lane upgrade eliminating the major bottleneck linking the northern wards to the port area.', '', 'image', NULL, NULL, NULL, 'Roads & Connectivity', NULL, '2024-25', NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:54:46', '2026-05-07 02:54:46'),
(42, 'featured_projects', 'Inner Ring Road - Perambur to Royapuram Stretch (Copy)', '₹ 780 Cr', '4-lane upgrade eliminating the major bottleneck linking the northern wards to the port area.', '', 'image', NULL, NULL, NULL, 'Roads & Connectivity', NULL, '2024-25', NULL, 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:54:46', '2026-05-07 03:10:25'),
(43, 'featured_projects', 'Inner Ring Road - Perambur to Royapuram Stretch (Copy)', '₹ 780 Cr', '4-lane upgrade eliminating the major bottleneck linking the northern wards to the port area.', '', 'image', NULL, NULL, NULL, 'Roads & Connectivity', NULL, '2024-25', NULL, 0, 3, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:54:46', '2026-05-07 03:10:30'),
(44, 'featured_projects', 'Inner Ring Road - Perambur to Royapuram Stretch (Copy)', '₹ 780 Cr', '4-lane upgrade eliminating the major bottleneck linking the northern wards to the port area.', '', 'image', NULL, NULL, NULL, 'Roads & Connectivity', NULL, '2024-25', NULL, 0, 4, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:54:46', '2026-05-07 03:10:36'),
(45, 'featured_projects', 'Inner Ring Road - Perambur to Royapuram Stretch (Copy)', '₹ 780 Cr', '4-lane upgrade eliminating the major bottleneck linking the northern wards to the port area.', '', 'image', NULL, NULL, NULL, 'Roads & Connectivity', NULL, '2024-25', NULL, 0, 5, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:54:46', '2026-05-07 03:10:44'),
(46, 'featured_projects', 'Inner Ring Road - Perambur to Royapuram Stretch (Copy)', '₹ 780 Cr', '4-lane upgrade eliminating the major bottleneck linking the northern wards to the port area.', '', 'image', NULL, NULL, NULL, 'Roads & Connectivity', NULL, '2024-25', NULL, 0, 6, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:54:46', '2026-05-07 03:10:50'),
(47, 'featured_projects', 'Inner Ring Road - Perambur to Royapuram Stretch (Copy) (Copy)', '₹ 780 Cr', '4-lane upgrade eliminating the major bottleneck linking the northern wards to the port area.', '', 'image', NULL, NULL, NULL, 'Roads & Connectivity', NULL, '2024-25', NULL, 0, 7, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 02:54:46', '2026-05-07 03:10:55'),
(85, 'map_pins', 'Anna Nagar Tower Park', '₹8 Cr', 'Complete renovation of the iconic Tower Park with new amenities, green spaces, and recreational facilities for the community.', '2024-present', 'image', '#E8F5E9', '🏞️', '25,000+', 'Parks & Sports', 'villivakkam', '2022', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(86, 'map_pins', 'Ayanavaram Govt School', '₹2 Cr', 'Renovation and digital infrastructure upgrade for the government school, benefitting over 800 students with modern classrooms.', '2024-present', 'image', '#E8F5E9', '🎓', '800+', 'Education', 'villivakkam', '2021', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(87, 'map_pins', 'Villivakkam HIV Trust', '₹1.1 Cr', 'Healthcare support and counselling services for HIV-affected families across the constituency.', '2024-present', 'image', '#FFEBEE', '🏥', '1,200+', 'Health', 'villivakkam', '2021', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(88, 'map_pins', 'Padi IT Park', '₹16 Cr', 'State-of-the-art IT park development at Padi to boost digital employment and entrepreneurship in North-West Chennai.', '2024-present', 'image', '#F3E8FF', '💻', '3,000+', 'Digital', 'villivakkam', '2024', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(89, 'map_pins', 'Anna Nagar Flyover Phase II', '₹42 Cr', 'Construction of the second phase of the Anna Nagar flyover easing traffic congestion on the Western Expressway.', '2024-present', 'image', '#EEF2FF', '🛣️', '80,000+', 'Roads', 'annanagar', '2023', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(90, 'map_pins', 'Chennai Water Supply Network', '₹6 Cr', 'Underground HDPE pipeline network ensuring clean 24/7 water supply across all wards in Anna Nagar.', '2024-present', 'image', '#E0F7FA', '💧', '15,000+', 'Water & Drainage', 'annanagar', '2022', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(91, 'map_pins', 'Community Skill Centers', '₹28 Cr', 'Three Community Skill Centers established offering vocational training in computer hardware, tailoring, electrical work, and more.', '2024-present', 'image', '#E8F5E9', '🎓', '12,000+', 'Education', 'egmore', '2023', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(92, 'map_pins', 'Egmore Metro Last-Mile', '₹15 Cr', 'Last-mile connectivity infrastructure development around Egmore Metro station improving daily commuter experience.', '2024-present', 'image', '#EEF2FF', '🚇', '40,000+', 'Roads', 'egmore', '2024', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(93, 'map_pins', 'Harbour School Digital Lab', '₹3.5 Cr', 'Digital labs with computers and high-speed internet set up across 12 government schools in the Harbour area.', '2024-present', 'image', '#E8F5E9', '🎓', '6,000+', 'Education', 'harbour', '2022', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(94, 'map_pins', 'Coastal Health Camp Initiative', '₹1.8 Cr', 'Monthly health camps providing free checkups, medicines, and specialist consultations to fishing communities.', '2024-present', 'image', '#FFEBEE', '🏥', '9,500+', 'Health', 'harbour', '2023', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(95, 'map_pins', 'Harbour Smart Pier', '₹22 Cr', 'Digital management system for the harbour including GPS vessel tracking, e-permits, and a fishermen welfare portal.', '2024-present', 'image', '#F3E8FF', '⚓', '18,000+', 'Digital', 'harbour', '2024', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(96, 'map_pins', 'Lights Road Widening', '₹11 Cr', 'Widening of Thousand Lights Road from 2 to 4 lanes with dedicated pedestrian paths and cycle tracks.', '2024-present', 'image', '#EEF2FF', '🛣️', '35,000+', 'Roads', 'thousandlights', '2023', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(97, 'map_pins', 'Smart Street Lighting', '₹4.2 Cr', 'IoT-enabled smart LED street lighting across the constituency with centralised remote monitoring and control.', '2024-present', 'image', '#F3E8FF', '💡', '60,000+', 'Digital', 'thousandlights', '2022', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(98, 'map_pins', 'Marina Beach Walkway', '₹18 Cr', 'Development of a 2 km scenic walkway along Marina Beach with seating, solar lighting, and accessible public facilities.', '2024-present', 'image', '#E3F2FD', '🏖️', '1,00,000+', 'Parks & Sports', 'ct', '2023', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(99, 'map_pins', 'Triplicane Water Lines', '₹7 Cr', 'Replacement of century-old water pipes with new HDPE lines for leak-free round-the-clock potable water supply.', '2024-present', 'image', '#E0F7FA', '💧', '22,000+', 'Water & Drainage', 'ct', '2022', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(100, 'map_pins', 'Villivakkam Temple Restoration', '₹2.5 Cr', 'Heritage restoration of the historic Abirami Amman Temple with modern facilities.', '2019-2024', 'image', '#E8F5E9', '🏛️', '8,000+', 'Parks & Sports', 'villivakkam', '2020', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(101, 'map_pins', 'Public Library Upgrade', '₹1.2 Cr', 'Modernization of public library with digital collections and reading centers.', '2019-2024', 'image', '#E8F5E9', '📚', '5,000+', 'Education', 'villivakkam', '2021', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(102, 'map_pins', 'Community Health Center', '₹3.8 Cr', 'Establishment of primary health care center serving the locality.', '2019-2024', 'image', '#FFEBEE', '🏥', '9,000+', 'Health', 'villivakkam', '2019', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(103, 'map_pins', 'Anna Nagar Main Road Upgrade', '₹18 Cr', 'Major road widening and resurfacing project on Anna Nagar Main Road.', '2019-2024', 'image', '#EEF2FF', '🛣️', '50,000+', 'Roads', 'annanagar', '2020', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(104, 'map_pins', 'Stormwater Drainage System', '₹14 Cr', 'Installation of modern stormwater drainage system to reduce flooding.', '2019-2024', 'image', '#E0F7FA', '💧', '18,000+', 'Water & Drainage', 'annanagar', '2021', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(105, 'map_pins', 'Government School Renovation', '₹12 Cr', 'Complete renovation of 5 government schools in Egmore constituency.', '2019-2024', 'image', '#E8F5E9', '🎓', '8,000+', 'Education', 'egmore', '2020', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(106, 'map_pins', 'Egmore Market Development', '₹16 Cr', 'Modern market complex development with improved infrastructure.', '2019-2024', 'image', '#EEF2FF', '🛣️', '30,000+', 'Roads', 'egmore', '2021', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(107, 'map_pins', 'Fishermen Cooperative Society', '₹8 Cr', 'Support and welfare programs for fishing communities.', '2019-2024', 'image', '#FFEBEE', '🏥', '12,000+', 'Health', 'harbour', '2020', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(108, 'map_pins', 'Port Road Extension', '₹11 Cr', 'Extension and improvement of port connecting roads.', '2019-2024', 'image', '#EEF2FF', '⚓', '12,000+', 'Roads', 'harbour', '2021', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(109, 'map_pins', 'Pedestrian Underpass Project', '₹6 Cr', 'Safe pedestrian underpass construction at major junction.', '2019-2024', 'image', '#EEF2FF', '🛣️', '35,000+', 'Roads', 'thousandlights', '2020', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(110, 'map_pins', 'Park Renovation', '₹4 Cr', 'Renovation of community park with new facilities.', '2019-2024', 'image', '#E8F5E9', '🏞️', '10,000+', 'Parks & Sports', 'thousandlights', '2021', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(111, 'map_pins', 'Marina Beach Improvement', '₹10 Cr', 'Beach cleanup and basic amenities development.', '2019-2024', 'image', '#E3F2FD', '🏖️', '60,000+', 'Parks & Sports', 'ct', '2020', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(112, 'map_pins', 'Triplicane Sewerage System', '₹5 Cr', 'Installation of modern sewerage system.', '2019-2024', 'image', '#E0F7FA', '💧', '20,000+', 'Water & Drainage', 'ct', '2021', NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-07 04:15:03', '2026-05-07 04:15:03'),
(126, 'map_projects', 'Anna Nagar Tower Park', '₹8 Cr', 'Complete renovation of the iconic Tower Park with new amenities, green spaces, and recreational facilities for the community.', NULL, 'image', NULL, NULL, NULL, 'Parks & Sports', NULL, '2022', NULL, 0, 0, 'annanagar', '2024-present', 160, 238, '₹8 Cr', '25,000+', 1, '2026-06-05 09:42:47', '2026-06-05 09:42:47'),
(127, 'map_projects', 'Anna Nagar Flyover Phase II', '₹42 Cr', 'Construction of the second phase of the Anna Nagar flyover easing traffic congestion on the Western Expressway.', NULL, 'image', NULL, NULL, NULL, 'Roads', NULL, '2023', NULL, 0, 0, 'annanagar', '2024-present', 195, 252, '₹42 Cr', '80,000+', 1, '2026-06-05 09:42:48', '2026-06-05 09:42:48'),
(128, 'map_projects', 'Ayanavaram Govt School', '₹2 Cr', 'Renovation and digital infrastructure upgrade for the government school, benefitting over 800 students with modern classrooms.', NULL, 'image', NULL, NULL, NULL, 'Education', NULL, '2021', NULL, 0, 0, 'villivakkam', '2024-present', 165, 118, '₹2 Cr', '800+', 1, '2026-06-05 09:42:48', '2026-06-05 09:42:48'),
(129, 'map_projects', 'Padi IT Park', '₹16 Cr', 'State-of-the-art IT park development at Padi to boost digital employment and entrepreneurship in North-West Chennai.', NULL, 'image', NULL, NULL, NULL, 'Digital', NULL, '2024', NULL, 0, 0, 'villivakkam', '2024-present', 262, 138, '₹16 Cr', '3,000+', 1, '2026-06-05 09:42:48', '2026-06-05 09:42:48'),
(130, 'map_projects', 'Villivakkam Temple Restoration', '₹2.5 Cr', 'Heritage restoration of the historic Abirami Amman Temple with modern facilities.', NULL, 'image', NULL, NULL, NULL, 'Parks & Sports', NULL, '2020', NULL, 0, 0, 'villivakkam', '2019-2024', 200, 105, '₹2.5 Cr', '8,000+', 1, '2026-06-05 09:42:48', '2026-06-05 09:42:48'),
(131, 'map_projects', 'Anna Nagar Main Road Upgrade', '₹18 Cr', 'Major road widening and resurfacing project on Anna Nagar Main Road.', NULL, 'image', NULL, NULL, NULL, 'Roads', NULL, '2020', NULL, 0, 0, 'annanagar', '2019-2024', 230, 240, '₹18 Cr', '50,000+', 1, '2026-06-05 09:42:48', '2026-06-05 09:42:48'),
(132, 'hero_banners', 'Dayanidhi Maran', '', '', '', 'video', NULL, NULL, 'https://youtube.com/shorts/YoUWy-Q_2bk?si=fRHUXV-hERkQelYc', NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-06-10 05:28:16', '2026-06-10 05:30:14'),
(133, 'speeches', 'Question Hour 1', '', '', '', 'image', 'Boss Website Assets/speeches/3d89c7e4e2474b48.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video34609.mp4?source=memberslsmedia', NULL, '2025-12-17', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 05:56:42', '2026-07-03 05:58:53'),
(134, 'speeches', 'Discussion on election reforms:', '', '', '', 'image', 'Boss Website Assets/speeches/5fe56eaf6ba6aaeb.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video33906.mp4?source=memberslsmedia', NULL, '2025-12-09', 0, 2, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:00:05', '2026-07-03 06:00:05'),
(135, 'speeches', 'Consideration and Passing The WAQF Amendment Bill 2025 and The Mussalman WAKF REPEAL BILL 2024:', '', '', '', 'image', 'Boss Website Assets/speeches/f680b5365333b360.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video31761.mp4?source=memberslsmedia', NULL, '2025-04-02', 0, 3, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:01:30', '2026-07-03 06:01:30'),
(136, 'speeches', 'Regulation and Transparency in Online Gaming:', '', '', '', 'image', 'Boss Website Assets/speeches/f67dff86a63911b3.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video31183.mp4?source=memberslsmedia', NULL, '2025-03-26', 0, 4, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:02:08', '2026-07-03 06:02:16'),
(137, 'speeches', 'Submission by Hon. Member:', '', '', '', 'image', 'Boss Website Assets/speeches/299e686dbdee187d.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video30040.mp4?source=memberslsmedia', NULL, '2025-02-11', 0, 5, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:03:29', '2026-07-03 06:03:47'),
(138, 'speeches', 'General Discussion on the Union Budget for 2025-2026:', '', '', '', 'image', 'Boss Website Assets/speeches/b9f093fd6ae522bd.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video29855.mp4?source=memberslsmedia', NULL, '2025-02-10', 0, 6, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:04:29', '2026-07-03 06:04:29'),
(139, 'speeches', 'THE BHARTIYE VAYUYAN VIDHEYAK,2024:', '', '', '', 'image', 'Boss Website Assets/speeches/6247da577878338e.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video28108.mp4?source=memberslsmedia', NULL, '2024-08-08', 0, 7, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:05:56', '2026-07-03 06:05:56'),
(140, 'speeches', 'Question Hour :', '', '', '', 'image', 'Boss Website Assets/speeches/721f35e931f97182.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video26784.mp4?source=memberslsmedia', NULL, '2024-07-25', 0, 8, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:07:07', '2026-07-03 06:07:07'),
(141, 'speeches', 'Discussion on Union Budget 2024-2025', '', '', '', 'image', 'Boss Website Assets/speeches/85d26a0eb6acb09f.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video26760.mp4?source=memberslsmedia', NULL, '2024-07-24', 0, 9, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:08:15', '2026-07-03 06:08:15'),
(142, 'speeches', 'Oath Taking:', '', '', '', 'image', 'Boss Website Assets/speeches/f29612f64d4f07e9.png', NULL, NULL, NULL, 'https://sansad.in/getMedia/stream/file/loksabha/video26121.mp4?source=memberslsmedia', NULL, '2024-06-25', 0, 10, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-07-03 06:08:58', '2026-07-03 06:08:58');

-- --------------------------------------------------------

--
-- Table structure for table `cms_translations`
--

CREATE TABLE `cms_translations` (
  `id` int(11) NOT NULL,
  `original_text` varchar(255) NOT NULL,
  `translated_text` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_translations`
--

INSERT INTO `cms_translations` (`id`, `original_text`, `translated_text`, `is_active`, `created_at`) VALUES
(1, 'work as mp', 'நாடாளுமன்ற உறுப்பினர்', 1, '2026-05-14 09:34:28');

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
-- Table structure for table `seo_global`
--

CREATE TABLE `seo_global` (
  `id` int(11) NOT NULL,
  `google_site_verification` varchar(255) DEFAULT NULL,
  `global_canonical_url` varchar(1024) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `site_title` varchar(255) DEFAULT 'Thiru. Dayanidhi Maran - MP',
  `site_tagline` varchar(255) DEFAULT 'Member of Parliament, Central Chennai',
  `bing_webmaster` varchar(255) DEFAULT NULL,
  `yandex_webmaster` varchar(255) DEFAULT NULL,
  `google_analytics_id` varchar(255) DEFAULT NULL,
  `google_tag_manager` varchar(255) DEFAULT NULL,
  `facebook_pixel` varchar(255) DEFAULT NULL,
  `social_image` varchar(255) DEFAULT NULL,
  `facebook_app_id` varchar(255) DEFAULT NULL,
  `twitter_site` varchar(255) DEFAULT NULL,
  `twitter_creator` varchar(255) DEFAULT NULL,
  `site_keywords` text DEFAULT NULL,
  `robots_txt` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seo_global`
--

INSERT INTO `seo_global` (`id`, `google_site_verification`, `global_canonical_url`, `updated_at`, `site_title`, `site_tagline`, `bing_webmaster`, `yandex_webmaster`, `google_analytics_id`, `google_tag_manager`, `facebook_pixel`, `social_image`, `facebook_app_id`, `twitter_site`, `twitter_creator`, `site_keywords`, `robots_txt`) VALUES
(1, '', '', '2026-06-30 07:04:59', 'Thiru. Dayanidhi Maran - MP', 'Member of Parliament, Central Chennai', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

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
  `sitemap_indexing` tinyint(1) NOT NULL DEFAULT 1,
  `page_canonical_url` varchar(1024) DEFAULT NULL,
  `og_title` varchar(60) DEFAULT NULL,
  `og_description` varchar(160) DEFAULT NULL,
  `og_image_url` varchar(1024) DEFAULT NULL,
  `search_title` varchar(60) DEFAULT NULL,
  `search_description` varchar(160) DEFAULT NULL,
  `search_image_url` varchar(1024) DEFAULT NULL,
  `jsonld_schema` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `meta_keywords` text DEFAULT NULL,
  `robots` varchar(255) DEFAULT 'index, follow',
  `og_type` varchar(50) DEFAULT 'website',
  `twitter_card` varchar(50) DEFAULT 'summary_large_image',
  `twitter_title` varchar(60) DEFAULT NULL,
  `twitter_description` varchar(160) DEFAULT NULL,
  `twitter_image` varchar(1024) DEFAULT NULL,
  `focus_keyphrase` varchar(255) DEFAULT NULL,
  `secondary_keywords` text DEFAULT NULL,
  `seo_score` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seo_pages`
--

INSERT INTO `seo_pages` (`id`, `page_slug`, `page_name`, `title_tag`, `meta_description`, `sitemap_indexing`, `page_canonical_url`, `og_title`, `og_description`, `og_image_url`, `search_title`, `search_description`, `search_image_url`, `jsonld_schema`, `updated_at`, `meta_keywords`, `robots`, `og_type`, `twitter_card`, `twitter_title`, `twitter_description`, `twitter_image`, `focus_keyphrase`, `secondary_keywords`, `seo_score`) VALUES
(1, 'index', 'Home', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-30 07:04:59', NULL, 'index, follow', 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, 0),
(2, 'about-us', 'About Us', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-30 07:04:59', NULL, 'index, follow', 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, 0),
(3, 'speeches', 'Speeches', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-30 07:04:59', NULL, 'index, follow', 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, 0),
(4, 'portfolio', 'Portfolio', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-30 07:04:59', NULL, 'index, follow', 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, 0),
(5, 'work-as-MP', 'Work as MP', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-30 07:04:59', NULL, 'index, follow', 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, 0),
(6, 'press_kit', 'Press Kit', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-30 07:04:59', NULL, 'index, follow', 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, 0),
(7, 'Contact-us', 'Contact Us', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-30 07:04:59', NULL, 'index, follow', 'website', 'summary_large_image', NULL, NULL, NULL, NULL, NULL, 0);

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
-- Indexes for table `cms_translations`
--
ALTER TABLE `cms_translations`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `cms_translations`
--
ALTER TABLE `cms_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
-- AUTO_INCREMENT for table `seo_global`
--
ALTER TABLE `seo_global`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `seo_pages`
--
ALTER TABLE `seo_pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
