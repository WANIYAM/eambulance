-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2025 at 05:02 PM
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
-- Database: `eambulance`
--

-- --------------------------------------------------------

--
-- Table structure for table `ambulances`
--

CREATE TABLE `ambulances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plate_number` varchar(255) NOT NULL,
  `driver_name` varchar(255) NOT NULL,
  `latitude` decimal(10,6) DEFAULT NULL,
  `longitude` decimal(10,6) DEFAULT NULL,
  `status` enum('available','busy') NOT NULL DEFAULT 'available',
  `vehicle_number` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `equipment_level` enum('basic','advanced') NOT NULL,
  `current_status` enum('available','on_call','maintenance') NOT NULL DEFAULT 'available',
  `cost` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ambulances`
--

INSERT INTO `ambulances` (`id`, `plate_number`, `driver_name`, `latitude`, `longitude`, `status`, `vehicle_number`, `type`, `equipment_level`, `current_status`, `cost`, `image`, `created_at`, `updated_at`) VALUES
(1, '', '', NULL, NULL, 'available', 'AMB-101', 'Basic Life Support Ambulance', 'basic', 'available', 2000.00, 'ambulances/basic.jpg', NULL, NULL),
(3, '', '', NULL, NULL, 'available', 'AMB-303', 'ICU Ambulance', 'advanced', 'maintenance', 8000.00, 'ambulances/whzF1HDux1wkkjQcpZwsQlyDkMnoh18VITUrCE7n.jpg', NULL, '2025-08-19 17:43:38'),
(4, '', '', NULL, NULL, 'available', 'AB0002', 'land', 'basic', 'available', 2345.00, 'ambulances/PvOwVXrOhQoiZE9BDMjRk4PjCMa50Vi7FyaIGo6f.jpg', '2025-08-19 17:43:19', '2025-08-19 17:43:19'),
(44, '', '', NULL, NULL, 'available', 'AMB-102', 'van', 'basic', 'on_call', 150.00, 'https://example.com/images/amb102.jpg', NULL, NULL),
(45, '', '', NULL, NULL, 'available', 'AMB-103', 'van', 'basic', 'maintenance', 150.00, 'https://example.com/images/amb103.jpg', NULL, NULL),
(46, '', '', NULL, NULL, 'available', 'AMB-201', 'truck', 'advanced', 'available', 300.50, 'https://example.com/images/amb201.jpg', NULL, NULL),
(47, '', '', NULL, NULL, 'available', 'AMB-202', 'truck', 'advanced', 'available', 300.50, 'https://example.com/images/amb202.jpg', NULL, NULL),
(48, '', '', NULL, NULL, 'available', 'AMB-203', 'truck', 'advanced', 'on_call', 300.50, 'https://example.com/images/amb203.jpg', NULL, NULL),
(49, '', '', NULL, NULL, 'available', 'AMB-301', 'bus', 'advanced', 'available', 250.75, 'https://example.com/images/amb301.jpg', NULL, NULL),
(50, '', '', NULL, NULL, 'available', 'AMB-302', 'bus', 'advanced', 'maintenance', 250.75, 'https://example.com/images/amb302.jpg', NULL, NULL),
(51, '', '', NULL, NULL, 'available', 'AMB-401', 'van', 'basic', 'available', 120.00, 'https://example.com/images/amb401.jpg', NULL, NULL),
(52, '', '', NULL, NULL, 'available', 'AMB-402', 'van', 'basic', 'on_call', 120.00, 'https://example.com/images/amb402.jpg', NULL, NULL),
(53, '', '', NULL, NULL, 'available', 'AMB-501', 'truck', 'advanced', 'available', 350.00, 'https://example.com/images/amb501.jpg', NULL, NULL),
(54, '', '', NULL, NULL, 'available', 'AMB-502', 'truck', 'advanced', 'on_call', 350.00, 'https://example.com/images/amb502.jpg', NULL, NULL),
(55, '', '', NULL, NULL, 'available', 'AMB-601', 'van', 'basic', 'available', 135.50, 'https://example.com/images/amb601.jpg', NULL, NULL),
(56, '', '', NULL, NULL, 'available', 'AMB-602', 'van', 'basic', 'maintenance', 135.50, 'https://example.com/images/amb602.jpg', NULL, NULL),
(57, '', '', NULL, NULL, 'available', 'AMB-701', 'bus', 'advanced', 'available', 280.00, 'https://example.com/images/amb701.jpg', NULL, NULL),
(58, '', '', NULL, NULL, 'available', 'AMB-702', 'bus', 'advanced', 'on_call', 280.00, 'https://example.com/images/amb702.jpg', NULL, NULL),
(59, '', '', NULL, NULL, 'available', 'AMB-801', 'van', 'basic', 'available', 160.00, 'https://example.com/images/amb801.jpg', NULL, NULL),
(60, '', '', NULL, NULL, 'available', 'AMB-802', 'van', 'basic', 'on_call', 160.00, 'https://example.com/images/amb802.jpg', NULL, NULL),
(61, '', '', NULL, NULL, 'available', 'AMB-901', 'truck', 'advanced', 'available', 320.25, 'https://example.com/images/amb901.jpg', NULL, NULL),
(62, 'LHR-1234', 'Ali Khan', 31.549700, 74.343600, 'busy', 'VEH001', 'Van', 'basic', 'on_call', 5000.00, NULL, '2025-08-24 08:52:54', '2025-08-24 08:52:54'),
(63, 'LHR-5678', 'Ahmed Raza', 31.520400, 74.358700, 'busy', 'VEH002', 'Jeep', 'advanced', 'on_call', 7000.00, NULL, '2025-08-24 08:52:54', '2025-08-24 08:52:54'),
(64, 'LHR-9012', 'Sara Malik', 31.582000, 74.329400, 'available', 'VEH003', 'Mini Van', 'basic', 'available', 4000.00, NULL, '2025-08-24 08:52:54', '2025-08-24 08:52:54');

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
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `certification` varchar(255) DEFAULT NULL,
  `ambulance_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `user_id`, `name`, `phone`, `email`, `certification`, `ambulance_id`, `created_at`, `updated_at`) VALUES
(2, 4, 'driver', '243567', 'driver@gmail.com', 'Emt', 1, '2025-08-19 19:30:27', '2025-08-19 19:30:27'),
(49, 4, 'driver', '555-101-1001', 'driver@gmail.com', 'EMT-B Certified', 1, NULL, NULL),
(50, 8, 'Diana Prince', '555-101-1002', 'diana.p@example.com', 'Paramedic License', 3, NULL, NULL),
(51, 9, 'Edward Clark', '555-101-1003', 'edward.c@example.com', 'Advanced EMT', 4, NULL, NULL),
(52, 12, 'Hannah Scott', '555-101-1004', 'hannah.s@example.com', 'Basic Life Support', 44, NULL, NULL),
(53, 17, 'Mike Davis', '555-101-1005', 'mike.d@example.com', 'EMT-P Certified', 45, NULL, NULL),
(54, 19, 'Oscar Fisher', '555-101-1006', 'oscar.f@example.com', 'Advanced EMT', 46, NULL, NULL),
(55, 22, 'Rachel Moore', '555-101-1007', 'rachel.m@example.com', 'Paramedic License', 47, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `emergency_requests`
--

CREATE TABLE `emergency_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `pickup_address` varchar(255) NOT NULL,
  `hospital_name` varchar(255) NOT NULL,
  `type` enum('emergency','non_emergency') NOT NULL,
  `status` enum('pending','assigned','in_progress','completed','cancelled') DEFAULT 'pending',
  `guest_flag` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `driver_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ambulance_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `emergency_requests`
--

INSERT INTO `emergency_requests` (`id`, `user_id`, `name`, `phone`, `pickup_address`, `hospital_name`, `type`, `status`, `guest_flag`, `created_at`, `updated_at`, `driver_id`, `ambulance_id`) VALUES
(1, 1, 'Test User', '12345678', 'Landhi Town, Korangi District, Karachi Division, Sindh, 75120, Pakistan', 'Jinnah Postgraduate Medical Centre', 'emergency', 'in_progress', 0, '2025-08-19 19:15:45', '2025-08-20 07:43:33', 2, NULL),
(2, 1, NULL, '12345678', 'Landhi Town, Korangi District, Karachi Division, Sindh, 75120, Pakistan', 'Jinnah Postgraduate Medical Centre', 'emergency', 'pending', 0, '2025-08-20 07:57:55', '2025-08-20 07:57:55', NULL, NULL),
(3, 1, NULL, '12345678', 'Landhi Town, Korangi District, Karachi Division, Sindh, 75120, Pakistan', 'Jinnah Postgraduate Medical Centre', 'emergency', 'pending', 0, '2025-08-20 07:59:06', '2025-08-20 07:59:06', NULL, NULL),
(4, 1, NULL, '12345678', 'Landhi Town, Korangi District, Karachi Division, Sindh, 75120, Pakistan', 'Jinnah Postgraduate Medical Centre', 'emergency', 'pending', 0, '2025-08-20 07:59:11', '2025-08-20 07:59:11', NULL, NULL),
(10, 1, NULL, '12345678', 'karachi', 'Jinnah Postgraduate Medical Centre', 'emergency', 'pending', 0, '2025-08-22 05:22:15', '2025-08-22 05:22:15', NULL, NULL),
(11, 1, NULL, '45764', 'Malir Expressway, Azeem Pura, Shah Faisal Town, Korangi District, Karachi Division, Sindh, 75230, Pakistan', 'Al-Shifa Hospital & Maternity Home', 'emergency', 'pending', 0, '2025-08-22 05:34:18', '2025-08-22 05:34:18', NULL, NULL),
(12, NULL, 'waniya', '1234567780', 'Landhi Town, Korangi District, Karachi Division, Sindh, 75120, Pakistan', 'Jinnah Postgraduate Medical Centre', 'emergency', 'completed', 1, '2025-08-24 02:16:23', '2025-08-24 04:24:37', 53, NULL),
(13, 1, 'Waniya', '03001234567', 'Model Town, Lahore', 'Shaukat Khanum Hospital', 'emergency', 'in_progress', 0, '2025-08-24 08:56:42', '2025-08-24 04:05:11', 50, 1),
(14, 1, 'Waniya', '03001234567', 'Johar Town, Lahore', 'Jinnah Hospital', 'emergency', 'assigned', 0, '2025-08-24 08:56:42', '2025-08-24 08:56:42', NULL, 2);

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
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `request_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `rating` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `request_id`, `user_id`, `comments`, `rating`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '4', 1, '2025-08-21 05:07:56', '2025-08-21 05:07:56'),
(2, 1, 1, 'good', 2, '2025-08-21 05:41:40', '2025-08-21 05:41:40');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
(1, NULL, 'gallery/kWFfvgWn4qsRTlTBMNMpky2eeQktAfQbxbnsP1Xl.jpg', '2025-08-19 18:47:16', '2025-08-19 18:47:16'),
(2, NULL, 'gallery/5jIxSfSL7Pm6HzeqBNc5a07L3jDjwu55gi87Shzu.png', '2025-08-20 13:57:03', '2025-08-20 13:57:03'),
(3, 'Ambulance Interior 1', 'https://example.com/images/gallery/ambulance-interior-1.jpg', NULL, NULL),
(4, 'Emergency Kit', 'https://example.com/images/gallery/emergency-kit.jpg', NULL, NULL),
(5, 'Ambulance Fleet', 'https://example.com/images/gallery/ambulance-fleet.jpg', NULL, NULL),
(6, 'Driver Profile', 'https://example.com/images/gallery/driver-profile.jpg', NULL, NULL),
(7, 'First Aid Training', 'https://example.com/images/gallery/first-aid-training.jpg', NULL, NULL),
(8, 'Advanced Equipment', 'https://example.com/images/gallery/advanced-equipment.jpg', NULL, NULL),
(9, 'On-Call Team', 'https://example.com/images/gallery/on-call-team.jpg', NULL, NULL),
(10, 'Paramedic Uniform', 'https://example.com/images/gallery/paramedic-uniform.jpg', NULL, NULL),
(11, 'Ambulance Exterior', 'https://example.com/images/gallery/ambulance-exterior.jpg', NULL, NULL),
(12, 'Patient Care', 'https://example.com/images/gallery/patient-care.jpg', NULL, NULL),
(13, 'Rescue Tools', 'https://example.com/images/gallery/rescue-tools.jpg', NULL, NULL),
(14, 'Night Shift', 'https://example.com/images/gallery/night-shift.jpg', NULL, NULL),
(15, 'GPS System', 'https://example.com/images/gallery/gps-system.jpg', NULL, NULL),
(16, 'Control Room', 'https://example.com/images/gallery/control-room.jpg', NULL, NULL),
(17, 'Safety Check', 'https://example.com/images/gallery/safety-check.jpg', NULL, NULL),
(18, 'Medical Supplies', 'https://example.com/images/gallery/medical-supplies.jpg', NULL, NULL),
(19, 'Team Briefing', 'https://example.com/images/gallery/team-briefing.jpg', NULL, NULL),
(20, 'Community Outreach', 'https://example.com/images/gallery/community-outreach.jpg', NULL, NULL),
(21, 'Ambulance at Hospital', 'https://example.com/images/gallery/ambulance-at-hospital.jpg', NULL, NULL),
(22, 'Emergency Siren', 'https://example.com/images/gallery/emergency-siren.jpg', NULL, NULL);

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
-- Table structure for table `medical_profiles`
--

CREATE TABLE `medical_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `blood_group` varchar(255) DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `chronic_conditions` text DEFAULT NULL,
  `medications` text DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medical_profiles`
--

INSERT INTO `medical_profiles` (`id`, `user_id`, `age`, `gender`, `blood_group`, `allergies`, `chronic_conditions`, `medications`, `emergency_contact`, `created_at`, `updated_at`) VALUES
(1, 1, 24, 'Female', 'A+', 'Peanuts', 'Hypertension', 'Paracetamol,disprin', '234567987896', '2025-08-20 12:19:03', '2025-08-25 05:55:20');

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
(4, '2025_08_18_172209_add_role_to_users_table', 1),
(5, '2025_08_19_080458_create_emergency_requests_table', 1),
(6, '2025_08_19_080541_create_ambulances_table', 1),
(7, '2025_08_19_080608_create_drivers_table', 1),
(8, '2025_08_19_080641_create_feedback_table', 1),
(9, '2025_08_19_081612_add_type_and_image_to_ambulances_table', 1),
(10, '2025_08_19_233931_create_galleries_table', 2),
(11, '2025_08_20_000806_add_driver_id_to_emergency_requests_table', 3),
(12, '2025_08_20_113000_add_user_id_to_drivers_table', 4),
(13, '2025_08_20_124245_update_status_enum_in_emergency_requests_table', 5),
(14, '2025_08_20_145652_create_medical_profiles_table', 6),
(15, '2025_08_22_171236_add_extra_fields_to_medical_profiles_table', 7);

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
('5FvduhS41yyWdN4mJ2RPSdARubgAPRxW4aXc54Iu', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSktzZGVCWXhCeE5TcUl4VEs2bkJFWnBrMXp0S1NzOGprMnVjdnVwcyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1756124106),
('TadbkCdpClntRJatfwr9T3fKwvxOwHUvucOjws7a', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSDA1dzFPOFZEcEszandubjJaNTFGSTNVR2pXWm1pMXpzdHFoVnBvaSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90cmFja2luZyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1756125875);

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('user','driver','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Test User', 'test@example.com', '2025-08-19 05:17:45', '$2y$12$xAhQ9XUPNBwYGeHNuNPd.etoAJkmpGswbLq5gT4F1SGOOTvJsp522', 'PIK4wInVghH3fbBHkbJqxTBjfhlg64bI7UaIEKF1LmFt7GTeKF3ZGSIsahjG', '2025-08-19 05:17:45', '2025-08-19 05:54:19', 'user'),
(2, 'Admin User', 'admin@example.com', '2025-08-19 05:17:45', '$2y$12$xAhQ9XUPNBwYGeHNuNPd.etoAJkmpGswbLq5gT4F1SGOOTvJsp522', 'BeetXsoGL8MUcACg9uEYzI6PDYa89ng24h0fsLFxEtEgLebXjodWLZU3WbEN', '2025-08-19 05:17:45', '2025-08-19 05:17:45', 'admin'),
(4, 'driver', 'driver@gmail.com', NULL, '$2y$12$qWVXZ5a2eNlsMjSMy7Cd3OJco52DoYo.Zs3lxooriZZcD4PCSz58.', NULL, '2025-08-20 08:10:40', '2025-08-20 08:10:40', 'driver'),
(5, 'Alice Johnson', 'alice.j@example.com', NULL, 'hashed_password_1', NULL, NULL, NULL, 'user'),
(6, 'Bob Williams', 'bob.w@example.com', NULL, 'hashed_password_2', NULL, NULL, NULL, 'user'),
(7, 'Charlie Brown', 'charlie.b@example.com', NULL, 'hashed_password_3', NULL, NULL, NULL, 'user'),
(8, 'Diana Prince', 'diana.p@example.com', NULL, 'hashed_password_4', NULL, NULL, NULL, 'driver'),
(9, 'Edward Clark', 'edward.c@example.com', NULL, 'hashed_password_5', NULL, NULL, NULL, 'driver'),
(10, 'Fiona Green', 'fiona.g@example.com', NULL, 'hashed_password_6', NULL, NULL, NULL, 'user'),
(11, 'George White', 'george.w@example.com', NULL, 'hashed_password_7', NULL, NULL, NULL, 'user'),
(12, 'Hannah Scott', 'hannah.s@example.com', NULL, 'hashed_password_8', NULL, NULL, NULL, 'driver'),
(13, 'Ian Turner', 'ian.t@example.com', NULL, 'hashed_password_9', NULL, NULL, NULL, 'user'),
(14, 'Julia Roberts', 'julia.r@example.com', NULL, 'hashed_password_10', NULL, NULL, NULL, 'admin'),
(15, 'Kevin Adams', 'kevin.a@example.com', NULL, 'hashed_password_11', NULL, NULL, NULL, 'user'),
(16, 'Laura Baker', 'laura.b@example.com', NULL, 'hashed_password_12', NULL, NULL, NULL, 'user'),
(17, 'Mike Davis', 'mike.d@example.com', NULL, 'hashed_password_13', NULL, NULL, NULL, 'driver'),
(18, 'Nancy Evans', 'nancy.e@example.com', NULL, 'hashed_password_14', NULL, NULL, NULL, 'user'),
(19, 'Oscar Fisher', 'oscar.f@example.com', NULL, 'hashed_password_15', NULL, NULL, NULL, 'driver'),
(20, 'Pamela Hall', 'pamela.h@example.com', NULL, 'hashed_password_16', NULL, NULL, NULL, 'user'),
(21, 'Quentin Lewis', 'quentin.l@example.com', NULL, 'hashed_password_17', NULL, NULL, NULL, 'user'),
(22, 'Rachel Moore', 'rachel.m@example.com', NULL, 'hashed_password_18', NULL, NULL, NULL, 'driver'),
(23, 'Sam Nelson', 'sam.n@example.com', NULL, 'hashed_password_19', NULL, NULL, NULL, 'user'),
(24, 'Tina O\'Connor', 'tina.o@example.com', NULL, 'hashed_password_20', NULL, NULL, NULL, 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ambulances`
--
ALTER TABLE `ambulances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ambulances_vehicle_number_unique` (`vehicle_number`);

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
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `drivers_ambulance_id_foreign` (`ambulance_id`),
  ADD KEY `drivers_user_id_foreign` (`user_id`);

--
-- Indexes for table `emergency_requests`
--
ALTER TABLE `emergency_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `emergency_requests_user_id_foreign` (`user_id`),
  ADD KEY `emergency_requests_driver_id_foreign` (`driver_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `feedback_request_id_foreign` (`request_id`),
  ADD KEY `feedback_user_id_foreign` (`user_id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `medical_profiles`
--
ALTER TABLE `medical_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medical_profiles_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ambulances`
--
ALTER TABLE `ambulances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `emergency_requests`
--
ALTER TABLE `emergency_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical_profiles`
--
ALTER TABLE `medical_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `drivers_ambulance_id_foreign` FOREIGN KEY (`ambulance_id`) REFERENCES `ambulances` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `drivers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `emergency_requests`
--
ALTER TABLE `emergency_requests`
  ADD CONSTRAINT `emergency_requests_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `emergency_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `emergency_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `medical_profiles`
--
ALTER TABLE `medical_profiles`
  ADD CONSTRAINT `medical_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
