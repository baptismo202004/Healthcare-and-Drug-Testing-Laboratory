-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 01, 2025 at 02:19 PM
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
-- Database: `newhealthcare`
--

-- --------------------------------------------------------

--
-- Table structure for table `additional_hardcopies`
--

CREATE TABLE `additional_hardcopies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `booked_at` datetime NOT NULL DEFAULT current_timestamp(),
  `payment_status` enum('Unpaid','Paid') DEFAULT 'Unpaid',
  `payment_proof` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `salutation` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `lab_results`
--

CREATE TABLE `lab_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `release_date` date DEFAULT NULL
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
(7, '0001_01_01_000000_create_users_table', 1),
(8, '0001_01_01_000001_create_cache_table', 1),
(9, '0001_01_01_000002_create_jobs_table', 1),
(10, '2025_07_12_075617_create_services_table', 1),
(11, '2025_07_12_080024_create_bookings_table', 1),
(13, '2025_07_12_225745_remove_password_hash_from_users_table', 2),
(14, '2025_08_12_120905_create_lab_results_table', 2),
(15, '2025_08_14_000754_create_feedback_table', 2),
(16, '2025_08_15_013530_create_patients_table', 2),
(17, '2025_08_15_013610_create_transactions_table', 2),
(18, '2025_08_15_013618_create_patient_services_table', 2),
(19, '2025_08_19_101054_add_role_to_users_table', 3),
(22, '2025_08_31_013408_create_additional_hardcopies_table', 4),
(23, '2025_09_01_011426_add_price_to_patient_services_table', 4),
(24, '2025_09_01_091759_add_service_name_to_patient_services_table', 5),
(25, '2025_09_01_113421_rename_user_id_to_patient_id_in_lab_results_table', 6),
(26, '2025_09_01_121048_make_test_columns_nullable_in_lab_results_table', 7);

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
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `email`, `password`, `phone`, `birthdate`, `age`, `gender`, `street`, `region`, `city`, `zip_code`, `created_at`, `updated_at`) VALUES
(1, 'Nida Baptismo', 'nidabaptismo04@gmail.com', '$2y$12$hT031nE5infEoNgD5TMDOez9CTn06KK91LSwFsmzsFUwAuqypqx0q', '09978738293', '0004-05-31', 2021, 'Female', 'Lanas', '7', 'City of Naga', '6037', '2025-09-01 01:09:06', '2025-09-01 01:09:06');

-- --------------------------------------------------------

--
-- Table structure for table `patient_services`
--

CREATE TABLE `patient_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `price` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `price`, `category`, `created_at`, `updated_at`) VALUES
(1, 'CBC', 180.00, 'Hematology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(2, 'Bleeding Time', 80.00, 'Hematology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(3, 'Clotting Time', 80.00, 'Hematology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(4, 'Platelet Count', 75.00, 'Hematology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(5, 'Hematocrit / Hemoglobin', 75.00, 'Hematology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(6, 'TSH', 600.00, 'Immunology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(7, 'T4', 545.00, 'Immunology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(8, 'T3', 545.00, 'Immunology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(9, 'FT3', 545.00, 'Immunology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(10, 'FT4', 545.00, 'Immunology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(11, 'Blood Typing', 140.00, 'Serology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(12, 'HAV', 470.00, 'Serology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(13, 'HBsAg', 320.00, 'Serology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(14, 'Syphilis', 310.00, 'Serology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(15, 'Typhidot', 620.00, 'Serology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(16, 'HIV', 1200.00, 'Serology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(17, 'Dengue Test', 430.00, 'Serology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(18, 'Pregnancy Test (Serum)', 170.00, 'Serology', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(19, 'Urinalysis', 100.00, 'Microscopy', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(20, 'Stool Exam', 70.00, 'Microscopy', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(21, 'Pregnancy Test (Urine)', 150.00, 'Microscopy', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(22, 'Lipid Panel', 400.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(23, 'Cholesterol', 110.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(24, 'Triglycerides', 140.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(25, 'HDL/LDL', 200.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(26, 'FBS/RBS', 100.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(27, 'OGTT', 450.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(28, 'HbA1C', 670.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(29, 'SGOT / AST', 170.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(30, 'SGPT / ALT', 170.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(31, 'Uric Acid', 110.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(32, 'Creatinine', 110.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(33, 'BUN', 110.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(34, 'Sodium', 280.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(35, 'Potassium', 280.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(36, 'Chloride', 280.00, 'Chemistry', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(37, 'Chest X-ray', 200.00, 'Others', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(38, 'Drug Test', 350.00, 'Others', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(39, 'ECG 12 Leads', 300.00, 'Others', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(40, 'Flu Vaccine', 800.00, 'Others', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(41, 'Pneumonia Vaccine', 1900.00, 'Others', '2025-08-19 01:53:49', '2025-08-19 01:53:49'),
(42, 'Pneumonia Vaccine 13 (PCV 13)', 3800.00, 'Others', '2025-08-19 01:53:49', '2025-08-19 01:53:49');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('patient','admin','staff') NOT NULL DEFAULT 'patient',
  `phone` varchar(20) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `region` varchar(50) DEFAULT NULL,
  `zip_code` int(11) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `birthdate`, `gender`, `street`, `city`, `region`, `zip_code`, `age`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@healthcare.com', '$2y$12$xcD24T3VAlt3r//Mz5HgEeEYSJf8rmIrc5NxQjtuNGNIplUILkPLW', 'admin', '09124350527', NULL, 'Male', 'Naga', 'Naga', '7', 6037, NULL, '2025-08-19 02:16:14', '2025-08-19 02:16:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `additional_hardcopies`
--
ALTER TABLE `additional_hardcopies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `additional_hardcopies_patient_id_foreign` (`patient_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_service_id_foreign` (`service_id`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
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
-- Indexes for table `lab_results`
--
ALTER TABLE `lab_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lab_results_user_id_foreign` (`patient_id`);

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
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patients_email_unique` (`email`);

--
-- Indexes for table `patient_services`
--
ALTER TABLE `patient_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_services_patient_id_foreign` (`patient_id`),
  ADD KEY `patient_services_service_id_foreign` (`service_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_patient_id_foreign` (`patient_id`);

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
-- AUTO_INCREMENT for table `additional_hardcopies`
--
ALTER TABLE `additional_hardcopies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lab_results`
--
ALTER TABLE `lab_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patient_services`
--
ALTER TABLE `patient_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `additional_hardcopies`
--
ALTER TABLE `additional_hardcopies`
  ADD CONSTRAINT `additional_hardcopies_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lab_results`
--
ALTER TABLE `lab_results`
  ADD CONSTRAINT `lab_results_user_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patient_services`
--
ALTER TABLE `patient_services`
  ADD CONSTRAINT `patient_services_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_services_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
