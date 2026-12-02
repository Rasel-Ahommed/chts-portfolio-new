-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 01, 2026 at 10:09 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `adpanel`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `username`, `email_verified_at`, `image`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin', NULL, '6a686e09783041785228809.png', '$2y$12$kFrIHGNoR0TpdoOeRd/6QOp4qJ.xlZy1RWeRaXhhlZzQ/Th0ZS52q', '1Eitx6yZzc0dG0CPnA8Jv1BjJzBzB8CbwYVvT021eC9TjkxcihofKXA7bxUK', '2026-07-25 12:19:11', '2026-07-28 02:53:31');

-- --------------------------------------------------------

--
-- Table structure for table `admin_notifications`
--

CREATE TABLE `admin_notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL DEFAULT '0',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `click_url` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_resets`
--

CREATE TABLE `admin_password_resets` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_password_resets`
--

INSERT INTO `admin_password_resets` (`id`, `email`, `token`, `status`, `created_at`) VALUES
(1, 'admin@gmail.com', '501426', 1, '2026-07-25 06:28:04'),
(2, 'admin@gmail.com', '466655', 1, '2026-07-25 06:28:17'),
(3, 'admin@gmail.com', '970410', 0, '2026-07-25 06:28:54');

-- --------------------------------------------------------

--
-- Table structure for table `device_tokens`
--

CREATE TABLE `device_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL DEFAULT '0',
  `is_app` tinyint(1) NOT NULL DEFAULT '0',
  `token` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `extensions`
--

CREATE TABLE `extensions` (
  `id` bigint UNSIGNED NOT NULL,
  `act` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `script` text COLLATE utf8mb4_unicode_ci,
  `shortcode` text COLLATE utf8mb4_unicode_ci COMMENT 'object',
  `support` text COLLATE utf8mb4_unicode_ci COMMENT 'help section',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `frontends`
--

CREATE TABLE `frontends` (
  `id` bigint UNSIGNED NOT NULL,
  `data_keys` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_values` longtext COLLATE utf8mb4_unicode_ci,
  `seo_content` longtext COLLATE utf8mb4_unicode_ci,
  `tempname` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `frontends`
--

INSERT INTO `frontends` (`id`, `data_keys`, `data_values`, `seo_content`, `tempname`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'hero.data', '{\"heading\":\"Voluptatum quia sequ\",\"subheading\":\"Iste quo enim simili\",\"image\":\"6a64ab459b2771784982341.png\"}', NULL, NULL, NULL, '2026-07-25 06:25:41', '2026-07-25 06:25:41'),
(2, 'seo.data', '{\"keywords\":[],\"description\":\"\",\"social_title\":\"\",\"social_description\":\"\",\"image\":null}', NULL, NULL, NULL, '2026-07-25 06:31:03', '2026-07-25 06:31:03'),
(3, 'policy_pages.element', '{\"title\":\"Privacy Policy\",\"slug\":\"privacy-policy\",\"details\":\"<h3>Privacy Policy<\\/h3><p>We take your <b>privacy<\\/b> seriously.<\\/p><ul><li>Point one<\\/li><li>Point two<\\/li><\\/ul>\"}', NULL, NULL, 'privacy-policy', '2026-07-28 01:06:03', '2026-07-28 02:36:22'),
(4, 'policy_pages.element', '{\"title\":\"Terms of Service\",\"slug\":\"terms-of-service\",\"details\":\"<p>These are our terms.<\\/p>\"}', NULL, NULL, 'terms-of-service', '2026-07-28 01:06:19', '2026-07-28 01:06:19'),
(5, 'cookie.data', '{\"short_desc\":\"We use cookies to improve your experience.\",\"description\":\"<p>This site uses cookies for analytics and preferences.<\\/p>\",\"status\":1}', NULL, NULL, NULL, '2026-07-28 01:56:53', '2026-07-28 01:56:53');

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `site_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cur_text` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'currency text',
  `cur_sym` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'currency symbol',
  `email_from` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_from_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_template` text COLLATE utf8mb4_unicode_ci,
  `sms_template` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms_from` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_template` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_color` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_color` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_config` text COLLATE utf8mb4_unicode_ci COMMENT 'email configuration',
  `sms_config` text COLLATE utf8mb4_unicode_ci,
  `firebase_config` text COLLATE utf8mb4_unicode_ci,
  `global_shortcodes` text COLLATE utf8mb4_unicode_ci,
  `kv` tinyint(1) NOT NULL DEFAULT '0',
  `ev` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'email verification, 0 - dont check, 1 - check',
  `en` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'email notification, 0 - dont send, 1 - send',
  `sv` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'mobile verication, 0 - dont check, 1 - check',
  `sn` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'sms notification, 0 - dont send, 1 - send',
  `pn` tinyint(1) NOT NULL DEFAULT '1',
  `force_ssl` tinyint(1) NOT NULL DEFAULT '0',
  `in_app_payment` tinyint(1) NOT NULL DEFAULT '1',
  `maintenance_mode` tinyint(1) NOT NULL DEFAULT '0',
  `secure_password` tinyint(1) NOT NULL DEFAULT '0',
  `agree` tinyint(1) NOT NULL DEFAULT '0',
  `multi_language` tinyint(1) NOT NULL DEFAULT '1',
  `registration` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: Off, 1: On',
  `active_template` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `socialite_credentials` text COLLATE utf8mb4_unicode_ci,
  `last_cron` datetime DEFAULT NULL,
  `available_version` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `system_customized` tinyint(1) NOT NULL DEFAULT '0',
  `paginate_number` int NOT NULL DEFAULT '0',
  `visitor_request_limit` int UNSIGNED NOT NULL DEFAULT '60',
  `visitor_time_minutes` int UNSIGNED NOT NULL DEFAULT '1',
  `visitor_lock_minutes` int UNSIGNED NOT NULL DEFAULT '1',
  `visitor_record` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0: dont record visitor data, 1: record',
  `currency_format` tinyint NOT NULL DEFAULT '0' COMMENT '1=>Both, 2=>Text Only, 3=>Symbol Only',
  `config_progress` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `general_settings`
--

INSERT INTO `general_settings` (`id`, `site_name`, `cur_text`, `cur_sym`, `email_from`, `email_from_name`, `email_template`, `sms_template`, `sms_from`, `push_title`, `push_template`, `base_color`, `secondary_color`, `mail_config`, `sms_config`, `firebase_config`, `global_shortcodes`, `kv`, `ev`, `en`, `sv`, `sn`, `pn`, `force_ssl`, `in_app_payment`, `maintenance_mode`, `secure_password`, `agree`, `multi_language`, `registration`, `active_template`, `socialite_credentials`, `last_cron`, `available_version`, `system_customized`, `paginate_number`, `visitor_request_limit`, `visitor_time_minutes`, `visitor_lock_minutes`, `visitor_record`, `currency_format`, `config_progress`, `created_at`, `updated_at`) VALUES
(1, 'Laramin', 'USD', '$', 'info@viserlab.com', '{{site_name}}', '<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\">\r\n  <!--[if !mso]><!-->\r\n  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">\r\n  <!--<![endif]-->\r\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n  <title></title>\r\n  <style type=\"text/css\">\r\n.ReadMsgBody { width: 100%; background-color: #ffffff; }\r\n.ExternalClass { width: 100%; background-color: #ffffff; }\r\n.ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height: 100%; }\r\nhtml { width: 100%; }\r\nbody { -webkit-text-size-adjust: none; -ms-text-size-adjust: none; margin: 0; padding: 0; }\r\ntable { border-spacing: 0; table-layout: fixed; margin: 0 auto;border-collapse: collapse; }\r\ntable table table { table-layout: auto; }\r\n.yshortcuts a { border-bottom: none !important; }\r\nimg:hover { opacity: 0.9 !important; }\r\na { color: #0087ff; text-decoration: none; }\r\n.textbutton a { font-family: \'open sans\', arial, sans-serif !important;}\r\n.btn-link a { color:#FFFFFF !important;}\r\n\r\n@media only screen and (max-width: 480px) {\r\nbody { width: auto !important; }\r\n*[class=\"table-inner\"] { width: 90% !important; text-align: center !important; }\r\n*[class=\"table-full\"] { width: 100% !important; text-align: center !important; }\r\n/* image */\r\nimg[class=\"img1\"] { width: 100% !important; height: auto !important; }\r\n}\r\n</style>\r\n\r\n\r\n\r\n  <table bgcolor=\"#414a51\" width=\"100%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n    <tbody><tr>\r\n      <td height=\"50\"></td>\r\n    </tr>\r\n    <tr>\r\n      <td align=\"center\" style=\"text-align:center;vertical-align:top;font-size:0;\">\r\n        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\">\r\n          <tbody><tr>\r\n            <td align=\"center\" width=\"600\">\r\n              <!--header-->\r\n              <table class=\"table-inner\" width=\"95%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n                <tbody><tr>\r\n                  <td bgcolor=\"#0087ff\" style=\"border-top-left-radius:6px; border-top-right-radius:6px;text-align:center;vertical-align:top;font-size:0;\" align=\"center\">\r\n                    <table width=\"90%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n                      <tbody><tr>\r\n                        <td height=\"20\"></td>\r\n                      </tr>\r\n                      <tr>\r\n                        <td align=\"center\" style=\"font-family: \'Open sans\', Arial, sans-serif; color:#FFFFFF; font-size:16px; font-weight: bold;\">This is a System Generated Email</td>\r\n                      </tr>\r\n                      <tr>\r\n                        <td height=\"20\"></td>\r\n                      </tr>\r\n                    </tbody></table>\r\n                  </td>\r\n                </tr>\r\n              </tbody></table>\r\n              <!--end header-->\r\n              <table class=\"table-inner\" width=\"95%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n                <tbody><tr>\r\n                  <td bgcolor=\"#FFFFFF\" align=\"center\" style=\"text-align:center;vertical-align:top;font-size:0;\">\r\n                    <table align=\"center\" width=\"90%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n                      <tbody><tr>\r\n                        <td height=\"35\"></td>\r\n                      </tr>\r\n                      <!--logo-->\r\n                      <tr>\r\n                        <td align=\"center\" style=\"vertical-align:top;font-size:0;\">\r\n                          <a href=\"#\">\r\n                            <img style=\"display:block; line-height:0px; font-size:0px; border:0px;\" src=\"https://script.viserlab.com/apps/cdn/demo-logo.png\" width=\"220\" alt=\"img\">\r\n                          </a>\r\n                        </td>\r\n                      </tr>\r\n                      <!--end logo-->\r\n                      <tr>\r\n                        <td height=\"40\"></td>\r\n                      </tr>\r\n                      <!--headline-->\r\n                      <tr>\r\n                        <td align=\"center\" style=\"font-family: \'Open Sans\', Arial, sans-serif; font-size: 22px;color:#414a51;font-weight: bold;\">Hello {{fullname}} ({{username}})</td>\r\n                      </tr>\r\n                      <!--end headline-->\r\n                      <tr>\r\n                        <td align=\"center\" style=\"text-align:center;vertical-align:top;font-size:0;\">\r\n                          <table width=\"40\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n                            <tbody><tr>\r\n                              <td height=\"20\" style=\" border-bottom:3px solid #0087ff;\"></td>\r\n                            </tr>\r\n                          </tbody></table>\r\n                        </td>\r\n                      </tr>\r\n                      <tr>\r\n                        <td height=\"20\"></td>\r\n                      </tr>\r\n                      <!--content-->\r\n                      <tr>\r\n                        <td align=\"left\" style=\"font-family: \'Open sans\', Arial, sans-serif; color:#7f8c8d; font-size:16px; line-height: 28px;\">{{message}}</td>\r\n                      </tr>\r\n                      <!--end content-->\r\n                      <tr>\r\n                        <td height=\"40\"></td>\r\n                      </tr>\r\n              \r\n                    </tbody></table>\r\n                  </td>\r\n                </tr>\r\n                <tr>\r\n                  <td height=\"45\" align=\"center\" bgcolor=\"#f4f4f4\" style=\"border-bottom-left-radius:6px;border-bottom-right-radius:6px;\">\r\n                    <table align=\"center\" width=\"90%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\r\n                      <tbody><tr>\r\n                        <td height=\"10\"></td>\r\n                      </tr>\r\n                      <!--preference-->\r\n                      <tr>\r\n                        <td class=\"preference-link\" align=\"center\" style=\"font-family: \'Open sans\', Arial, sans-serif; color:#95a5a6; font-size:14px;\">\r\n                          © 2024 <a href=\"#\">{{site_name}}</a>&nbsp;. All Rights Reserved. \r\n                        </td>\r\n                      </tr>\r\n                      <!--end preference-->\r\n                      <tr>\r\n                        <td height=\"10\"></td>\r\n                      </tr>\r\n                    </tbody></table>\r\n                  </td>\r\n                </tr>\r\n              </tbody></table>\r\n            </td>\r\n          </tr>\r\n        </tbody></table>\r\n      </td>\r\n    </tr>\r\n    <tr>\r\n      <td height=\"60\"></td>\r\n    </tr>\r\n  </tbody></table>', 'hi {{fullname}} ({{username}}), {{message}}', '{{site_name}}', '{{site_name}}', 'hi {{fullname}} ({{username}}), {{message}}', '51ff00', '063862', '{\"name\":\"php\"}', '{\"name\":\"clickatell\",\"clickatell\":{\"api_key\":\"----------------\"},\"infobip\":{\"username\":\"------------8888888\",\"password\":\"-----------------\"},\"message_bird\":{\"api_key\":\"-------------------\"},\"nexmo\":{\"api_key\":\"----------------------\",\"api_secret\":\"----------------------\"},\"sms_broadcast\":{\"username\":\"----------------------\",\"password\":\"-----------------------------\"},\"twilio\":{\"account_sid\":\"-----------------------\",\"auth_token\":\"---------------------------\",\"from\":\"----------------------\"},\"text_magic\":{\"username\":\"-----------------------\",\"apiv2_key\":\"-------------------------------\"},\"custom\":{\"method\":\"get\",\"url\":\"https:\\/\\/hostname.com\\/demo-api-v1\",\"headers\":{\"name\":[\"api_key\"],\"value\":[\"test_api 555\"]},\"body\":{\"name\":[\"from_number\"],\"value\":[\"5657545757\"]}}}', '{\"apiKey\":\"AIzaSyCmTNRy6QAvgWouAPukcupnrgysv0cQyJE\",\"authDomain\":\"laramin-99210.firebaseapp.com\",\"projectId\":\"laramin-99210\",\"storageBucket\":\"laramin-99210.firebasestorage.app\",\"messagingSenderId\":\"118330915856\",\"appId\":\"1:118330915856:web:be838cf07f656a9f44de95\",\"measurementId\":\"G-MWPV2VED4W\"}', '{\n    \"site_name\":\"Name of your site\",\n    \"site_currency\":\"Currency of your site\",\n    \"currency_symbol\":\"Symbol of currency\"\n}', 0, 1, 1, 0, 1, 1, 0, 0, 0, 0, 1, 1, 1, 'basic', '{\"google\":{\"client_id\":\"------------\",\"client_secret\":\"-------------\",\"status\":1},\"facebook\":{\"client_id\":\"------\",\"client_secret\":\"------\",\"status\":0},\"linkedin\":{\"client_id\":\"-----\",\"client_secret\":\"-----\",\"status\":0}}', '2025-05-31 10:12:24', '1.0', 0, 20, 60, 1, 1, 1, 1, '[\"general_setting\",\"logo_favicon\",\"notification_template\",\"deposit_method\",\"withdrawal_method\",\"seo\"]', NULL, '2026-07-28 00:12:45');

-- --------------------------------------------------------

--
-- Table structure for table `ip_blacklists`
--

CREATE TABLE `ip_blacklists` (
  `id` bigint UNSIGNED NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ip_blacklists`
--

INSERT INTO `ip_blacklists` (`id`, `ip_address`, `reason`, `created_at`, `updated_at`) VALUES
(2, '87.236.176.105', NULL, '2026-07-26 01:24:05', '2026-07-26 01:24:05');

-- --------------------------------------------------------

--
-- Table structure for table `isp_blacklists`
--

CREATE TABLE `isp_blacklists` (
  `id` bigint UNSIGNED NOT NULL,
  `isp_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_07_11_000001_create_admins_table', 1),
(3, '2026_07_17_000001_create_notification_templates_table', 1),
(4, '2026_07_17_000002_create_notification_logs_table', 1),
(5, '2026_07_17_000003_create_admin_notifications_table', 1),
(6, '2026_07_17_000004_create_general_settings_table', 1),
(7, '2026_07_18_000001_create_frontends_table', 1),
(8, '2026_07_18_000002_create_pages_table', 1),
(9, '2026_07_18_000003_create_extensions_table', 1),
(10, '2026_07_25_000001_drop_tempname_from_pages_table', 2),
(11, '2026_07_26_000001_create_ip_blacklists_table', 3),
(12, '2026_07_26_000002_create_isp_blacklists_table', 4),
(13, '2026_07_26_000003_add_visitor_throttle_to_general_settings_table', 5),
(14, '2026_07_26_000003_create_device_tokens_table', 6),
(15, '2026_07_26_181133_update_users_table_for_user_auth_profile_fields', 6),
(16, '2026_07_26_181500_create_user_logins_table', 7),
(17, '2026_07_27_150000_add_user_verification_notification_templates', 8),
(18, '2026_07_28_111132_create_visitors_table', 9),
(19, '2026_07_28_121018_add_visitor_record_to_general_settings_table', 10),
(20, '2026_08_01_100722_add_visitor_time_minutes_to_general_settings_table', 11);

-- --------------------------------------------------------

--
-- Table structure for table `notification_logs`
--

CREATE TABLE `notification_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL DEFAULT '0',
  `sender` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_from` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_to` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `notification_type` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_read` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_templates`
--

CREATE TABLE `notification_templates` (
  `id` bigint UNSIGNED NOT NULL,
  `act` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_body` text COLLATE utf8mb4_unicode_ci,
  `sms_body` text COLLATE utf8mb4_unicode_ci,
  `push_body` text COLLATE utf8mb4_unicode_ci,
  `shortcodes` text COLLATE utf8mb4_unicode_ci,
  `email_status` tinyint(1) NOT NULL DEFAULT '1',
  `email_sent_from_name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_sent_from_address` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms_status` tinyint(1) NOT NULL DEFAULT '1',
  `sms_sent_from` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_status` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_templates`
--

INSERT INTO `notification_templates` (`id`, `act`, `name`, `subject`, `push_title`, `email_body`, `sms_body`, `push_body`, `shortcodes`, `email_status`, `email_sent_from_name`, `email_sent_from_address`, `sms_status`, `sms_sent_from`, `push_status`, `created_at`, `updated_at`) VALUES
(1, 'EVER_CODE', 'Verification - Email', 'Email Verification Code', '{{site_name}} Verification Center', '<div>Your email verification code is: <b style=\"font-size:24px\">{{code}}</b></div><br><div>Enter this code to complete your account verification. If you did not request it, please ignore this message.</div>', '---', '---', '{\"code\":\"Email verification code\"}', 1, '{{site_name}} Verification Center', NULL, 0, NULL, 0, '2026-07-27 04:43:50', '2026-07-27 04:43:50'),
(2, 'SVER_CODE', 'Verification - SMS', 'Verify Your Mobile Number', '{{site_name}} Verification Center', '---', 'Your mobile verification code is {{code}}. Enter this code to verify your mobile number.', '---', '{\"code\":\"SMS verification code\"}', 0, NULL, NULL, 1, NULL, 0, '2026-07-27 04:43:50', '2026-07-27 04:43:50');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secs` text COLLATE utf8mb4_unicode_ci,
  `seo_content` text COLLATE utf8mb4_unicode_ci,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `name`, `slug`, `secs`, `seo_content`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 'Home', '/', NULL, NULL, 1, '2026-07-25 07:59:57', '2026-07-25 07:59:57'),
(2, 'Contact', 'contact', NULL, NULL, 1, '2026-07-25 07:59:57', '2026-07-25 07:59:57'),
(3, 'Blogs', 'blogs', NULL, NULL, 1, '2026-07-25 07:59:57', '2026-07-25 07:59:57');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `firstname` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lastname` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dial_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '0: banned, 1: active',
  `ev` tinyint NOT NULL DEFAULT '0' COMMENT '0: email unverified, 1: email verified',
  `sv` tinyint NOT NULL DEFAULT '0' COMMENT '0: mobile unverified, 1: mobile verified',
  `profile_complete` tinyint NOT NULL DEFAULT '0',
  `ver_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'stores verification code',
  `er_code_send_at` datetime DEFAULT NULL COMMENT 'verification send time',
  `ban_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `email`, `dial_code`, `mobile`, `email_verified_at`, `password`, `image`, `country_name`, `country_code`, `city`, `state`, `zip`, `address`, `status`, `ev`, `sv`, `profile_complete`, `ver_code`, `er_code_send_at`, `ban_reason`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'User', 'Name', 'username', 'username@example.com', NULL, NULL, NULL, '$2y$12$wzlePFe9uRegKndQMAgM/uFqfcbAXtQfHR.Jy1Yya2MFaXuRMIUc2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2026-07-26 07:39:18', '2026-07-26 07:39:18'),
(2, 'Test', 'User', 'testuser', 'test@example.com', NULL, NULL, NULL, '$2y$12$1p7kWiOY1NVV9OJwG6gV/.USQEW5..8jOiLHc84xXf694I3.mG6j2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 0, 0, NULL, NULL, NULL, NULL, '2026-07-27 23:33:41', '2026-07-27 23:33:41');

-- --------------------------------------------------------

--
-- Table structure for table `user_logins`
--

CREATE TABLE `user_logins` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `user_ip` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `longitude` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `os` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_logins`
--

INSERT INTO `user_logins` (`id`, `user_id`, `user_ip`, `longitude`, `latitude`, `city`, `country_code`, `country`, `browser`, `os`, `created_at`, `updated_at`) VALUES
(1, 1, '::1', '', '', '', '', '', 'Chrome', 'Windows 10', '2026-07-26 07:40:21', '2026-07-26 07:40:21'),
(2, 1, '::1', '', '', '', '', '', 'Chrome', 'Windows 10', '2026-07-27 06:12:31', '2026-07-27 06:12:31'),
(3, 1, '::1', '', '', '', '', '', 'Chrome', 'Windows 10', '2026-08-01 00:53:54', '2026-08-01 00:53:54');

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` bigint UNSIGNED NOT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `os` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `ip`, `country`, `country_code`, `city`, `state`, `latitude`, `longitude`, `isp`, `browser`, `os`, `url`, `created_at`, `updated_at`) VALUES
(1, '203.0.113.1', 'Bangladesh', 'BD', 'Dhaka', 'Dhaka Division', '23.8103', '90.4125', 'Grameenphone', 'Chrome', 'Windows 10', 'http://adpanel.test/', '2026-07-26 23:35:26', '2026-07-27 23:35:26'),
(2, '203.0.113.2', 'Bangladesh', 'BD', 'Chittagong', 'Chittagong Division', '22.3569', '91.7832', 'Banglalink', 'Firefox', 'Ubuntu', 'http://adpanel.test/', '2026-07-22 23:35:26', '2026-07-27 23:35:26'),
(3, '198.51.100.1', 'United States', 'US', 'New York', 'New York', '40.7128', '-74.0060', 'Comcast', 'Firefox', 'Mac OS X', 'http://adpanel.test/', '2026-07-15 23:35:26', '2026-07-27 23:35:26'),
(4, '198.51.100.2', 'United States', 'US', 'Los Angeles', 'California', '34.0522', '-118.2437', 'AT&T', 'Safari', 'iPhone', 'http://adpanel.test/', '2026-07-19 23:35:26', '2026-07-27 23:35:26'),
(5, '192.0.2.1', 'India', 'IN', 'Mumbai', 'Maharashtra', '19.0760', '72.8777', 'Jio', 'Chrome', 'Android', 'http://adpanel.test/', '2026-07-07 23:35:26', '2026-07-28 00:26:57'),
(6, '192.0.2.2', 'India', 'IN', 'Delhi', 'Delhi', '28.7041', '77.1025', 'Airtel', 'Chrome', 'Windows 10', 'http://adpanel.test/', '2026-07-27 23:35:26', '2026-07-27 23:35:26'),
(7, '203.0.113.3', 'United Kingdom', 'GB', 'London', 'England', '51.5074', '-0.1278', 'BT', 'Safari', 'Mac OS X', 'http://adpanel.test/', '2026-06-22 23:35:26', '2026-07-28 00:26:57'),
(8, '198.51.100.3', 'Germany', 'DE', 'Berlin', 'Berlin', '52.5200', '13.4050', 'Deutsche Telekom', 'Edge', 'Windows 10', 'http://adpanel.test/', '2026-07-25 23:35:26', '2026-07-27 23:35:26'),
(9, '192.0.2.3', 'Canada', 'CA', 'Toronto', 'Ontario', '43.6532', '-79.3832', 'Rogers', 'Chrome', 'Windows 7', 'http://adpanel.test/', '2026-06-12 23:35:26', '2026-07-27 23:35:26'),
(10, '203.0.113.4', 'Australia', 'AU', 'Sydney', 'New South Wales', '-33.8688', '151.2093', 'Telstra', 'Chrome', 'Android', 'http://adpanel.test/', '2026-05-28 23:35:26', '2026-07-27 23:35:26'),
(12, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:45:02', '2026-08-01 00:45:02'),
(13, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:51:43', '2026-08-01 00:51:43'),
(14, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:54:03', '2026-08-01 00:54:03'),
(15, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Unknown Browser', 'Unknown OS Platform', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:55:32', '2026-08-01 00:55:32'),
(16, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Unknown Browser', 'Unknown OS Platform', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:55:33', '2026-08-01 00:55:33'),
(17, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:56:22', '2026-08-01 00:56:22'),
(18, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:56:31', '2026-08-01 00:56:31'),
(19, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:56:38', '2026-08-01 00:56:38'),
(20, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 00:56:47', '2026-08-01 00:56:47'),
(21, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 01:03:23', '2026-08-01 01:03:23'),
(22, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 01:05:48', '2026-08-01 01:05:48'),
(23, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 01:08:25', '2026-08-01 01:08:25'),
(24, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 01:10:37', '2026-08-01 01:10:37'),
(25, '127.0.0.1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Unknown Browser', 'Unknown OS Platform', 'http://rr_practice.test/adpanel', '2026-08-01 03:20:03', '2026-08-01 03:20:03'),
(26, '127.0.0.1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Unknown Browser', 'Unknown OS Platform', 'http://rr_practice.test/adpanel', '2026-08-01 03:20:10', '2026-08-01 03:20:10'),
(27, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Chrome', 'Windows 10', 'http://localhost/rr_practice/adpanel', '2026-08-01 03:40:35', '2026-08-01 03:40:35'),
(28, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Unknown Browser', 'Unknown OS Platform', 'http://localhost/rr_practice/adpanel', '2026-08-01 03:44:32', '2026-08-01 03:44:32'),
(29, '127.0.0.1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Unknown Browser', 'Unknown OS Platform', 'http://rr_practice.test/adpanel', '2026-08-01 03:44:34', '2026-08-01 03:44:34'),
(30, '::1', 'Local Development', 'LOCAL', 'Local Development', '', '0.0', '0.0', NULL, 'Unknown Browser', 'Unknown OS Platform', 'http://localhost/rr_practice/adpanel', '2026-08-01 03:44:40', '2026-08-01 03:44:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD UNIQUE KEY `admins_username_unique` (`username`);

--
-- Indexes for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_password_resets_email_index` (`email`);

--
-- Indexes for table `device_tokens`
--
ALTER TABLE `device_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `extensions`
--
ALTER TABLE `extensions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `frontends`
--
ALTER TABLE `frontends`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ip_blacklists`
--
ALTER TABLE `ip_blacklists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ip_blacklists_ip_address_unique` (`ip_address`);

--
-- Indexes for table `isp_blacklists`
--
ALTER TABLE `isp_blacklists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isp_blacklists_isp_name_unique` (`isp_name`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_templates`
--
ALTER TABLE `notification_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Indexes for table `user_logins`
--
ALTER TABLE `user_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_logins_user_id_foreign` (`user_id`),
  ADD KEY `user_logins_user_ip_index` (`user_ip`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visitors_ip_index` (`ip`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `device_tokens`
--
ALTER TABLE `device_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `extensions`
--
ALTER TABLE `extensions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `frontends`
--
ALTER TABLE `frontends`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `general_settings`
--
ALTER TABLE `general_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ip_blacklists`
--
ALTER TABLE `ip_blacklists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `isp_blacklists`
--
ALTER TABLE `isp_blacklists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `notification_logs`
--
ALTER TABLE `notification_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_templates`
--
ALTER TABLE `notification_templates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_logins`
--
ALTER TABLE `user_logins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_logins`
--
ALTER TABLE `user_logins`
  ADD CONSTRAINT `user_logins_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
