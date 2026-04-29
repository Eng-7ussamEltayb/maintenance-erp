-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 28, 2026 at 11:57 PM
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
-- Database: `maintenance-erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `activation_codes`
--

CREATE TABLE `activation_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `days_valid` int(11) NOT NULL DEFAULT 30,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activation_codes`
--

INSERT INTO `activation_codes` (`id`, `code`, `days_valid`, `is_used`, `description`, `created_at`, `updated_at`) VALUES
(15, '222', 1, 1, NULL, '2026-04-25 04:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `activation_licenses`
--

CREATE TABLE `activation_licenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code_id` bigint(20) UNSIGNED NOT NULL,
  `activated_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activation_licenses`
--

INSERT INTO `activation_licenses` (`id`, `code_id`, `activated_at`, `expires_at`, `is_active`, `created_at`, `updated_at`) VALUES
(13, 15, '2026-04-25 20:30:00', '2026-04-29 15:00:00', 1, '2026-04-26 13:48:20', '2026-04-26 13:48:20');

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE `attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `attachment_type` varchar(255) NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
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
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `customer_type` varchar(255) DEFAULT NULL,
  `unified_number` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `system_type` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `engineer_requests`
--

CREATE TABLE `engineer_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `engineer_id` bigint(20) UNSIGNED NOT NULL,
  `request_scope` enum('customer','site','general') NOT NULL DEFAULT 'general',
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `site_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `admin_response` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `engineer_tracking_schedules`
--

CREATE TABLE `engineer_tracking_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` tinyint(3) UNSIGNED NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `engineer_tracking_schedules`
--

INSERT INTO `engineer_tracking_schedules` (`id`, `day_of_week`, `start_time`, `end_time`, `is_enabled`, `created_at`, `updated_at`) VALUES
(1, 0, '07:00:00', '17:00:00', 1, '2026-04-27 20:02:03', '2026-04-28 21:55:09'),
(2, 1, '07:00:00', '17:00:00', 1, '2026-04-27 20:02:03', '2026-04-28 21:55:09'),
(3, 2, '07:00:00', '17:00:00', 1, '2026-04-27 20:02:03', '2026-04-28 21:55:09'),
(4, 3, '07:00:00', '17:00:00', 1, '2026-04-27 20:02:03', '2026-04-28 21:55:09'),
(5, 4, '07:00:00', '17:00:00', 1, '2026-04-27 20:02:03', '2026-04-28 21:55:09'),
(6, 5, '07:00:00', '17:00:00', 0, '2026-04-27 20:02:03', '2026-04-28 21:55:09'),
(7, 6, '07:00:00', '17:00:00', 1, '2026-04-27 20:02:03', '2026-04-28 21:55:09');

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
-- Table structure for table `job_sites`
--

CREATE TABLE `job_sites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) NOT NULL,
  `location_method` enum('google_maps','manual') NOT NULL,
  `location_detail` varchar(255) DEFAULT NULL,
  `service_type` enum('صيانة','أعمال إضافية') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `map_locations`
--

CREATE TABLE `map_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'pin',
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `maps_link` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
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
(1, '2026_04_25_000001_create_user_work_areas_table', 1),
(2, '2026_04_25_120000_create_storage_quotas_table', 2),
(3, '2026_04_25_130000_add_mail_fields_to_settings_table', 3),
(4, '2026_04_25_200000_add_scope_and_engineers_to_tasks_table', 4),
(5, '2026_04_25_210000_add_emergency_visit_fields_to_tasks_table', 5),
(6, '2026_04_25_000000_add_logo_to_settings_table', 6),
(7, '2026_04_25_200000_add_email_assistant_to_settings_table', 7),
(8, '2026_04_25_221500_add_email_assistant_smtp_columns_to_settings_table', 8),
(9, '2026_04_25_231500_add_email_assistant_generate_quota_to_settings_table', 9),
(10, '2026_04_26_000500_add_maintenance_assistant_settings_to_settings_table', 10),
(11, '2026_04_25_300000_create_owner_table', 11),
(12, '2026_04_25_310000_add_upgrade_fields_to_owner_table', 12),
(13, '2026_04_25_320000_add_upgrade_plans_json_to_owner_table', 13),
(14, '2026_04_25_330000_add_upgrade_request_fields_to_owner_table', 14),
(15, '2026_04_26_000000_create_activation_codes_table', 15),
(16, '2026_04_26_120000_add_remember_token_to_users_table', 16),
(17, '2026_04_26_210000_add_engineer_workflow_fields_to_tasks_table', 17),
(18, '2026_04_26_220000_create_upgrade_requests_table', 18),
(19, '2026_04_26_230000_create_contact_messages_table', 19),
(20, '2026_04_27_000000_add_background_to_settings_table', 20),
(21, '2026_04_27_010000_add_engineer_tracking_fields', 21),
(22, '2026_04_27_020000_create_map_locations_table', 22),
(23, '2026_04_27_030000_add_learn_bot_enabled_to_settings_table', 23),
(24, '2026_04_27_040000_create_engineer_tracking_schedules_table', 24),
(25, '2026_04_28_081500_create_engineer_requests_table', 25),
(26, '2026_04_29_003141_add_admin_response_to_engineer_requests_table', 26);

-- --------------------------------------------------------

--
-- Table structure for table `owner`
--

CREATE TABLE `owner` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `working_hours` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `upgrade_price` varchar(255) DEFAULT NULL,
  `upgrade_features` longtext DEFAULT NULL,
  `upgrade_plans_json` longtext DEFAULT NULL,
  `upgrade_request_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_upgrade_request_json` longtext DEFAULT NULL,
  `upgrade_requests_log` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `owner`
--

INSERT INTO `owner` (`id`, `name`, `phone`, `whatsapp`, `email`, `address`, `working_hours`, `website`, `facebook`, `twitter`, `instagram`, `linkedin`, `upgrade_price`, `upgrade_features`, `upgrade_plans_json`, `upgrade_request_count`, `last_upgrade_request_json`, `upgrade_requests_log`, `created_at`, `updated_at`) VALUES
(1, 'منصة الصيانة', '+966 54 155 289', '+966 54 155 289', '1@1.1', 'المملكة العربية السعودية، الرياض', 'من الأحد إلى الخميس | 8:00 صباحاً - 5:00 مساءً', NULL, NULL, NULL, NULL, NULL, '1999 ريال / سنة', 'المحفظة المالية للعميل: مستحقات، دفعات، فواتير، ربط الزيارات الإضافية/الطوارئ بفواتير مستقلة.\nالاستيراد والتصدير Excel/CSV: تعبئة العملاء والمواقع والزيارات دفعة واحدة.\nبوابة عميل خارجية: العميل يرى زياراته، المرفقات، حالة العقود، والفواتير.\nقنوات إشعارات متعددة: WhatsApp + Telegram + SMS + Email (بدل الاعتماد على البريد فقط).\nبوت محادثة ذكي للصيانة: يجيب من بيانات النظام (عقود، زيارات، مهام، مرفقات) وليس مجرد نص ثابت.\nنظام مرفقات احترافي: نسخ احتياطي تلقائي (Cloud), Versioning, صلاحيات مشاهدة دقيقة.\nSLA وتصعيد تلقائي: إذا تأخرت مهمة/زيارة يتم تصعيدها تلقائيًا للمدير مع تنبيه.\nتطبيق ميداني أقوى للمهندس: Check-in GPS، توثيق صور قبل/بعد، توقيع العميل، عمل أوفلاين.\nإدارة قطع الغيار والمخزون: ربط كل مهمة بالمواد المستهلكة والتكلفة.\nلوحة ذكاء أعمال متقدمة: KPI تنفيذ المهندسين، ربحية العقود، عبء العمل، وتوقع التأخير.\nصلاحيات وتدقيق (Audit Trail): تتبع من غيّر ماذا ومتى + صلاحيات دقيقة أكثر من Admin/Engineer.\nاختبارات وأتمتة تشغيل: رفع الاعتمادية (اختبارات فعلية + Jobs/Scheduler للمهام الثقيلة).', '[{\"name\":\"الباقة الأساسية\",\"price\":\"1149 ريال \\/ شهر\",\"strength\":45,\"tag\":\"Entry\",\"features\":[\"لوحة متابعة الزيارات والعقود الأساسية\",\"تقارير تشغيل شهرية مختصرة\",\"إشعارات Email\",\"إدارة عملاء ومواقع بدون حدود منخفضة\",\"دعم فني قياسي خلال ساعات العمل\"]},{\"name\":\"الباقة الاحترافية\",\"price\":\"299 ريال \\/ شهر\",\"strength\":78,\"tag\":\"Most Popular\",\"highlight\":true,\"features\":[\"المحفظة المالية للعميل (مستحقات + دفعات + فواتير)\",\"الاستيراد والتصدير Excel\\/CSV\",\"قنوات إشعارات متعددة: WhatsApp + Telegram + SMS + Email\",\"SLA وتصعيد تلقائي للمهام والزيارات المتأخرة\",\"تقارير KPI للمهندسين والعقود\",\"نسخ احتياطي Cloud للمرفقات مع Versioning\",\"صلاحيات متقدمة + Audit Trail\"]},{\"name\":\"باقة المؤسسات\",\"price\":\"599 ريال \\/ شهر\",\"strength\":96,\"tag\":\"Enterprise\",\"features\":[\"بوابة عميل خارجية كاملة (عقود\\/زيارات\\/فواتير\\/مرفقات)\",\"بوت صيانة ذكي مرتبط ببيانات النظام الفعلية\",\"تطبيق ميداني متقدم: GPS Check-in + صور قبل\\/بعد + توقيع\",\"إدارة مخزون وقطع غيار مرتبطة بكل مهمة\",\"تحليلات ذكاء أعمال تنبؤية (توقع التأخير والعبء)\",\"واجهات API وتكاملات خارجية حسب الحاجة\",\"دعم أولوية عالية + مدير حساب مخصص\"]}]', 1, '{\"requested_at\":\"2026-04-25 20:59:18\",\"plan_name\":\"الباقة الأساسية\",\"plan_price\":\"1149 ريال \\/ شهر\",\"customer_name\":\"HUSSAM\",\"customer_email\":\"eng.7ussameltayb3@gmail.com\",\"customer_phone\":null,\"note\":null}', '[{\"requested_at\":\"2026-04-25 20:59:18\",\"plan_name\":\"الباقة الأساسية\",\"plan_price\":\"1149 ريال \\/ شهر\",\"customer_name\":\"HUSSAM\",\"customer_email\":\"eng.7ussameltayb3@gmail.com\",\"customer_phone\":null,\"note\":null}]', '2026-04-25 17:30:00', '2026-04-25 17:59:18');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `new_contract_days` int(11) NOT NULL DEFAULT 30,
  `expiring_contract_days` int(11) NOT NULL DEFAULT 30,
  `visit_reminder_days` int(11) NOT NULL DEFAULT 7,
  `mail_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `mail_mailer` varchar(255) NOT NULL DEFAULT 'smtp',
  `mail_host` varchar(255) DEFAULT NULL,
  `mail_port` int(10) UNSIGNED NOT NULL DEFAULT 587,
  `mail_username` varchar(255) DEFAULT NULL,
  `mail_password` varchar(255) DEFAULT NULL,
  `mail_encryption` varchar(255) DEFAULT 'tls',
  `mail_from_address` varchar(255) DEFAULT NULL,
  `mail_from_name` varchar(255) DEFAULT 'Maintenance ERP',
  `company_name` varchar(255) DEFAULT NULL,
  `n8n_webhook_url` varchar(255) DEFAULT NULL,
  `email_assistant_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `email_assistant_generate_used` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `email_assistant_generate_limit` int(10) UNSIGNED NOT NULL DEFAULT 100,
  `email_assistant_mail_host` varchar(255) DEFAULT NULL,
  `email_assistant_mail_port` int(10) UNSIGNED DEFAULT NULL,
  `email_assistant_mail_username` varchar(255) DEFAULT NULL,
  `email_assistant_mail_password` varchar(255) DEFAULT NULL,
  `email_assistant_mail_encryption` varchar(255) DEFAULT NULL,
  `email_assistant_mail_from_address` varchar(255) DEFAULT NULL,
  `email_assistant_mail_from_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `logo_image` varchar(255) DEFAULT NULL COMMENT 'اسم ملف الشعار',
  `logo_path` varchar(255) DEFAULT NULL COMMENT 'مسار الشعار كامل',
  `background_image` varchar(255) DEFAULT NULL COMMENT 'اسم ملف الخلفية',
  `background_path` varchar(255) DEFAULT NULL COMMENT 'مسار الخلفية كامل',
  `engineer_tracking_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `learn_bot_enabled` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `new_contract_days`, `expiring_contract_days`, `visit_reminder_days`, `mail_enabled`, `mail_mailer`, `mail_host`, `mail_port`, `mail_username`, `mail_password`, `mail_encryption`, `mail_from_address`, `mail_from_name`, `company_name`, `n8n_webhook_url`, `email_assistant_enabled`, `email_assistant_generate_used`, `email_assistant_generate_limit`, `email_assistant_mail_host`, `email_assistant_mail_port`, `email_assistant_mail_username`, `email_assistant_mail_password`, `email_assistant_mail_encryption`, `email_assistant_mail_from_address`, `email_assistant_mail_from_name`, `created_at`, `updated_at`, `logo_image`, `logo_path`, `background_image`, `background_path`, `engineer_tracking_enabled`, `learn_bot_enabled`) VALUES
(1, 28, 29, 7, 0, 'smtp', 'smtp.hostinger.com', 587, NULL, NULL, 'tls', NULL, 'Maintenance ERP', 'شركتي', 'https://n8n.hussamn8n.cloud/webhook/maintenance-email-assistant', 1, 0, 20, 'smtp.hostinger.com', 587, 'admin.riyadh@shirayan.com', 'Shirayan.1234', 'tls', 'admin.riyadh@shirayan.com', 'Maintenance ERP', '2026-04-24 15:26:43', '2026-04-28 21:55:41', 'logo-1777293906.png', 'logos/logo-1777293906.png', NULL, NULL, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `sites`
--

CREATE TABLE `sites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) NOT NULL,
  `manager_phone` varchar(255) DEFAULT NULL,
  `google_maps_link` text DEFAULT NULL,
  `work_type` varchar(255) NOT NULL,
  `contract_start` date DEFAULT NULL,
  `contract_end` date DEFAULT NULL,
  `routine_visits` int(11) DEFAULT NULL,
  `emergency_visits` int(11) DEFAULT NULL,
  `work_description` text DEFAULT NULL,
  `work_start` date DEFAULT NULL,
  `expected_end` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `work_area_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `storage_quotas`
--

CREATE TABLE `storage_quotas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT 'default',
  `total_bytes` bigint(20) UNSIGNED NOT NULL DEFAULT 53687091200,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `storage_quotas`
--

INSERT INTO `storage_quotas` (`id`, `name`, `total_bytes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'default', 10737418240, 1, '2026-04-25 03:55:50', '2026-04-25 03:55:50');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `task_scope` varchar(255) DEFAULT 'customer',
  `task_type` varchar(255) NOT NULL,
  `priority_level` varchar(255) NOT NULL DEFAULT 'medium',
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `site_id` bigint(20) UNSIGNED DEFAULT NULL,
  `visit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `emergency_details` varchar(255) DEFAULT NULL,
  `emergency_visit_kind` varchar(255) DEFAULT NULL,
  `emergency_visit_number` int(10) UNSIGNED DEFAULT NULL,
  `engineer_id` bigint(20) UNSIGNED NOT NULL,
  `engineer_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`engineer_ids`)),
  `description` text NOT NULL,
  `requires_documentation` tinyint(1) NOT NULL DEFAULT 1,
  `scheduled_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'progress',
  `execution_stage` varchar(255) DEFAULT 'assigned',
  `blocked_reason_code` varchar(255) DEFAULT NULL,
  `blocked_reason_note` text DEFAULT NULL,
  `engineer_report` text DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `on_route_at` timestamp NULL DEFAULT NULL,
  `arrived_at` timestamp NULL DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `paused_at` timestamp NULL DEFAULT NULL,
  `last_progress_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upgrade_requests`
--

CREATE TABLE `upgrade_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `request_type` varchar(30) NOT NULL,
  `plan_name` varchar(255) DEFAULT NULL,
  `plan_price` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `work_area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `last_latitude` decimal(10,7) DEFAULT NULL,
  `last_longitude` decimal(10,7) DEFAULT NULL,
  `last_location_at` timestamp NULL DEFAULT NULL,
  `last_location_status` varchar(30) NOT NULL DEFAULT 'unknown',
  `location_onboarding_completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`, `updated_at`, `work_area_id`, `remember_token`, `last_latitude`, `last_longitude`, `last_location_at`, `last_location_status`, `location_onboarding_completed_at`) VALUES
(1, 'System Admin', 'admin@waleed.com', '054582157', '$2y$12$SAF9iRApfq.f5pFKJI8LeumiIFD88zZTXDwty8385kqo65Y/YmbrG', 'admin', '2026-04-24 15:19:26', '2026-04-24 15:19:26', NULL, 'GYVCN7pR7Aep2mWdElc7iIElNatRONaCMWJFqyJIqOknZ4vn9mbET1eZrDQ3', NULL, NULL, NULL, 'unknown', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_work_areas`
--

CREATE TABLE `user_work_areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `work_area_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

CREATE TABLE `visits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_id` bigint(20) UNSIGNED NOT NULL,
  `visit_number` int(11) NOT NULL,
  `scheduled_date` date NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_areas`
--

CREATE TABLE `work_areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activation_codes`
--
ALTER TABLE `activation_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `activation_codes_code_unique` (`code`);

--
-- Indexes for table `activation_licenses`
--
ALTER TABLE `activation_licenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activation_licenses_code_id_foreign` (`code_id`);

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_messages_user_id_foreign` (`user_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_unified_number_unique` (`unified_number`);

--
-- Indexes for table `engineer_requests`
--
ALTER TABLE `engineer_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `engineer_requests_customer_id_foreign` (`customer_id`),
  ADD KEY `engineer_requests_site_id_foreign` (`site_id`),
  ADD KEY `engineer_requests_engineer_id_status_index` (`engineer_id`,`status`),
  ADD KEY `engineer_requests_request_scope_created_at_index` (`request_scope`,`created_at`);

--
-- Indexes for table `engineer_tracking_schedules`
--
ALTER TABLE `engineer_tracking_schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `engineer_tracking_schedules_day_of_week_unique` (`day_of_week`);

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
-- Indexes for table `job_sites`
--
ALTER TABLE `job_sites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_sites_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `map_locations`
--
ALTER TABLE `map_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `map_locations_created_by_foreign` (`created_by`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `owner`
--
ALTER TABLE `owner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sites`
--
ALTER TABLE `sites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sites_customer_id_foreign` (`customer_id`),
  ADD KEY `sites_work_area_id_foreign` (`work_area_id`);

--
-- Indexes for table `storage_quotas`
--
ALTER TABLE `storage_quotas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `storage_quotas_name_unique` (`name`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_user_id_foreign` (`user_id`);

--
-- Indexes for table `upgrade_requests`
--
ALTER TABLE `upgrade_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `upgrade_requests_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_work_area_id_foreign` (`work_area_id`);

--
-- Indexes for table `user_work_areas`
--
ALTER TABLE `user_work_areas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_work_areas_user_id_work_area_id_unique` (`user_id`,`work_area_id`),
  ADD KEY `user_work_areas_work_area_id_foreign` (`work_area_id`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visits_site_id_foreign` (`site_id`);

--
-- Indexes for table `work_areas`
--
ALTER TABLE `work_areas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activation_codes`
--
ALTER TABLE `activation_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `activation_licenses`
--
ALTER TABLE `activation_licenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `engineer_requests`
--
ALTER TABLE `engineer_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `engineer_tracking_schedules`
--
ALTER TABLE `engineer_tracking_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
-- AUTO_INCREMENT for table `job_sites`
--
ALTER TABLE `job_sites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `map_locations`
--
ALTER TABLE `map_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `owner`
--
ALTER TABLE `owner`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sites`
--
ALTER TABLE `sites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `storage_quotas`
--
ALTER TABLE `storage_quotas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `upgrade_requests`
--
ALTER TABLE `upgrade_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_work_areas`
--
ALTER TABLE `user_work_areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `work_areas`
--
ALTER TABLE `work_areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activation_licenses`
--
ALTER TABLE `activation_licenses`
  ADD CONSTRAINT `activation_licenses_code_id_foreign` FOREIGN KEY (`code_id`) REFERENCES `activation_codes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `engineer_requests`
--
ALTER TABLE `engineer_requests`
  ADD CONSTRAINT `engineer_requests_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `engineer_requests_engineer_id_foreign` FOREIGN KEY (`engineer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `engineer_requests_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `job_sites`
--
ALTER TABLE `job_sites`
  ADD CONSTRAINT `job_sites_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `map_locations`
--
ALTER TABLE `map_locations`
  ADD CONSTRAINT `map_locations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sites`
--
ALTER TABLE `sites`
  ADD CONSTRAINT `sites_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sites_work_area_id_foreign` FOREIGN KEY (`work_area_id`) REFERENCES `work_areas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `upgrade_requests`
--
ALTER TABLE `upgrade_requests`
  ADD CONSTRAINT `upgrade_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_work_area_id_foreign` FOREIGN KEY (`work_area_id`) REFERENCES `work_areas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_work_areas`
--
ALTER TABLE `user_work_areas`
  ADD CONSTRAINT `user_work_areas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_work_areas_work_area_id_foreign` FOREIGN KEY (`work_area_id`) REFERENCES `work_areas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `visits`
--
ALTER TABLE `visits`
  ADD CONSTRAINT `visits_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
