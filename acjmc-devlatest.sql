-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2026 at 03:59 AM
-- Server version: 9.2.0
-- PHP Version: 8.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `acjmc`
--

-- --------------------------------------------------------

--
-- Table structure for table `acjmcs`
--

CREATE TABLE `acjmcs` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `acjmcs`
--

INSERT INTO `acjmcs` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Admin Acjmc', NULL, NULL, NULL, '2026-03-23 13:46:37', '2026-03-23 13:46:37');

-- --------------------------------------------------------

--
-- Table structure for table `attorney_generals`
--

CREATE TABLE `attorney_generals` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attorney_generals`
--

INSERT INTO `attorney_generals` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Attorney General', NULL, NULL, NULL, '2026-03-23 13:46:37', '2026-03-23 13:46:37');

-- --------------------------------------------------------

--
-- Table structure for table `bail_statuses`
--

CREATE TABLE `bail_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bail_statuses`
--

INSERT INTO `bail_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Bail not Granted', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Bail Granted but not perfected', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Bail Granted and Perfected', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `published` tinyint(1) NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_post_comments`
--

CREATE TABLE `blog_post_comments` (
  `id` bigint UNSIGNED NOT NULL,
  `blog_post_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('acjmc-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:57:{i:0;a:4:{s:1:\"a\";i:856;s:1:\"b\";s:10:\"view stats\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:21:{i:0;i:316;i:1;i:317;i:2;i:318;i:3;i:319;i:4;i:320;i:5;i:321;i:6;i:322;i:7;i:323;i:8;i:324;i:9;i:325;i:10;i:326;i:11;i:327;i:12;i:328;i:13;i:329;i:14;i:330;i:15;i:331;i:16;i:332;i:17;i:333;i:18;i:334;i:19;i:335;i:20;i:336;}}i:1;a:4:{s:1:\"a\";i:857;s:1:\"b\";s:15:\"file complaints\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:316;i:1;i:317;i:2;i:320;i:3;i:321;i:4;i:322;i:5;i:323;i:6;i:324;}}i:2;a:4:{s:1:\"a\";i:858;s:1:\"b\";s:19:\"transfer complaints\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:316;i:1;i:317;}}i:3;a:4:{s:1:\"a\";i:859;s:1:\"b\";s:13:\"view suspects\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:9:{i:0;i:316;i:1;i:317;i:2;i:318;i:3;i:320;i:4;i:321;i:5;i:322;i:6;i:323;i:7;i:324;i:8;i:335;}}i:4;a:4:{s:1:\"a\";i:860;s:1:\"b\";s:14:\"create suspect\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:8:{i:0;i:316;i:1;i:317;i:2;i:320;i:3;i:321;i:4;i:322;i:5;i:323;i:6;i:324;i:7;i:335;}}i:5;a:4:{s:1:\"a\";i:861;s:1:\"b\";s:15:\"view complaints\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:9:{i:0;i:316;i:1;i:317;i:2;i:318;i:3;i:320;i:4;i:321;i:5;i:322;i:6;i:323;i:7;i:324;i:8;i:335;}}i:6;a:4:{s:1:\"a\";i:862;s:1:\"b\";s:27:\"view transferred complaints\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:316;i:1;i:317;i:2;i:318;i:3;i:335;}}i:7;a:4:{s:1:\"a\";i:863;s:1:\"b\";s:13:\"create report\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:16:{i:0;i:316;i:1;i:317;i:2;i:318;i:3;i:320;i:4;i:321;i:5;i:322;i:6;i:323;i:7;i:324;i:8;i:328;i:9;i:329;i:10;i:330;i:11;i:331;i:12;i:332;i:13;i:333;i:14;i:334;i:15;i:336;}}i:8;a:4:{s:1:\"a\";i:864;s:1:\"b\";s:12:\"view history\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:21:{i:0;i:316;i:1;i:317;i:2;i:318;i:3;i:319;i:4;i:320;i:5;i:321;i:6;i:322;i:7;i:323;i:8;i:324;i:9;i:325;i:10;i:326;i:11;i:327;i:12;i:328;i:13;i:329;i:14;i:330;i:15;i:331;i:16;i:332;i:17;i:333;i:18;i:334;i:19;i:335;i:20;i:336;}}i:9;a:4:{s:1:\"a\";i:865;s:1:\"b\";s:7:\"message\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:21:{i:0;i:316;i:1;i:317;i:2;i:318;i:3;i:319;i:4;i:320;i:5;i:321;i:6;i:322;i:7;i:323;i:8;i:324;i:9;i:325;i:10;i:326;i:11;i:327;i:12;i:328;i:13;i:329;i:14;i:330;i:15;i:331;i:16;i:332;i:17;i:333;i:18;i:334;i:19;i:335;i:20;i:336;}}i:10;a:4:{s:1:\"a\";i:866;s:1:\"b\";s:18:\"send dpp case file\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:316;i:1;i:317;i:2;i:320;i:3;i:321;i:4;i:322;i:5;i:323;i:6;i:324;}}i:11;a:4:{s:1:\"a\";i:867;s:1:\"b\";s:24:\"receive dpp legal advice\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:316;i:1;i:317;i:2;i:320;i:3;i:321;i:4;i:322;i:5;i:323;i:6;i:324;}}i:12;a:4:{s:1:\"a\";i:868;s:1:\"b\";s:21:\"view dpp legal advice\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:316;i:1;i:318;i:2;i:325;i:3;i:335;}}i:13;a:4:{s:1:\"a\";i:869;s:1:\"b\";s:17:\"view legal advice\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:316;i:1;i:318;i:2;i:325;i:3;i:328;i:4;i:335;}}i:14;a:4:{s:1:\"a\";i:870;s:1:\"b\";s:14:\"view case file\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:316;i:1;i:325;i:2;i:328;i:3;i:335;}}i:15;a:4:{s:1:\"a\";i:871;s:1:\"b\";s:14:\"view divisions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:318;i:1;i:325;i:2;i:327;i:3;i:328;i:4;i:335;}}i:16;a:4:{s:1:\"a\";i:872;s:1:\"b\";s:13:\"view convicts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:9:{i:0;i:318;i:1;i:327;i:2;i:328;i:3;i:329;i:4;i:330;i:5;i:331;i:6;i:332;i:7;i:335;i:8;i:336;}}i:17;a:4:{s:1:\"a\";i:873;s:1:\"b\";s:12:\"view reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:318;i:1;i:325;i:2;i:327;i:3;i:328;i:4;i:335;i:5;i:336;}}i:18;a:4:{s:1:\"a\";i:874;s:1:\"b\";s:18:\"view dpp case file\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:318;i:1;i:325;i:2;i:335;}}i:19;a:4:{s:1:\"a\";i:875;s:1:\"b\";s:17:\"create pod report\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:319;}}i:20;a:4:{s:1:\"a\";i:876;s:1:\"b\";s:19:\"view old case files\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:325;i:1;i:326;i:2;i:335;}}i:21;a:4:{s:1:\"a\";i:877;s:1:\"b\";s:17:\"receive case file\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:326;}}i:22;a:4:{s:1:\"a\";i:878;s:1:\"b\";s:21:\"receive dpp case file\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:326;}}i:23;a:4:{s:1:\"a\";i:879;s:1:\"b\";s:17:\"send legal advice\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:326;}}i:24;a:4:{s:1:\"a\";i:880;s:1:\"b\";s:21:\"send dpp legal advice\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:326;}}i:25;a:4:{s:1:\"a\";i:881;s:1:\"b\";s:20:\"create old case file\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:326;}}i:26;a:4:{s:1:\"a\";i:882;s:1:\"b\";s:12:\"create party\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:326;i:1;i:329;i:2;i:330;i:3;i:331;i:4;i:332;}}i:27;a:4:{s:1:\"a\";i:883;s:1:\"b\";s:12:\"view parties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:7:{i:0;i:326;i:1;i:328;i:2;i:329;i:3;i:330;i:4;i:331;i:5;i:332;i:6;i:335;}}i:28;a:4:{s:1:\"a\";i:884;s:1:\"b\";s:12:\"view returns\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:328;i:1;i:335;}}i:29;a:4:{s:1:\"a\";i:885;s:1:\"b\";s:20:\"forward legal advice\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:328;}}i:30;a:4:{s:1:\"a\";i:886;s:1:\"b\";s:17:\"forward case file\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:328;}}i:31;a:4:{s:1:\"a\";i:887;s:1:\"b\";s:10:\"view cases\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:328;i:1;i:331;i:2;i:332;i:3;i:335;}}i:32;a:4:{s:1:\"a\";i:888;s:1:\"b\";s:16:\"view court cases\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:329;i:1;i:330;i:2;i:335;}}i:33;a:4:{s:1:\"a\";i:889;s:1:\"b\";s:17:\"create court case\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:329;i:1;i:330;}}i:34;a:4:{s:1:\"a\";i:890;s:1:\"b\";s:13:\"create return\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:329;i:1;i:330;i:2;i:331;i:3;i:332;}}i:35;a:4:{s:1:\"a\";i:891;s:1:\"b\";s:14:\"create convict\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:329;i:1;i:330;i:2;i:331;i:3;i:332;}}i:36;a:4:{s:1:\"a\";i:892;s:1:\"b\";s:11:\"create case\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:331;i:1;i:332;}}i:37;a:4:{s:1:\"a\";i:893;s:1:\"b\";s:20:\"receive legal advice\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:331;i:1;i:332;}}i:38;a:4:{s:1:\"a\";i:894;s:1:\"b\";s:14:\"send case file\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:331;i:1;i:332;}}i:39;a:4:{s:1:\"a\";i:895;s:1:\"b\";s:13:\"create inmate\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:333;}}i:40;a:4:{s:1:\"a\";i:896;s:1:\"b\";s:12:\"view inmates\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:333;i:1;i:335;}}i:41;a:4:{s:1:\"a\";i:897;s:1:\"b\";s:23:\"generate inmates report\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:333;i:1;i:335;}}i:42;a:4:{s:1:\"a\";i:898;s:1:\"b\";s:28:\"create non custodial convict\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:334;}}i:43;a:4:{s:1:\"a\";i:899;s:1:\"b\";s:27:\"view non custodial convicts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:334;i:1;i:335;}}i:44;a:4:{s:1:\"a\";i:900;s:1:\"b\";s:27:\"create non custodial report\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:334;}}i:45;a:4:{s:1:\"a\";i:901;s:1:\"b\";s:26:\"view non custodial reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:334;}}i:46;a:4:{s:1:\"a\";i:902;s:1:\"b\";s:38:\"generate non custodial convicts report\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:334;i:1;i:335;}}i:47;a:4:{s:1:\"a\";i:903;s:1:\"b\";s:12:\"manage users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}i:48;a:4:{s:1:\"a\";i:904;s:1:\"b\";s:12:\"manage roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}i:49;a:4:{s:1:\"a\";i:905;s:1:\"b\";s:18:\"manage permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}i:50;a:4:{s:1:\"a\";i:906;s:1:\"b\";s:16:\"view pod reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}i:51;a:4:{s:1:\"a\";i:907;s:1:\"b\";s:16:\"generate returns\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}i:52;a:4:{s:1:\"a\";i:908;s:1:\"b\";s:24:\"generate convicts report\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:335;i:1;i:336;}}i:53;a:4:{s:1:\"a\";i:909;s:1:\"b\";s:16:\"generate reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}i:54;a:4:{s:1:\"a\";i:910;s:1:\"b\";s:11:\"manage blog\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}i:55;a:4:{s:1:\"a\";i:911;s:1:\"b\";s:15:\"manage contacts\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}i:56;a:4:{s:1:\"a\";i:912;s:1:\"b\";s:16:\"manage incidents\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:335;}}}s:5:\"roles\";a:21:{i:0;a:3:{s:1:\"a\";i:316;s:1:\"b\";s:6:\"police\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:317;s:1:\"b\";s:17:\"tactical-division\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:318;s:1:\"b\";s:12:\"commissioner\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:319;s:1:\"b\";s:3:\"pod\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:320;s:1:\"b\";s:3:\"dss\";s:1:\"c\";s:3:\"web\";}i:5;a:3:{s:1:\"a\";i:321;s:1:\"b\";s:4:\"efcc\";s:1:\"c\";s:3:\"web\";}i:6;a:3:{s:1:\"a\";i:322;s:1:\"b\";s:5:\"ndlea\";s:1:\"c\";s:3:\"web\";}i:7;a:3:{s:1:\"a\";i:323;s:1:\"b\";s:6:\"naptip\";s:1:\"c\";s:3:\"web\";}i:8;a:3:{s:1:\"a\";i:324;s:1:\"b\";s:13:\"civil-defence\";s:1:\"c\";s:3:\"web\";}i:9;a:3:{s:1:\"a\";i:325;s:1:\"b\";s:16:\"attorney-general\";s:1:\"c\";s:3:\"web\";}i:10;a:3:{s:1:\"a\";i:326;s:1:\"b\";s:3:\"dpp\";s:1:\"c\";s:3:\"web\";}i:11;a:3:{s:1:\"a\";i:327;s:1:\"b\";s:11:\"chief-judge\";s:1:\"c\";s:3:\"web\";}i:12;a:3:{s:1:\"a\";i:328;s:1:\"b\";s:15:\"chief-registrar\";s:1:\"c\";s:3:\"web\";}i:13;a:3:{s:1:\"a\";i:329;s:1:\"b\";s:10:\"high-court\";s:1:\"c\";s:3:\"web\";}i:14;a:3:{s:1:\"a\";i:330;s:1:\"b\";s:19:\"high-court-division\";s:1:\"c\";s:3:\"web\";}i:15;a:3:{s:1:\"a\";i:331;s:1:\"b\";s:16:\"magistrate-court\";s:1:\"c\";s:3:\"web\";}i:16;a:3:{s:1:\"a\";i:332;s:1:\"b\";s:25:\"magistrate-court-division\";s:1:\"c\";s:3:\"web\";}i:17;a:3:{s:1:\"a\";i:333;s:1:\"b\";s:9:\"custodial\";s:1:\"c\";s:3:\"web\";}i:18;a:3:{s:1:\"a\";i:334;s:1:\"b\";s:13:\"non-custodial\";s:1:\"c\";s:3:\"web\";}i:19;a:3:{s:1:\"a\";i:335;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:20;a:3:{s:1:\"a\";i:336;s:1:\"b\";s:4:\"ccrr\";s:1:\"c\";s:3:\"web\";}}}', 1774669156);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `id` bigint UNSIGNED NOT NULL,
  `caseable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `caseable_id` bigint UNSIGNED NOT NULL,
  `bail_status_id` int DEFAULT NULL,
  `case_category_id` int NOT NULL,
  `case_status_id` int NOT NULL,
  `detention_center_id` int DEFAULT NULL,
  `quarter_id` int NOT NULL,
  `magistrate_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `magisterial_district` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sections_of_law` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `filled_at` timestamp NULL DEFAULT NULL,
  `assigned_at` timestamp NULL DEFAULT NULL,
  `arraigned_at` timestamp NULL DEFAULT NULL,
  `next_adjourned_at` timestamp NULL DEFAULT NULL,
  `disposed_at` timestamp NULL DEFAULT NULL,
  `evidence` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `judgement_outcome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`id`, `caseable_type`, `caseable_id`, `bail_status_id`, `case_category_id`, `case_status_id`, `detention_center_id`, `quarter_id`, `magistrate_name`, `magisterial_district`, `court_name`, `court_number`, `charge_number`, `sections_of_law`, `filled_at`, `assigned_at`, `arraigned_at`, `next_adjourned_at`, `disposed_at`, `evidence`, `judgement_outcome`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\MagistrateCourt', 2, 3, 3, 4, 1, 1, 'fsdfgdesf', 'sdfedsf', 'sdfdsf', 'sdfdsf', 'dsfadsf', '[\"sdads\"]', NULL, '2026-03-14 23:00:00', '2026-03-22 23:00:00', '2026-03-22 23:00:00', '2026-03-15 23:00:00', NULL, NULL, '2026-03-24 15:20:36', '2026-03-24 15:20:36'),
(2, 'App\\Models\\Profiles\\MagistrateCourt', 2, 2, 2, 2, 2, 2, 'dcvdsfczvdscz', 'czxvcxzv', 'czxvcxzvcxzv', 'czxvcxzv', 'czxvczxv', '[\"zxczxc\"]', NULL, '2026-03-09 23:00:00', '2026-03-23 23:00:00', '2026-03-08 23:00:00', '2026-03-08 23:00:00', '\"[]\"', NULL, '2026-03-25 03:26:16', '2026-03-25 03:26:16'),
(3, 'App\\Models\\Profiles\\MagistrateCourt', 2, 2, 3, 10, 3, 2, 'zsdczdsxc', 'szxcdzsc', 'zcxczxc', 'zxczsxc', 'dcszdsz', '[\"zxczdsxczxc\"]', NULL, '2026-03-08 23:00:00', '2026-03-16 23:00:00', '2026-03-09 23:00:00', '2026-03-08 23:00:00', NULL, NULL, '2026-03-25 03:29:30', '2026-03-25 03:29:30'),
(4, 'App\\Models\\Profiles\\MagistrateCourt', 2, 1, 1, 4, 2, 2, 'dddddd', 'dddd', 'dddd', 'ddd', 'dddd', '[\"dddd\"]', NULL, '2026-03-10 23:00:00', '2026-03-11 23:00:00', '2026-03-16 23:00:00', '2026-03-15 23:00:00', NULL, NULL, '2026-03-26 22:48:23', '2026-03-26 22:48:23');

-- --------------------------------------------------------

--
-- Table structure for table `cases_offence`
--

CREATE TABLE `cases_offence` (
  `id` bigint UNSIGNED NOT NULL,
  `cases_id` int NOT NULL,
  `offence_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cases_offence`
--

INSERT INTO `cases_offence` (`id`, `cases_id`, `offence_id`, `created_at`, `updated_at`) VALUES
(1, 1, 228, NULL, NULL),
(2, 1, 499, NULL, NULL),
(3, 1, 247, NULL, NULL),
(4, 1, 396, NULL, NULL),
(5, 2, 499, NULL, NULL),
(6, 2, 247, NULL, NULL),
(7, 3, 396, NULL, NULL),
(8, 3, 499, NULL, NULL),
(9, 4, 519, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cases_party`
--

CREATE TABLE `cases_party` (
  `id` bigint UNSIGNED NOT NULL,
  `cases_id` int NOT NULL,
  `party_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cases_party`
--

INSERT INTO `cases_party` (`id`, `cases_id`, `party_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 1, 3, NULL, NULL),
(4, 1, 4, NULL, NULL),
(5, 2, 5, NULL, NULL),
(6, 2, 6, NULL, NULL),
(7, 2, 7, NULL, NULL),
(8, 2, 8, NULL, NULL),
(9, 3, 10, NULL, NULL),
(10, 3, 11, NULL, NULL),
(11, 3, 12, NULL, NULL),
(12, 3, 13, NULL, NULL),
(13, 4, 33, NULL, NULL),
(14, 4, 34, NULL, NULL),
(15, 4, 35, NULL, NULL),
(16, 4, 36, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cases_returns`
--

CREATE TABLE `cases_returns` (
  `id` bigint UNSIGNED NOT NULL,
  `cases_id` int NOT NULL,
  `returns_id` int NOT NULL,
  `section_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cases_returns`
--

INSERT INTO `cases_returns` (`id`, `cases_id`, `returns_id`, `section_type`, `category_type`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'assigned', 'Criminal Case', NULL, NULL),
(2, 1, 1, 'assigned', 'Remand Application', NULL, NULL),
(3, 1, 1, 'assigned', 'Continued Detention', NULL, NULL),
(4, 1, 1, 'assigned', 'Private Complaints', NULL, NULL),
(5, 1, 1, 'assigned', 'Old DPP Case', NULL, NULL),
(6, 1, 1, 'disposed', 'Criminal Case', NULL, NULL),
(7, 1, 1, 'disposed', 'Remand Application', NULL, NULL),
(8, 1, 1, 'disposed', 'Continued Detention', NULL, NULL),
(9, 1, 1, 'disposed', 'Private Complaints', NULL, NULL),
(10, 1, 1, 'disposed', 'Old DPP Case', NULL, NULL),
(11, 1, 2, 'assigned', 'Criminal Case', NULL, NULL),
(12, 1, 2, 'assigned', 'Remand Application', NULL, NULL),
(13, 1, 2, 'assigned', 'Continued Detention', NULL, NULL),
(14, 1, 2, 'assigned', 'Private Complaints', NULL, NULL),
(15, 1, 2, 'assigned', 'Old DPP Case', NULL, NULL),
(16, 1, 2, 'disposed', 'Continued Detention', NULL, NULL),
(17, 1, 2, 'disposed', 'Private Complaints', NULL, NULL),
(18, 1, 2, 'disposed', 'Old DPP Case', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `case_categories`
--

CREATE TABLE `case_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `case_categories`
--

INSERT INTO `case_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Old DPP Case', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Remand Application', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Continued Detention', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Private Complaints', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'Criminal Case', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `case_files`
--

CREATE TABLE `case_files` (
  `id` bigint UNSIGNED NOT NULL,
  `category` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `fileable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fileable_id` bigint UNSIGNED NOT NULL,
  `forwardable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `forwardable_id` bigint UNSIGNED NOT NULL,
  `forwardable_acknowledged` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receivable_acknowledged` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receivable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receivable_id` bigint UNSIGNED DEFAULT NULL,
  `remand_application_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ccr_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `offences` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `section_of_law` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `magistrate_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `magisterial_district` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `forwarded_at` timestamp NULL DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `forwardable_acknowledged_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `case_files`
--

INSERT INTO `case_files` (`id`, `category`, `fileable_type`, `fileable_id`, `forwardable_type`, `forwardable_id`, `forwardable_acknowledged`, `receivable_acknowledged`, `receivable_type`, `receivable_id`, `remand_application_number`, `ccr_number`, `offences`, `section_of_law`, `magistrate_name`, `court_name`, `court_number`, `magisterial_district`, `sent_at`, `forwarded_at`, `received_at`, `forwardable_acknowledged_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', '1', 'App\\Models\\Profiles\\Dpp', 1, 'dsfsdfsdf', 'sdfzesdf', '[\"hhhhh\"]', '[\"dasfdasf\"]', 'sadfdsaf', 'shhhhh', 'hhhh', 'hhhhh', '2026-03-22 23:00:00', '2026-03-26 19:37:24', '2026-03-26 19:46:47', '2026-03-26 19:37:17', '2026-03-26 15:14:37', '2026-03-26 19:46:47'),
(2, 1, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', '1', 'App\\Models\\Profiles\\Dpp', 1, '11111111', 'fsdfsd', '[\"sfdfdsfds\"]', '[\"esdfresfdf\"]', 'sdffsdf', 'fsdfsd', 'dfsdfdfs', 'dsfddsfd', '2026-03-15 23:00:00', '2026-03-26 18:54:41', '2026-03-26 18:55:24', '2026-03-26 18:54:30', '2026-03-26 17:09:14', '2026-03-26 18:55:24'),
(3, 1, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', '1', 'App\\Models\\Profiles\\Dpp', 1, '57536357', '53353', '[\"scsxzsxc\"]', '[\"scscz\"]', 'sczcxs', 'sccsd', 'dscsd', 'sdccsd', '2026-03-09 23:00:00', '2026-03-26 19:30:27', '2026-03-26 19:30:52', '2026-03-26 19:30:17', '2026-03-26 19:28:52', '2026-03-26 19:30:52'),
(4, 2, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', '1', 'App\\Models\\Profiles\\Dpp', 1, 'dascdasf', 'dsafzdsf', '[\"yyyyy\"]', '[\"dsfdsf\"]', 'dsfdsf', 'sdfdsf', 'sdfdsf', 'yyyyyy', '2026-03-08 23:00:00', '2026-03-26 21:03:25', '2026-03-26 21:04:01', '2026-03-26 21:03:09', '2026-03-26 21:02:09', '2026-03-26 21:04:01'),
(5, 2, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', '1', 'App\\Models\\Profiles\\Dpp', 1, 'sd', 'sd', '[\"sd\"]', '[\"ds\"]', 'sd', 'ds', 'ds', 'ds', '2026-03-04 23:00:00', '2026-03-26 22:26:24', '2026-03-26 22:27:03', '2026-03-26 22:26:17', '2026-03-26 22:23:12', '2026-03-26 22:27:03'),
(6, 2, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', '1', 'App\\Models\\Profiles\\Dpp', 1, 'sadfdasfdsaf', 'dasfdsfdsz', '[\"adsasf\"]', '[\"dsafdsf\"]', 'dsfdsf', 'sdfsfd', 'sdfdsf', 'sdfsdf', '2026-03-09 23:00:00', '2026-03-26 22:54:46', '2026-03-26 22:55:22', '2026-03-26 22:54:43', '2026-03-26 22:52:27', '2026-03-26 22:55:22'),
(7, 2, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', '1', 'App\\Models\\Profiles\\Dpp', 1, 'eeeeee', 'eeeee', '[\"eeeeee\"]', '[\"eeee\"]', 'eeee', 'eeee', 'eeee', 'eee', '2026-03-08 23:00:00', '2026-03-26 23:21:09', '2026-03-26 23:21:29', '2026-03-26 23:21:06', '2026-03-26 23:20:33', '2026-03-26 23:21:29');

-- --------------------------------------------------------

--
-- Table structure for table `case_file_party`
--

CREATE TABLE `case_file_party` (
  `id` bigint UNSIGNED NOT NULL,
  `case_file_id` int NOT NULL,
  `party_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `case_file_party`
--

INSERT INTO `case_file_party` (`id`, `case_file_id`, `party_id`, `created_at`, `updated_at`) VALUES
(1, 1, 14, NULL, NULL),
(2, 1, 15, NULL, NULL),
(3, 1, 16, NULL, NULL),
(4, 1, 17, NULL, NULL),
(5, 2, 18, NULL, NULL),
(6, 2, 19, NULL, NULL),
(7, 2, 20, NULL, NULL),
(8, 2, 21, NULL, NULL),
(9, 3, 22, NULL, NULL),
(10, 3, 23, NULL, NULL),
(11, 3, 24, NULL, NULL),
(12, 4, 25, NULL, NULL),
(13, 4, 26, NULL, NULL),
(14, 4, 27, NULL, NULL),
(15, 4, 28, NULL, NULL),
(16, 5, 29, NULL, NULL),
(17, 5, 30, NULL, NULL),
(18, 5, 31, NULL, NULL),
(19, 5, 32, NULL, NULL),
(20, 6, 37, NULL, NULL),
(21, 6, 38, NULL, NULL),
(22, 6, 39, NULL, NULL),
(23, 6, 40, NULL, NULL),
(24, 7, 41, NULL, NULL),
(25, 7, 42, NULL, NULL),
(26, 7, 43, NULL, NULL),
(27, 7, 44, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `case_statuses`
--

CREATE TABLE `case_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `case_statuses`
--

INSERT INTO `case_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Plea', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Hearing', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Defence', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Preliminary Objections', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'No Case Submission', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(6, 'Motion', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(7, 'Addresses', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(8, 'Ruling', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(9, 'Judgement/Sentence', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(10, 'Mention', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `central_criminal_record_registries`
--

CREATE TABLE `central_criminal_record_registries` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `central_criminal_record_registries`
--

INSERT INTO `central_criminal_record_registries` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Central Criminal Record Registry', NULL, NULL, NULL, '2026-03-23 13:46:36', '2026-03-23 13:46:36');

-- --------------------------------------------------------

--
-- Table structure for table `charge_numbers`
--

CREATE TABLE `charge_numbers` (
  `id` bigint UNSIGNED NOT NULL,
  `chargeable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `chargeable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chief_judges`
--

CREATE TABLE `chief_judges` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chief_judges`
--

INSERT INTO `chief_judges` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Chief Judge', NULL, NULL, NULL, '2026-03-23 13:46:39', '2026-03-23 13:46:39');

-- --------------------------------------------------------

--
-- Table structure for table `chief_registrars`
--

CREATE TABLE `chief_registrars` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chief_registrars`
--

INSERT INTO `chief_registrars` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Chief Registrar', NULL, NULL, NULL, '2026-03-23 13:46:36', '2026-03-23 13:46:36');

-- --------------------------------------------------------

--
-- Table structure for table `civil_defences`
--

CREATE TABLE `civil_defences` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `civil_defences`
--

INSERT INTO `civil_defences` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Civil Defence Acjmc', NULL, NULL, NULL, '2026-03-23 13:46:38', '2026-03-23 13:46:38');

-- --------------------------------------------------------

--
-- Table structure for table `commissioners`
--

CREATE TABLE `commissioners` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `commissioners`
--

INSERT INTO `commissioners` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Commissioner Of Police', NULL, NULL, NULL, '2026-03-23 13:46:35', '2026-03-23 13:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint UNSIGNED NOT NULL,
  `complaint_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `complaint_id` bigint UNSIGNED NOT NULL,
  `complaint_from_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `complaint_from_id` bigint UNSIGNED DEFAULT NULL,
  `creator_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `creator_id` bigint UNSIGNED NOT NULL,
  `complaint_status_id` int NOT NULL,
  `crime_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `incident_at` timestamp NULL DEFAULT NULL,
  `complaint_at` timestamp NULL DEFAULT NULL,
  `transferred_at` timestamp NULL DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `court_at` timestamp NULL DEFAULT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `court_location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `court_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `officers` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `complaint_type`, `complaint_id`, `complaint_from_type`, `complaint_from_id`, `creator_type`, `creator_id`, `complaint_status_id`, `crime_number`, `title`, `location`, `incident_at`, `complaint_at`, `transferred_at`, `description`, `department`, `court_at`, `charge_number`, `court_name`, `court_location`, `court_number`, `officers`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Police', 72, NULL, NULL, 'App\\Models\\Profiles\\Police', 72, 1, '435346', 'sgfdsgfsd', 'dsffddfs', '2026-03-21 23:00:00', '2026-03-08 23:00:00', NULL, 'sdfdsdffd', 'fsfdsfds', '2026-03-20 23:00:00', '444444334', 'fdsfdfsd', 'fdsfdfd', 'fdsfdsf', '[]', '2026-03-23 14:05:22', '2026-03-23 14:07:45'),
(2, 'App\\Models\\Profiles\\Police', 72, NULL, NULL, 'App\\Models\\Profiles\\Police', 72, 2, '4334354', 'dsdssd', '6437546', '2026-03-21 23:00:00', '2026-03-08 23:00:00', NULL, '433453', 'ffddf', '2026-03-20 23:00:00', '234242', 'fdfsfs', 'sdsffs', '3443', '[\"sdfffdsfv\"]', '2026-03-23 14:08:45', '2026-03-25 09:26:44'),
(3, 'App\\Models\\Profiles\\Police', 72, NULL, NULL, 'App\\Models\\Profiles\\Police', 72, 3, '345454', '5434345', '34455432', '2026-03-21 23:00:00', '2026-03-07 23:00:00', NULL, 'ergdregdsfrfd', 'dsffdsdsf', '2026-03-14 23:00:00', 'xxxessd', 'dasdasdas', 'sdfdsfsdfds', '324344343', NULL, '2026-03-23 16:19:25', '2026-03-23 16:19:25'),
(4, 'App\\Models\\Profiles\\Police', 72, NULL, NULL, 'App\\Models\\Profiles\\Police', 72, 3, 'fdfgfgfdx', 'hgggcgfhcg', 'gfhgffghj', '2026-03-08 23:00:00', '2026-03-08 23:00:00', NULL, 'ygjhfcfghfcyghcfhhvbj', 'ggycugjhfgv', '2026-03-14 23:00:00', 'hgcghhfgcgcfhcgfhggghgcg', 'sdhjfdsjbfds', 'sdsddssd', 'rw4543543453', '[\"hgvjhhjvhvvhghv\"]', '2026-03-23 16:36:47', '2026-03-23 16:36:47'),
(5, 'App\\Models\\Profiles\\Police', 72, NULL, NULL, 'App\\Models\\Profiles\\Police', 72, 1, 'yudewfw', 'wef', 'wedf', '2026-03-04 23:00:00', '2026-03-03 23:00:00', NULL, 'wed', 'wed', NULL, '', '', '', '', '\"[\\\"eq\\\"]\"', '2026-03-24 12:14:49', '2026-03-24 12:14:49'),
(6, 'App\\Models\\Profiles\\Police', 72, NULL, NULL, 'App\\Models\\Profiles\\Police', 72, 1, 'wed', 'ewf', 'ewf', '2026-03-18 23:00:00', '2026-03-03 23:00:00', NULL, 'wedf', 'ewd', NULL, '', '', '', '', '\"[\\\"wec\\\"]\"', '2026-03-24 12:15:53', '2026-03-24 12:15:53'),
(7, 'App\\Models\\Profiles\\Police', 72, NULL, NULL, 'App\\Models\\Profiles\\Police', 72, 3, 'dfdfd', 'hgcg', 'fdfgcfg', '2026-03-22 23:00:00', '2026-03-15 23:00:00', NULL, 'ggdfcfgh', 'gcfhfghc', NULL, '', '', '', '', '\"[\\\"jhvhgjvhg\\\"]\"', '2026-03-24 12:21:19', '2026-03-24 12:21:19'),
(8, 'App\\Models\\Profiles\\Police', 9, NULL, NULL, 'App\\Models\\Profiles\\Police', 9, 2, 'gfgf', 'tyuyc', 'dw', '2026-03-10 23:00:00', '2026-03-03 23:00:00', NULL, 'djv c', 'wdc', NULL, '', '', '', '', '\"[\\\"cdw\\\"]\"', '2026-03-24 12:44:48', '2026-03-24 12:44:48'),
(9, 'App\\Models\\Profiles\\Police', 72, NULL, NULL, 'App\\Models\\Profiles\\Police', 72, 1, 'ddddd', 'ddddd', 'ddddd', '2026-03-16 23:00:00', '2026-03-16 23:00:00', NULL, 'ddddddd', 'ddddd', '2026-03-15 23:00:00', 'dddd', 'dddd', 'ddddd', 'dddd', '\"[\\\"ddddd\\\"]\"', '2026-03-26 12:12:41', '2026-03-26 12:12:41');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_offence`
--

CREATE TABLE `complaint_offence` (
  `id` bigint UNSIGNED NOT NULL,
  `complaint_id` bigint UNSIGNED NOT NULL,
  `offence_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_offence`
--

INSERT INTO `complaint_offence` (`id`, `complaint_id`, `offence_id`, `created_at`, `updated_at`) VALUES
(1, 1, 228, NULL, NULL),
(2, 2, 217, NULL, NULL),
(3, 3, 247, NULL, NULL),
(4, 4, 228, NULL, NULL),
(5, 5, 247, NULL, NULL),
(6, 5, 396, NULL, NULL),
(7, 5, 499, NULL, NULL),
(8, 5, 228, NULL, NULL),
(9, 6, 499, NULL, NULL),
(10, 6, 247, NULL, NULL),
(11, 6, 228, NULL, NULL),
(12, 7, 228, NULL, NULL),
(13, 7, 499, NULL, NULL),
(14, 7, 247, NULL, NULL),
(15, 8, 499, NULL, NULL),
(16, 8, 247, NULL, NULL),
(17, 8, 396, NULL, NULL),
(18, 9, 228, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `complaint_statuses`
--

CREATE TABLE `complaint_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_statuses`
--

INSERT INTO `complaint_statuses` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Under Investigation', 'Complaint is currently being investigated', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Concluded Investigation', 'Investigation has been completed', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Charged To Court', 'Complaint has been charged to court', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Closed', 'Complaint has been closed', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_suspect`
--

CREATE TABLE `complaint_suspect` (
  `id` bigint UNSIGNED NOT NULL,
  `complaint_id` bigint UNSIGNED NOT NULL,
  `suspect_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_suspect`
--

INSERT INTO `complaint_suspect` (`id`, `complaint_id`, `suspect_id`, `created_at`, `updated_at`) VALUES
(1, 3, 1, NULL, NULL),
(2, 4, 1, NULL, NULL),
(3, 5, 1, NULL, NULL),
(4, 6, 1, NULL, NULL),
(5, 7, 2, NULL, NULL),
(6, 8, 3, NULL, NULL),
(7, 9, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `complaint_victim`
--

CREATE TABLE `complaint_victim` (
  `id` bigint UNSIGNED NOT NULL,
  `complaint_id` bigint UNSIGNED NOT NULL,
  `victim_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_victim`
--

INSERT INTO `complaint_victim` (`id`, `complaint_id`, `victim_id`, `created_at`, `updated_at`) VALUES
(1, 9, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `complaint_witness`
--

CREATE TABLE `complaint_witness` (
  `id` bigint UNSIGNED NOT NULL,
  `complaint_id` bigint UNSIGNED NOT NULL,
  `witness_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_witness`
--

INSERT INTO `complaint_witness` (`id`, `complaint_id`, `witness_id`, `created_at`, `updated_at`) VALUES
(1, 9, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `response_message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `responder_id` bigint UNSIGNED DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `convicts`
--

CREATE TABLE `convicts` (
  `id` bigint UNSIGNED NOT NULL,
  `convictable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `convictable_id` bigint UNSIGNED NOT NULL,
  `status_id` int DEFAULT NULL,
  `category_id` int NOT NULL,
  `fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` timestamp NULL DEFAULT NULL,
  `religion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tribe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `court_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `magistrate_judge` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `convicted_at` timestamp NULL DEFAULT NULL,
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sentence` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `convicts`
--

INSERT INTO `convicts` (`id`, `convictable_type`, `convictable_id`, `status_id`, `category_id`, `fname`, `mname`, `lname`, `phone_number`, `state`, `lga`, `nationality`, `dob`, `religion`, `tribe`, `gender`, `court_number`, `magistrate_judge`, `convicted_at`, `court_name`, `occupation`, `sentence`, `created_at`, `updated_at`, `charge_number`) VALUES
(1, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 1, 'zxcvdfxcv', 'xcvz', 'xchttp://acjmc.test/user/parties/details/4xdcv', '', 'Edo', 'Ovia North-East', 'Nigerian', '2026-03-09 23:00:00', 'zxczxc', 'xczzxc', 'Male', 'rwet345w', 'dscvfdxcv', '2026-03-02 23:00:00', 'xcvzxdfv', 'szcxdxzv', 'cdvfdsvczx', '2026-03-25 03:52:39', '2026-03-25 03:52:39', 'xcvxcv'),
(2, 'App\\Models\\Profiles\\HighCourt', 1, NULL, 2, 'ssfsdsds', 'dsdsdsdsds', 'dsdsdsddds', '', 'Akwa Ibom', 'Ibiono Ibom', 'Nigerian', '2026-03-08 23:00:00', 'ddsdsds', 'dsdsdsds', 'Male', '444334', 'dssdsd', '2026-03-03 23:00:00', 'dsdsdss', 'dsdsdsdds', 'dsdsdsds', '2026-03-27 01:30:41', '2026-03-27 01:30:41', 'dsdsdsdds');

-- --------------------------------------------------------

--
-- Table structure for table `convict_categories`
--

CREATE TABLE `convict_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `convict_categories`
--

INSERT INTO `convict_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Convict', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Sex Offender', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Juvenile', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `convict_offence`
--

CREATE TABLE `convict_offence` (
  `id` bigint UNSIGNED NOT NULL,
  `convict_id` bigint UNSIGNED NOT NULL,
  `offence_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `convict_offence`
--

INSERT INTO `convict_offence` (`id`, `convict_id`, `offence_id`, `created_at`, `updated_at`) VALUES
(1, 1, 499, NULL, NULL),
(2, 2, 499, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `convict_report`
--

CREATE TABLE `convict_report` (
  `id` bigint UNSIGNED NOT NULL,
  `convict_id` int NOT NULL,
  `report_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `convict_report`
--

INSERT INTO `convict_report` (`id`, `convict_id`, `report_id`, `created_at`, `updated_at`) VALUES
(1, 1, 8, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `convict_statuses`
--

CREATE TABLE `convict_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `convict_statuses`
--

INSERT INTO `convict_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Free', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'In Detention', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Released on Bail', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `court_cases`
--

CREATE TABLE `court_cases` (
  `id` bigint UNSIGNED NOT NULL,
  `caseable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `caseable_id` bigint UNSIGNED NOT NULL,
  `bail_status_id` int DEFAULT NULL,
  `case_status_id` int DEFAULT NULL,
  `court_case_category_id` int DEFAULT NULL,
  `detention_center_id` int DEFAULT NULL,
  `quarter_id` int NOT NULL,
  `judicial_division` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `judge_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sections_of_law` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `filled_at` timestamp NULL DEFAULT NULL,
  `assigned_at` timestamp NULL DEFAULT NULL,
  `arraigned_at` timestamp NULL DEFAULT NULL,
  `next_adjourned_at` timestamp NULL DEFAULT NULL,
  `disposed_at` timestamp NULL DEFAULT NULL,
  `evidence` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `judgement_outcome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `court_cases`
--

INSERT INTO `court_cases` (`id`, `caseable_type`, `caseable_id`, `bail_status_id`, `case_status_id`, `court_case_category_id`, `detention_center_id`, `quarter_id`, `judicial_division`, `judge_name`, `court_name`, `court_number`, `charge_number`, `sections_of_law`, `filled_at`, `assigned_at`, `arraigned_at`, `next_adjourned_at`, `disposed_at`, `evidence`, `judgement_outcome`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\HighCourt', 1, 1, 2, 2, 2, 1, 'jjjjjj', 'jjjjj', 'jjjjj', 'jjjjj', 'jjjj', '[\"jjjjjjj\"]', '2026-03-03 23:00:00', '2026-03-11 23:00:00', '2026-03-12 23:00:00', '2026-03-11 23:00:00', '2026-03-11 23:00:00', '\"[\\\"sdsdsd\\\"]\"', NULL, '2026-03-27 01:23:27', '2026-03-27 01:23:27');

-- --------------------------------------------------------

--
-- Table structure for table `court_case_categories`
--

CREATE TABLE `court_case_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `court_case_categories`
--

INSERT INTO `court_case_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Bail Application', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Appeal', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Criminal Case', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `court_case_offence`
--

CREATE TABLE `court_case_offence` (
  `id` bigint UNSIGNED NOT NULL,
  `court_case_id` int NOT NULL,
  `offence_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `court_case_offence`
--

INSERT INTO `court_case_offence` (`id`, `court_case_id`, `offence_id`, `created_at`, `updated_at`) VALUES
(1, 1, 228, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `court_case_party`
--

CREATE TABLE `court_case_party` (
  `id` bigint UNSIGNED NOT NULL,
  `court_case_id` int NOT NULL,
  `party_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `court_case_party`
--

INSERT INTO `court_case_party` (`id`, `court_case_id`, `party_id`, `created_at`, `updated_at`) VALUES
(1, 1, 45, NULL, NULL),
(2, 1, 46, NULL, NULL),
(3, 1, 47, NULL, NULL),
(4, 1, 48, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `court_case_returns`
--

CREATE TABLE `court_case_returns` (
  `id` bigint UNSIGNED NOT NULL,
  `court_case_id` int NOT NULL,
  `returns_id` int NOT NULL,
  `section_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `custodials`
--

CREATE TABLE `custodials` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `custodials`
--

INSERT INTO `custodials` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Custodial Service', NULL, NULL, NULL, '2026-03-23 13:46:37', '2026-03-23 13:46:37'),
(2, 'Porthacourt Custodial Service', NULL, NULL, NULL, '2026-03-23 13:46:39', '2026-03-23 13:46:39');

-- --------------------------------------------------------

--
-- Table structure for table `detention_centers`
--

CREATE TABLE `detention_centers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detention_centers`
--

INSERT INTO `detention_centers` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Bori Custodial Center', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Port-Harcourt Maximum Custodial Center', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Ahoda Custodial Center', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Degema Custodial Center', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `dpps`
--

CREATE TABLE `dpps` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dpps`
--

INSERT INTO `dpps` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Dpp Department', NULL, NULL, NULL, '2026-03-23 13:46:36', '2026-03-23 13:46:36');

-- --------------------------------------------------------

--
-- Table structure for table `dpp_case_files`
--

CREATE TABLE `dpp_case_files` (
  `id` bigint UNSIGNED NOT NULL,
  `sendable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sendable_id` bigint UNSIGNED NOT NULL,
  `receivable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `receivable_id` bigint UNSIGNED NOT NULL,
  `ccr_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `complainant` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `receivable_acknowledged` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dpp_case_files`
--

INSERT INTO `dpp_case_files` (`id`, `sendable_type`, `sendable_id`, `receivable_type`, `receivable_id`, `ccr_number`, `complainant`, `ipo`, `receivable_acknowledged`, `received_at`, `sent_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Police', 72, 'App\\Models\\Profiles\\Dpp', 1, 'dsffssf', 'sfsdfds', 'dsffdsfds', '1', '2026-03-26 10:16:14', '2026-03-24 09:58:44', '2026-03-24 09:58:44', '2026-03-26 10:16:14'),
(2, 'App\\Models\\Profiles\\Police', 9, 'App\\Models\\Profiles\\Dpp', 1, 'dsafdsf', 'cfedsfz', 'dsfdsfz', '1', '2026-03-24 13:06:24', '2026-03-24 13:05:31', '2026-03-24 13:05:31', '2026-03-24 13:06:24'),
(3, 'App\\Models\\Profiles\\Police', 9, 'App\\Models\\Profiles\\Dpp', 1, 'sdc', 'sdc', 'd', '1', '2026-03-24 13:10:26', '2026-03-24 13:09:49', '2026-03-24 13:09:49', '2026-03-24 13:10:26'),
(4, 'App\\Models\\Profiles\\Police', 9, 'App\\Models\\Profiles\\Dpp', 1, 'vewfuvwefu', 'mrs okafor', 'yyayay', '1', '2026-03-24 13:17:14', '2026-03-24 13:16:51', '2026-03-24 13:16:51', '2026-03-24 13:17:14'),
(5, 'App\\Models\\Profiles\\Police', 9, 'App\\Models\\Profiles\\Dpp', 1, 'dsd', 'wd', 'wdc', '1', '2026-03-24 14:47:14', '2026-03-24 14:46:25', '2026-03-24 14:46:25', '2026-03-24 14:47:14'),
(6, 'App\\Models\\Profiles\\Police', 72, 'App\\Models\\Profiles\\Dpp', 1, 'dcvdfsfgds', 'fdsgdsgds', 'dfsfzdsfds', '1', '2026-03-25 02:08:55', NULL, '2026-03-25 02:07:50', '2026-03-25 02:08:55'),
(7, 'App\\Models\\Profiles\\Police', 72, 'App\\Models\\Profiles\\Dpp', 1, 'dsfsdfsdf', 'sdfsdfsd', 'sdfipo', '1', '2026-03-26 10:09:33', NULL, '2026-03-26 08:51:22', '2026-03-26 10:09:33'),
(8, 'App\\Models\\Profiles\\Police', 72, 'App\\Models\\Profiles\\Dpp', 1, '67676700', 'David braide', 'Kelly okechukwu', '1', '2026-03-26 10:19:18', NULL, '2026-03-26 10:17:23', '2026-03-26 10:19:18'),
(9, 'App\\Models\\Profiles\\Police', 9, 'App\\Models\\Profiles\\Dpp', 1, 'gggggg', 'gggggg', 'ggggggg', '1', '2026-03-26 22:37:58', NULL, '2026-03-26 22:35:02', '2026-03-26 22:37:58');

-- --------------------------------------------------------

--
-- Table structure for table `dpp_case_file_suspect`
--

CREATE TABLE `dpp_case_file_suspect` (
  `id` bigint UNSIGNED NOT NULL,
  `dpp_case_file_id` int NOT NULL,
  `suspect_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dpp_case_file_suspect`
--

INSERT INTO `dpp_case_file_suspect` (`id`, `dpp_case_file_id`, `suspect_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, NULL, NULL),
(2, 2, 3, NULL, NULL),
(3, 3, 3, NULL, NULL),
(4, 4, 3, NULL, NULL),
(5, 5, 3, NULL, NULL),
(6, 6, 2, NULL, NULL),
(7, 7, 2, NULL, NULL),
(8, 7, 1, NULL, NULL),
(9, 8, 2, NULL, NULL),
(10, 9, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dpp_information_fileds`
--

CREATE TABLE `dpp_information_fileds` (
  `id` bigint UNSIGNED NOT NULL,
  `fileable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fileable_id` bigint UNSIGNED NOT NULL,
  `ccr_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `complainant` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `filed_at` timestamp NULL DEFAULT NULL,
  `court_filed` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `receivable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receivable_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dpp_information_fileds`
--

INSERT INTO `dpp_information_fileds` (`id`, `fileable_type`, `fileable_id`, `ccr_number`, `complainant`, `ipo`, `filed_at`, `court_filed`, `charge_number`, `created_at`, `updated_at`, `receivable_type`, `receivable_id`) VALUES
(1, 'App\\Models\\Profiles\\Dpp', 1, 'sdc', 'sdc', 'd', '2026-03-02 23:00:00', 'wfwed', 'wd', '2026-03-24 13:10:47', '2026-03-25 03:05:12', 'App\\Models\\Profiles\\Police', 9),
(2, 'App\\Models\\Profiles\\Dpp', 1, 'vewfuvwefu', 'mrs okafor', 'yyayay', '2026-03-02 23:00:00', 'thavh', 'eky323', '2026-03-24 13:18:50', '2026-03-25 03:05:12', 'App\\Models\\Profiles\\Police', 9),
(3, 'App\\Models\\Profiles\\Dpp', 1, 'dsd', 'wd', 'wdc', '2026-03-03 23:00:00', 'kokoko', 'whdcvd32', '2026-03-24 14:47:38', '2026-03-25 03:05:12', 'App\\Models\\Profiles\\Police', 9),
(4, 'App\\Models\\Profiles\\Dpp', 1, 'dcvdfsfgds', 'fdsgdsgds', 'dfsfzdsfds', '2026-03-09 23:00:00', 'szfcdscz', 'zscxzx', '2026-03-25 02:09:19', '2026-03-25 03:05:12', 'App\\Models\\Profiles\\Police', 72),
(5, 'App\\Models\\Profiles\\Dpp', 1, 'dsffssf', 'sfsdfds', 'dsffdsfds', '2026-03-09 23:00:00', 'hjdfsghzfhfsd', 'adfdaf1111111', '2026-03-26 10:18:01', '2026-03-26 10:18:01', 'App\\Models\\Profiles\\Police', 72),
(6, 'App\\Models\\Profiles\\Dpp', 1, '67676700', 'David braide', 'Kelly okechukwu', '2026-03-09 23:00:00', 'theft', '4353theft', '2026-03-26 10:19:49', '2026-03-26 10:19:49', 'App\\Models\\Profiles\\Police', 72);

-- --------------------------------------------------------

--
-- Table structure for table `dpp_information_filed_suspect`
--

CREATE TABLE `dpp_information_filed_suspect` (
  `id` bigint UNSIGNED NOT NULL,
  `dpp_information_filed_id` int NOT NULL,
  `suspect_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dpp_information_filed_suspect`
--

INSERT INTO `dpp_information_filed_suspect` (`id`, `dpp_information_filed_id`, `suspect_id`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, NULL),
(2, 2, 3, NULL, NULL),
(3, 3, 3, NULL, NULL),
(4, 4, 2, NULL, NULL),
(5, 5, 2, NULL, NULL),
(6, 6, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dpp_legal_advice`
--

CREATE TABLE `dpp_legal_advice` (
  `id` bigint UNSIGNED NOT NULL,
  `status_id` int DEFAULT NULL,
  `sendable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sendable_id` bigint UNSIGNED NOT NULL,
  `receivable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `receivable_id` bigint UNSIGNED NOT NULL,
  `ccr_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `complainant` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `receivable_acknowledged` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dpp_legal_advice`
--

INSERT INTO `dpp_legal_advice` (`id`, `status_id`, `sendable_type`, `sendable_id`, `receivable_type`, `receivable_id`, `ccr_number`, `complainant`, `ipo`, `receivable_acknowledged`, `received_at`, `sent_at`, `created_at`, `updated_at`) VALUES
(1, 3, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 9, 'dsafdsf', 'cfedsfz', 'dsfdsfz', '1', '2026-03-24 13:11:11', '2026-03-24 13:06:54', '2026-03-24 13:06:24', '2026-03-24 13:11:11'),
(2, 1, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 9, 'sdc', 'sdc', 'd', '1', '2026-03-24 13:11:39', '2026-03-24 13:10:47', '2026-03-24 13:10:26', '2026-03-24 13:11:39'),
(3, 1, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 9, 'vewfuvwefu', 'mrs okafor', 'yyayay', '1', '2026-03-24 13:19:38', '2026-03-24 13:18:50', '2026-03-24 13:17:14', '2026-03-24 13:19:38'),
(4, 1, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 9, 'dsd', 'wd', 'wdc', '1', '2026-03-24 14:48:03', '2026-03-24 14:47:38', '2026-03-24 14:47:14', '2026-03-24 14:48:03'),
(5, 1, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 72, 'dcvdfsfgds', 'fdsgdsgds', 'dfsfzdsfds', '1', '2026-03-25 02:10:12', '2026-03-25 02:09:19', '2026-03-25 02:08:55', '2026-03-25 02:10:12'),
(6, 2, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 72, 'dsfsdfsdf', 'sdfsdfsd', 'sdfipo', '1', '2026-03-26 10:11:55', '2026-03-26 10:10:58', '2026-03-26 10:09:33', '2026-03-26 10:11:55'),
(7, 1, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 72, 'dsffssf', 'sfsdfds', 'dsffdsfds', '1', '2026-03-26 10:18:15', '2026-03-26 10:18:01', '2026-03-26 10:16:14', '2026-03-26 10:18:15'),
(8, 1, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 72, '67676700', 'David braide', 'Kelly okechukwu', NULL, NULL, '2026-03-26 10:19:49', '2026-03-26 10:19:18', '2026-03-26 10:19:49'),
(9, 3, 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\Police', 9, 'gggggg', 'gggggg', 'ggggggg', NULL, NULL, '2026-03-26 22:38:40', '2026-03-26 22:37:58', '2026-03-26 22:38:40');

-- --------------------------------------------------------

--
-- Table structure for table `dpp_legal_advice_suspect`
--

CREATE TABLE `dpp_legal_advice_suspect` (
  `id` bigint UNSIGNED NOT NULL,
  `dpp_legal_advice_id` int NOT NULL,
  `suspect_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dpp_legal_advice_suspect`
--

INSERT INTO `dpp_legal_advice_suspect` (`id`, `dpp_legal_advice_id`, `suspect_id`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, NULL),
(2, 2, 3, NULL, NULL),
(3, 3, 3, NULL, NULL),
(4, 4, 3, NULL, NULL),
(5, 5, 2, NULL, NULL),
(6, 6, 2, NULL, NULL),
(7, 6, 1, NULL, NULL),
(8, 7, 2, NULL, NULL),
(9, 8, 2, NULL, NULL),
(10, 9, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dsses`
--

CREATE TABLE `dsses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dsses`
--

INSERT INTO `dsses` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Dss Acjmc', NULL, NULL, NULL, '2026-03-23 13:46:37', '2026-03-23 13:46:37');

-- --------------------------------------------------------

--
-- Table structure for table `efccs`
--

CREATE TABLE `efccs` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `efccs`
--

INSERT INTO `efccs` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Efcc Acjmc', NULL, NULL, NULL, '2026-03-23 13:46:39', '2026-03-23 13:46:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` bigint UNSIGNED NOT NULL,
  `path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `high_courts`
--

CREATE TABLE `high_courts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `high_courts`
--

INSERT INTO `high_courts` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Ahoada Judicial Division', NULL, NULL, NULL, '2026-03-23 13:46:39', '2026-03-23 13:46:39'),
(2, 'Bori Judicial Division', NULL, NULL, NULL, '2026-03-23 13:46:40', '2026-03-23 13:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `high_court_divisions`
--

CREATE TABLE `high_court_divisions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `high_court_divisions`
--

INSERT INTO `high_court_divisions` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Andoni Judicial (Family Court)', NULL, NULL, NULL, '2026-03-23 13:46:40', '2026-03-23 13:46:40'),
(2, 'Kogi Judicial (Family Court)', NULL, NULL, NULL, '2026-03-23 13:46:40', '2026-03-23 13:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `histories`
--

CREATE TABLE `histories` (
  `id` bigint UNSIGNED NOT NULL,
  `historyable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `historyable_id` bigint UNSIGNED NOT NULL,
  `history_category_id` int DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `histories`
--

INSERT INTO `histories` (`id`, `historyable_type`, `historyable_id`, `history_category_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Police', 72, 1, 'Filed a complaint with the title \'sgfdsgfsd\'.', '2026-03-23 14:05:22', '2026-03-23 14:05:22'),
(2, 'App\\Models\\Profiles\\Police', 72, 1, 'Filed a complaint with the title \'dsdssd\'.', '2026-03-23 14:08:45', '2026-03-23 14:08:45'),
(3, 'App\\Models\\Profiles\\Police', 72, 1, 'Filed a complaint with the title \'5434345\'.', '2026-03-23 16:19:25', '2026-03-23 16:19:25'),
(4, 'App\\Models\\Profiles\\Police', 72, 1, 'Filed a complaint with the title \'hgggcgfhcg\'.', '2026-03-23 16:36:47', '2026-03-23 16:36:47'),
(5, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from State Cid', '2026-03-24 09:58:45', '2026-03-24 09:58:45'),
(6, 'App\\Models\\Profiles\\Commissioner', 1, 4, 'Created a report with the title \'xxdsfdsf\'.', '2026-03-24 10:44:46', '2026-03-24 10:44:46'),
(7, 'App\\Models\\Profiles\\AttorneyGeneral', 1, 5, 'You have received a new report from Commissioner Of Police', '2026-03-24 10:44:47', '2026-03-24 10:44:47'),
(8, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', 1, 4, 'Created a report with the title \'centraldjgjjdjjg\'.', '2026-03-24 11:33:06', '2026-03-24 11:33:06'),
(9, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new report from Central Criminal Record Registry', '2026-03-24 11:33:06', '2026-03-24 11:33:06'),
(10, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', 1, 5, 'Your report titled \"centraldjgjjdjjg\" has been viewed by Commissioner Of Police', '2026-03-24 12:09:17', '2026-03-24 12:09:17'),
(11, 'App\\Models\\Profiles\\Police', 72, 1, 'Filed a complaint with the title \'wef\'.', '2026-03-24 12:14:49', '2026-03-24 12:14:49'),
(12, 'App\\Models\\Profiles\\Police', 72, 1, 'Filed a complaint with the title \'ewf\'.', '2026-03-24 12:15:53', '2026-03-24 12:15:53'),
(13, 'App\\Models\\Profiles\\Police', 72, 1, 'Filed a complaint with the title \'hgcg\'.', '2026-03-24 12:21:19', '2026-03-24 12:21:19'),
(14, 'App\\Models\\Profiles\\Police', 9, 1, 'Filed a complaint with the title \'tyuyc\'.', '2026-03-24 12:44:48', '2026-03-24 12:44:48'),
(15, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from Abuloma Division', '2026-03-24 13:05:31', '2026-03-24 13:05:31'),
(16, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-24 13:06:24', '2026-03-24 13:06:24'),
(17, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has sent legal advice to you', '2026-03-24 13:06:54', '2026-03-24 13:06:54'),
(18, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from Abuloma Division', '2026-03-24 13:09:49', '2026-03-24 13:09:49'),
(19, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-24 13:10:26', '2026-03-24 13:10:26'),
(20, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has sent legal advice to you', '2026-03-24 13:10:48', '2026-03-24 13:10:48'),
(21, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Abuloma Division has acknowledged legal advice you sent', '2026-03-24 13:11:11', '2026-03-24 13:11:11'),
(22, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Abuloma Division has acknowledged legal advice you sent', '2026-03-24 13:11:39', '2026-03-24 13:11:39'),
(23, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from Abuloma Division', '2026-03-24 13:16:51', '2026-03-24 13:16:51'),
(24, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-24 13:17:14', '2026-03-24 13:17:14'),
(25, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has sent legal advice to you', '2026-03-24 13:18:50', '2026-03-24 13:18:50'),
(26, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Abuloma Division has acknowledged legal advice you sent', '2026-03-24 13:19:38', '2026-03-24 13:19:38'),
(27, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from Abuloma Division', '2026-03-24 14:46:25', '2026-03-24 14:46:25'),
(28, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-24 14:47:14', '2026-03-24 14:47:14'),
(29, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has sent legal advice to you', '2026-03-24 14:47:38', '2026-03-24 14:47:38'),
(30, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Abuloma Division has acknowledged legal advice you sent', '2026-03-24 14:48:03', '2026-03-24 14:48:03'),
(31, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dsfsdfdsf\'.', '2026-03-24 15:18:13', '2026-03-24 15:18:13'),
(32, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dsfdsf Sdfdsf Sdfsdf\'.', '2026-03-24 15:18:36', '2026-03-24 15:18:36'),
(33, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Sdfsdf Dsfdsf Sdfdsf\'.', '2026-03-24 15:18:59', '2026-03-24 15:18:59'),
(34, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Police\'.', '2026-03-24 15:20:19', '2026-03-24 15:20:19'),
(35, 'App\\Models\\Profiles\\MagistrateCourt', 2, 2, 'Created a new case with charge number : dsfadsf', '2026-03-24 15:20:36', '2026-03-24 15:20:36'),
(36, 'App\\Models\\Profiles\\MagistrateCourt', 2, 4, 'Created a return with the title \'35435\'.', '2026-03-24 16:51:41', '2026-03-24 16:51:41'),
(37, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new return from Abuloma', '2026-03-24 16:51:41', '2026-03-24 16:51:41'),
(38, 'App\\Models\\Profiles\\MagistrateCourt', 2, 4, 'Created a return with the title \'sdfdsfds\'.', '2026-03-24 16:54:18', '2026-03-24 16:54:18'),
(39, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new return from Abuloma', '2026-03-24 16:54:18', '2026-03-24 16:54:18'),
(40, 'App\\Models\\Profiles\\MagistrateCourt', 2, 4, 'Created a return with the title \'dsds\'.', '2026-03-24 17:18:53', '2026-03-24 17:18:53'),
(41, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new return from Abuloma', '2026-03-24 17:18:53', '2026-03-24 17:18:53'),
(42, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from State Cid', '2026-03-25 02:07:50', '2026-03-25 02:07:50'),
(43, 'App\\Models\\Profiles\\Police', 72, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-25 02:08:55', '2026-03-25 02:08:55'),
(44, 'App\\Models\\Profiles\\Police', 72, 5, 'Dpp Department has sent legal advice to you', '2026-03-25 02:09:19', '2026-03-25 02:09:19'),
(45, 'App\\Models\\Profiles\\Dpp', 1, 5, 'State Cid has acknowledged legal advice you sent', '2026-03-25 02:10:12', '2026-03-25 02:10:12'),
(46, 'App\\Models\\Profiles\\MagistrateCourt', 2, 4, 'Created a return with the title \'sdfsdf\'.', '2026-03-25 03:22:42', '2026-03-25 03:22:42'),
(47, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new return from Abuloma', '2026-03-25 03:22:42', '2026-03-25 03:22:42'),
(48, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Czvxczxv\'.', '2026-03-25 03:24:08', '2026-03-25 03:24:08'),
(49, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Czxvcxzv Dsvdcxzvcds Cxzvcxzv\'.', '2026-03-25 03:24:26', '2026-03-25 03:24:26'),
(50, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Police\'.', '2026-03-25 03:24:37', '2026-03-25 03:24:37'),
(51, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Czxvczx Zcxczxc Czxczx\'.', '2026-03-25 03:24:52', '2026-03-25 03:24:52'),
(52, 'App\\Models\\Profiles\\MagistrateCourt', 2, 2, 'Created a new case with charge number : czxvczxv', '2026-03-25 03:26:16', '2026-03-25 03:26:16'),
(53, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Police\'.', '2026-03-25 03:27:21', '2026-03-25 03:27:21'),
(54, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dszcxvczxczcx Zxczxc Zxcxzc\'.', '2026-03-25 03:27:27', '2026-03-25 03:27:27'),
(55, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Adsxcadszc Dszxcdzsxc Sdzxcszxc\'.', '2026-03-25 03:28:20', '2026-03-25 03:28:20'),
(56, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Zsxczcxzxc Zxczxc Zxcxzcxzc\'.', '2026-03-25 03:28:35', '2026-03-25 03:28:35'),
(57, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Police\'.', '2026-03-25 03:28:54', '2026-03-25 03:28:54'),
(58, 'App\\Models\\Profiles\\MagistrateCourt', 2, 2, 'Created a new case with charge number : dcszdsz', '2026-03-25 03:29:30', '2026-03-25 03:29:30'),
(59, 'App\\Models\\Profiles\\MagistrateCourt', 2, 8, 'Created a convict with the name \'zxcvdfxcv xcvz xchttp://acjmc.test/user/parties/details/4xdcv\'.', '2026-03-25 03:52:39', '2026-03-25 03:52:39'),
(60, 'App\\Models\\Profiles\\Police', 9, 4, 'Created a report with the title \'dfsdf\'.', '2026-03-25 11:12:09', '2026-03-25 11:12:09'),
(61, 'App\\Models\\Profiles\\Commissioner', 1, 5, 'You have received a new report from Abuloma Division', '2026-03-25 11:12:09', '2026-03-25 11:12:09'),
(62, 'App\\Models\\Profiles\\Police', 1, 4, 'Created a report with the title \'dascdsafz\'.', '2026-03-25 11:29:17', '2026-03-25 11:29:17'),
(63, 'App\\Models\\Profiles\\Commissioner', 1, 5, 'You have received a new report from Borikiri Division', '2026-03-25 11:29:17', '2026-03-25 11:29:17'),
(64, 'App\\Models\\Profiles\\Police', 1, 5, 'Your report titled \"dascdsafz\" has been viewed by Commissioner Of Police', '2026-03-25 11:29:47', '2026-03-25 11:29:47'),
(65, 'App\\Models\\Profiles\\Police', 1, 4, 'Created a report with the title \'dsfsdg\'.', '2026-03-25 11:51:15', '2026-03-25 11:51:15'),
(66, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new report from Borikiri Division', '2026-03-25 11:51:15', '2026-03-25 11:51:15'),
(67, 'App\\Models\\Profiles\\Police', 9, 4, 'Created a report with the title \'sdfdsfz\'.', '2026-03-25 12:06:03', '2026-03-25 12:06:03'),
(68, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new report from Abuloma Division', '2026-03-25 12:06:03', '2026-03-25 12:06:03'),
(69, 'App\\Models\\Profiles\\Police', 1, 5, 'Your report titled \"dsfsdg\" has been viewed by Commissioner Of Police', '2026-03-25 12:07:30', '2026-03-25 12:07:30'),
(70, 'App\\Models\\Profiles\\Police', 9, 5, 'Your report titled \"sdfdsfz\" has been viewed by Commissioner Of Police', '2026-03-25 12:07:48', '2026-03-25 12:07:48'),
(71, 'App\\Models\\Profiles\\Police', 9, 4, 'Created a report with the title \'checheckj\'.', '2026-03-25 12:08:37', '2026-03-25 12:08:37'),
(72, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new report from Abuloma Division', '2026-03-25 12:08:37', '2026-03-25 12:08:37'),
(73, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from State Cid', '2026-03-26 08:51:22', '2026-03-26 08:51:22'),
(74, 'App\\Models\\Profiles\\Police', 72, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-26 10:09:33', '2026-03-26 10:09:33'),
(75, 'App\\Models\\Profiles\\Police', 72, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 10:10:58', '2026-03-26 10:10:58'),
(76, 'App\\Models\\Profiles\\Dpp', 1, 5, 'State Cid has acknowledged legal advice you sent', '2026-03-26 10:11:55', '2026-03-26 10:11:55'),
(77, 'App\\Models\\Profiles\\Police', 72, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-26 10:16:14', '2026-03-26 10:16:14'),
(78, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from State Cid', '2026-03-26 10:17:23', '2026-03-26 10:17:23'),
(79, 'App\\Models\\Profiles\\Police', 72, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 10:18:01', '2026-03-26 10:18:01'),
(80, 'App\\Models\\Profiles\\Dpp', 1, 5, 'State Cid has acknowledged legal advice you sent', '2026-03-26 10:18:15', '2026-03-26 10:18:15'),
(81, 'App\\Models\\Profiles\\Police', 72, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-26 10:19:18', '2026-03-26 10:19:18'),
(82, 'App\\Models\\Profiles\\Police', 72, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 10:19:49', '2026-03-26 10:19:49'),
(83, 'App\\Models\\Profiles\\Police', 72, 1, 'Filed a complaint with the title \'ddddd\'.', '2026-03-26 12:12:41', '2026-03-26 12:12:41'),
(84, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Hhhhhh\'.', '2026-03-26 15:13:48', '2026-03-26 15:13:48'),
(85, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Hhhh Hhhh Hhhh\'.', '2026-03-26 15:14:09', '2026-03-26 15:14:09'),
(86, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'EFCC\'.', '2026-03-26 15:14:18', '2026-03-26 15:14:18'),
(87, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Hhh Hhh\'.', '2026-03-26 15:14:25', '2026-03-26 15:14:25'),
(88, 'App\\Models\\Profiles\\MagistrateCourt', 2, 6, 'Case file successfully sent to Chief Registrar', '2026-03-26 15:14:37', '2026-03-26 15:14:37'),
(89, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new dpp case file from Abuloma', '2026-03-26 15:14:37', '2026-03-26 15:14:37'),
(90, 'App\\Models\\Profiles\\MagistrateCourt', 2, 4, 'Created a report with the title \'scvs\'.', '2026-03-26 15:15:39', '2026-03-26 15:15:39'),
(91, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new report from Abuloma', '2026-03-26 15:15:39', '2026-03-26 15:15:39'),
(92, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Fdfdfds\'.', '2026-03-26 17:08:16', '2026-03-26 17:08:16'),
(93, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dsffdfds Fdsdfdfs\'.', '2026-03-26 17:08:32', '2026-03-26 17:08:32'),
(94, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Police\'.', '2026-03-26 17:08:40', '2026-03-26 17:08:40'),
(95, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Fdsfsd Sdfdfs\'.', '2026-03-26 17:09:01', '2026-03-26 17:09:01'),
(96, 'App\\Models\\Profiles\\MagistrateCourt', 2, 6, 'Case file successfully sent to Chief Registrar', '2026-03-26 17:09:14', '2026-03-26 17:09:14'),
(97, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new dpp case file from Abuloma', '2026-03-26 17:09:14', '2026-03-26 17:09:14'),
(98, 'App\\Models\\Profiles\\MagistrateCourt', 2, 4, 'Created a return with the title \'dddd\'.', '2026-03-26 18:17:22', '2026-03-26 18:17:22'),
(99, 'App\\Models\\Profiles\\Acjmc', 1, 5, 'You have received a new return from Abuloma', '2026-03-26 18:17:22', '2026-03-26 18:17:22'),
(100, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has acknowledge receiving the case file you sent to them', '2026-03-26 18:54:30', '2026-03-26 18:54:30'),
(101, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar have forwarded the case file you sent to the Dpp Department', '2026-03-26 18:54:41', '2026-03-26 18:54:41'),
(102, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar have forwarded a case file to you from Abuloma', '2026-03-26 18:54:41', '2026-03-26 18:54:41'),
(103, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has acknowledge receiving the case file you forwarded to them', '2026-03-26 18:55:24', '2026-03-26 18:55:24'),
(104, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Your report titled \"scvs\" has been viewed by Chief Registrar', '2026-03-26 19:27:03', '2026-03-26 19:27:03'),
(105, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Cjsdhfsdj\'.', '2026-03-26 19:28:14', '2026-03-26 19:28:14'),
(106, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dodod Logogo\'.', '2026-03-26 19:28:21', '2026-03-26 19:28:21'),
(107, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Sdsds Cscsxzcsx\'.', '2026-03-26 19:28:32', '2026-03-26 19:28:32'),
(108, 'App\\Models\\Profiles\\MagistrateCourt', 2, 6, 'Case file successfully sent to Chief Registrar', '2026-03-26 19:28:52', '2026-03-26 19:28:52'),
(109, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new dpp case file from Abuloma', '2026-03-26 19:28:52', '2026-03-26 19:28:52'),
(110, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has acknowledge receiving the case file you sent to them', '2026-03-26 19:30:17', '2026-03-26 19:30:17'),
(111, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar have forwarded the case file you sent to the Dpp Department', '2026-03-26 19:30:27', '2026-03-26 19:30:27'),
(112, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar have forwarded a case file to you from Abuloma', '2026-03-26 19:30:27', '2026-03-26 19:30:27'),
(113, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has acknowledged receiving the case file', '2026-03-26 19:30:52', '2026-03-26 19:30:52'),
(114, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has acknowledge receiving the case file you sent to them', '2026-03-26 19:37:17', '2026-03-26 19:37:17'),
(115, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar have forwarded the case file you sent to the Dpp Department', '2026-03-26 19:37:24', '2026-03-26 19:37:24'),
(116, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar have forwarded a case file to you from Abuloma', '2026-03-26 19:37:24', '2026-03-26 19:37:24'),
(117, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has acknowledged receiving the case file', '2026-03-26 19:46:47', '2026-03-26 19:46:47'),
(118, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dsafdsf\'.', '2026-03-26 21:01:20', '2026-03-26 21:01:20'),
(119, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Yyy Yy\'.', '2026-03-26 21:01:47', '2026-03-26 21:01:47'),
(120, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'DSS\'.', '2026-03-26 21:01:54', '2026-03-26 21:01:54'),
(121, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Yyyy Yyyy\'.', '2026-03-26 21:02:02', '2026-03-26 21:02:02'),
(122, 'App\\Models\\Profiles\\MagistrateCourt', 2, 6, 'Case file successfully sent to Chief Registrar', '2026-03-26 21:02:09', '2026-03-26 21:02:09'),
(123, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new dpp case file from Abuloma', '2026-03-26 21:02:09', '2026-03-26 21:02:09'),
(124, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has acknowledge receiving the case file you sent to them', '2026-03-26 21:03:09', '2026-03-26 21:03:09'),
(125, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar have forwarded the case file you sent to the Dpp Department', '2026-03-26 21:03:25', '2026-03-26 21:03:25'),
(126, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar have forwarded a case file to you from Abuloma', '2026-03-26 21:03:25', '2026-03-26 21:03:25'),
(127, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has acknowledge receiving the case file you forwarded to them', '2026-03-26 21:04:01', '2026-03-26 21:04:01'),
(128, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 21:40:20', '2026-03-26 21:40:20'),
(129, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 21:42:22', '2026-03-26 21:42:22'),
(130, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 21:45:09', '2026-03-26 21:45:09'),
(131, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'DPP has forwarded legal advice to you', '2026-03-26 22:19:05', '2026-03-26 22:19:05'),
(132, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Sd\'.', '2026-03-26 22:22:25', '2026-03-26 22:22:25'),
(133, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Sd Sd\'.', '2026-03-26 22:22:38', '2026-03-26 22:22:38'),
(134, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'DSS\'.', '2026-03-26 22:22:45', '2026-03-26 22:22:45'),
(135, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Ds Ds\'.', '2026-03-26 22:22:49', '2026-03-26 22:22:49'),
(136, 'App\\Models\\Profiles\\MagistrateCourt', 2, 6, 'Case file successfully sent to Chief Registrar', '2026-03-26 22:23:12', '2026-03-26 22:23:12'),
(137, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new dpp case file from Abuloma', '2026-03-26 22:23:12', '2026-03-26 22:23:12'),
(138, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has acknowledge receiving the case file you sent to them', '2026-03-26 22:26:17', '2026-03-26 22:26:17'),
(139, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar have forwarded the case file you sent to the Dpp Department', '2026-03-26 22:26:24', '2026-03-26 22:26:24'),
(140, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar have forwarded a case file to you from Abuloma', '2026-03-26 22:26:24', '2026-03-26 22:26:24'),
(141, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has acknowledge receiving the case file you forwarded to them', '2026-03-26 22:27:03', '2026-03-26 22:27:03'),
(142, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 22:27:34', '2026-03-26 22:27:34'),
(143, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 22:27:34', '2026-03-26 22:27:34'),
(144, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 22:28:18', '2026-03-26 22:28:18'),
(145, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 22:28:18', '2026-03-26 22:28:18'),
(146, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has forwarded legal advice to you', '2026-03-26 22:28:41', '2026-03-26 22:28:41'),
(147, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar has acknowledged legal advice you sent', '2026-03-26 22:28:41', '2026-03-26 22:28:41'),
(148, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Abuloma has acknowledged legal advice you sent', '2026-03-26 22:29:44', '2026-03-26 22:29:44'),
(149, 'App\\Models\\Profiles\\Dpp', 1, 5, 'You have received a new dpp case file from Abuloma Division', '2026-03-26 22:35:02', '2026-03-26 22:35:02'),
(150, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has acknowledged receiving the DPP case file you sent to them', '2026-03-26 22:37:58', '2026-03-26 22:37:58'),
(151, 'App\\Models\\Profiles\\Police', 9, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 22:38:40', '2026-03-26 22:38:40'),
(152, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dddd\'.', '2026-03-26 22:47:00', '2026-03-26 22:47:00'),
(153, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dddd Dddd Ddddd\'.', '2026-03-26 22:47:12', '2026-03-26 22:47:12'),
(154, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'DSS\'.', '2026-03-26 22:47:21', '2026-03-26 22:47:21'),
(155, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dddd Ddd\'.', '2026-03-26 22:47:26', '2026-03-26 22:47:26'),
(156, 'App\\Models\\Profiles\\MagistrateCourt', 2, 2, 'Created a new case with charge number : dddd', '2026-03-26 22:48:23', '2026-03-26 22:48:23'),
(157, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Dsafdsfds\'.', '2026-03-26 22:51:33', '2026-03-26 22:51:33'),
(158, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Sdfdsf Sdfsdf\'.', '2026-03-26 22:51:45', '2026-03-26 22:51:45'),
(159, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'EFCC\'.', '2026-03-26 22:52:17', '2026-03-26 22:52:17'),
(160, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Asdsad Asdasd\'.', '2026-03-26 22:52:21', '2026-03-26 22:52:21'),
(161, 'App\\Models\\Profiles\\MagistrateCourt', 2, 6, 'Case file successfully sent to Chief Registrar', '2026-03-26 22:52:27', '2026-03-26 22:52:27'),
(162, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new dpp case file from Abuloma', '2026-03-26 22:52:27', '2026-03-26 22:52:27'),
(163, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has acknowledge receiving the case file you sent to them', '2026-03-26 22:54:43', '2026-03-26 22:54:43'),
(164, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar have forwarded the case file you sent to the Dpp Department', '2026-03-26 22:54:47', '2026-03-26 22:54:47'),
(165, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar have forwarded a case file to you from Abuloma', '2026-03-26 22:54:47', '2026-03-26 22:54:47'),
(166, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has acknowledge receiving the case file you forwarded to them', '2026-03-26 22:55:23', '2026-03-26 22:55:23'),
(167, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 23:16:10', '2026-03-26 23:16:10'),
(168, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 23:16:10', '2026-03-26 23:16:10'),
(169, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Eeeee\'.', '2026-03-26 23:20:03', '2026-03-26 23:20:03'),
(170, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Eee Eee\'.', '2026-03-26 23:20:13', '2026-03-26 23:20:13'),
(171, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'DSS\'.', '2026-03-26 23:20:18', '2026-03-26 23:20:18'),
(172, 'App\\Models\\Profiles\\MagistrateCourt', 2, 7, 'Created a party with the name \'Eeee Eee\'.', '2026-03-26 23:20:22', '2026-03-26 23:20:22'),
(173, 'App\\Models\\Profiles\\MagistrateCourt', 2, 6, 'Case file successfully sent to Chief Registrar', '2026-03-26 23:20:33', '2026-03-26 23:20:33'),
(174, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new dpp case file from Abuloma', '2026-03-26 23:20:33', '2026-03-26 23:20:33'),
(175, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has acknowledge receiving the case file you sent to them', '2026-03-26 23:21:06', '2026-03-26 23:21:06'),
(176, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar have forwarded the case file you sent to the Dpp Department', '2026-03-26 23:21:09', '2026-03-26 23:21:09'),
(177, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar have forwarded a case file to you from Abuloma', '2026-03-26 23:21:09', '2026-03-26 23:21:09'),
(178, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has acknowledge receiving the case file you forwarded to them', '2026-03-26 23:21:29', '2026-03-26 23:21:29'),
(179, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 23:21:43', '2026-03-26 23:21:43'),
(180, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Dpp Department has sent legal advice to you', '2026-03-26 23:21:43', '2026-03-26 23:21:43'),
(181, 'App\\Models\\Profiles\\HighCourt', 1, 4, 'Created a report with the title \'sdsdsddsd\'.', '2026-03-27 00:01:24', '2026-03-27 00:01:24'),
(182, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 5, 'You have received a new report from Ahoada Judicial Division', '2026-03-27 00:01:24', '2026-03-27 00:01:24'),
(183, 'App\\Models\\Profiles\\HighCourt', 1, 5, 'Your report titled \"sdsdsddsd\" has been viewed by Chief Registrar', '2026-03-27 00:05:27', '2026-03-27 00:05:27'),
(184, 'App\\Models\\Profiles\\MagistrateCourt', 2, 5, 'Chief Registrar has forwarded legal advice to you', '2026-03-27 00:06:54', '2026-03-27 00:06:54'),
(185, 'App\\Models\\Profiles\\Dpp', 1, 5, 'Chief Registrar has acknowledged legal advice you sent', '2026-03-27 00:06:54', '2026-03-27 00:06:54'),
(186, 'App\\Models\\Profiles\\HighCourt', 1, 7, 'Created a party with the name \'Jjjjjj\'.', '2026-03-27 01:21:26', '2026-03-27 01:21:26'),
(187, 'App\\Models\\Profiles\\HighCourt', 1, 7, 'Created a party with the name \'Jjjj Jjj\'.', '2026-03-27 01:21:38', '2026-03-27 01:21:38'),
(188, 'App\\Models\\Profiles\\HighCourt', 1, 7, 'Created a party with the name \'DSS\'.', '2026-03-27 01:21:45', '2026-03-27 01:21:45'),
(189, 'App\\Models\\Profiles\\HighCourt', 1, 7, 'Created a party with the name \'Jjjjj Jjjj\'.', '2026-03-27 01:21:51', '2026-03-27 01:21:51'),
(190, 'App\\Models\\Profiles\\HighCourt', 1, 2, 'Created a new case with charge number : jjjj', '2026-03-27 01:23:27', '2026-03-27 01:23:27'),
(191, 'App\\Models\\Profiles\\HighCourt', 1, 8, 'Created a convict with the name \'ssfsdsds dsdsdsdsds dsdsdsddds\'.', '2026-03-27 01:30:41', '2026-03-27 01:30:41');

-- --------------------------------------------------------

--
-- Table structure for table `history_categories`
--

CREATE TABLE `history_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `history_categories`
--

INSERT INTO `history_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Complaint Management', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Case Management', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'User Management', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Report Management', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'Notification', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(6, 'Case File Management', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(7, 'Party Management', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(8, 'Convict Management', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(9, 'Suspect Management', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `incidents`
--

CREATE TABLE `incidents` (
  `id` bigint UNSIGNED NOT NULL,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `other` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `happened_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `response_message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `responder_id` bigint UNSIGNED DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `information_fileds`
--

CREATE TABLE `information_fileds` (
  `id` bigint UNSIGNED NOT NULL,
  `fileable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fileable_id` bigint UNSIGNED NOT NULL,
  `remand_application_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ccr_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `offences` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `section_of_law` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `magistrate_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `magisterial_district` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `filed_at` timestamp NULL DEFAULT NULL,
  `court_filed` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `information_fileds`
--

INSERT INTO `information_fileds` (`id`, `fileable_type`, `fileable_id`, `remand_application_number`, `ccr_number`, `offences`, `section_of_law`, `magistrate_name`, `court_name`, `court_number`, `magisterial_district`, `filed_at`, `court_filed`, `charge_number`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Dpp', 1, 'dsfsdfsdf', 'sdfzesdf', '[\"hhhhh\"]', '[\"dasfdasf\"]', 'sadfdsaf', 'shhhhh', 'hhhh', 'hhhhh', '2026-03-25 23:00:00', 'asddsasda', 'dsadsasd', '2026-03-26 21:33:07', '2026-03-26 21:42:22'),
(2, 'App\\Models\\Profiles\\Dpp', 1, '57536357', '53353', '[\"scsxzsxc\"]', '[\"scscz\"]', 'sczcxs', 'sccsd', 'dscsd', 'sdccsd', '2026-03-09 23:00:00', 'dsadssd', 'sdsdds', '2026-03-26 21:45:09', '2026-03-26 21:45:09'),
(3, 'App\\Models\\Profiles\\Dpp', 1, 'sd', 'sd', '[\"sd\"]', '[\"ds\"]', 'sd', 'ds', 'ds', 'ds', '2026-02-28 23:00:00', 'dfgh', 'dfgh', '2026-03-26 22:28:18', '2026-03-26 22:28:18');

-- --------------------------------------------------------

--
-- Table structure for table `information_filed_party`
--

CREATE TABLE `information_filed_party` (
  `id` bigint UNSIGNED NOT NULL,
  `information_filed_id` int NOT NULL,
  `party_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `information_filed_party`
--

INSERT INTO `information_filed_party` (`id`, `information_filed_id`, `party_id`, `created_at`, `updated_at`) VALUES
(1, 1, 14, NULL, NULL),
(2, 1, 15, NULL, NULL),
(3, 1, 16, NULL, NULL),
(4, 1, 17, NULL, NULL),
(5, 2, 22, NULL, NULL),
(6, 2, 23, NULL, NULL),
(7, 2, 24, NULL, NULL),
(8, 3, 29, NULL, NULL),
(9, 3, 30, NULL, NULL),
(10, 3, 31, NULL, NULL),
(11, 3, 32, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inmates`
--

CREATE TABLE `inmates` (
  `id` bigint UNSIGNED NOT NULL,
  `inmateable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `inmateable_id` bigint UNSIGNED NOT NULL,
  `inmate_status_id` int NOT NULL,
  `inmate_category_id` int NOT NULL,
  `custody_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `admitted_at` timestamp NULL DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marital_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `residential_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `residential_lga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kin_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kin_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kin_phone_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kin_relationship` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `court_id` int DEFAULT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judge_magistrate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_of_law` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sentence` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `term` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `released_at` timestamp NULL DEFAULT NULL,
  `prosecuting_agency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remark` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `judicial_division` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `arraigned_at` timestamp NULL DEFAULT NULL,
  `sentenced_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inmate_categories`
--

CREATE TABLE `inmate_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inmate_categories`
--

INSERT INTO `inmate_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Remand Application', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Convicted', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `inmate_offence`
--

CREATE TABLE `inmate_offence` (
  `id` bigint UNSIGNED NOT NULL,
  `inmate_id` int NOT NULL,
  `offence_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inmate_report`
--

CREATE TABLE `inmate_report` (
  `id` bigint UNSIGNED NOT NULL,
  `inmate_id` int NOT NULL,
  `report_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inmate_statuses`
--

CREATE TABLE `inmate_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inmate_statuses`
--

INSERT INTO `inmate_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Released on Bail', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Discharged and Acquitted', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Sentence Term Completed', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Convicted', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'Released on Gaol Delivery', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(6, 'Released on Magistrate Decongestion Exercise', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(7, 'Death', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(8, 'State Pardon', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(9, 'Parole', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(10, 'Others', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"b8942788-2bce-4e59-8dbc-dd72af4ffc89\",\"displayName\":\"App\\\\Events\\\\MessageSent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:22:\\\"App\\\\Events\\\\MessageSent\\\":1:{s:7:\\\"message\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:18:\\\"App\\\\Models\\\\Message\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774289034,\"delay\":null}', 0, NULL, 1774289034, 1774289034),
(2, 'default', '{\"uuid\":\"d31def66-0cf8-49e9-9b5e-1fecb2aae151\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774349925,\"delay\":null}', 0, NULL, 1774349925, 1774349925),
(3, 'default', '{\"uuid\":\"8aee39fb-f9eb-4084-b51d-ed73b7adf2e9\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"31dbb22c-af45-4e2a-b35c-17b141d57396\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774349925,\"delay\":null}', 0, NULL, 1774349925, 1774349925),
(4, 'default', '{\"uuid\":\"d0e545c3-e428-4a73-8d4c-07938bd7edec\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774352687,\"delay\":null}', 0, NULL, 1774352687, 1774352687),
(5, 'default', '{\"uuid\":\"bcf2e63d-e5a1-425b-a8f2-75b4ed13437c\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:98;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"eadccdd1-2912-4ce0-89ef-47275eeec00e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774352687,\"delay\":null}', 0, NULL, 1774352687, 1774352687),
(6, 'default', '{\"uuid\":\"183895c7-c2da-4c84-9f2b-de0f18c93d57\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774355586,\"delay\":null}', 0, NULL, 1774355586, 1774355586),
(7, 'default', '{\"uuid\":\"f7d904d3-7f34-4e78-9ca9-bb4024db9acb\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"eccf6220-f1ec-4efc-badc-b0eed425fbf5\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774355586,\"delay\":null}', 0, NULL, 1774355586, 1774355586),
(8, 'default', '{\"uuid\":\"1d16d172-3ac0-41c0-af50-8fba5b4180ca\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774357757,\"delay\":null}', 0, NULL, 1774357757, 1774357757),
(9, 'default', '{\"uuid\":\"d06f059d-3681-496c-a40b-44df9cd90472\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:93;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"1d7126f5-a262-4732-9c81-0189a1de0a9f\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774357757,\"delay\":null}', 0, NULL, 1774357757, 1774357757),
(10, 'default', '{\"uuid\":\"aaf9dee3-ef86-47d3-ba4e-cee1a0698db2\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:5;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361131,\"delay\":null}', 0, NULL, 1774361131, 1774361131),
(11, 'default', '{\"uuid\":\"dfdfed03-b7aa-4d72-85ef-f16370a8c531\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:5;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"894b53d5-6e20-4f2f-9e5e-f1d8bc6b5836\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361131,\"delay\":null}', 0, NULL, 1774361131, 1774361131),
(12, 'default', '{\"uuid\":\"31db2531-4ca3-43f9-ae77-116ed6039435\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:6;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361184,\"delay\":null}', 0, NULL, 1774361184, 1774361184),
(13, 'default', '{\"uuid\":\"3c6ab3ad-3a78-4677-9327-dcc2ae6e42a9\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:6;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"8809f740-9dbb-435e-8bbb-b423f746abef\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361184,\"delay\":null}', 0, NULL, 1774361184, 1774361184),
(14, 'default', '{\"uuid\":\"1c2af3c6-408a-45d8-ade5-dfa3d87641cf\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:7;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361214,\"delay\":null}', 0, NULL, 1774361214, 1774361214),
(15, 'default', '{\"uuid\":\"5b123aaa-64bd-4c5c-9ca8-dd168cdd6107\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:7;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"ad688399-a23b-4bbd-aae8-02b58c8623b9\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361214,\"delay\":null}', 0, NULL, 1774361214, 1774361214),
(16, 'default', '{\"uuid\":\"b98ed137-51b5-49a9-8007-5fd5fe67ef6e\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361389,\"delay\":null}', 0, NULL, 1774361389, 1774361389),
(17, 'default', '{\"uuid\":\"00841451-5480-48af-bd26-8072c3899b03\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"20350bca-5c89-4822-9a0d-ac4e58d49c57\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361389,\"delay\":null}', 0, NULL, 1774361389, 1774361389),
(18, 'default', '{\"uuid\":\"2273f9e3-451c-4309-b615-f03a70c5f5c5\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:9;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361426,\"delay\":null}', 0, NULL, 1774361426, 1774361426),
(19, 'default', '{\"uuid\":\"7a9007f0-c743-4525-b2e3-6d447fb95cee\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:9;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"f0d3d8d3-d782-4e5a-b070-1107e55662d3\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361426,\"delay\":null}', 0, NULL, 1774361426, 1774361426),
(20, 'default', '{\"uuid\":\"382ff964-b305-470b-82b6-b42e290792e1\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:10;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361447,\"delay\":null}', 0, NULL, 1774361447, 1774361447),
(21, 'default', '{\"uuid\":\"50a2d950-5af7-4508-8b6f-0220ae5c079b\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:10;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"30067992-6941-4d45-8210-d7d9242a4822\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361448,\"delay\":null}', 0, NULL, 1774361448, 1774361448),
(22, 'default', '{\"uuid\":\"0325faaa-ee1b-430b-ba6e-80f641aa0da0\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:11;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361471,\"delay\":null}', 0, NULL, 1774361471, 1774361471),
(23, 'default', '{\"uuid\":\"f1f030a7-6178-47ea-b07f-d6bd1a643fe3\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:11;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"3954c997-b1a3-4385-8df9-279035150bb0\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361471,\"delay\":null}', 0, NULL, 1774361471, 1774361471),
(24, 'default', '{\"uuid\":\"e40ecd19-4a63-423c-8864-38023d1a41a5\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:12;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361499,\"delay\":null}', 0, NULL, 1774361499, 1774361499),
(25, 'default', '{\"uuid\":\"3102d9b4-510d-410f-8901-87dba98c10b0\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:12;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7d5cad2a-8c14-45ef-a798-ddc255222141\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361499,\"delay\":null}', 0, NULL, 1774361499, 1774361499),
(26, 'default', '{\"uuid\":\"844a4b08-ee93-46ab-9b40-43ae6c19ff1a\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:13;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361811,\"delay\":null}', 0, NULL, 1774361811, 1774361811),
(27, 'default', '{\"uuid\":\"37914270-c567-442e-b6b4-f084fc5767ec\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:13;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"2d9d2915-b540-4939-87fe-12e5a2914f29\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361811,\"delay\":null}', 0, NULL, 1774361811, 1774361811),
(28, 'default', '{\"uuid\":\"29f73c62-c3b9-4250-a546-03690db33175\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:14;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361834,\"delay\":null}', 0, NULL, 1774361834, 1774361834),
(29, 'default', '{\"uuid\":\"33f93071-7118-4832-8a73-7e7b7bbd2953\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:14;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"2d8da2a9-5ea7-4825-b7e1-89ad1610de94\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361834,\"delay\":null}', 0, NULL, 1774361834, 1774361834),
(30, 'default', '{\"uuid\":\"d01f1b6e-d525-474b-be20-1b0620be75a4\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:15;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361930,\"delay\":null}', 0, NULL, 1774361930, 1774361930),
(31, 'default', '{\"uuid\":\"25071830-c2a7-46ab-ace0-27f26535e4df\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:15;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7e348193-ebb8-42ba-b195-4ec64f97df45\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361930,\"delay\":null}', 0, NULL, 1774361930, 1774361930),
(32, 'default', '{\"uuid\":\"f238e30b-75ac-47ed-9aaa-5def0bb55181\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:16;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774361978,\"delay\":null}', 0, NULL, 1774361978, 1774361978),
(33, 'default', '{\"uuid\":\"4ce451c5-ec68-488e-9cbd-19eb9cb5138a\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:16;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"02f298f1-55c6-45fb-9607-6134d7b48ee3\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774361978,\"delay\":null}', 0, NULL, 1774361978, 1774361978),
(34, 'default', '{\"uuid\":\"61345e66-0db8-4c42-9ab7-a36e8ea88a7f\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:17;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774367185,\"delay\":null}', 0, NULL, 1774367185, 1774367185),
(35, 'default', '{\"uuid\":\"9258a83d-8fa6-4faa-b4af-395835656251\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:17;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"a86eae64-db50-4078-ab6d-14d9eef0a98d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774367185,\"delay\":null}', 0, NULL, 1774367185, 1774367185),
(36, 'default', '{\"uuid\":\"7e5f5934-fcf2-4e17-b502-65551dbefac1\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:18;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774367234,\"delay\":null}', 0, NULL, 1774367234, 1774367234);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(37, 'default', '{\"uuid\":\"d0417103-6e4d-4af6-9536-a7b84d3f43dd\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:18;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"f94d50b4-9948-4ddf-b84f-2bd1ad697b5f\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774367234,\"delay\":null}', 0, NULL, 1774367234, 1774367234),
(38, 'default', '{\"uuid\":\"150f7183-e6c7-46b1-be88-6023f571affc\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:19;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774367258,\"delay\":null}', 0, NULL, 1774367258, 1774367258),
(39, 'default', '{\"uuid\":\"aca07238-8e20-4ffe-96f3-2aea6b28838f\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:19;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"2a4f9029-d866-4191-8103-1eac51c6a82c\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774367258,\"delay\":null}', 0, NULL, 1774367258, 1774367258),
(40, 'default', '{\"uuid\":\"7369d860-7962-4225-a2d9-838d4d9bd735\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:20;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774367283,\"delay\":null}', 0, NULL, 1774367283, 1774367283),
(41, 'default', '{\"uuid\":\"16b67605-936d-413b-a45b-4974d840b9af\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:20;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"e11d0d9b-2c93-4997-ae1b-578093a74fda\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774367283,\"delay\":null}', 0, NULL, 1774367283, 1774367283),
(42, 'default', '{\"uuid\":\"44b06f2d-a3e3-4a39-9a2c-06a91246ae8c\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:21;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774374701,\"delay\":null}', 0, NULL, 1774374701, 1774374701),
(43, 'default', '{\"uuid\":\"df45cff1-e60e-4d2e-9521-2e7e00d88606\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:21;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"5e251d3d-64f1-45aa-a609-54ee6c5d4952\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774374701,\"delay\":null}', 0, NULL, 1774374701, 1774374701),
(44, 'default', '{\"uuid\":\"ca283bc4-ef25-4fd0-a7ff-9653917a5784\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:22;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774374858,\"delay\":null}', 0, NULL, 1774374858, 1774374858),
(45, 'default', '{\"uuid\":\"f9d970bb-136c-4287-ac97-ffcfa7504b79\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:22;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"c931271a-6ec9-4bc3-9d01-1387f95b043b\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774374858,\"delay\":null}', 0, NULL, 1774374858, 1774374858),
(46, 'default', '{\"uuid\":\"7bcfecb2-eb83-49a7-96cc-57a0bf68f27e\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:23;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774376333,\"delay\":null}', 0, NULL, 1774376333, 1774376333),
(47, 'default', '{\"uuid\":\"e43c9934-97c6-4d19-9191-85379ec24da5\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:23;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"0a1ecb4c-5478-4fc8-89b8-fe67a7b01ae3\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774376333,\"delay\":null}', 0, NULL, 1774376333, 1774376333),
(48, 'default', '{\"uuid\":\"7ec52a0d-ef03-4ff0-83fe-57c2acb37b4a\",\"displayName\":\"App\\\\Events\\\\MessageSent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:22:\\\"App\\\\Events\\\\MessageSent\\\":1:{s:7:\\\"message\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:18:\\\"App\\\\Models\\\\Message\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774407570,\"delay\":null}', 0, NULL, 1774407570, 1774407570),
(49, 'default', '{\"uuid\":\"2c7cdc2a-b6b3-454a-b69f-019a70324970\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:24;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774408070,\"delay\":null}', 0, NULL, 1774408070, 1774408070),
(50, 'default', '{\"uuid\":\"4bbfbf2f-a3a0-4e37-8b8b-9f38770fda22\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:24;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"8e08e8a1-d741-4ff8-b5a4-3b28a51aa97a\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774408070,\"delay\":null}', 0, NULL, 1774408070, 1774408070),
(51, 'default', '{\"uuid\":\"e07f0b19-018c-4772-85a2-d527bbee3593\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:25;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774408135,\"delay\":null}', 0, NULL, 1774408135, 1774408135),
(52, 'default', '{\"uuid\":\"ac5e74a6-6b31-4efa-afa6-ad1824c3f0d9\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:115;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:25;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"55f89199-353d-4f8d-a933-c69ed2a8cf4a\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774408135,\"delay\":null}', 0, NULL, 1774408135, 1774408135),
(53, 'default', '{\"uuid\":\"376d17dd-8e31-4f8a-9893-2c0860992423\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:26;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774408159,\"delay\":null}', 0, NULL, 1774408159, 1774408159),
(54, 'default', '{\"uuid\":\"7439c099-0e06-4abc-9c59-f68d399167ce\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:115;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:26;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"fe434be8-2f41-4637-87ca-38f458be41e4\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774408159,\"delay\":null}', 0, NULL, 1774408159, 1774408159),
(55, 'default', '{\"uuid\":\"9992718e-a2ae-4346-a6d4-b28246483ed8\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:27;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774408212,\"delay\":null}', 0, NULL, 1774408212, 1774408212),
(56, 'default', '{\"uuid\":\"70cdb1e0-8e9f-491c-b7c8-a29167300ac2\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:27;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"1b011f4c-527d-41b9-9142-50d8cefa2959\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774408212,\"delay\":null}', 0, NULL, 1774408212, 1774408212),
(57, 'default', '{\"uuid\":\"6395823c-e2be-4f87-a599-222315afff4d\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:28;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774412562,\"delay\":null}', 0, NULL, 1774412562, 1774412562),
(58, 'default', '{\"uuid\":\"ae25d80a-0491-42ba-8eff-500537c64585\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:28;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"e218f68e-144e-4da6-940d-0e3ac503cccd\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774412563,\"delay\":null}', 0, NULL, 1774412563, 1774412563),
(59, 'default', '{\"uuid\":\"3838663b-da3c-431f-9d13-edf8553262d4\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:29;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774440729,\"delay\":null}', 0, NULL, 1774440729, 1774440729),
(60, 'default', '{\"uuid\":\"1153cb1f-0e85-4be7-8f7c-74968053029e\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:92;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:29;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"47c5b40e-b373-46e4-b82d-952a05ab4ecc\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774440729,\"delay\":null}', 0, NULL, 1774440729, 1774440729),
(61, 'default', '{\"uuid\":\"f06717a4-f0e9-4b18-906b-511c844630f9\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:30;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774441757,\"delay\":null}', 0, NULL, 1774441757, 1774441757),
(62, 'default', '{\"uuid\":\"4afe204b-b365-4287-99dd-be209b7b55a8\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:92;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:30;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"72efda02-0c8d-477a-abed-4e65e7ff3121\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774441757,\"delay\":null}', 0, NULL, 1774441757, 1774441757),
(63, 'default', '{\"uuid\":\"77f1f1a3-f85a-475d-a028-99be8940beb5\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:31;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774441787,\"delay\":null}', 0, NULL, 1774441787, 1774441787),
(64, 'default', '{\"uuid\":\"a65ba6e7-12ad-40f8-a8f0-f3c7ae5cf7a2\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:31;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"3195bbd4-41dd-4c35-8159-1174cc0fe048\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774441787,\"delay\":null}', 0, NULL, 1774441787, 1774441787),
(65, 'default', '{\"uuid\":\"0385b0a2-a0f3-499f-9c8d-b4d4f25bedba\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:32;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774443075,\"delay\":null}', 0, NULL, 1774443075, 1774443075),
(66, 'default', '{\"uuid\":\"af486273-31be-44c3-91cc-f176dce725c1\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:32;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"47b284e0-c24f-4eb8-85d8-3575e9d2dfcc\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774443075,\"delay\":null}', 0, NULL, 1774443075, 1774443075),
(67, 'default', '{\"uuid\":\"88ef7153-95d9-4b3d-825c-543718957545\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:33;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774443963,\"delay\":null}', 0, NULL, 1774443963, 1774443963),
(68, 'default', '{\"uuid\":\"600ad41e-afda-48af-b26c-e6312948f4ce\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:33;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"048db251-b3d2-4514-b4ba-c24a59263ebf\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774443963,\"delay\":null}', 0, NULL, 1774443963, 1774443963),
(69, 'default', '{\"uuid\":\"061b1205-e587-4446-9761-dab72eb38d8b\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:34;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774444050,\"delay\":null}', 0, NULL, 1774444050, 1774444050),
(70, 'default', '{\"uuid\":\"75a15a93-3341-41c1-8662-65f703f7d394\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:34;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"2d8d3959-d854-44b9-8f06-203b2e509856\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774444050,\"delay\":null}', 0, NULL, 1774444050, 1774444050),
(71, 'default', '{\"uuid\":\"6f1c908d-6205-4d0c-a33e-41ec85c706f2\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:35;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774444068,\"delay\":null}', 0, NULL, 1774444068, 1774444068),
(72, 'default', '{\"uuid\":\"b2492785-3550-483c-886e-eaad2cc0a536\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:35;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"5908931c-b094-42f9-b7ad-4cc3750dd918\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774444068,\"delay\":null}', 0, NULL, 1774444068, 1774444068);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(73, 'default', '{\"uuid\":\"7cbfa5f7-5bd8-4188-8d97-f9ba69831ec9\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:36;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774444117,\"delay\":null}', 0, NULL, 1774444117, 1774444117),
(74, 'default', '{\"uuid\":\"3c38d2bf-db33-490d-afec-4aa9a396a524\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:36;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"85867efa-d0a3-4916-aa71-f1582fe8fb1e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774444117,\"delay\":null}', 0, NULL, 1774444117, 1774444117),
(75, 'default', '{\"uuid\":\"befc6f54-66a1-4ac9-9534-97cef9981449\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:37;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774518682,\"delay\":null}', 0, NULL, 1774518682, 1774518682),
(76, 'default', '{\"uuid\":\"98ed0358-cc1d-4137-935b-4ef55a748191\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:37;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"e26f045d-cf20-4874-bf1a-deb0ec2a5be2\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774518682,\"delay\":null}', 0, NULL, 1774518682, 1774518682),
(77, 'default', '{\"uuid\":\"e9f86724-0bab-46fa-aad1-b327352eefe4\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:38;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523373,\"delay\":null}', 0, NULL, 1774523373, 1774523373),
(78, 'default', '{\"uuid\":\"7c6d5767-84cb-403f-a339-6fbc62f0c1e7\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:115;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:38;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"18d90fb7-0636-4ab4-a086-9c1f764411a3\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523373,\"delay\":null}', 0, NULL, 1774523373, 1774523373),
(79, 'default', '{\"uuid\":\"6362bb74-8ce5-4e98-89f2-bfab457ab839\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:39;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523458,\"delay\":null}', 0, NULL, 1774523458, 1774523458),
(80, 'default', '{\"uuid\":\"76bca451-ba7b-4b24-ba78-93bd2b224176\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:115;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:39;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"313be00b-4bc0-48a6-9bf4-f8e4a397f9ef\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523458,\"delay\":null}', 0, NULL, 1774523458, 1774523458),
(81, 'default', '{\"uuid\":\"823a9488-b9bc-4625-8ff7-f69de7510747\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:40;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523515,\"delay\":null}', 0, NULL, 1774523515, 1774523515),
(82, 'default', '{\"uuid\":\"f65f8e80-371c-46d9-a15a-05799d758bf9\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:40;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7b99b13e-74b2-4240-99ad-648a2e9ae3a6\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523515,\"delay\":null}', 0, NULL, 1774523515, 1774523515),
(83, 'default', '{\"uuid\":\"5d0a1f6c-828c-43ae-a964-f0369cd002f6\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:41;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523774,\"delay\":null}', 0, NULL, 1774523774, 1774523774),
(84, 'default', '{\"uuid\":\"7eb34ef4-4726-4d5a-a3a6-5f1cdc9b946c\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:115;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:41;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"b0718de9-5cd9-48cb-a74b-0217e817bf1d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523774,\"delay\":null}', 0, NULL, 1774523774, 1774523774),
(85, 'default', '{\"uuid\":\"2c481072-0d65-44db-abe5-36566d834546\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:42;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523843,\"delay\":null}', 0, NULL, 1774523843, 1774523843),
(86, 'default', '{\"uuid\":\"404e1539-473c-464c-822d-c445f7572887\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:42;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"e07a80f8-9713-4034-a25d-a311aa2d23c1\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523843,\"delay\":null}', 0, NULL, 1774523843, 1774523843),
(87, 'default', '{\"uuid\":\"6aa7c79d-c0bc-45b5-b0cf-41ae8821f5ed\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:43;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523881,\"delay\":null}', 0, NULL, 1774523881, 1774523881),
(88, 'default', '{\"uuid\":\"e41503da-de83-4a7e-855e-3abf923bce73\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:115;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:43;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"5de437fa-db34-42d0-93ad-839770f5566f\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523881,\"delay\":null}', 0, NULL, 1774523881, 1774523881),
(89, 'default', '{\"uuid\":\"acc9ea07-5aa1-46b1-a2fc-3844a40b8d61\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:44;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523895,\"delay\":null}', 0, NULL, 1774523895, 1774523895),
(90, 'default', '{\"uuid\":\"92a57499-5090-4385-b2ac-62acfa3df788\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:44;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"0f768337-8b69-4296-b1f8-4c1b3d06803c\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523895,\"delay\":null}', 0, NULL, 1774523895, 1774523895),
(91, 'default', '{\"uuid\":\"dee8b942-b413-4dae-a5fc-00590061424c\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:45;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523958,\"delay\":null}', 0, NULL, 1774523958, 1774523958),
(92, 'default', '{\"uuid\":\"7e622f80-94cd-4cc3-bbac-d504cde1de66\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:115;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:45;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"da88541d-940d-4361-b5ae-16389282a8d5\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523958,\"delay\":null}', 0, NULL, 1774523958, 1774523958),
(93, 'default', '{\"uuid\":\"f83e34ad-5732-45ff-a28b-b0a01045ef4e\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:46;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774523989,\"delay\":null}', 0, NULL, 1774523989, 1774523989),
(94, 'default', '{\"uuid\":\"b0b5523f-f6d4-4f25-b874-430952c2d6ee\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:115;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:46;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"4697bcfb-81cd-4b96-a0df-d3e451affcd8\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774523989,\"delay\":null}', 0, NULL, 1774523989, 1774523989),
(95, 'default', '{\"uuid\":\"a39eb2cb-4a2f-4e77-9068-e02b7b142372\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:47;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774541677,\"delay\":null}', 0, NULL, 1774541677, 1774541677),
(96, 'default', '{\"uuid\":\"442356b1-c54b-4e2d-8d6b-ac11406761e0\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:47;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"383c7715-345c-47b8-8e08-f9630c5ab3c4\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774541677,\"delay\":null}', 0, NULL, 1774541677, 1774541677),
(97, 'default', '{\"uuid\":\"20754f25-951b-4985-9a19-a9cae9a93df7\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:48;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774541739,\"delay\":null}', 0, NULL, 1774541739, 1774541739),
(98, 'default', '{\"uuid\":\"2dc23752-bb8a-40f7-ab07-d2902f6d028d\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:48;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"136163e6-3d10-4944-8c13-b3fa3797a3d9\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774541739,\"delay\":null}', 0, NULL, 1774541739, 1774541739),
(99, 'default', '{\"uuid\":\"fe6f169f-1245-4c3f-9f4f-acf8cf6ef7e5\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:49;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774548554,\"delay\":null}', 0, NULL, 1774548554, 1774548554),
(100, 'default', '{\"uuid\":\"b7f3616e-761c-4655-8afa-5f92f47de12a\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:49;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"a6bc40c5-6e0a-4fcb-ac4d-258e2b174c4d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774548554,\"delay\":null}', 0, NULL, 1774548554, 1774548554),
(101, 'default', '{\"uuid\":\"6029b158-f114-4f75-b119-8a42cd9dd48f\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:50;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774552642,\"delay\":null}', 0, NULL, 1774552642, 1774552642),
(102, 'default', '{\"uuid\":\"a343644e-fe25-4c8b-9772-bc4fa897dff1\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:99;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:50;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"50df5aca-62d5-41f3-abbe-a0e37c3faccf\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774552642,\"delay\":null}', 0, NULL, 1774552642, 1774552642),
(103, 'default', '{\"uuid\":\"19efa075-0741-4ac7-bf0f-fd360e9c5ae1\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:51;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774554870,\"delay\":null}', 0, NULL, 1774554870, 1774554870),
(104, 'default', '{\"uuid\":\"9d49559f-3404-4e54-bea0-82537deb74dd\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:51;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"97310f6f-89db-4146-ac83-c141ee2f5118\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774554870,\"delay\":null}', 0, NULL, 1774554870, 1774554870),
(105, 'default', '{\"uuid\":\"0f254b34-abb6-4afc-8577-6516c71bc19f\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:52;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774554881,\"delay\":null}', 0, NULL, 1774554881, 1774554881),
(106, 'default', '{\"uuid\":\"cccfe47d-7cff-4e71-be98-7ca131f2d20c\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:52;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"fc0e3883-ee8e-421c-aab9-df66359a9005\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774554881,\"delay\":null}', 0, NULL, 1774554881, 1774554881),
(107, 'default', '{\"uuid\":\"3333f56f-1ab1-4dd4-be6d-afe62ae7e5e2\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:53;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774554881,\"delay\":null}', 0, NULL, 1774554881, 1774554881),
(108, 'default', '{\"uuid\":\"0b028817-a5a8-4d0b-ac31-627e0221e5f5\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:53;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"31ee9a4b-084f-4076-8fb3-b442100795e6\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774554881,\"delay\":null}', 0, NULL, 1774554881, 1774554881);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(109, 'default', '{\"uuid\":\"9de35f6a-f6c5-496e-86db-1ca6234a1204\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:54;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774554924,\"delay\":null}', 0, NULL, 1774554924, 1774554924),
(110, 'default', '{\"uuid\":\"c5de6335-cd93-409a-be0c-82e29e847b5d\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:54;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"aaf410ef-a896-48c7-8243-1d89080f7df2\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774554924,\"delay\":null}', 0, NULL, 1774554924, 1774554924),
(111, 'default', '{\"uuid\":\"15f002b7-955e-4184-ae69-d86552c1cb01\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:55;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774556823,\"delay\":null}', 0, NULL, 1774556823, 1774556823),
(112, 'default', '{\"uuid\":\"46698bc4-5786-47b2-960f-5db4d5742448\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:55;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"83bfe4b5-afe6-4e2f-a8f0-fd3f5dd74dae\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774556824,\"delay\":null}', 0, NULL, 1774556824, 1774556824),
(113, 'default', '{\"uuid\":\"69dba0ec-dcff-4c78-8757-86004b1e9054\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:56;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774556932,\"delay\":null}', 0, NULL, 1774556932, 1774556932),
(114, 'default', '{\"uuid\":\"e985a446-6156-44e7-be07-e2b9f79e0562\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:56;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7cafd93b-1dcf-40b3-b59f-586b88204503\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774556932,\"delay\":null}', 0, NULL, 1774556932, 1774556932),
(115, 'default', '{\"uuid\":\"699aa541-adbb-4f66-ac98-58a1b00cdc94\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:57;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774557017,\"delay\":null}', 0, NULL, 1774557017, 1774557017),
(116, 'default', '{\"uuid\":\"56050189-15e5-446e-b58b-82c838f3b2db\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:57;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7052cd13-3eb4-4987-8fad-6776a87a8af0\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774557017,\"delay\":null}', 0, NULL, 1774557017, 1774557017),
(117, 'default', '{\"uuid\":\"f3c7e464-cc9c-4e4f-b8d1-e7531b037b92\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:58;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774557027,\"delay\":null}', 0, NULL, 1774557027, 1774557027),
(118, 'default', '{\"uuid\":\"c4aa9825-fed5-402c-af72-964b8346aca8\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:58;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"e1294e12-e4d9-4cdf-acd4-8c8b8828f625\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774557027,\"delay\":null}', 0, NULL, 1774557027, 1774557027),
(119, 'default', '{\"uuid\":\"baffc5f6-961a-4616-be4e-9e6b0a408cdc\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:59;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774557027,\"delay\":null}', 0, NULL, 1774557027, 1774557027),
(120, 'default', '{\"uuid\":\"5faf23be-f101-4383-8f78-f229b7e8ca83\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:59;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"de5ed4f6-6b57-4a39-a6f0-0bd5b78fe201\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774557027,\"delay\":null}', 0, NULL, 1774557027, 1774557027),
(121, 'default', '{\"uuid\":\"d3681094-4178-4bfd-834b-3f2c2ddcfd94\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:60;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774557052,\"delay\":null}', 0, NULL, 1774557052, 1774557052),
(122, 'default', '{\"uuid\":\"8e0e122e-1e2e-45a0-90ae-a0da525d050b\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:60;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"e42454b8-638a-42c4-bde8-557787f9c8eb\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774557052,\"delay\":null}', 0, NULL, 1774557052, 1774557052),
(123, 'default', '{\"uuid\":\"f76c4680-9d60-4ab7-be74-5f7d03417021\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:62;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774557437,\"delay\":null}', 0, NULL, 1774557437, 1774557437),
(124, 'default', '{\"uuid\":\"6a5935d0-85f8-4b44-8b9d-922297a9fbf5\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:62;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"65580e76-d2d2-47be-b50f-97629b783143\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774557437,\"delay\":null}', 0, NULL, 1774557437, 1774557437),
(125, 'default', '{\"uuid\":\"d5fc1d66-9a46-4956-b246-755fd5c3a16b\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:63;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774557444,\"delay\":null}', 0, NULL, 1774557444, 1774557444),
(126, 'default', '{\"uuid\":\"ec77e0e3-9ab2-4f8f-89dd-a05ee9680724\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:63;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"5c7184bb-07fb-490d-94c4-acdc44ed73d8\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774557444,\"delay\":null}', 0, NULL, 1774557444, 1774557444),
(127, 'default', '{\"uuid\":\"0847743d-0e88-4bc6-a0dd-ca65681e0947\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:64;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774557444,\"delay\":null}', 0, NULL, 1774557444, 1774557444),
(128, 'default', '{\"uuid\":\"e72b0d00-0317-4881-bcc1-4d76eb31abb0\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:64;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"2e06ef1a-eb88-4eec-ba5a-0529f378b74e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774557444,\"delay\":null}', 0, NULL, 1774557444, 1774557444),
(129, 'default', '{\"uuid\":\"36a56af7-8a02-4594-94a5-998a239c8bae\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:65;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774558007,\"delay\":null}', 0, NULL, 1774558007, 1774558007),
(130, 'default', '{\"uuid\":\"2322dd41-969a-42b7-8df8-9a5e96d9396b\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:65;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"e184472b-5ba9-4f3f-8829-0761d688e094\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774558007,\"delay\":null}', 0, NULL, 1774558007, 1774558007),
(131, 'default', '{\"uuid\":\"9f4862b5-0cd0-493f-83dc-8a3610ec0973\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:67;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774562529,\"delay\":null}', 0, NULL, 1774562529, 1774562529),
(132, 'default', '{\"uuid\":\"2eca66af-f20c-4e35-85ea-3b210f167b6e\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:67;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"9c17b07d-cda6-4043-8ad7-fd460b586bd7\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774562529,\"delay\":null}', 0, NULL, 1774562529, 1774562529),
(133, 'default', '{\"uuid\":\"2ff461c8-142f-41f7-8373-bdcc6dd20622\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:68;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774562589,\"delay\":null}', 0, NULL, 1774562589, 1774562589),
(134, 'default', '{\"uuid\":\"fc37bd32-39c7-4348-8a1f-d99785624054\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:68;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"3256186c-dfdc-4ba5-8b88-6f7b7427d613\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774562589,\"delay\":null}', 0, NULL, 1774562589, 1774562589),
(135, 'default', '{\"uuid\":\"53c66983-8f26-4e54-b1ae-13a96c675c39\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:69;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774562605,\"delay\":null}', 0, NULL, 1774562605, 1774562605),
(136, 'default', '{\"uuid\":\"5cbc1810-bc08-4755-9ad1-a30a56e0eab8\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:69;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"95a344b9-a36c-4226-9a74-26f094ac2088\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774562605,\"delay\":null}', 0, NULL, 1774562605, 1774562605),
(137, 'default', '{\"uuid\":\"cc034279-b3fb-465e-a39b-6b64acc71991\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:70;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774562605,\"delay\":null}', 0, NULL, 1774562605, 1774562605),
(138, 'default', '{\"uuid\":\"6379b8d2-41be-441e-9c5f-b362bb73897d\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:70;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"af7f7bab-3e10-454d-a96c-9456d7fb0a09\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774562605,\"delay\":null}', 0, NULL, 1774562605, 1774562605),
(139, 'default', '{\"uuid\":\"a6643840-1a78-4b24-ba62-91844e431026\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:71;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774562641,\"delay\":null}', 0, NULL, 1774562641, 1774562641),
(140, 'default', '{\"uuid\":\"01722b1a-89a7-484d-b57b-6a35d37527ce\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:71;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"8f6f7bd8-6418-4df7-be86-69fc0ff374cc\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774562641,\"delay\":null}', 0, NULL, 1774562641, 1774562641),
(141, 'default', '{\"uuid\":\"381b4f9e-e8a4-48b7-b667-8956ce01a2ca\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:72;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774564820,\"delay\":null}', 0, NULL, 1774564820, 1774564820),
(142, 'default', '{\"uuid\":\"ab657c0b-01db-473f-99ce-60bf4b2c2a01\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:72;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"eb28d17e-442e-4f9e-8968-d3a151a4d9d6\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774564820,\"delay\":null}', 0, NULL, 1774564820, 1774564820),
(143, 'default', '{\"uuid\":\"73fe0c78-581e-40ae-9834-fe2e03a0f145\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:73;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774564942,\"delay\":null}', 0, NULL, 1774564942, 1774564942),
(144, 'default', '{\"uuid\":\"ee869a8a-4738-4187-b0e9-cb0b6965d36b\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:73;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"989343c9-6ef7-4fea-942a-22ac9fb1c6b4\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774564942,\"delay\":null}', 0, NULL, 1774564942, 1774564942);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(145, 'default', '{\"uuid\":\"3e621972-4ba4-4b2b-a2ed-5ba4152f271c\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:74;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774565109,\"delay\":null}', 0, NULL, 1774565109, 1774565109),
(146, 'default', '{\"uuid\":\"74346ac0-b869-4af9-927a-ca5a7943a2a3\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:74;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7cc0cb7a-d4e3-45ec-8129-0093fa438c31\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774565109,\"delay\":null}', 0, NULL, 1774565109, 1774565109),
(147, 'default', '{\"uuid\":\"dea0ccf7-8740-48a2-b41c-8e64c51675ed\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:75;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567145,\"delay\":null}', 0, NULL, 1774567145, 1774567145),
(148, 'default', '{\"uuid\":\"4d51fd6e-cfe0-4e37-bbc7-9baac49b2e24\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:75;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"ac8080f8-5c24-4a80-8801-9024742937ad\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567145,\"delay\":null}', 0, NULL, 1774567145, 1774567145),
(149, 'default', '{\"uuid\":\"b69913bf-5731-48fc-a1b8-56d524b5c1d7\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:76;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567392,\"delay\":null}', 0, NULL, 1774567392, 1774567392),
(150, 'default', '{\"uuid\":\"b4be40ba-917f-461f-ae5c-3e88eb7e650b\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:76;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"9afca267-ed77-4209-b0ec-747794833ac9\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567392,\"delay\":null}', 0, NULL, 1774567392, 1774567392),
(151, 'default', '{\"uuid\":\"eed9c43a-4711-4a61-a3d9-732a8e6a0f02\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:77;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567577,\"delay\":null}', 0, NULL, 1774567577, 1774567577),
(152, 'default', '{\"uuid\":\"da84f962-988a-40ba-a90f-f3328b0a974f\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:77;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"9a417feb-e9fa-4a2e-9a2a-acc2a999f837\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567577,\"delay\":null}', 0, NULL, 1774567577, 1774567577),
(153, 'default', '{\"uuid\":\"a5986b4e-74cc-4910-b6f1-09fd78223627\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:78;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567584,\"delay\":null}', 0, NULL, 1774567584, 1774567584),
(154, 'default', '{\"uuid\":\"e0a7720c-cb76-4c26-b0ce-10f33545dafa\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:78;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"477c7fc5-2ed2-4c19-b63b-949e216e5752\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567584,\"delay\":null}', 0, NULL, 1774567584, 1774567584),
(155, 'default', '{\"uuid\":\"713f0d15-f7b4-4558-80b4-725f62e58526\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:79;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567584,\"delay\":null}', 0, NULL, 1774567584, 1774567584),
(156, 'default', '{\"uuid\":\"a343703a-289c-4dd3-84f4-4f4192062052\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:79;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"343fe375-210c-4b0f-bbcb-8dfa3e1e603e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567584,\"delay\":null}', 0, NULL, 1774567584, 1774567584),
(157, 'default', '{\"uuid\":\"9fd5bbfb-abfc-49d6-be14-5d34bbafb3ce\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:80;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567623,\"delay\":null}', 0, NULL, 1774567623, 1774567623),
(158, 'default', '{\"uuid\":\"bf01d60e-775c-463a-9846-08690fcb9f78\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:80;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"e3a647e9-615b-4b71-ba70-382a86a6ae41\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567623,\"delay\":null}', 0, NULL, 1774567623, 1774567623),
(159, 'default', '{\"uuid\":\"6fd841c9-0845-46d5-8986-eb7390c162f8\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:81;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567654,\"delay\":null}', 0, NULL, 1774567654, 1774567654),
(160, 'default', '{\"uuid\":\"c5050b8a-3275-4f6c-9d88-d21ae10722fb\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:81;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"816ed642-5391-4a4c-a4fb-c0083fe4d576\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567654,\"delay\":null}', 0, NULL, 1774567654, 1774567654),
(161, 'default', '{\"uuid\":\"1f3b5448-6c37-4d71-8c5e-4f513d82d509\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:82;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567654,\"delay\":null}', 0, NULL, 1774567654, 1774567654),
(162, 'default', '{\"uuid\":\"e3f9b7d7-5b94-49e3-b0f1-1567eef615cf\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:82;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"3c68a1b5-1d3f-475e-b7e5-bc4775e5fba2\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567654,\"delay\":null}', 0, NULL, 1774567654, 1774567654),
(163, 'default', '{\"uuid\":\"c1f1a11e-d2d1-4c09-951f-6ae71dc63686\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:83;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567698,\"delay\":null}', 0, NULL, 1774567698, 1774567698),
(164, 'default', '{\"uuid\":\"3786ac3b-feb0-4e9c-a7be-03971a6d1fa9\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:83;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"ba75f569-1d12-455d-b497-0e054f413e63\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567698,\"delay\":null}', 0, NULL, 1774567698, 1774567698),
(165, 'default', '{\"uuid\":\"762cccff-b7a4-4b46-b2c3-f27994052b69\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:84;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567698,\"delay\":null}', 0, NULL, 1774567698, 1774567698),
(166, 'default', '{\"uuid\":\"372e58c9-ce16-4fb7-b02c-9a74837d5937\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:84;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"fd276760-5253-48be-8f59-f2e042fe5c2d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567698,\"delay\":null}', 0, NULL, 1774567698, 1774567698),
(167, 'default', '{\"uuid\":\"fb5cc54c-61dc-449f-8d06-0d723e9f219e\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:85;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567721,\"delay\":null}', 0, NULL, 1774567721, 1774567721),
(168, 'default', '{\"uuid\":\"14851fba-ea7c-4dea-8969-0b0f6aeca687\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:85;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"742bd448-e562-459f-84eb-a9e65f929ffc\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567721,\"delay\":null}', 0, NULL, 1774567721, 1774567721),
(169, 'default', '{\"uuid\":\"6843fb1f-48b6-45b0-8429-533fa460b963\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:86;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567721,\"delay\":null}', 0, NULL, 1774567721, 1774567721),
(170, 'default', '{\"uuid\":\"ce0cda4b-22c9-4740-90be-61e243523341\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:86;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"1c4db63f-3588-4819-848c-9bc1bdd99426\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567721,\"delay\":null}', 0, NULL, 1774567721, 1774567721),
(171, 'default', '{\"uuid\":\"63034ad8-ad28-4ce9-afd3-ac7a09b7a829\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:87;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774567784,\"delay\":null}', 0, NULL, 1774567784, 1774567784),
(172, 'default', '{\"uuid\":\"cd69a986-b9db-4f3e-a0f0-814b22432929\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:87;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"a33aa81d-b7ab-457e-a743-ffdbb0822f40\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774567784,\"delay\":null}', 0, NULL, 1774567784, 1774567784),
(173, 'default', '{\"uuid\":\"71fa9727-6297-49a6-94bf-0a30d71a63d8\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:88;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774568102,\"delay\":null}', 0, NULL, 1774568102, 1774568102),
(174, 'default', '{\"uuid\":\"49841c97-c147-4ee8-bfff-b6a24326108b\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:88;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"39cef5ab-393c-4583-8c64-658ec214e255\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774568102,\"delay\":null}', 0, NULL, 1774568102, 1774568102),
(175, 'default', '{\"uuid\":\"9eff8f74-9ede-4750-b121-21a8d8c457b2\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:89;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774568278,\"delay\":null}', 0, NULL, 1774568278, 1774568278),
(176, 'default', '{\"uuid\":\"79582ddc-027b-46b6-95f9-c97b83eb008b\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:89;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7af7d3b8-6acc-4e9d-9f2e-0963ab9eea48\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774568278,\"delay\":null}', 0, NULL, 1774568278, 1774568278),
(177, 'default', '{\"uuid\":\"78f22451-7fce-4273-bb6d-929bbb0c863b\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:90;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774568320,\"delay\":null}', 0, NULL, 1774568320, 1774568320),
(178, 'default', '{\"uuid\":\"23be6086-9a6f-45d2-8e6d-cfb7f0ef2106\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:9;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:90;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"77bff0a5-a545-4606-aeed-6f1640b6575e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774568320,\"delay\":null}', 0, NULL, 1774568320, 1774568320),
(179, 'default', '{\"uuid\":\"72c932ee-cfaf-4439-9595-dbdb2c92921c\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:91;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774569147,\"delay\":null}', 0, NULL, 1774569147, 1774569147),
(180, 'default', '{\"uuid\":\"dcc810ec-ba79-4638-83d4-7b293767f03d\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:91;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"706eeeaa-dc7a-47d0-a77b-d9d4cd8fbdef\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774569147,\"delay\":null}', 0, NULL, 1774569147, 1774569147);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(181, 'default', '{\"uuid\":\"ae77094b-fd5e-4251-b944-dccadede2c2d\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:92;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774569283,\"delay\":null}', 0, NULL, 1774569283, 1774569283),
(182, 'default', '{\"uuid\":\"e535e9b3-3568-43c3-93de-7cbb3dbc45eb\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:92;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"07e3c593-3dfa-49b5-b245-a568ca49d7db\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774569283,\"delay\":null}', 0, NULL, 1774569283, 1774569283),
(183, 'default', '{\"uuid\":\"6dd8ef94-5cda-4fc4-8db0-74071fa9141e\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:93;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774569287,\"delay\":null}', 0, NULL, 1774569287, 1774569287),
(184, 'default', '{\"uuid\":\"6542d90c-eb17-43a8-b58b-d59a0abafe63\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:93;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"99c95bd2-85e4-45a3-b723-879a3b3b409e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774569287,\"delay\":null}', 0, NULL, 1774569287, 1774569287),
(185, 'default', '{\"uuid\":\"156e34d9-0981-407a-bd36-f0f0d86d2460\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:94;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774569287,\"delay\":null}', 0, NULL, 1774569287, 1774569287),
(186, 'default', '{\"uuid\":\"fe2eadaf-38a4-4884-89af-60569f72278b\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:94;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"424b0715-5648-4d3c-bdb2-39345c368072\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774569287,\"delay\":null}', 0, NULL, 1774569287, 1774569287),
(187, 'default', '{\"uuid\":\"3ec0fd5b-7407-48f6-95f7-43a68e4c01fb\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:95;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774569322,\"delay\":null}', 0, NULL, 1774569322, 1774569322),
(188, 'default', '{\"uuid\":\"51c2f55c-c2c7-45ff-9741-5aa558de1f54\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:95;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"18ff60f1-7265-498d-9f86-9cd1feaf3861\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774569323,\"delay\":null}', 0, NULL, 1774569323, 1774569323),
(189, 'default', '{\"uuid\":\"4b8ffcf4-e94e-4b84-88d8-03e79381837e\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:96;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570570,\"delay\":null}', 0, NULL, 1774570570, 1774570570),
(190, 'default', '{\"uuid\":\"a1aad8cf-629d-406e-86d8-b6fae0d53148\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:96;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"f4fe9b9b-eee3-4472-a0c9-f2c0b981a42a\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570570,\"delay\":null}', 0, NULL, 1774570570, 1774570570),
(191, 'default', '{\"uuid\":\"d8c9155c-c76c-4961-a2ab-1e6390a54eff\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:97;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570570,\"delay\":null}', 0, NULL, 1774570570, 1774570570),
(192, 'default', '{\"uuid\":\"5946dfc1-0a98-4908-9e89-c538f1579806\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:97;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"8319f057-e10a-42c8-b6b7-78b99403ff37\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570570,\"delay\":null}', 0, NULL, 1774570570, 1774570570),
(193, 'default', '{\"uuid\":\"875d0a6c-2ed3-428d-a3c9-ae8bce8961b6\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:98;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570833,\"delay\":null}', 0, NULL, 1774570833, 1774570833),
(194, 'default', '{\"uuid\":\"34367b90-a91f-4f36-92c7-c5f0bbca778d\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:98;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"f7ac2bf4-8f5c-4c0a-8464-05138e170c0e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570833,\"delay\":null}', 0, NULL, 1774570833, 1774570833),
(195, 'default', '{\"uuid\":\"6821f336-3679-469d-ada5-5631b02df115\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:99;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570866,\"delay\":null}', 0, NULL, 1774570866, 1774570866),
(196, 'default', '{\"uuid\":\"0f58d2f7-4883-40ed-b735-b2c442c5a092\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:99;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"ac9e3ca5-3f72-4581-93f9-55327733d3fb\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570866,\"delay\":null}', 0, NULL, 1774570866, 1774570866),
(197, 'default', '{\"uuid\":\"b69cbd98-ba42-412e-aa35-6dce23727076\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:100;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570869,\"delay\":null}', 0, NULL, 1774570869, 1774570869),
(198, 'default', '{\"uuid\":\"6c00fda3-10f4-4ca3-b60a-1c62bbb1ec31\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:100;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"34850483-d04a-4e7e-b94c-85b6f8a31531\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570869,\"delay\":null}', 0, NULL, 1774570869, 1774570869),
(199, 'default', '{\"uuid\":\"b78e8791-d177-4b16-ab77-80c983ef7e3a\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:101;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570869,\"delay\":null}', 0, NULL, 1774570869, 1774570869),
(200, 'default', '{\"uuid\":\"199dae32-35f5-4e01-afc6-ed37f664ad41\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:101;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"58ab02b1-4df8-4d59-ab3a-829e6d0b0feb\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570869,\"delay\":null}', 0, NULL, 1774570869, 1774570869),
(201, 'default', '{\"uuid\":\"5da80861-a086-4a04-8be2-675e66f4d9d2\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:102;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570889,\"delay\":null}', 0, NULL, 1774570889, 1774570889),
(202, 'default', '{\"uuid\":\"870e13f2-f662-4476-8824-1312eb8502d3\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:102;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"1c133cea-66ab-4754-93f6-6aa748944b93\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570889,\"delay\":null}', 0, NULL, 1774570889, 1774570889),
(203, 'default', '{\"uuid\":\"921ecdca-302d-4f54-82d0-5e969423848f\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:103;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570903,\"delay\":null}', 0, NULL, 1774570903, 1774570903),
(204, 'default', '{\"uuid\":\"c59dfea4-5e5f-415c-a737-57b254258fa1\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:103;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"d780126d-01f6-4d3b-be0e-a1f54835e55f\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570903,\"delay\":null}', 0, NULL, 1774570903, 1774570903),
(205, 'default', '{\"uuid\":\"c1932b03-a733-49e7-93ca-db38bde28965\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:104;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774570903,\"delay\":null}', 0, NULL, 1774570903, 1774570903),
(206, 'default', '{\"uuid\":\"12fd7ff5-6278-42c4-88a2-8fe9b925a793\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:104;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"1ad1a56f-3c3d-4b97-abec-0e34aed96459\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774570903,\"delay\":null}', 0, NULL, 1774570903, 1774570903),
(207, 'default', '{\"uuid\":\"f061c339-3df6-4b7b-9eb9-28d87c47940a\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:105;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774573284,\"delay\":null}', 0, NULL, 1774573284, 1774573284),
(208, 'default', '{\"uuid\":\"14912b69-9f0f-496a-8f8c-71d1b9509e86\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:95;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:105;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"796804d9-6bb1-4378-a490-2cab86f0b532\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774573284,\"delay\":null}', 0, NULL, 1774573284, 1774573284),
(209, 'default', '{\"uuid\":\"bc0eec54-ef43-457d-9b0a-ae8a5326dac0\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:106;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774573526,\"delay\":null}', 0, NULL, 1774573526, 1774573526),
(210, 'default', '{\"uuid\":\"8f3b3272-28b7-44fb-b4c8-36c229d0e27e\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:107;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:106;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"61944063-8953-43ba-a87f-38e6344566fd\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774573527,\"delay\":null}', 0, NULL, 1774573527, 1774573527),
(211, 'default', '{\"uuid\":\"ba3d6d2c-b380-4842-a523-af0a61bf8000\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:107;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774573614,\"delay\":null}', 0, NULL, 1774573614, 1774573614),
(212, 'default', '{\"uuid\":\"716a6657-ddd6-4266-a575-15e7d780a4d1\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:112;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:107;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"795976ab-d067-401a-ad7f-c8ab601f59a3\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774573614,\"delay\":null}', 0, NULL, 1774573614, 1774573614),
(213, 'default', '{\"uuid\":\"e1bbfb31-ec6d-4aea-84e3-aa0b34b781b5\",\"displayName\":\"App\\\\Events\\\\NotificationEvent\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\",\"command\":\"O:38:\\\"Illuminate\\\\Broadcasting\\\\BroadcastEvent\\\":17:{s:5:\\\"event\\\";O:28:\\\"App\\\\Events\\\\NotificationEvent\\\":1:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:108;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:7:\\\"backoff\\\";N;s:13:\\\"maxExceptions\\\";N;s:23:\\\"deleteWhenMissingModels\\\";b:1;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:12:\\\"messageGroup\\\";N;s:12:\\\"deduplicator\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1774573614,\"delay\":null}', 0, NULL, 1774573614, 1774573614),
(214, 'default', '{\"uuid\":\"9c69d948-89e7-4fde-8e5a-d2e71f7a0f38\",\"displayName\":\"App\\\\Notifications\\\\MailNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:94;}s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\MailNotification\\\":2:{s:12:\\\"notification\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\Notification\\\";s:2:\\\"id\\\";i:108;s:9:\\\"relations\\\";a:3:{i:0;s:10:\\\"notifiable\\\";i:1;s:15:\\\"notifiable.user\\\";i:2;s:23:\\\"notifiable.user.profile\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"c43abcf9-11d6-4ee6-a933-134a1c832074\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1774573614,\"delay\":null}', 0, NULL, 1774573614, 1774573614);

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `legal_advice`
--

CREATE TABLE `legal_advice` (
  `id` bigint UNSIGNED NOT NULL,
  `category` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `status_id` int DEFAULT NULL,
  `old` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `sendable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sendable_id` bigint UNSIGNED NOT NULL,
  `forwardable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `forwardable_id` bigint UNSIGNED DEFAULT NULL,
  `forwardable_acknowledged` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receivable_acknowledged` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receivable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receivable_id` bigint UNSIGNED DEFAULT NULL,
  `remand_application_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ccr_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `offences` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `section_of_law` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `magistrate_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `court_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `magisterial_district` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dpp_minute` text COLLATE utf8mb4_unicode_ci,
  `dpp_minute_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `forwarded_at` timestamp NULL DEFAULT NULL,
  `forwardable_acknowledged_at` timestamp NULL DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legal_advice`
--

INSERT INTO `legal_advice` (`id`, `category`, `status_id`, `old`, `sendable_type`, `sendable_id`, `forwardable_type`, `forwardable_id`, `forwardable_acknowledged`, `receivable_acknowledged`, `receivable_type`, `receivable_id`, `remand_application_number`, `ccr_number`, `offences`, `section_of_law`, `magistrate_name`, `court_name`, `court_number`, `magisterial_district`, `dpp_minute`, `dpp_minute_at`, `sent_at`, `forwarded_at`, `forwardable_acknowledged_at`, `received_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '0', 'App\\Models\\Profiles\\Dpp', 1, NULL, NULL, NULL, NULL, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '57536357', '53353', '[\"scsxzsxc\"]', '[\"scscz\"]', 'sczcxs', 'sccsd', 'dscsd', 'sdccsd', NULL, NULL, '2026-03-26 21:45:09', NULL, NULL, NULL, '2026-03-26 19:30:52', '2026-03-26 21:45:09'),
(2, 1, 1, '0', 'App\\Models\\Profiles\\Dpp', 1, NULL, NULL, '1', NULL, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'dsfsdfsdf', 'sdfzesdf', '[\"hhhhh\"]', '[\"dasfdasf\"]', 'sadfdsaf', 'shhhhh', 'hhhh', 'hhhhh', NULL, NULL, '2026-03-26 21:42:22', '2026-03-26 22:19:05', NULL, NULL, '2026-03-26 19:46:47', '2026-03-26 22:19:05'),
(3, 2, 1, '0', 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', '1', 'App\\Models\\Profiles\\MagistrateCourt', 2, 'sd', 'sd', '[\"sd\"]', '[\"ds\"]', 'sd', 'ds', 'ds', 'ds', NULL, NULL, '2026-03-26 22:28:18', '2026-03-26 22:28:41', NULL, '2026-03-26 22:29:44', '2026-03-26 22:27:03', '2026-03-26 22:29:44'),
(4, 2, 2, '0', 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\ChiefRegistrar', 1, NULL, NULL, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'sadfdasfdsaf', 'dasfdsfdsz', '[\"adsasf\"]', '[\"dsafdsf\"]', 'dsfdsf', 'sdfsfd', 'sdfdsf', 'sdfsdf', NULL, NULL, '2026-03-26 23:16:10', NULL, NULL, NULL, '2026-03-26 22:55:23', '2026-03-26 23:16:10'),
(5, 2, 2, '0', 'App\\Models\\Profiles\\Dpp', 1, 'App\\Models\\Profiles\\ChiefRegistrar', 1, '1', NULL, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'eeeeee', 'eeeee', '[\"eeeeee\"]', '[\"eeee\"]', 'eeee', 'eeee', 'eeee', 'eee', NULL, NULL, '2026-03-26 23:21:43', '2026-03-27 00:06:54', NULL, NULL, '2026-03-26 23:21:29', '2026-03-27 00:06:54');

-- --------------------------------------------------------

--
-- Table structure for table `legal_advice_party`
--

CREATE TABLE `legal_advice_party` (
  `id` bigint UNSIGNED NOT NULL,
  `legal_advice_id` int NOT NULL,
  `party_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legal_advice_party`
--

INSERT INTO `legal_advice_party` (`id`, `legal_advice_id`, `party_id`, `created_at`, `updated_at`) VALUES
(1, 1, 22, NULL, NULL),
(2, 1, 23, NULL, NULL),
(3, 1, 24, NULL, NULL),
(4, 2, 14, NULL, NULL),
(5, 2, 15, NULL, NULL),
(6, 2, 16, NULL, NULL),
(7, 2, 17, NULL, NULL),
(8, 3, 29, NULL, NULL),
(9, 3, 30, NULL, NULL),
(10, 3, 31, NULL, NULL),
(11, 3, 32, NULL, NULL),
(12, 4, 37, NULL, NULL),
(13, 4, 38, NULL, NULL),
(14, 4, 39, NULL, NULL),
(15, 4, 40, NULL, NULL),
(16, 5, 41, NULL, NULL),
(17, 5, 42, NULL, NULL),
(18, 5, 43, NULL, NULL),
(19, 5, 44, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `legal_advice_statuses`
--

CREATE TABLE `legal_advice_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legal_advice_statuses`
--

INSERT INTO `legal_advice_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Indicted', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Exonerated', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Charge for Lesser Offence', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `magistrate_courts`
--

CREATE TABLE `magistrate_courts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `magistrate_courts`
--

INSERT INTO `magistrate_courts` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Abua', NULL, NULL, NULL, '2026-03-23 13:46:40', '2026-03-23 13:46:40'),
(2, 'Abuloma', NULL, NULL, NULL, '2026-03-23 13:46:41', '2026-03-23 13:46:41');

-- --------------------------------------------------------

--
-- Table structure for table `magistrate_court_divisions`
--

CREATE TABLE `magistrate_court_divisions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `magistrate_court_divisions`
--

INSERT INTO `magistrate_court_divisions` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Andoni', NULL, NULL, NULL, '2026-03-23 13:46:41', '2026-03-23 13:46:41');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `sender_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_id` bigint UNSIGNED NOT NULL,
  `receiver_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `receiver_id` bigint UNSIGNED NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_type`, `sender_id`, `receiver_type`, `receiver_id`, `content`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Acjmc', 1, 'App\\Models\\Profiles\\Police', 72, 'hello', '2026-03-23 17:04:02', '2026-03-23 17:03:54', '2026-03-23 17:04:02'),
(2, 'App\\Models\\Profiles\\Police', 72, 'App\\Models\\Profiles\\Dpp', 1, 'hello', NULL, '2026-03-25 01:59:30', '2026-03-25 01:59:30');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_01_115130_create_complaints_table', 1),
(5, '2025_09_01_115235_create_complaint_statuses_table', 1),
(6, '2025_09_01_115911_create_histories_table', 1),
(7, '2025_09_01_120236_create_history_categories_table', 1),
(8, '2025_09_01_125710_create_files_table', 1),
(9, '2025_09_01_130701_create_offences_table', 1),
(10, '2025_09_01_134724_create_suspects_table', 1),
(11, '2025_09_01_134831_create_victims_table', 1),
(12, '2025_09_01_141118_create_witnesses_table', 1),
(13, '2025_09_01_141605_create_complaint_suspect_table', 1),
(14, '2025_09_01_141643_create_complaint_victim_table', 1),
(15, '2025_09_01_141756_create_complaint_witness_table', 1),
(16, '2025_09_01_144655_create_complaint_offence_table', 1),
(17, '2025_09_01_211816_create_offence_categories_table', 1),
(18, '2025_09_01_212512_create_sureties_table', 1),
(19, '2025_09_03_162358_create_suspect_statuses_table', 1),
(20, '2025_09_04_192237_create_report_types_table', 1),
(21, '2025_09_05_093814_create_attorney_generals_table', 1),
(22, '2025_09_05_093814_create_chief_judges_table', 1),
(23, '2025_09_05_093814_create_chief_registrars_table', 1),
(24, '2025_09_05_093814_create_civil_defences_table', 1),
(25, '2025_09_05_093814_create_commissioners_table', 1),
(26, '2025_09_05_093814_create_dpps_table', 1),
(27, '2025_09_05_093814_create_dsses_table', 1),
(28, '2025_09_05_093814_create_efccs_table', 1),
(29, '2025_09_05_093814_create_high_court_divisions_table', 1),
(30, '2025_09_05_093814_create_high_courts_table', 1),
(31, '2025_09_05_093814_create_naptips_table', 1),
(32, '2025_09_05_093814_create_ndleas_table', 1),
(33, '2025_09_05_093814_create_place_of_detentions_table', 1),
(34, '2025_09_05_093814_create_police_table', 1),
(35, '2025_09_05_093814_create_tactical_divisions_table', 1),
(36, '2025_09_05_093815_create_acjmcs_table', 1),
(37, '2025_09_05_093815_create_central_criminal_record_registries_table', 1),
(38, '2025_09_05_093815_create_custodials_table', 1),
(39, '2025_09_05_093815_create_magistrate_court_divisions_table', 1),
(40, '2025_09_05_093815_create_magistrate_courts_table', 1),
(41, '2025_09_05_093815_create_non_custodials_table', 1),
(42, '2025_09_05_144115_create_permission_tables', 1),
(43, '2025_09_05_200554_create_reports_table', 1),
(44, '2025_09_05_201555_create_report_suspect_table', 1),
(45, '2025_09_05_225224_create_permission_models_table', 1),
(46, '2025_09_06_000420_add_role_id_to_permission_models_table', 1),
(47, '2025_09_07_090642_create_offence_category_suspect_table', 1),
(48, '2025_09_07_113745_create_messages_table', 1),
(49, '2025_09_07_113758_create_notifications_table', 1),
(50, '2025_09_08_065022_create_cases_table', 1),
(51, '2025_09_08_070559_create_parties_table', 1),
(52, '2025_09_08_071443_create_offence_party_table', 1),
(53, '2025_09_08_072146_create_detention_centers_table', 1),
(54, '2025_09_08_073234_create_bail_statuses_table', 1),
(55, '2025_09_08_073418_create_case_categories_table', 1),
(56, '2025_09_08_074235_create_quarters_table', 1),
(57, '2025_09_08_092824_create_case_statuses_table', 1),
(58, '2025_09_09_081951_create_party_statuses_table', 1),
(59, '2025_09_09_084614_create_convicts_table', 1),
(60, '2025_09_09_085113_create_convict_statuses_table', 1),
(61, '2025_09_09_085126_create_convict_categories_table', 1),
(62, '2025_09_09_085649_create_convict_offence_table', 1),
(63, '2025_09_09_170354_create_cases_party_table', 1),
(64, '2025_09_09_200013_create_returns_table', 1),
(65, '2025_09_09_202600_create_return_types_table', 1),
(66, '2025_09_09_203216_create_cases_returns_table', 1),
(67, '2025_09_10_085755_create_court_cases_table', 1),
(68, '2025_09_10_091120_create_court_case_party_table', 1),
(69, '2025_09_10_091814_create_court_case_returns_table', 1),
(70, '2025_09_10_135340_create_court_case_categories_table', 1),
(71, '2025_09_10_184953_create_inmate_categories_table', 1),
(72, '2025_09_10_185002_create_inmate_statuses_table', 1),
(73, '2025_09_10_185438_create_inmates_table', 1),
(74, '2025_09_10_192409_create_inmate_offence_table', 1),
(75, '2025_09_11_122253_create_non_custodial_convicts_table', 1),
(76, '2025_09_11_123850_create_non_custodial_convict_statuses_table', 1),
(77, '2025_09_11_124713_create_non_custodial_convict_offence_table', 1),
(78, '2025_09_12_081800_create_legal_advice_table', 1),
(79, '2025_09_12_081829_create_case_files_table', 1),
(80, '2025_09_12_102727_create_information_fileds_table', 1),
(81, '2025_09_14_094344_create_case_files_party_table', 1),
(82, '2025_09_14_152946_create_legal_advice_party_table', 1),
(83, '2025_09_14_153158_create_information_filed_party_table', 1),
(84, '2025_09_14_154825_create_legal_advice_statuses_table', 1),
(85, '2025_09_16_165549_add_read_at_to_messages_table', 1),
(86, '2025_09_17_170259_create_contacts_table', 1),
(87, '2025_09_17_171651_create_incidents_table', 1),
(88, '2025_09_19_075942_create_convict_report_table', 1),
(89, '2025_09_19_134228_create_cases_offence_table', 1),
(90, '2025_09_19_134242_create_court_case_offence_table', 1),
(91, '2025_09_19_170610_create_pod_reports_table', 1),
(92, '2025_09_20_101714_create_inmate_report_table', 1),
(93, '2025_09_20_144951_add_old_to_legal_advice_table', 1),
(94, '2025_09_20_185815_create_dpp_case_files_table', 1),
(95, '2025_09_20_192901_create_dpp_case_file_suspect_table', 1),
(96, '2025_09_21_085327_create_dpp_legal_advice_table', 1),
(97, '2025_09_21_085343_create_dpp_information_fileds_table', 1),
(98, '2025_09_21_091441_create_dpp_legal_advice_suspect_table', 1),
(99, '2025_09_21_101153_create_dpp_information_filed_suspect_table', 1),
(100, '2025_09_21_130515_create_pre_sentence_supervision_intake_forms_table', 1),
(101, '2025_09_21_130526_create_pre_sentence_fast_delivery_forms_table', 1),
(102, '2025_09_21_130541_create_non_custodial_sentence_progress_reports_table', 1),
(103, '2025_09_21_130553_create_non_custodial_sentence_breach_forms_table', 1),
(104, '2025_09_21_130612_create_non_custodial_sentence_completion_forms_table', 1),
(105, '2025_09_21_130624_create_same_day_community_service_assessment_forms_table', 1),
(106, '2025_09_21_130636_create_consent_forms_table', 1),
(107, '2025_09_21_130648_create_case_management_plans_table', 1),
(108, '2025_09_21_130707_create_non_custodial_service_records_table', 1),
(109, '2025_09_21_130717_create_warning_letters_table', 1),
(110, '2025_09_21_130733_create_final_warning_of_breach_proceedings_table', 1),
(111, '2025_09_21_130748_create_failure_to_observe_condition_forms_table', 1),
(112, '2025_09_21_130759_create_restoration_intervention_screening_forms_table', 1),
(113, '2025_09_23_133001_add_lga_to_witnesses_and_victims_tables', 1),
(114, '2025_09_25_125230_create_charge_numbers_table', 1),
(115, '2025_10_13_151703_update_court_division_profile_types', 1),
(116, '2025_10_13_164207_create_non_custodial_convict_report_table', 1),
(117, '2025_10_13_170501_create_party_categories_table', 1),
(118, '2025_10_13_170818_add_party_category_id_to_parties_table', 1),
(119, '2025_10_20_000001_add_term_to_inmates_table', 1),
(120, '2025_10_20_115203_create_blog_posts_table', 1),
(121, '2025_10_21_101115_create_non_custodial_convict_categories_table', 1),
(122, '2025_10_24_120000_make_fname_lname_nullable_in_parties_table', 1),
(123, '2025_10_24_130000_create_blog_post_comments_table', 1),
(124, '2025_10_27_140704_add_parent_id_to_blog_post_comments_table', 1),
(125, '2025_10_27_162145_add_response_fields_to_contacts_table', 1),
(126, '2025_10_27_162158_add_response_fields_to_incidents_table', 1),
(127, '2025_11_18_235135_update_returns_table_for_new_structure', 1),
(128, '2025_11_18_235207_add_category_type_to_cases_returns_table', 1),
(129, '2025_11_18_235238_add_category_type_to_court_case_returns_table', 1),
(130, '2025_11_29_101207_add_charge_number_to_convicts_table', 1),
(131, '2025_12_21_013907_add_category_type_to_pivot_tables', 1),
(132, '2025_12_24_204838_add_category_to_case_files_table', 1),
(133, '2025_12_24_205958_add_category_to_legal_advices_table', 1),
(134, '2025_12_29_103103_create_non_custodial_convict_types_table', 1),
(135, '2025_12_29_120755_add_officer_to_reports_table', 1),
(136, '2025_12_29_122339_add_changes_to_inmates_table', 1),
(137, '2026_03_24_110924_populate_sent_at_for_existing_dpp_case_files', 2),
(138, '2026_03_24_164546_rename_prosecutor_to_prosecutor_agency', 3),
(139, '2026_03_24_170903_rename_defendant_to_defendant_suspect', 4),
(140, '2026_03_25_040257_add_receivable_to_dpp_information_fileds_table', 5),
(141, '2026_03_26_135217_rename_prosecutor_agency_to_prosecuting_agency', 6),
(142, '2026_03_26_212632_add_dpp_minute_to_legal_advice_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(316, 'App\\Models\\User', 1),
(316, 'App\\Models\\User', 2),
(316, 'App\\Models\\User', 3),
(316, 'App\\Models\\User', 4),
(316, 'App\\Models\\User', 5),
(316, 'App\\Models\\User', 6),
(316, 'App\\Models\\User', 7),
(316, 'App\\Models\\User', 8),
(316, 'App\\Models\\User', 9),
(316, 'App\\Models\\User', 10),
(316, 'App\\Models\\User', 11),
(316, 'App\\Models\\User', 12),
(316, 'App\\Models\\User', 13),
(316, 'App\\Models\\User', 14),
(316, 'App\\Models\\User', 15),
(316, 'App\\Models\\User', 16),
(316, 'App\\Models\\User', 17),
(316, 'App\\Models\\User', 18),
(316, 'App\\Models\\User', 19),
(316, 'App\\Models\\User', 20),
(316, 'App\\Models\\User', 21),
(316, 'App\\Models\\User', 22),
(316, 'App\\Models\\User', 23),
(316, 'App\\Models\\User', 24),
(316, 'App\\Models\\User', 25),
(316, 'App\\Models\\User', 26),
(316, 'App\\Models\\User', 27),
(316, 'App\\Models\\User', 28),
(316, 'App\\Models\\User', 29),
(316, 'App\\Models\\User', 30),
(316, 'App\\Models\\User', 31),
(316, 'App\\Models\\User', 32),
(316, 'App\\Models\\User', 33),
(316, 'App\\Models\\User', 34),
(316, 'App\\Models\\User', 35),
(316, 'App\\Models\\User', 36),
(316, 'App\\Models\\User', 37),
(316, 'App\\Models\\User', 38),
(316, 'App\\Models\\User', 39),
(316, 'App\\Models\\User', 40),
(316, 'App\\Models\\User', 41),
(316, 'App\\Models\\User', 42),
(316, 'App\\Models\\User', 43),
(316, 'App\\Models\\User', 44),
(316, 'App\\Models\\User', 45),
(316, 'App\\Models\\User', 46),
(316, 'App\\Models\\User', 47),
(316, 'App\\Models\\User', 48),
(316, 'App\\Models\\User', 49),
(316, 'App\\Models\\User', 50),
(316, 'App\\Models\\User', 51),
(316, 'App\\Models\\User', 52),
(316, 'App\\Models\\User', 53),
(316, 'App\\Models\\User', 54),
(316, 'App\\Models\\User', 55),
(316, 'App\\Models\\User', 56),
(316, 'App\\Models\\User', 57),
(316, 'App\\Models\\User', 58),
(316, 'App\\Models\\User', 59),
(316, 'App\\Models\\User', 60),
(316, 'App\\Models\\User', 61),
(316, 'App\\Models\\User', 62),
(316, 'App\\Models\\User', 63),
(316, 'App\\Models\\User', 64),
(316, 'App\\Models\\User', 65),
(316, 'App\\Models\\User', 66),
(316, 'App\\Models\\User', 67),
(316, 'App\\Models\\User', 68),
(316, 'App\\Models\\User', 69),
(316, 'App\\Models\\User', 70),
(316, 'App\\Models\\User', 71),
(317, 'App\\Models\\User', 72),
(317, 'App\\Models\\User', 73),
(317, 'App\\Models\\User', 74),
(317, 'App\\Models\\User', 75),
(317, 'App\\Models\\User', 76),
(317, 'App\\Models\\User', 77),
(317, 'App\\Models\\User', 78),
(317, 'App\\Models\\User', 79),
(317, 'App\\Models\\User', 80),
(317, 'App\\Models\\User', 81),
(317, 'App\\Models\\User', 82),
(317, 'App\\Models\\User', 83),
(317, 'App\\Models\\User', 84),
(317, 'App\\Models\\User', 85),
(317, 'App\\Models\\User', 86),
(317, 'App\\Models\\User', 87),
(317, 'App\\Models\\User', 88),
(317, 'App\\Models\\User', 89),
(317, 'App\\Models\\User', 90),
(317, 'App\\Models\\User', 91),
(318, 'App\\Models\\User', 92),
(336, 'App\\Models\\User', 93),
(326, 'App\\Models\\User', 94),
(328, 'App\\Models\\User', 95),
(334, 'App\\Models\\User', 96),
(333, 'App\\Models\\User', 97),
(325, 'App\\Models\\User', 98),
(335, 'App\\Models\\User', 99),
(320, 'App\\Models\\User', 100),
(322, 'App\\Models\\User', 101),
(323, 'App\\Models\\User', 102),
(324, 'App\\Models\\User', 103),
(321, 'App\\Models\\User', 104),
(327, 'App\\Models\\User', 105),
(333, 'App\\Models\\User', 106),
(329, 'App\\Models\\User', 107),
(329, 'App\\Models\\User', 108),
(330, 'App\\Models\\User', 109),
(330, 'App\\Models\\User', 110),
(331, 'App\\Models\\User', 111),
(331, 'App\\Models\\User', 112),
(332, 'App\\Models\\User', 113),
(319, 'App\\Models\\User', 114),
(316, 'App\\Models\\User', 115);

-- --------------------------------------------------------

--
-- Table structure for table `naptips`
--

CREATE TABLE `naptips` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `naptips`
--

INSERT INTO `naptips` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Naptip Acjmc', NULL, NULL, NULL, '2026-03-23 13:46:38', '2026-03-23 13:46:38');

-- --------------------------------------------------------

--
-- Table structure for table `nc_assessment_forms`
--

CREATE TABLE `nc_assessment_forms` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_breach_forms`
--

CREATE TABLE `nc_breach_forms` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_case_plans`
--

CREATE TABLE `nc_case_plans` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_completion_forms`
--

CREATE TABLE `nc_completion_forms` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_condition_forms`
--

CREATE TABLE `nc_condition_forms` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_consent_forms`
--

CREATE TABLE `nc_consent_forms` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_fast_delivery_forms`
--

CREATE TABLE `nc_fast_delivery_forms` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `officer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `officer_rank` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `office_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `information_sources` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `defendant_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `residential_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date NOT NULL,
  `age` int NOT NULL,
  `gender` enum('male','female','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `arresting_agency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `previous_conviction` enum('yes','no','dont_know') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `conviction_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `accepts_responsibility` enum('yes','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `offence_summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `offending_pattern` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `motivated_to_comply` enum('yes','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `victim_issues` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `offending_analysis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `employment_status` enum('employed','self_employed','unemployed','student','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `employment_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `marital_status` enum('married','widow','widower','single','divorced') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `children_count` int NOT NULL DEFAULT '0',
  `background_info` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `support_factors` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `officer_conclusion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `adjournment_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `submission_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_final_warnings`
--

CREATE TABLE `nc_final_warnings` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_intake_forms`
--

CREATE TABLE `nc_intake_forms` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `officer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `officer_rank` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `officer_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `defendant_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `offences` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `charge_numbers` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `arrest_date` date NOT NULL,
  `arrest_place` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date NOT NULL,
  `age` tinyint UNSIGNED NOT NULL,
  `gender` enum('male','female','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nationality` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_origin` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lga` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `town` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arresting_agency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `employment_status` enum('employed','self_employed','unemployed','student','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `employer_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `annual_income` decimal(15,2) DEFAULT NULL,
  `marital_status` enum('married','single','divorced','widow','widower') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `spouse_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spouse_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `spouse_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `children_count` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `next_of_kin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nok_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nok_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `previous_conviction` enum('yes','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `conviction_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `previous_sanctions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `health_issues` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `mental_health_history` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `medical_contact` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `background_info` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `support_factors` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `court_decision` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `further_reports` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `additional_comments` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `supervision_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_progress_reports`
--

CREATE TABLE `nc_progress_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_screening_forms`
--

CREATE TABLE `nc_screening_forms` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_service_records`
--

CREATE TABLE `nc_service_records` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nc_warning_letters`
--

CREATE TABLE `nc_warning_letters` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ndleas`
--

CREATE TABLE `ndleas` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ndleas`
--

INSERT INTO `ndleas` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Ndlea Acjmc', NULL, NULL, NULL, '2026-03-23 13:46:38', '2026-03-23 13:46:38');

-- --------------------------------------------------------

--
-- Table structure for table `non_custodials`
--

CREATE TABLE `non_custodials` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `non_custodials`
--

INSERT INTO `non_custodials` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Non Custodial', NULL, NULL, NULL, '2026-03-23 13:46:36', '2026-03-23 13:46:36');

-- --------------------------------------------------------

--
-- Table structure for table `non_custodial_convicts`
--

CREATE TABLE `non_custodial_convicts` (
  `id` bigint UNSIGNED NOT NULL,
  `convictable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `convictable_id` bigint UNSIGNED NOT NULL,
  `convict_status_id` int NOT NULL,
  `convict_category_id` int NOT NULL,
  `convict_type_id` int NOT NULL,
  `custody_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `admitted_at` timestamp NULL DEFAULT NULL,
  `arraigned_at` timestamp NULL DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marital_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `residential_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `residential_lga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kin_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kin_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kin_phone_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kin_relationship` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `court_id` int DEFAULT NULL,
  `charge_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judge_magistrate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_of_law` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sentence` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `released_at` timestamp NULL DEFAULT NULL,
  `prosecuting_agency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remark` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `judicial_division` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `non_custodial_convict_categories`
--

CREATE TABLE `non_custodial_convict_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `non_custodial_convict_categories`
--

INSERT INTO `non_custodial_convict_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Community Service', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Parole', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Probation', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Restorative Justice', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'Juvenile', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(6, 'Adult', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `non_custodial_convict_offence`
--

CREATE TABLE `non_custodial_convict_offence` (
  `id` bigint UNSIGNED NOT NULL,
  `offence_id` int NOT NULL,
  `convict_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `non_custodial_convict_report`
--

CREATE TABLE `non_custodial_convict_report` (
  `id` bigint UNSIGNED NOT NULL,
  `report_id` int NOT NULL,
  `non_custodial_convict_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `non_custodial_convict_statuses`
--

CREATE TABLE `non_custodial_convict_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `non_custodial_convict_statuses`
--

INSERT INTO `non_custodial_convict_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Converted Sentence', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Sentence Term Completed', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Still Serving', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Absconded', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'Defaulter', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `non_custodial_convict_types`
--

CREATE TABLE `non_custodial_convict_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `non_custodial_convict_types`
--

INSERT INTO `non_custodial_convict_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Community Service', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Probation', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Compensation', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Damages', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'Rehabilitation', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(6, 'Confinement', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `notifiable_type`, `notifiable_id`, `title`, `message`, `is_read`, `link`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from State Cid', 0, 'http://acjmc.test/user/dpp-case-files/detail/1', '2026-03-24 09:58:44', '2026-03-24 09:58:44'),
(2, 'App\\Models\\Profiles\\AttorneyGeneral', 1, 'New Report Received', 'You have received a new report from Commissioner Of Police', 0, 'http://acjmc.test/user/reports/detail/1', '2026-03-24 10:44:46', '2026-03-24 10:44:46'),
(3, 'App\\Models\\Profiles\\Acjmc', 1, 'New Report Received', 'You have received a new report from Central Criminal Record Registry', 0, 'http://acjmc.test/user/reports/detail/2', '2026-03-24 11:33:06', '2026-03-24 11:33:06'),
(4, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', 1, 'Report Viewed', 'Your report titled \"centraldjgjjdjjg\" has been viewed by Commissioner Of Police', 0, 'http://acjmc.test/user/reports/detail/2', '2026-03-24 12:09:17', '2026-03-24 12:09:17'),
(5, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma Division', 1, 'http://acjmc.test/user/dpp-case-files/detail/2', '2026-03-24 13:05:31', '2026-03-24 13:06:19'),
(6, 'App\\Models\\Profiles\\Police', 9, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 0, 'http://acjmc.test/user/dpp-case-files/detail/2', '2026-03-24 13:06:24', '2026-03-24 13:06:24'),
(7, 'App\\Models\\Profiles\\Police', 9, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/1', '2026-03-24 13:06:54', '2026-03-24 13:11:07'),
(8, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma Division', 1, 'http://acjmc.test/user/dpp-case-files/detail/3', '2026-03-24 13:09:49', '2026-03-24 13:10:22'),
(9, 'App\\Models\\Profiles\\Police', 9, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 0, 'http://acjmc.test/user/dpp-case-files/detail/3', '2026-03-24 13:10:26', '2026-03-24 13:10:26'),
(10, 'App\\Models\\Profiles\\Police', 9, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc.test/user/dpp-legal-advices/detail/2', '2026-03-24 13:10:47', '2026-03-24 13:10:47'),
(11, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'Abuloma Division has acknowledged legal advice you sent', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/1', '2026-03-24 13:11:11', '2026-03-24 13:12:22'),
(12, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'Abuloma Division has acknowledged legal advice you sent', 0, 'http://acjmc.test/user/dpp-legal-advices/detail/2', '2026-03-24 13:11:39', '2026-03-24 13:11:39'),
(13, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma Division', 1, 'http://acjmc.test/user/dpp-case-files/detail/4', '2026-03-24 13:16:51', '2026-03-24 13:17:05'),
(14, 'App\\Models\\Profiles\\Police', 9, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 0, 'http://acjmc.test/user/dpp-case-files/detail/4', '2026-03-24 13:17:14', '2026-03-24 13:17:14'),
(15, 'App\\Models\\Profiles\\Police', 9, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/3', '2026-03-24 13:18:50', '2026-03-24 13:19:33'),
(16, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'Abuloma Division has acknowledged legal advice you sent', 0, 'http://acjmc.test/user/dpp-legal-advices/detail/3', '2026-03-24 13:19:38', '2026-03-24 13:19:38'),
(17, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma Division', 1, 'http://acjmc.test/user/dpp-case-files/detail/5', '2026-03-24 14:46:25', '2026-03-24 14:47:10'),
(18, 'App\\Models\\Profiles\\Police', 9, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 0, 'http://acjmc.test/user/dpp-case-files/detail/5', '2026-03-24 14:47:14', '2026-03-24 14:47:14'),
(19, 'App\\Models\\Profiles\\Police', 9, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/4', '2026-03-24 14:47:38', '2026-03-24 14:48:00'),
(20, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'Abuloma Division has acknowledged legal advice you sent', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/4', '2026-03-24 14:48:03', '2026-03-26 09:42:23'),
(21, 'App\\Models\\Profiles\\Acjmc', 1, 'New Return Received', 'You have received a new return from Abuloma', 0, 'http://acjmc.test/user/returns/details/1', '2026-03-24 16:51:41', '2026-03-24 16:51:41'),
(22, 'App\\Models\\Profiles\\Acjmc', 1, 'New Return Received', 'You have received a new return from Abuloma', 0, 'http://acjmc.test/user/returns/details/2', '2026-03-24 16:54:18', '2026-03-24 16:54:18'),
(23, 'App\\Models\\Profiles\\Acjmc', 1, 'New Return Received', 'You have received a new return from Abuloma', 0, 'http://acjmc.test/user/returns/details/3', '2026-03-24 17:18:53', '2026-03-24 17:18:53'),
(24, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from State Cid', 1, 'http://acjmc.test/user/dpp-case-files/detail/6', '2026-03-25 02:07:50', '2026-03-25 02:08:52'),
(25, 'App\\Models\\Profiles\\Police', 72, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 0, 'http://acjmc.test/user/dpp-case-files/detail/6', '2026-03-25 02:08:55', '2026-03-25 02:08:55'),
(26, 'App\\Models\\Profiles\\Police', 72, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc.test/user/dpp-legal-advices/detail/5', '2026-03-25 02:09:19', '2026-03-25 02:09:19'),
(27, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'State Cid has acknowledged legal advice you sent', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/5', '2026-03-25 02:10:12', '2026-03-25 02:22:42'),
(28, 'App\\Models\\Profiles\\Acjmc', 1, 'New Return Received', 'You have received a new return from Abuloma', 0, 'http://acjmc.test/user/returns/details/4', '2026-03-25 03:22:42', '2026-03-25 03:22:42'),
(29, 'App\\Models\\Profiles\\Commissioner', 1, 'New Report Received', 'You have received a new report from Abuloma Division', 0, 'http://acjmc.test/user/reports/detail/3', '2026-03-25 11:12:09', '2026-03-25 11:12:09'),
(30, 'App\\Models\\Profiles\\Commissioner', 1, 'New Report Received', 'You have received a new report from Borikiri Division', 0, 'http://acjmc.test/user/reports/detail/4', '2026-03-25 11:29:17', '2026-03-25 11:29:17'),
(31, 'App\\Models\\Profiles\\Police', 1, 'Report Viewed', 'Your report titled \"dascdsafz\" has been viewed by Commissioner Of Police', 0, 'http://acjmc.test/user/reports/detail/4', '2026-03-25 11:29:47', '2026-03-25 11:29:47'),
(32, 'App\\Models\\Profiles\\Acjmc', 1, 'New Report Received', 'You have received a new report from Borikiri Division', 0, 'http://acjmc.test/user/reports/detail/5', '2026-03-25 11:51:15', '2026-03-25 11:51:15'),
(33, 'App\\Models\\Profiles\\Acjmc', 1, 'New Report Received', 'You have received a new report from Abuloma Division', 0, 'http://acjmc.test/user/reports/detail/6', '2026-03-25 12:06:03', '2026-03-25 12:06:03'),
(34, 'App\\Models\\Profiles\\Police', 1, 'Report Viewed', 'Your report titled \"dsfsdg\" has been viewed by Commissioner Of Police', 0, 'http://acjmc.test/user/reports/detail/5', '2026-03-25 12:07:30', '2026-03-25 12:07:30'),
(35, 'App\\Models\\Profiles\\Police', 9, 'Report Viewed', 'Your report titled \"sdfdsfz\" has been viewed by Commissioner Of Police', 0, 'http://acjmc.test/user/reports/detail/6', '2026-03-25 12:07:48', '2026-03-25 12:07:48'),
(36, 'App\\Models\\Profiles\\Acjmc', 1, 'New Report Received', 'You have received a new report from Abuloma Division', 0, 'http://acjmc.test/user/reports/detail/7', '2026-03-25 12:08:37', '2026-03-25 12:08:37'),
(37, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from State Cid', 1, 'http://acjmc.test/user/dpp-case-files/detail/7', '2026-03-26 08:51:22', '2026-03-26 08:52:41'),
(38, 'App\\Models\\Profiles\\Police', 72, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 0, 'http://acjmc.test/user/dpp-case-files/detail/7', '2026-03-26 10:09:33', '2026-03-26 10:09:33'),
(39, 'App\\Models\\Profiles\\Police', 72, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/6', '2026-03-26 10:10:58', '2026-03-26 10:11:52'),
(40, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'State Cid has acknowledged legal advice you sent', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/6', '2026-03-26 10:11:55', '2026-03-26 10:12:59'),
(41, 'App\\Models\\Profiles\\Police', 72, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 1, 'http://acjmc.test/user/dpp-case-files/detail/1', '2026-03-26 10:16:14', '2026-03-26 10:16:25'),
(42, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from State Cid', 1, 'http://acjmc.test/user/dpp-case-files/detail/8', '2026-03-26 10:17:23', '2026-03-26 10:19:13'),
(43, 'App\\Models\\Profiles\\Police', 72, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/7', '2026-03-26 10:18:01', '2026-03-26 10:18:11'),
(44, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'State Cid has acknowledged legal advice you sent', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/7', '2026-03-26 10:18:15', '2026-03-26 10:19:08'),
(45, 'App\\Models\\Profiles\\Police', 72, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 0, 'http://acjmc.test/user/dpp-case-files/detail/8', '2026-03-26 10:19:18', '2026-03-26 10:19:18'),
(46, 'App\\Models\\Profiles\\Police', 72, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc.test/user/dpp-legal-advices/detail/8', '2026-03-26 10:19:49', '2026-03-27 02:17:19'),
(47, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma', 1, 'http://acjmc.test/user/case-files/details/1', '2026-03-26 15:14:37', '2026-03-26 19:27:08'),
(48, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'New Report Received', 'You have received a new report from Abuloma', 1, 'http://acjmc.test/user/reports/detail/8', '2026-03-26 15:15:39', '2026-03-26 19:27:03'),
(49, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma', 1, 'http://acjmc.test/user/case-files/details/2', '2026-03-26 17:09:14', '2026-03-26 18:36:03'),
(50, 'App\\Models\\Profiles\\Acjmc', 1, 'New Return Received', 'You have received a new return from Abuloma', 0, 'http://acjmc.test/user/returns/details/5', '2026-03-26 18:17:22', '2026-03-26 18:17:22'),
(51, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledged', 'Chief Registrar has acknowledge receiving the case file you sent to them', 1, 'http://acjmc.test/user/case-files/details/2', '2026-03-26 18:54:30', '2026-03-26 19:17:43'),
(52, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledge', 'Chief Registrar have forwarded the case file you sent to the Dpp Department', 1, 'http://acjmc.test/user/case-files/details/2', '2026-03-26 18:54:41', '2026-03-26 19:17:26'),
(53, 'App\\Models\\Profiles\\Dpp', 1, 'Case file Received', 'Chief Registrar have forwarded a case file to you from Abuloma', 1, 'http://acjmc.test/user/case-files/details/2', '2026-03-26 18:54:41', '2026-03-26 18:55:19'),
(54, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Case file acknowledged', 'Dpp Department has acknowledge receiving the case file you forwarded to them', 1, 'http://acjmc.test/user/case-files/details/2', '2026-03-26 18:55:24', '2026-03-26 19:18:33'),
(55, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Report Viewed', 'Your report titled \"scvs\" has been viewed by Chief Registrar', 1, 'http://acjmc.test/user/reports/detail/8', '2026-03-26 19:27:03', '2026-03-26 19:29:03'),
(56, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma', 1, 'http://acjmc.test/user/case-files/details/3', '2026-03-26 19:28:52', '2026-03-26 19:29:56'),
(57, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledged', 'Chief Registrar has acknowledge receiving the case file you sent to them', 0, 'http://acjmc.test/user/case-files/details/3', '2026-03-26 19:30:17', '2026-03-26 19:30:17'),
(58, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledge', 'Chief Registrar have forwarded the case file you sent to the Dpp Department', 0, 'http://acjmc.test/user/case-files/details/3', '2026-03-26 19:30:27', '2026-03-26 19:30:27'),
(59, 'App\\Models\\Profiles\\Dpp', 1, 'Case file Received', 'Chief Registrar have forwarded a case file to you from Abuloma', 1, 'http://acjmc.test/user/case-files/details/3', '2026-03-26 19:30:27', '2026-03-26 19:30:44'),
(60, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Case file acknowledged', 'Dpp Department has acknowledged receiving the case file', 1, 'http://acjmc.test/user/case-files/details/3', '2026-03-26 19:30:52', '2026-03-26 19:31:24'),
(61, 'App\\Models\\User', 95, 'New Legal Advice', 'DPP has acknowledged a case file from Chief Registrar', 0, 'http://acjmc.test/user/legal-advices/details/1', '2026-03-26 19:30:52', '2026-03-26 19:30:52'),
(62, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledged', 'Chief Registrar has acknowledge receiving the case file you sent to them', 0, 'http://acjmc.test/user/case-files/details/1', '2026-03-26 19:37:17', '2026-03-26 19:37:17'),
(63, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledge', 'Chief Registrar have forwarded the case file you sent to the Dpp Department', 1, 'http://acjmc.test/user/case-files/details/1', '2026-03-26 19:37:24', '2026-03-26 22:20:19'),
(64, 'App\\Models\\Profiles\\Dpp', 1, 'Case file Received', 'Chief Registrar have forwarded a case file to you from Abuloma', 1, 'http://acjmc.test/user/case-files/details/1', '2026-03-26 19:37:24', '2026-03-26 19:37:41'),
(65, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Case file acknowledged', 'Dpp Department has acknowledged receiving the case file', 1, 'http://acjmc.test/user/case-files/details/1', '2026-03-26 19:46:47', '2026-03-26 22:20:52'),
(66, 'App\\Models\\User', 95, 'New Legal Advice', 'DPP has acknowledged a case file from Chief Registrar', 0, 'http://acjmc.test/user/legal-advices/details/2', '2026-03-26 19:46:47', '2026-03-26 19:46:47'),
(67, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma', 1, 'http://acjmc-dev.test/user/case-files/details/4', '2026-03-26 21:02:09', '2026-03-26 21:03:04'),
(68, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledged', 'Chief Registrar has acknowledge receiving the case file you sent to them', 0, 'http://acjmc-dev.test/user/case-files/details/4', '2026-03-26 21:03:09', '2026-03-26 21:03:09'),
(69, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledge', 'Chief Registrar have forwarded the case file you sent to the Dpp Department', 1, 'http://acjmc-dev.test/user/case-files/details/4', '2026-03-26 21:03:25', '2026-03-26 22:20:12'),
(70, 'App\\Models\\Profiles\\Dpp', 1, 'Case file Received', 'Chief Registrar have forwarded a case file to you from Abuloma', 1, 'http://acjmc-dev.test/user/case-files/details/4', '2026-03-26 21:03:25', '2026-03-26 21:03:51'),
(71, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Case file acknowledged', 'Dpp Department has acknowledge receiving the case file you forwarded to them', 1, 'http://acjmc-dev.test/user/case-files/details/4', '2026-03-26 21:04:01', '2026-03-26 21:12:30'),
(72, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc-dev.test/user/legal-advices/details/2', '2026-03-26 21:40:20', '2026-03-26 21:41:17'),
(73, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc-dev.test/user/legal-advices/details/2', '2026-03-26 21:42:22', '2026-03-26 22:20:47'),
(74, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc-dev.test/user/legal-advices/details/1', '2026-03-26 21:45:09', '2026-03-26 21:58:30'),
(75, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Received', 'DPP has forwarded legal advice to you', 1, 'http://acjmc-dev.test/user/legal-advices/details/2', '2026-03-26 22:19:05', '2026-03-26 22:20:40'),
(76, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma', 1, 'http://acjmc-dev.test/user/case-files/details/5', '2026-03-26 22:23:12', '2026-03-26 22:23:34'),
(77, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledged', 'Chief Registrar has acknowledge receiving the case file you sent to them', 0, 'http://acjmc-dev.test/user/case-files/details/5', '2026-03-26 22:26:17', '2026-03-26 22:26:17'),
(78, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledge', 'Chief Registrar have forwarded the case file you sent to the Dpp Department', 0, 'http://acjmc-dev.test/user/case-files/details/5', '2026-03-26 22:26:24', '2026-03-26 22:26:24'),
(79, 'App\\Models\\Profiles\\Dpp', 1, 'Case file Received', 'Chief Registrar have forwarded a case file to you from Abuloma', 1, 'http://acjmc-dev.test/user/case-files/details/5', '2026-03-26 22:26:24', '2026-03-26 22:26:59'),
(80, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Case file acknowledged', 'Dpp Department has acknowledge receiving the case file you forwarded to them', 0, 'http://acjmc-dev.test/user/case-files/details/5', '2026-03-26 22:27:03', '2026-03-26 22:27:03'),
(81, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc-dev.test/user/legal-advices/details/3', '2026-03-26 22:27:34', '2026-03-26 22:27:34'),
(82, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc-dev.test/user/legal-advices/details/3', '2026-03-26 22:27:34', '2026-03-26 22:27:34'),
(83, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc-dev.test/user/legal-advices/details/3', '2026-03-26 22:28:18', '2026-03-26 22:28:36'),
(84, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc-dev.test/user/legal-advices/details/3', '2026-03-26 22:28:18', '2026-03-26 22:28:18'),
(85, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Legal Advice Received', 'Chief Registrar has forwarded legal advice to you', 1, 'http://acjmc-dev.test/user/legal-advices/details/3', '2026-03-26 22:28:41', '2026-03-26 22:29:36'),
(86, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'Chief Registrar has acknowledged legal advice you sent', 1, 'http://acjmc-dev.test/user/legal-advices/details/3', '2026-03-26 22:28:41', '2026-03-26 22:29:10'),
(87, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Acknowledged', 'Abuloma has acknowledged legal advice you sent', 1, 'http://acjmc-dev.test/user/legal-advices/details/3', '2026-03-26 22:29:44', '2026-03-26 22:49:14'),
(88, 'App\\Models\\Profiles\\Dpp', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma Division', 1, 'http://acjmc-dev.test/user/dpp-case-files/detail/9', '2026-03-26 22:35:02', '2026-03-26 22:37:47'),
(89, 'App\\Models\\Profiles\\Police', 9, 'DPP Case file acknowledged', 'Dpp Department has acknowledged receiving the DPP case file you sent to them', 0, 'http://acjmc-dev.test/user/dpp-case-files/detail/9', '2026-03-26 22:37:58', '2026-03-26 22:37:58'),
(90, 'App\\Models\\Profiles\\Police', 9, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc-dev.test/user/dpp-legal-advices/detail/9', '2026-03-26 22:38:40', '2026-03-26 22:38:40'),
(91, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma', 1, 'http://acjmc-dev.test/user/case-files/details/6', '2026-03-26 22:52:27', '2026-03-26 22:54:31'),
(92, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledged', 'Chief Registrar has acknowledge receiving the case file you sent to them', 0, 'http://acjmc-dev.test/user/case-files/details/6', '2026-03-26 22:54:43', '2026-03-26 22:54:43'),
(93, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledge', 'Chief Registrar have forwarded the case file you sent to the Dpp Department', 0, 'http://acjmc-dev.test/user/case-files/details/6', '2026-03-26 22:54:47', '2026-03-26 22:54:47'),
(94, 'App\\Models\\Profiles\\Dpp', 1, 'Case file Received', 'Chief Registrar have forwarded a case file to you from Abuloma', 1, 'http://acjmc-dev.test/user/case-files/details/6', '2026-03-26 22:54:47', '2026-03-26 22:55:13'),
(95, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Case file acknowledged', 'Dpp Department has acknowledge receiving the case file you forwarded to them', 0, 'http://acjmc-dev.test/user/case-files/details/6', '2026-03-26 22:55:22', '2026-03-26 22:55:22'),
(96, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc-dev.test/user/legal-advices/details/4', '2026-03-26 23:16:10', '2026-03-26 23:16:10'),
(97, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc-dev.test/user/legal-advices/details/4', '2026-03-26 23:16:10', '2026-03-26 23:16:10'),
(98, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Dpp Case file received', 'You have received a new dpp case file from Abuloma', 1, 'http://acjmc-dev.test/user/case-files/details/7', '2026-03-26 23:20:33', '2026-03-26 23:21:00'),
(99, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledged', 'Chief Registrar has acknowledge receiving the case file you sent to them', 0, 'http://acjmc-dev.test/user/case-files/details/7', '2026-03-26 23:21:06', '2026-03-26 23:21:06'),
(100, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Case file acknowledge', 'Chief Registrar have forwarded the case file you sent to the Dpp Department', 0, 'http://acjmc-dev.test/user/case-files/details/7', '2026-03-26 23:21:09', '2026-03-26 23:21:09'),
(101, 'App\\Models\\Profiles\\Dpp', 1, 'Case file Received', 'Chief Registrar have forwarded a case file to you from Abuloma', 1, 'http://acjmc-dev.test/user/case-files/details/7', '2026-03-26 23:21:09', '2026-03-26 23:21:26'),
(102, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Case file acknowledged', 'Dpp Department has acknowledge receiving the case file you forwarded to them', 0, 'http://acjmc-dev.test/user/case-files/details/7', '2026-03-26 23:21:29', '2026-03-26 23:21:29'),
(103, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 1, 'http://acjmc-dev.test/user/legal-advices/details/5', '2026-03-26 23:21:43', '2026-03-27 02:58:40'),
(104, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Legal Advice Received', 'Dpp Department has sent legal advice to you', 0, 'http://acjmc-dev.test/user/legal-advices/details/5', '2026-03-26 23:21:43', '2026-03-26 23:21:43'),
(105, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'New Report Received', 'You have received a new report from Ahoada Judicial Division', 1, 'http://acjmc-dev.test/user/reports/detail/9', '2026-03-27 00:01:24', '2026-03-27 00:02:10'),
(106, 'App\\Models\\Profiles\\HighCourt', 1, 'Report Viewed', 'Your report titled \"sdsdsddsd\" has been viewed by Chief Registrar', 1, 'http://acjmc-dev.test/user/reports/detail/9', '2026-03-27 00:05:26', '2026-03-27 01:39:15'),
(107, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'Legal Advice Received', 'Chief Registrar has forwarded legal advice to you', 0, 'http://acjmc-dev.test/user/legal-advices/details/5', '2026-03-27 00:06:54', '2026-03-27 00:06:54'),
(108, 'App\\Models\\Profiles\\Dpp', 1, 'Legal Advice Acknowledged', 'Chief Registrar has acknowledged legal advice you sent', 0, 'http://acjmc-dev.test/user/legal-advices/details/5', '2026-03-27 00:06:54', '2026-03-27 00:06:54');

-- --------------------------------------------------------

--
-- Table structure for table `offences`
--

CREATE TABLE `offences` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `section` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offences`
--

INSERT INTO `offences` (`id`, `name`, `section`, `created_at`, `updated_at`) VALUES
(1, 'Treason', '37 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Instigating invasion of Nigeria', '38 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Concealment of treason', '40 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Treasonable felonies', '41 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'Promoting inter-communal war', '42 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(6, 'Inciting Mutiny', '44 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(7, 'Aiding and inciting to mutinous acts', '45 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(8, 'Inducing a person to desert', '46 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(9, 'Causing disaffection among members of armed forces, police or prison officers', '46A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(10, 'Assisting or allowing escape of prisoners of war', '48 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(11, 'Treachery', '49A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(12, 'Sedition and importation of seditious publication', '51 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(13, 'Unlawful oath to commit capital offence', '53 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(14, 'Other unlawful oath to commit offences', '54 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(15, 'Unlawful drilling', '57 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(16, 'Importation of prohibited publications', '58(6)(7) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(17, 'Refusal to deliver prohibited publication to the Police and Administrative Officer', '58(8)(a) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(18, 'Publication of false news with intent to cause fear and alarm to the public', '59 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(19, 'Defamation of persons exercising sovereign authority over a State', '60 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(20, 'Interference with executive or legislative power', '61 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(21, 'Managing an unlawful society', '63 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(22, 'Members of unlawful society: persons permitting unlawful society to meet in their premises', '64 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(23, 'Punishment of unlawful assembly', '70 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(24, 'Punishment for riot', '71 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(25, 'Rioting after proclamation', '74 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(26, 'Preventing or obstructing the making of the proclamation', '75 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(27, 'Rioters demolishing buildings, machinery, railway etc.', '76 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(28, 'Rioters injuring building, machinery, railway, etc', '77 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(29, 'Smuggling or rescuing goods under arms', '78 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(30, 'Smuggling under arms or in disguise', '79 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(31, 'Going armed so as to cause fear', '80 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(32, 'Forcible entry', '81 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(33, 'Forcible detainer', '82 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(34, 'Affray', '83 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(35, 'Challenge to fight a duel', '84 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(36, 'Prize fight', '85 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(37, 'Threatening violence', '86 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(38, 'Assembling for the purpose of smuggling', '87 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(39, 'Unlawful processions', '88 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(40, 'Provoking breach of peace by offensive publication', '88A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(41, 'Disclosure of official secrets', '97(1) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(42, 'Public Servant abstracting, etc., documents', '97(2) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(43, 'Official corruption: public official inviting bribes, etc., on account of own actions', '98 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(44, 'Official corruption: person giving bribes, etc., on account of actions of public official', '98A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(45, 'Official corruption: public official inviting bribes, etc., on account of own actions', '98B CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(46, 'Extortion by public officers', '99 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(47, 'Public officers interested in contracts', '101 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(48, 'Officers charged with administration of property of a special character or with special duties', '102 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(49, 'False claims by officials', '103 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(50, 'Abuse of office', '104 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(51, 'False certificates by Public officers', '105 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(52, 'Administering extra-judicial oaths', '106 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(53, 'False assumption of authority', '107 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(54, 'Personating public officers', '108 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(55, 'Personating members of armed forces or police', '109 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(56, 'Unlawfully wearing the uniform of the armed forces', '110 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(57, 'Selling, etc., uniform, etc., to unauthorised persons', '111 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(58, 'Bargaining for offices in public service', '112 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(59, 'Punishment of perjury', '118 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(60, 'Fabricating evidence', '120 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(61, 'Deceiving witnesses', '122 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(62, 'Destroying evidence', '123 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(63, 'Preventing witnesses from attending', '124 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(64, 'Conspiracy to bring false accusation', '125 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(65, 'Making false statement to public officers with intent', '125A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(66, 'Perverting justice', '126 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(67, 'Compounding felonies', '127 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(68, 'Compounding penal actions', '128 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(69, 'Advertising a reward for a return of a stolen or lost property', '129 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(70, 'Delay to take person arrested before the Court', '130 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(71, 'Bringing fictitious action on penal Act, Law or Statute', '131 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(72, 'Inserting advertisement without authority of Court', '132 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(73, 'Contempt of Court', '133 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(74, 'Rescue', '134 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(75, 'Escape from custody', '135 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(76, 'Aiding prisoners to escape', '136 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(77, 'Permitting escape', '137 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(78, 'Negligently permitting escape', '138 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(79, 'Prison officer\'s accessory to breaches of discipline', '139 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(80, 'Rescuing insane persons', '143 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(81, 'Removing, etc., property under lawful seizure', '144 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(82, 'Obstructing officers of Court of justice', '145 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(83, 'Counterfeiting gold and silver coin', '147 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(84, 'Preparation of coining gold and silver coin', '148 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(85, 'Unlawful inquiries with the object', '148A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(86, 'Clipping', '149 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(87, 'Possession of clippings', '150 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(88, 'Uttering counterfeit gold or silver coin', '151 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(89, 'Repeated uttering of Counterfeit current gold or silver coin, or possession of several such coin', '152 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(90, 'Offences after previous conviction', '153 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(91, 'Counterfeiting nickel coin', '154 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(92, 'Uttering base nickel coin', '155 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(93, 'Defacing coin by stamping words thereon', '156 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(94, 'Uttering foreign coin, medals, etc., as current coin with intent to defraud', '157 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(95, 'Exporting counterfeit current coin', '158 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(96, 'Unlawfully importing counterfeit coin', '159 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(97, 'Tender of Defaced Coin not legal tender: penalty for uttering', '160 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(98, 'Making, issue and circulation of promissory notes payable to bearer on demand without authority', '160A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(99, 'Portrayal of Nigerian notes and coins', '160B CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(100, 'Stopping mails', '161 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(101, 'Intercepting telegrams or postal matter', '162 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(102, 'Tampering with telegrams or postal matter', '163 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(103, 'Willful mis delivery of telegrams or postal matter', '164 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(104, 'Obtaining telegrams or postal matter by false pretenses', '165 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(105, 'Secreting letters and telegrams', '166 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(106, 'Fraudulent issue of money orders and postal orders', '167 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(107, 'Fraudulent messages respecting money orders', '168 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(108, 'Unlawful franking of letters', '169 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(109, 'Sending dangerous or obscene things by post', '170 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(110, 'Retarding delivery of telegrams or postal matter', '171 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(111, 'Obstructing mails', '172 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(112, 'Penalty on loitering, carelessness in delivery of mails, etc.', '173 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(113, 'Fraudulently removing stamps', '174 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(114, 'Fraudulent evasion of postal laws', '175 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(115, 'Carrying letters otherwise than by post', '176 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(116, 'Illegally making postal envelopes or setting up post office or office for sale of stamps, or imitating post office', '177 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(117, 'Destroying or damaging letter box', '178 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(118, 'Placing injurious substances in or against letter box', '179 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(119, 'Defacing post office or letter box', '180 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(120, 'Obstructing post and telegraph offices', '181 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(121, 'Obstructing post and telegraph officers in the execution of duty', '182 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(122, 'Contravening exclusive privilege of the Nigerian Postal Services Department', '183 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(123, 'Negligently injuring telegraphs', '186 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(124, 'Violation of secrecy', '187 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(125, 'Resisting officers', '188 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(126, 'Laying property in postal matter and telegraph works', '189 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(127, 'False declaration as to execution of sentence of death', '190 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(128, 'False statements in application for passports', '190 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(129, 'False statements in statements required to be under oath or solemn declaration', '191 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(130, 'False declarations and statements', '192 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(131, 'Evidence', '193 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(132, 'Shooting at customs boats or officers', '194 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(133, 'Resisting officers engaged in preventing smuggling', '195 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(134, 'Resisting customs officers', '196 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(135, 'Resisting public officers', '197 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(136, 'Refusal by public officer to perform duty', '198 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(137, 'Neglect of peace officer to suppress riot', '199 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(138, 'Neglect to aid in suppressing riot', '200 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(139, 'Neglect to aid in arresting offenders', '201 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(140, 'Disobedience to Act, Law, or Statute', '202 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(141, 'Disobedience to lawful order issued by constituted authority', '203 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(142, 'Insult to a religion', '204 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(143, 'Offering violence to officiating ministers of religion', '205 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(144, 'Disturbing religious worship', '206 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(145, 'Unlawful trial by ordeal: prohibited juju', '207 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(146, 'Directing, etc., unlawful trial by ordeal', '208 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(147, 'Being present at, or making poison for, unlawful trial by ordeal', '209 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(148, 'Offences in relation to witchcraft and juju', '210 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(149, 'Chiefs permitting unlawful ordeal and prohibited juju worship', '211 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(150, 'Destruction of place where unlawful ordeal or prohibited juju worship is held', '212 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(151, 'Criminal charms', '213 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(152, 'Unnatural offences', '214 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(153, 'Attempt to commit unnatural offences', '215 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(154, 'Indecent treatment of boys under fourteen', '216 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(155, 'Indecent practices between males', '217 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(156, 'Defilement of girls under thirteen', '218 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(157, 'Householder permitting defilement of young girls on his premises', '219 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(158, 'Defense to charge under preceding section', '220 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(159, 'Defilement of girls under sixteen and above thirteen, and of idiots', '221 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(160, 'Indecent treatment of girls under sixteen', '222 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(161, 'Causing or encouraging the seduction or prostitution of a girl under sixteen', '222A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(162, 'Allowing persons under sixteen be brothels', '222B CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(163, 'Restriction on defense of reasonable belief', '222C CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(164, 'Procuration', '223 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(165, 'Procuring defilement of woman by threats or fraud, or administering drugs', '224 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(166, 'Abduction of girl under eighteen with intent to have carnal knowledge', '225 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(167, 'Persons trading in prostitution', '225A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(168, 'Keeping a brothel', '225B CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(169, 'Unlawful detention with intent to defile, or in a brothel', '226 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(170, 'Conspiracy to defile', '227 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(171, 'Attempts to procure abortion', '228 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(172, 'Attempt to procure own miscarriage', '229 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(173, 'Supplying drugs or instruments to procure abortion', '230 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(174, 'Indecent acts', '231 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(175, 'Knowledge of age immaterial', '233 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(176, 'Deportation of non-citizens of Nigeria', '233A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(177, 'Interpretation', '233B CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(178, 'Test of obscenity', '233C CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(179, 'Prohibition of publication of obscene matter', '233D CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(180, 'Power of search and seizure', '233E CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(181, 'Defense of public good', '233F CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(182, 'Common nuisance', '234 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(183, 'Gaming houses', '236 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(184, 'Unlawful gaming', '236(2) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(185, 'Police may be authorized to enter gaming houses, etc.', '237(1) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(186, 'Obstructing entry of police to be evidence of unlawful gaming', '237(2) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(187, 'Indemnity of witnesses', '238 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(188, 'Betting houses', '239 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(189, 'Pool betting', '239A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(190, 'Offences relating to lotteries', '240A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(191, 'Lotteries carried on in clubs with approval of Minister', '240E CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(192, 'Misconduct with regard to corpses', '242 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(193, 'Exposing for sale things unfit for food or drink', '243(1) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(194, 'Adulteration of food or drink intended for sale', '243(2) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(195, 'Dealing in diseased meat', '244 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(196, 'Fouling water', '245 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(197, 'Burials in houses', '246 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(198, 'Noxious acts', '247 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(199, 'Sale of matches made with white phosphorus: use of white phosphorus in manufacture of matches', '248 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(200, 'Idle and disorderly persons', '249 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(201, 'Rogues and vagabonds', '250 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(202, 'Bringing contempt on uniform', '251 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(203, 'Breach of contract of person employed in certain services', '305 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(204, 'Punishment of murder: provision for juvenile juveniles: provision for pregnant women', '319 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(205, 'Attempt to murder', '320 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(206, 'Attempt to murder by convict', '321 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(207, 'Accessory after the fact to murder', '322 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(208, 'Written threats to murder', '323 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(209, 'Conspiring to murder', '324 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(210, 'Punishment of manslaughter', '325 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(211, 'Aiding suicide', '326 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(212, 'Attempting to commit suicide', '327 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(213, 'Offence of infanticide', '327A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(214, 'Killing unborn child', '328 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(215, 'Concealing the birth of children', '329 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(216, 'Unlawful possession of human head', '329A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(217, 'Disabling in order to commit felony or misdemeanor', '330 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(218, 'Stupefying in order to commit felony or misdemeanor', '331 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(219, 'Acts intended to cause grievous harm or prevent arrest', '332 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(220, 'Preventing escape from wreck', '333 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(221, 'Intentionally endangering safety of persons travelling by railway', '334 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(222, 'Grievous harm', '335 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(223, 'Attempting to injure by explosive substances', '336 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(224, 'Maliciously administering poison with intent to harm', '337 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(225, 'Wounding and similar acts', '338 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(226, 'Failure to supply necessaries', '339 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(227, 'Endangering life or health of apprentices or servants', '340 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(228, 'Abandoning or exposing children', '341 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(229, 'Setting man-trap', '342 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(230, 'Reckless and negligent acts', '343 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(231, 'Negligent acts causing harm', '344 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(232, 'Sending unseaworthy ship to sea', '345 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(233, 'Endangering safety of person travelling by railway', '346 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(234, 'Endangering steamships by tampering with machinery', '347 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(235, 'The like by engineers', '348 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(236, 'Evading laws as to shipping dangerous goods', '349 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(237, 'Landing, etc., explosives', '350 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(238, 'Punishment of assault', '351 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(239, 'Assault with intent to commit unnatural offence', '352 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(240, 'Indecent assault on males', '353 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(241, 'Assaults on persons protecting wrecks', '354 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(242, 'Assaults occasioning harm', '355 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(243, 'Serious assaults', '356 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(244, 'Punishment of rape', '358 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(245, 'Attempt to commit rape', '359 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(246, 'Indecent assaults on females', '360 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(247, 'Abduction', '361 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(248, 'Abduction of girls under sixteen', '362 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(249, 'Ignorance of age of girl, or consent, no defence', '363 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(250, 'Kidnapping', '364 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(251, 'Deprivation of liberty', '365 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(252, 'Compelling action by intimidation', '366 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(253, 'Compelling action by Assault', '367 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(254, 'Concealment of matters affecting liberty', '368 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(255, 'Slave dealing', '369 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(256, 'Bigamy', '370 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(257, 'Child-stealing', '371 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(258, 'Desertion of children', '372 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(259, 'Publication of defamatory matter', '375 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(260, 'Publishing defamatory matter with intent to extort', '376 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(261, 'Punishment of stealing', '390 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(262, 'Concealing registers', '391 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(263, 'Concealing wills', '392 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(264, 'Concealing deeds', '393 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(265, 'Killing animals with intent to steal', '394 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(266, 'Severing with intent to steal', '395 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(267, 'Fraudulently dealing with minerals in mines', '396 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(268, 'Bringing stolen goods into Nigeria', '397 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(269, 'Fraudulent disposition of mortgaged goods', '398 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(270, 'Fraudulent appropriation of power', '400 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(271, 'Punishment of robbery', '402 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(272, 'Punishment for attempted robbery, etc.', '403 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(273, 'Conspiracy to commit robbery', '403A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(274, 'Public servants demanding property, etc.', '404 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(275, 'Assault with intent to steal', '405 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(276, 'Demanding property with menaces with intent to steal', '406 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(277, 'Demanding property by written threats', '407 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(278, 'Attempts at extortion by threats', '408 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(279, 'Procuring execution of deeds, etc., by threats', '409 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(280, 'Housebreaking: burglary', '411 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(281, 'Entering dwelling-house with intent to commit felony', '412 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(282, 'Breaking into building and committing felony', '413 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(283, 'Breaking into building with intent to commit felony', '414 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(284, 'Breaking into place of worship and committing felony', '415 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(285, 'Breaking into place of worship with intent to commit felony', '416 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(286, 'Persons found armed, etc., with intent to commit felony', '417 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(287, 'Obtaining goods by false pretences', '419 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(288, 'Obtaining credit by false pretences or other fraud', '419A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(289, 'Obtaining execution of a security by false pretences', '420 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(290, 'Cheating', '421 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(291, 'Conspiracy to defraud', '422 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(292, 'Frauds on sale or mortgage of property', '423 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(293, 'Pretending to exercise witchcraft or tell fortunes', '424 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(294, 'Obtaining registration, etc., by false pretences', '425 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(295, 'Receiving stolen property, etc.', '427 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(296, 'Unlawful possession of arms, etc., belonging to Armed or Police Forces', '428 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(297, 'Having possession of thing reasonably suspected of having been stolen', '430 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(298, 'Unlawfully using animals or vehicles', '431 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(299, 'Suspicion of stealing animals', '432 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(300, 'Taking reward for recovery of property obtained by means of felony or misdemeanor', '433 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(301, 'Trustees fraudulently disposing of trust property', '434 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(302, 'Directors and officers of corporations or companies fraudulently appropriating property or keeping fraudulent accounts, or falsifying books or accounts', '435 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(303, 'False statements by officials of Companies', '436 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(304, 'Fraudulent false accounting', '438 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(305, 'False accounting by public officer', '439 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(306, 'Arson', '443 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(307, 'Attempts to commit arson', '444 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(308, 'Setting fire to crops and growing plants', '445 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(309, 'Attempting to set fire to crops, etc.', '446 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(310, 'Casting away ships', '447 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(311, 'Attempts to cast away ships', '448 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(312, 'Obstructing and injuring railways', '449 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(313, 'Injuring animals', '450 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(314, 'Malicious injuries in general. Punishment in special cases', '451 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(315, 'Attempts to destroy property by explosive', '452 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(316, 'Attempts to injure mines', '453 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(317, 'Interfering with signals used for purposes of navigation', '454 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(318, 'Interfering with navigation works', '455 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(319, 'Communicating infectious diseases to animals', '456 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(320, 'Removing boundary marks with intent to defraud', '457 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(321, 'Wilful damage, etc., to survey and boundary marks', '458 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(322, 'Obstructing railways', '459 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(323, 'Obstructing aircraft', '459A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(324, 'Trespass on aerodrome', '459B CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(325, 'Penalties for damage, etc., to railway works', '460 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(326, 'Sending letters threatening to burn or destroy', '461 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(327, 'Punishment of forgery in general. Punishment in special cases', '467 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(328, 'Uttering false documents and counterfeit seals', '468 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(329, 'Uttering cancelled or exhausted documents', '469 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(330, 'Uttering cancelled stamps', '470 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(331, 'Procuring execution of documents by false pretences', '471 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(332, 'Obliterating crossings on cheques', '472 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(333, 'Making documents without authority', '473 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(334, 'Demanding property upon forged testamentary instruments', '474 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(335, 'Purchasing forged bank notes', '475 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(336, 'Falsifying warrants for money payable under public authority', '476 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(337, 'Falsification of register', '477 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(338, 'Sending false certificate of marriage to registrar', '478 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(339, 'False statements for the purpose of registers of births, deaths and marriages', '479 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(340, 'Instruments and materials for forgery', '480 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(341, 'Unlawful inquiries relating to the possibility of forgery', '480A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(342, 'Counterfeit stamps', '481 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(343, 'Paper for postal purposes', '482 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(344, 'Paper and dies for postage stamps', '483 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(345, 'Personation in general', '484 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(346, 'Falsely acknowledging deeds, recognizances, etc.', '485 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(347, 'Personation of a person named in a certificate', '486 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(348, 'Lending, etc, certificate for impersonation', '487 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(349, 'Personation of person name in testimonial or character', '488 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(350, 'Lending, etc., testimonial for impersonation', '489 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(351, 'Fraudulent dealing with property by debtors', '490 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(352, 'Making or dealing in infringing copies of copyright work', '491 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(353, 'Being in possession of plate for making infringing copies: giving unauthorized performances of copyright work', '492 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(354, 'Corrupt acceptance of gift', '494 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(355, 'Offences of cruelty', '495 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(356, 'Court may order destruction of animal', '496 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(357, 'Court may deprive person of ownership', '497 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(358, 'Power of Police to take charge of animal or vehicle', '498 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(359, 'Offences in relation to ships', '501(3) CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(360, 'Entering ship or wharf without ticket', '502 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(361, 'Power to exclude drunken person from ship', '503 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(362, 'Offences by members of a crew', '507 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(363, 'Attempts to commit offences', '508 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(364, 'Punishment of attempts to commit felonies', '509 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(365, 'Punishment of attempts to commit misdemeanors', '510 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(366, 'Punishment of attempts to commit Simple offences', '511 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(367, 'Reduction of punishment', '512 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(368, 'Attempts to procure commission of criminal acts', '513 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(369, 'Preparation to commit crimes with explosives, etc.', '514 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(370, 'Neglect to prevent felony', '515 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(371, 'Conspiracy to commit felony', '516 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(372, 'Conspiracy to commit felony against law of a State', '516A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(373, 'Conspiracy to commit other offences which is not felony', '517 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(374, 'Conspiracy to commit offence against law of a State', '517A CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(375, 'Other conspiracies', '518 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(376, 'Accessories after the fact to felonies', '519 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(377, 'Accessories after the fact to misdemeanors', '520 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(378, 'Accessories after the fact to simple offences', '521 CC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(379, 'Right to health and health services', 'Sec. 13 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(380, 'Right of the child to free, compulsory and universal primary education, etc.', 'Sec. 15 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(381, 'Prohibition for child marriage and betrothal', 'Sec. 23 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(382, 'Tattoos and skin marks', 'Sec. 24 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(383, 'Prohibition of female genital mutilation', 'Sec. 25 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(384, 'Exposure to use, production and trafficking of narcotics, etc.', 'Sec. 26 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(385, 'Use of children in other criminal activities', 'Sec. 27 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(386, 'Abduction, removal and transfer from lawful custody', 'Sec. 28 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(387, 'Prohibition of exploitative labour', 'Sec. 29 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(388, 'Prohibition of buying, selling, hiring or otherwise dealing in children for the purpose of hawking, begging for alms, prostitution, etc.', 'Sec. 31 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(389, 'Unlawful sexual intercourse with a child', 'Sec. 32 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(390, 'Forms of sexual abuse and exploitation', 'Sec. 33 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(391, 'Other forms of exploitation', 'Sec. 34 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(392, 'Prohibition of importation of harmful publication', 'Sec. 36 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(393, 'Penalty for harmful publication', 'Sec. 37 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(394, 'Emergency protection orders', 'Sec. 43 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(395, 'Disclosure of whereabouts etc. of children who may be in need of emergency protection', 'Sec. 47 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(396, 'Abduction of children in care etc.', 'Sec. 48 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(397, 'Impersonating another, etc. for the purpose of providing scientific sample', 'Sec. 68 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(398, 'Penalties for contravening sections 80 and 81', 'Sec. 82 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(399, 'Prohibition of receiving money or reward as inducement to foster a child', 'Sec. 116 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(400, 'Prohibition of taking, sending fostered child out of the State or Nigeria', 'Sec. 117 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(401, 'Foster parent prohibited from managing fostered child', 'Sec. 119 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(402, 'Non-compliance with lawful directives', 'Sec. 120 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(403, 'Offences under this post', 'Sec. 125 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(404, 'Prohibition of certain payments', 'Sec. 144 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(405, 'Restrictions on inter-state adoption', 'Sec. 145 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(406, 'Visit to adopted child by child development officers', 'Sec. 149 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(407, 'Prohibition of publication of particulars touching child\'s identity', 'Sec. 158 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(408, 'Attendance of parents, guardians or child at the hearing in court', 'Sec. 160 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(409, 'Power of the State Government to inspect premises, etc.', 'Sec. 169 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(410, 'Offences under this part', 'Sec. 171 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(411, 'Duties of the State Government', 'Sec. 195 CRL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(412, 'Offences against critical national information infrastructure', 'Sec. 5 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(413, 'Unlawful access to a computer', 'Sec. 6 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(414, 'Registration of cybercafe', 'Sec. 7 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(415, 'System interference', 'Sec. 8 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(416, 'Interception of electronic messages, email, electronic money transfers', 'Sec. 9 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(417, 'Tampering with critical infrastructure', 'Sec. 10 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(418, 'Willful misdirection of electronic message', 'Sec. 11 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(419, 'Unlawful interceptions', 'Sec. 12 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(420, 'Computer related forgery', 'Sec. 13 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(421, 'Computer related fraud', 'Sec. 14 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(422, 'Theft of electronic device', 'Sec. 15 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(423, 'Unauthorized modification of computer systems, network data and system interference', 'Sec. 16 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(424, 'Electronic signatures', 'Sec. 17 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(425, 'Cyber terrorism', 'Sec. 18 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(426, 'Exceptions to financial institutions, posting and authorized options', 'Sec. 19 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(427, 'Fraudulent issuance of E-instructions', 'Sec. 20 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(428, 'Reporting of cyber theft', 'Sec. 21 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(429, 'Identity theft and impersonation', 'Sec. 22 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(430, 'Child pornography and related offences', 'Sec. 23 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(431, 'Cyberstalking', 'Sec. 24 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(432, 'Cybersquatting', 'Sec. 25 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(433, 'Racist and xenophobic offences', 'Sec. 26 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(434, 'Attempt, conspiracy, aiding and abetting', 'Sec. 27 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(435, 'Importation and fabrication of E-tools', 'Sec. 28 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(436, 'Breach of confidence by service providers', 'Sec. 29 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(437, 'Manipulation of ATM/POS terminals', 'Sec. 30 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(438, 'Employees responsibility', 'Sec. 31 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(439, 'Phishing, spamming, spreading of computer virus', 'Sec. 32 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(440, 'Electronic cards related fraud', 'Sec. 33 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(441, 'Dealing in card of another', 'Sec. 34 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(442, 'Purchase or sale of card of another', 'Sec. 35 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(443, 'Use of fraudulent device or attached e-mails and website', 'Sec. 36 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(444, 'Duties of financial institutions', 'Sec. 37 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(445, 'Records retention and protection of data', 'Sec. 38 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(446, 'Failure of service provider to perform certain duties', 'Sec. 40 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(447, 'Obstruction and refusal to release information', 'Sec. 46 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(448, 'Order of forfeiture of assets', 'Sec. 48 CCA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(449, 'Offences relating to financial malpractices', 'Sec. 14 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(450, 'Offences in relation to terrorism', 'Sec. 15 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(451, 'Offences relating to false information', 'Sec. 16 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(452, 'Retention of proceeds of a criminal', 'Sec. 17 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(453, 'Offences in relation to economic and financial crimes and petitions', 'Sec. 18 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(454, 'Forfeiture in property', 'Sec. 21 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(455, 'Property subject to forfeiture', 'Sec. 24 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(456, 'Disclosure of assets and properties by arrested persons', 'Sec. 27 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(457, 'Investigation of assets and properties of a person arrested of an offence under this Act, etc.', 'Sec. 28 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(458, 'Interim forfeiture order', 'Sec. 29 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(459, 'Final order', 'Sec. 30 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(460, 'Offences in relation to forfeiture orders', 'Sec. 32 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(461, 'Power to receive information without hindrance, etc.', 'Sec. 38 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(462, 'Protecting informants and information, etc. and penalty for false information', 'Sec. 39 EFCC', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(463, 'Registration of books', 'Sec. 8 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(464, 'Suspension of licence and disqualification of driver', 'Sec. 13 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(465, 'Recovery of expenses incurred consequent upon damage to highways', 'Sec. 20 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(466, 'Penalties for neglect of traffic directions', 'Sec. 22 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(467, 'Causing death by reckless or dangerous driving', 'Sec. 23 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(468, 'Reckless or negligent or dangerous driving', 'Sec. 24 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(469, 'Driving or being in charge of motor vehicle when under the influence of drink or drugs, power to disqualify from driving in certain cases', 'Sec. 26 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(470, 'Power of police officer to arrest without warrant', 'Sec. 27 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(471, 'Misuse of identification mark or licence', 'Sec. 28 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(472, 'Driving without authorization of owner', 'Sec. 29 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(473, 'Duty in case of accident', 'Sec. 30 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(474, 'Refusal to give name and address', 'Sec. 31 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(475, 'Furnishing false information to licencing authority', 'Sec. 34 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10');
INSERT INTO `offences` (`id`, `name`, `section`, `created_at`, `updated_at`) VALUES
(476, 'Offences in respect of which penalties are not elsewhere prescribed', 'Sec. 39 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(477, 'Provisions for payment of fixed penalty for certain traffic offences', 'Sec. 39A RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(478, 'Drainage and other works', 'Sec. 42 RTL', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(479, 'Punishment for robbery', 'Sec. 1 RFA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(480, 'Punishment for attempted robbery', 'Sec. 2 RFA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(481, 'Punishment for illegal possession of Firearms', 'Sec. 3 RFA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(482, 'Offences relating to sheltering and treating armed robber', 'Sec. 4 RFA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(483, 'Punishment for parties to offences', 'Sec. 5 RFA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(484, 'Forfeiture of assets', 'Sec. 6 RFA', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(485, 'Inflicting physical injury on a person', 'Sec. 2 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(486, 'Coercion', 'Sec. 3 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(487, 'Willfully placing a person in fear of physical injury', 'Sec. 4 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(488, 'Offensive conduct', 'Sec. 5 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(489, 'Prohibition of female circumcision or genital mutilation', 'Sec. 6 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(490, 'Frustrating investigation', 'Sec. 7 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(491, 'Willfully making false statements', 'Sec. 8 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(492, 'Forceful ejection from home', 'Sec. 9 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(493, 'Depriving a person of his or her liberty', 'Sec. 10 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(494, 'Damage to property with intent to cause distress', 'Sec. 11 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(495, 'Forced financial dependence or economic abuse', 'Sec. 12 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(496, 'Forced isolation or separation from family and friends', 'Sec. 13 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(497, 'Emotional verbal and psychological abuse', 'Sec. 14 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(498, 'Harmful widowhood practices', 'Sec. 15 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(499, 'Abandonment of spouse, children and other dependants without sustenance', 'Sec. 16 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(500, 'Stalking', 'Sec. 17 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(501, 'Intimidation', 'Sec. 18 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(502, 'Spousal battery', 'Sec. 19 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(503, 'Harmful traditional practices', 'Sec. 20 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(504, 'Attack with harmful substance', 'Sec. 21 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(505, 'Administering a substance with intent', 'Sec. 22 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(506, 'Political violence', 'Sec. 23 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(507, 'Violence by State Actors', 'Sec. 24 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(508, 'Incest schedule', 'Sec. 25 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(509, 'Indecent exposure', 'Sec. 26 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(510, 'Offences relating to protection orders', 'Sec. 36 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(511, 'Rights of victim', 'Sec. 38 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(512, 'Prohibition of publication of certain information', 'Sec. 39 VAPP', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(513, 'Obtaining property by false pretence', 'Sec. 1(3) AFF', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(514, 'Other related offences', 'Sec. 2 AFF', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(515, 'Use of premises', 'Sec. 3 AFF', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(516, 'Fraudulent invitation', 'Sec. 4 AFF', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(517, 'Laundering of fund obtained through unlawful activity, etc.', 'Sec. 7 AFF', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(518, 'Conspiracy; aiding', 'Sec. 8 AFF', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(519, 'Duty to obtain subscriber\'s name and address', 'Sec. 12 AFF', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(520, 'Duties of telecommunication; internet service providers and internet cafe', 'Sec. 13 AFF', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `offence_categories`
--

CREATE TABLE `offence_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offence_categories`
--

INSERT INTO `offence_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Simple Offence', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Misdemeanor', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Felony', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `offence_category_suspect`
--

CREATE TABLE `offence_category_suspect` (
  `id` bigint UNSIGNED NOT NULL,
  `offence_category_id` bigint UNSIGNED NOT NULL,
  `suspect_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offence_category_suspect`
--

INSERT INTO `offence_category_suspect` (`id`, `offence_category_id`, `suspect_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 2, 3, NULL, NULL),
(4, 1, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `offence_party`
--

CREATE TABLE `offence_party` (
  `id` bigint UNSIGNED NOT NULL,
  `offence_id` bigint UNSIGNED NOT NULL,
  `party_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parties`
--

CREATE TABLE `parties` (
  `id` bigint UNSIGNED NOT NULL,
  `partyable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `partyable_id` bigint UNSIGNED NOT NULL,
  `status_id` int DEFAULT NULL,
  `fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` timestamp NULL DEFAULT NULL,
  `occupation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `religion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tribe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `party_category_id` int DEFAULT NULL,
  `prosecutor` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `division` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parties`
--

INSERT INTO `parties` (`id`, `partyable_type`, `partyable_id`, `status_id`, `fname`, `mname`, `lname`, `phone`, `email`, `nationality`, `state`, `lga`, `dob`, `occupation`, `gender`, `religion`, `tribe`, `created_at`, `updated_at`, `party_category_id`, `prosecutor`, `division`) VALUES
(1, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-24 15:18:13', '2026-03-24 15:18:13', 3, NULL, 'Dsfsdfdsf'),
(2, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Dsfdsf', 'Sdfdsf', 'Sdfsdf', 'sdfsdfdsf', 'sdfdsf@gmail.com', NULL, NULL, NULL, '2026-03-22 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-24 15:18:36', '2026-03-24 15:18:36', 2, NULL, NULL),
(3, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Sdfsdf', 'Dsfdsf', 'Sdfdsf', 'sdfsdf', 'dsfdsf@g.c', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-24 15:18:59', '2026-03-24 15:18:59', 4, NULL, NULL),
(4, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-24 15:20:19', '2026-03-24 15:20:19', 1, 'Police', 'Sdfdsfsdf'),
(5, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-25 03:24:08', '2026-03-25 03:24:08', 3, NULL, 'Czvxczxv'),
(6, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Czxvcxzv', 'Dsvdcxzvcds', 'Cxzvcxzv', '111111', '', NULL, NULL, NULL, '2026-03-09 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-25 03:24:26', '2026-03-25 03:24:26', 2, NULL, NULL),
(7, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-25 03:24:37', '2026-03-25 03:24:37', 1, 'Police', 'Cxzvzcxv'),
(8, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Czxvczx', 'Zcxczxc', 'Czxczx', 'zxczxc', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-25 03:24:52', '2026-03-25 03:24:52', 4, NULL, NULL),
(9, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-25 03:27:21', '2026-03-25 03:27:21', 1, 'Police', 'Zxczxczxc'),
(10, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Dszcxvczxczcx', 'Zxczxc', 'Zxcxzc', 'xzcxzc', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-25 03:27:27', '2026-03-25 03:27:27', 4, NULL, NULL),
(11, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Adsxcadszc', 'Dszxcdzsxc', 'Sdzxcszxc', '', '', NULL, NULL, NULL, '2026-03-08 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-25 03:28:20', '2026-03-25 03:28:20', 2, NULL, NULL),
(12, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Zsxczcxzxc', 'Zxczxc', 'Zxcxzcxzc', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-25 03:28:35', '2026-03-25 03:28:35', 4, NULL, NULL),
(13, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-25 03:28:54', '2026-03-25 03:28:54', 1, 'Police', 'Sdzcsdzc'),
(14, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 15:13:48', '2026-03-26 15:13:48', 3, NULL, 'Hhhhhh'),
(15, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Hhhh', 'Hhhh', 'Hhhh', 'hhh', '', NULL, NULL, NULL, '2026-03-24 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-26 15:14:09', '2026-03-26 15:14:09', 2, NULL, NULL),
(16, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 15:14:18', '2026-03-26 15:14:18', 1, 'EFCC', 'Hhh'),
(17, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Hhh', NULL, 'Hhh', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 15:14:25', '2026-03-26 15:14:25', 4, NULL, NULL),
(18, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 17:08:16', '2026-03-26 17:08:16', 3, NULL, 'Fdfdfds'),
(19, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Dsffdfds', NULL, 'Fdsdfdfs', '', '', NULL, NULL, NULL, '2026-03-16 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-26 17:08:32', '2026-03-26 17:08:32', 2, NULL, NULL),
(20, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 17:08:40', '2026-03-26 17:08:40', 1, 'Police', 'Dsffdsfds'),
(21, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Fdsfsd', NULL, 'Sdfdfs', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 17:09:01', '2026-03-26 17:09:01', 4, NULL, NULL),
(22, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 19:28:14', '2026-03-26 19:28:14', 3, NULL, 'Cjsdhfsdj'),
(23, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Dodod', NULL, 'Logogo', '', '', NULL, NULL, NULL, '2026-03-09 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-26 19:28:21', '2026-03-26 19:28:21', 2, NULL, NULL),
(24, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Sdsds', NULL, 'Cscsxzcsx', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 19:28:32', '2026-03-26 19:28:32', 4, NULL, NULL),
(25, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 21:01:20', '2026-03-26 21:01:20', 3, NULL, 'Dsafdsf'),
(26, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Yyy', NULL, 'Yy', '', '', NULL, NULL, NULL, '2026-03-08 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-26 21:01:47', '2026-03-26 21:01:47', 2, NULL, NULL),
(27, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 21:01:54', '2026-03-26 21:01:54', 1, 'DSS', 'Yyyy'),
(28, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Yyyy', NULL, 'Yyyy', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 21:02:02', '2026-03-26 21:02:02', 4, NULL, NULL),
(29, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:22:25', '2026-03-26 22:22:25', 3, NULL, 'Sd'),
(30, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Sd', NULL, 'Sd', '', '', NULL, NULL, NULL, '2026-03-04 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-26 22:22:38', '2026-03-26 22:22:38', 2, NULL, NULL),
(31, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:22:45', '2026-03-26 22:22:45', 1, 'DSS', 'Sd'),
(32, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Ds', NULL, 'Ds', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:22:49', '2026-03-26 22:22:49', 4, NULL, NULL),
(33, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:47:00', '2026-03-26 22:47:00', 3, NULL, 'Dddd'),
(34, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Dddd', 'Dddd', 'Ddddd', 'dddd', '', NULL, NULL, NULL, '2026-03-16 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-26 22:47:12', '2026-03-26 22:47:12', 2, NULL, NULL),
(35, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:47:21', '2026-03-26 22:47:21', 1, 'DSS', 'Ddddd'),
(36, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Dddd', NULL, 'Ddd', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:47:26', '2026-03-26 22:47:26', 4, NULL, NULL),
(37, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:51:33', '2026-03-26 22:51:33', 3, NULL, 'Dsafdsfds'),
(38, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Sdfdsf', NULL, 'Sdfsdf', '', '', NULL, NULL, NULL, '2026-03-10 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-26 22:51:45', '2026-03-26 22:51:45', 2, NULL, NULL),
(39, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:52:17', '2026-03-26 22:52:17', 1, 'EFCC', 'Adsas'),
(40, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Asdsad', NULL, 'Asdasd', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 22:52:21', '2026-03-26 22:52:21', 4, NULL, NULL),
(41, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 23:20:03', '2026-03-26 23:20:03', 3, NULL, 'Eeeee'),
(42, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Eee', NULL, 'Eee', '', '', NULL, NULL, NULL, '2026-03-22 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-26 23:20:12', '2026-03-26 23:20:12', 2, NULL, NULL),
(43, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 23:20:18', '2026-03-26 23:20:18', 1, 'DSS', 'Eeee'),
(44, 'App\\Models\\Profiles\\MagistrateCourt', 2, NULL, 'Eeee', NULL, 'Eee', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-26 23:20:22', '2026-03-26 23:20:22', 4, NULL, NULL),
(45, 'App\\Models\\Profiles\\HighCourt', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-27 01:21:26', '2026-03-27 01:21:26', 3, NULL, 'Jjjjjj'),
(46, 'App\\Models\\Profiles\\HighCourt', 1, NULL, 'Jjjj', NULL, 'Jjj', '', '', NULL, NULL, NULL, '2026-03-03 23:00:00', NULL, 'Male', NULL, NULL, '2026-03-27 01:21:38', '2026-03-27 01:21:38', 2, NULL, NULL),
(47, 'App\\Models\\Profiles\\HighCourt', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-27 01:21:45', '2026-03-27 01:21:45', 1, 'DSS', 'Jjjjj'),
(48, 'App\\Models\\Profiles\\HighCourt', 1, NULL, 'Jjjjj', NULL, 'Jjjj', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-27 01:21:51', '2026-03-27 01:21:51', 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `party_categories`
--

CREATE TABLE `party_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `party_categories`
--

INSERT INTO `party_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Prosecuting Agency', '2026-03-23 13:46:10', '2026-03-26 12:18:40'),
(2, 'Defendant/Suspect', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Complainant', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Nominal Complainant', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `party_statuses`
--

CREATE TABLE `party_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `party_statuses`
--

INSERT INTO `party_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Free', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'In Detention', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Released on Bail', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(856, 'view stats', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(857, 'file complaints', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(858, 'transfer complaints', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(859, 'view suspects', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(860, 'create suspect', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(861, 'view complaints', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(862, 'view transferred complaints', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(863, 'create report', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(864, 'view history', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(865, 'message', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(866, 'send dpp case file', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(867, 'receive dpp legal advice', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(868, 'view dpp legal advice', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(869, 'view legal advice', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(870, 'view case file', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(871, 'view divisions', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(872, 'view convicts', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(873, 'view reports', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(874, 'view dpp case file', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(875, 'create pod report', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(876, 'view old case files', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(877, 'receive case file', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(878, 'receive dpp case file', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(879, 'send legal advice', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(880, 'send dpp legal advice', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(881, 'create old case file', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(882, 'create party', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(883, 'view parties', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(884, 'view returns', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(885, 'forward legal advice', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(886, 'forward case file', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(887, 'view cases', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(888, 'view court cases', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(889, 'create court case', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(890, 'create return', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(891, 'create convict', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(892, 'create case', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(893, 'receive legal advice', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(894, 'send case file', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(895, 'create inmate', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(896, 'view inmates', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(897, 'generate inmates report', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(898, 'create non custodial convict', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(899, 'view non custodial convicts', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(900, 'create non custodial report', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(901, 'view non custodial reports', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(902, 'generate non custodial convicts report', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(903, 'manage users', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(904, 'manage roles', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(905, 'manage permissions', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(906, 'view pod reports', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(907, 'generate returns', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(908, 'generate convicts report', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(909, 'generate reports', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(910, 'manage blog', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(911, 'manage contacts', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(912, 'manage incidents', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15');

-- --------------------------------------------------------

--
-- Table structure for table `permission_models`
--

CREATE TABLE `permission_models` (
  `id` bigint UNSIGNED NOT NULL,
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `model` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_models`
--

INSERT INTO `permission_models` (`id`, `permission_id`, `role_id`, `model`, `created_at`, `updated_at`) VALUES
(8513, 858, 316, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8514, 858, 316, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8515, 863, 316, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8516, 863, 316, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8517, 865, 316, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8518, 865, 316, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8519, 865, 316, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8520, 865, 316, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8521, 865, 316, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8522, 866, 316, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8523, 867, 316, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8524, 868, 316, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8525, 868, 316, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8526, 868, 316, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8527, 868, 316, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8528, 868, 316, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8529, 868, 316, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8530, 868, 316, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8531, 868, 316, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8532, 869, 316, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8533, 869, 316, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8534, 869, 316, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8535, 869, 316, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8536, 870, 316, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8537, 870, 316, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8538, 870, 316, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8539, 870, 316, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8540, 858, 317, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8541, 858, 317, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8542, 863, 317, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8543, 863, 317, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8544, 865, 317, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8545, 865, 317, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8546, 865, 317, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8547, 865, 317, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8548, 865, 317, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8549, 865, 317, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8550, 866, 317, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8551, 867, 317, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8552, 867, 317, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8553, 871, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8554, 871, 318, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8555, 871, 318, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8556, 859, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8557, 872, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8558, 861, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8559, 862, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8560, 862, 318, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8561, 863, 318, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8562, 863, 318, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8563, 873, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8564, 873, 318, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8565, 864, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8566, 864, 318, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8567, 865, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8568, 865, 318, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8569, 865, 318, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8570, 865, 318, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8571, 865, 318, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8572, 865, 318, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8573, 865, 318, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8574, 865, 318, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8575, 865, 318, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8576, 865, 318, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8577, 865, 318, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8578, 865, 318, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8579, 865, 318, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8580, 874, 318, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8581, 874, 318, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8582, 874, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8583, 874, 318, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8584, 874, 318, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8585, 874, 318, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8586, 874, 318, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8587, 874, 318, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8588, 868, 318, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8589, 868, 318, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8590, 868, 318, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8591, 868, 318, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8592, 868, 318, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8593, 868, 318, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8594, 868, 318, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8595, 868, 318, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8596, 869, 318, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8597, 869, 318, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8598, 869, 318, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8599, 869, 318, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8600, 865, 319, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8601, 865, 319, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8602, 875, 319, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8603, 865, 320, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8604, 865, 320, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8605, 863, 320, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8606, 866, 320, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8607, 867, 320, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8608, 865, 321, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8609, 865, 321, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8610, 863, 321, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8611, 866, 321, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8612, 867, 321, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8613, 865, 322, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8614, 865, 322, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8615, 863, 322, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8616, 866, 322, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8617, 867, 322, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8618, 865, 323, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8619, 865, 323, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8620, 863, 323, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(8621, 866, 323, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8622, 867, 323, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8623, 865, 324, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8624, 865, 324, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8625, 863, 324, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8626, 866, 324, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8627, 867, 324, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8628, 873, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8629, 873, 325, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8630, 873, 325, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8631, 865, 325, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8632, 865, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8633, 865, 325, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8634, 865, 325, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8635, 865, 325, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8636, 865, 325, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8637, 871, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8638, 870, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8639, 869, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8640, 864, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8641, 876, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8642, 874, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8643, 868, 325, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8644, 865, 326, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8645, 865, 326, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8646, 865, 326, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8647, 865, 326, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8648, 865, 326, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8649, 865, 326, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8650, 865, 326, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8651, 865, 326, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8652, 865, 326, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8653, 865, 326, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8654, 865, 326, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8655, 865, 326, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8656, 865, 326, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8657, 865, 326, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8658, 865, 326, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8659, 865, 326, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8660, 865, 326, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8661, 865, 326, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8662, 877, 326, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8663, 878, 326, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8664, 878, 326, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8665, 878, 326, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8666, 878, 326, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8667, 878, 326, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8668, 878, 326, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8669, 878, 326, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8670, 879, 326, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8671, 880, 326, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8672, 880, 326, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8673, 880, 326, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8674, 880, 326, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8675, 880, 326, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8676, 880, 326, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8677, 880, 326, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8678, 881, 326, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8679, 865, 327, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8680, 865, 327, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8681, 865, 327, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8682, 865, 327, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8683, 865, 327, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8684, 865, 327, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8685, 865, 327, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8686, 865, 327, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8687, 864, 327, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8688, 864, 327, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8689, 864, 327, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8690, 864, 327, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8691, 872, 327, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8692, 872, 327, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8693, 872, 327, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8694, 872, 327, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8695, 871, 327, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8696, 871, 327, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8697, 871, 327, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8698, 871, 327, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8699, 873, 327, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8700, 873, 327, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8701, 873, 327, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8702, 873, 327, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8703, 865, 328, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8704, 865, 328, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8705, 865, 328, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8706, 865, 328, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8707, 865, 328, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8708, 865, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8709, 865, 328, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8710, 864, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8711, 864, 328, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8712, 884, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8713, 884, 328, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8714, 872, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8715, 872, 328, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8716, 872, 328, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8717, 872, 328, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8718, 871, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8719, 871, 328, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8720, 885, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8721, 886, 328, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8722, 863, 328, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8723, 873, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8724, 873, 328, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8725, 873, 328, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8726, 887, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8727, 887, 328, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8728, 883, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8729, 883, 328, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8730, 870, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8731, 869, 328, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8732, 865, 329, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8733, 865, 329, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8734, 865, 329, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8735, 890, 329, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8736, 863, 329, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8737, 865, 330, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8738, 865, 330, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8739, 865, 330, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8740, 890, 330, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8741, 863, 330, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8742, 865, 331, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8743, 865, 331, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8744, 865, 331, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8745, 865, 331, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8746, 890, 331, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8747, 894, 331, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8748, 863, 331, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8749, 865, 332, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8750, 865, 332, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8751, 865, 332, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8752, 890, 332, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8753, 863, 332, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8754, 894, 332, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8755, 863, 333, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8756, 865, 333, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8757, 865, 333, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8758, 863, 334, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8759, 865, 334, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8760, 865, 334, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8761, 864, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8762, 864, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8763, 864, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8764, 864, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8765, 864, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8766, 864, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8767, 864, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8768, 864, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8769, 864, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8770, 864, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8771, 864, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8772, 864, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8773, 864, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8774, 864, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8775, 864, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8776, 864, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8777, 864, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8778, 864, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8779, 864, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8780, 864, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8781, 865, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8782, 865, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8783, 865, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8784, 865, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8785, 865, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8786, 865, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8787, 865, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8788, 865, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8789, 865, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8790, 865, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8791, 865, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8792, 865, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8793, 865, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8794, 865, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8795, 865, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8796, 865, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8797, 865, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8798, 865, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8799, 865, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8800, 865, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8801, 873, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8802, 873, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8803, 873, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8804, 873, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8805, 873, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8806, 873, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8807, 873, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8808, 873, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8809, 873, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8810, 873, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8811, 873, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8812, 873, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8813, 873, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8814, 873, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8815, 873, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8816, 873, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8817, 873, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8818, 873, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8819, 873, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8820, 873, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8821, 871, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8822, 871, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8823, 871, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8824, 871, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8825, 871, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8826, 871, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8827, 871, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8828, 871, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8829, 871, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8830, 871, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8831, 871, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8832, 871, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8833, 871, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8834, 871, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8835, 871, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8836, 871, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8837, 871, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8838, 871, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8839, 871, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8840, 871, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8841, 903, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8842, 903, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8843, 903, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8844, 903, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8845, 903, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8846, 903, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8847, 903, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8848, 903, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8849, 903, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8850, 903, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8851, 903, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8852, 903, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8853, 903, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8854, 903, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8855, 903, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8856, 903, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8857, 903, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8858, 903, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8859, 903, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8860, 903, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8861, 859, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8862, 859, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8863, 859, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8864, 859, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8865, 859, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8866, 859, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8867, 859, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8868, 859, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8869, 859, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8870, 859, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8871, 859, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8872, 859, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8873, 859, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8874, 859, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8875, 859, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8876, 859, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8877, 859, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8878, 859, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8879, 859, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8880, 859, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8881, 883, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8882, 883, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8883, 883, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8884, 883, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8885, 883, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8886, 883, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8887, 883, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8888, 883, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8889, 883, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8890, 883, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8891, 883, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8892, 883, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8893, 883, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8894, 883, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8895, 883, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8896, 883, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8897, 883, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8898, 883, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8899, 883, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8900, 883, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8901, 861, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8902, 861, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8903, 861, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8904, 861, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8905, 861, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8906, 861, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8907, 861, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8908, 861, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8909, 861, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8910, 861, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8911, 861, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8912, 861, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8913, 861, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8914, 861, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8915, 861, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8916, 861, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8917, 861, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8918, 861, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8919, 861, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8920, 861, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8921, 862, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8922, 862, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8923, 862, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8924, 862, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8925, 862, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8926, 862, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8927, 862, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8928, 862, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8929, 862, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8930, 862, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8931, 862, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8932, 862, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8933, 862, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8934, 862, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8935, 862, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8936, 862, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8937, 862, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8938, 862, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8939, 862, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8940, 862, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8941, 887, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8942, 887, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8943, 887, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8944, 887, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8945, 887, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8946, 887, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8947, 887, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8948, 887, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8949, 887, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8950, 887, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8951, 887, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8952, 887, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8953, 887, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8954, 887, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8955, 887, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8956, 887, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8957, 887, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8958, 887, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8959, 887, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8960, 887, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8961, 888, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8962, 888, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8963, 888, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8964, 888, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8965, 888, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8966, 888, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8967, 888, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8968, 888, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8969, 888, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8970, 888, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8971, 888, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8972, 888, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8973, 888, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8974, 888, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8975, 888, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8976, 888, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8977, 888, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8978, 888, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8979, 888, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8980, 888, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8981, 872, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8982, 872, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8983, 872, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8984, 872, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8985, 872, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8986, 872, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8987, 872, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8988, 872, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8989, 872, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8990, 872, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8991, 872, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8992, 872, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8993, 872, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8994, 872, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8995, 872, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8996, 872, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8997, 872, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8998, 872, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(8999, 872, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9000, 872, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9001, 896, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9002, 896, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9003, 896, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9004, 896, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9005, 896, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9006, 896, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9007, 896, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9008, 896, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9009, 896, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9010, 896, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15');
INSERT INTO `permission_models` (`id`, `permission_id`, `role_id`, `model`, `created_at`, `updated_at`) VALUES
(9011, 896, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9012, 896, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9013, 896, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9014, 896, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9015, 896, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9016, 896, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9017, 896, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9018, 896, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9019, 896, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9020, 896, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9021, 899, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9022, 899, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9023, 899, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9024, 899, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9025, 899, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9026, 899, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9027, 899, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9028, 899, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9029, 899, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9030, 899, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9031, 899, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9032, 899, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9033, 899, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9034, 899, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9035, 899, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9036, 899, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9037, 899, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9038, 899, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9039, 899, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9040, 899, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9041, 884, 335, 'App\\Models\\Profiles\\AttorneyGeneral', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9042, 884, 335, 'App\\Models\\Profiles\\ChiefJudge', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9043, 884, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9044, 884, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9045, 884, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9046, 884, 335, 'App\\Models\\Profiles\\Custodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9047, 884, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9048, 884, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9049, 884, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9050, 884, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9051, 884, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9052, 884, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9053, 884, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9054, 884, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9055, 884, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9056, 884, 335, 'App\\Models\\Profiles\\NonCustodial', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9057, 884, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9058, 884, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9059, 884, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9060, 884, 335, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9061, 906, 335, 'App\\Models\\Profiles\\PlaceOfDetention', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9062, 870, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9063, 870, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9064, 870, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9065, 869, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9066, 869, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9067, 869, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9068, 869, 335, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9069, 876, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9070, 876, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9071, 876, 335, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9072, 874, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9073, 874, 335, 'App\\Models\\Profiles\\Naptip', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9074, 874, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9075, 874, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9076, 874, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9077, 874, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9078, 874, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9079, 874, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9080, 868, 335, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9081, 907, 335, 'App\\Models\\Profiles\\MagistrateCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9082, 907, 335, 'App\\Models\\Profiles\\HighCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9083, 907, 335, 'App\\Models\\Profiles\\HighCourtFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9084, 907, 335, 'App\\Models\\Profiles\\MagistrateFamilyCourt', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9085, 909, 335, 'App\\Models\\Profiles\\Police', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9086, 909, 335, 'App\\Models\\Profiles\\TacticalDivision', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9087, 909, 335, 'App\\Models\\Profiles\\Ndlea', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9088, 909, 335, 'App\\Models\\Profiles\\CivilDefence', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9089, 909, 335, 'App\\Models\\Profiles\\Efcc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9090, 909, 335, 'App\\Models\\Profiles\\Dss', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9091, 865, 336, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9092, 865, 336, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9093, 865, 336, 'App\\Models\\Profiles\\Commissioner', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9094, 865, 336, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9095, 865, 336, 'App\\Models\\Profiles\\Dpp', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9096, 863, 336, 'App\\Models\\Profiles\\Acjmc', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9097, 873, 336, 'App\\Models\\Profiles\\ChiefRegistrar', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9098, 873, 336, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(9099, 865, 316, 'App\\Models\\Profiles\\Dpp', '2026-03-25 01:59:09', '2026-03-25 01:59:09');

-- --------------------------------------------------------

--
-- Table structure for table `place_of_detentions`
--

CREATE TABLE `place_of_detentions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `place_of_detentions`
--

INSERT INTO `place_of_detentions` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Place Of Detention', NULL, NULL, NULL, '2026-03-23 13:46:41', '2026-03-23 13:46:41');

-- --------------------------------------------------------

--
-- Table structure for table `pod_reports`
--

CREATE TABLE `pod_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_id` int DEFAULT NULL,
  `visit_at` timestamp NULL DEFAULT NULL,
  `facility_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_at` timestamp NULL DEFAULT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `pod` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arrest_count` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bail_count` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_court_count` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transferred_count` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `in_detention_count` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `directive_affected` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remand_in_correctional` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `directives_health_care` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unknown_to_law` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `directive_minors` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_arraignment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_bail` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_illegal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `directive_separation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `remark` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `magistrate_action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `magistrate_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `officer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `police`
--

CREATE TABLE `police` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `police`
--

INSERT INTO `police` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Borikiri Division', NULL, NULL, NULL, '2026-03-23 13:46:11', '2026-03-23 13:46:11'),
(2, 'CPS Division', NULL, NULL, NULL, '2026-03-23 13:46:11', '2026-03-23 13:46:11'),
(3, 'Azikiwe Division', NULL, NULL, NULL, '2026-03-23 13:46:12', '2026-03-23 13:46:12'),
(4, 'Diobu Division', NULL, NULL, NULL, '2026-03-23 13:46:12', '2026-03-23 13:46:12'),
(5, 'Old GRA Division', NULL, NULL, NULL, '2026-03-23 13:46:12', '2026-03-23 13:46:12'),
(6, 'Abali Park Division', NULL, NULL, NULL, '2026-03-23 13:46:12', '2026-03-23 13:46:12'),
(7, 'Sani Abacha Division', NULL, NULL, NULL, '2026-03-23 13:46:13', '2026-03-23 13:46:13'),
(8, 'Nkpolu Division', NULL, NULL, NULL, '2026-03-23 13:46:13', '2026-03-23 13:46:13'),
(9, 'Abuloma Division', NULL, NULL, NULL, '2026-03-23 13:46:13', '2026-03-23 13:46:13'),
(10, 'Olu-Obasanjo Division', NULL, NULL, NULL, '2026-03-23 13:46:13', '2026-03-23 13:46:13'),
(11, 'Environmental Division', NULL, NULL, NULL, '2026-03-23 13:46:14', '2026-03-23 13:46:14'),
(12, 'Rumuolumeni Division', NULL, NULL, NULL, '2026-03-23 13:46:14', '2026-03-23 13:46:14'),
(13, 'Ozuoba Division', NULL, NULL, NULL, '2026-03-23 13:46:14', '2026-03-23 13:46:14'),
(14, 'Rumukpani Division', NULL, NULL, NULL, '2026-03-23 13:46:14', '2026-03-23 13:46:14'),
(15, 'Rumuepirikon Division', NULL, NULL, NULL, '2026-03-23 13:46:15', '2026-03-23 13:46:15'),
(16, 'Special Area Division', NULL, NULL, NULL, '2026-03-23 13:46:15', '2026-03-23 13:46:15'),
(17, 'Eliparanwo Division', NULL, NULL, NULL, '2026-03-23 13:46:15', '2026-03-23 13:46:15'),
(18, 'Choba Division', NULL, NULL, NULL, '2026-03-23 13:46:15', '2026-03-23 13:46:15'),
(19, 'Agip Division', NULL, NULL, NULL, '2026-03-23 13:46:16', '2026-03-23 13:46:16'),
(20, 'Aluu Division', NULL, NULL, NULL, '2026-03-23 13:46:16', '2026-03-23 13:46:16'),
(21, 'Bori Division', NULL, NULL, NULL, '2026-03-23 13:46:16', '2026-03-23 13:46:16'),
(22, 'Ngo Division', NULL, NULL, NULL, '2026-03-23 13:46:17', '2026-03-23 13:46:17'),
(23, 'Tai Division', NULL, NULL, NULL, '2026-03-23 13:46:17', '2026-03-23 13:46:17'),
(24, 'Unyeada Division', NULL, NULL, NULL, '2026-03-23 13:46:17', '2026-03-23 13:46:17'),
(25, 'Koroma Division', NULL, NULL, NULL, '2026-03-23 13:46:17', '2026-03-23 13:46:17'),
(26, 'Bonny Division', NULL, NULL, NULL, '2026-03-23 13:46:18', '2026-03-23 13:46:18'),
(27, 'Kpor Division', NULL, NULL, NULL, '2026-03-23 13:46:18', '2026-03-23 13:46:18'),
(28, 'Taabaa Division', NULL, NULL, NULL, '2026-03-23 13:46:18', '2026-03-23 13:46:18'),
(29, 'Opobo/Nkoro Division', NULL, NULL, NULL, '2026-03-23 13:46:18', '2026-03-23 13:46:18'),
(30, 'Finima Division', NULL, NULL, NULL, '2026-03-23 13:46:19', '2026-03-23 13:46:19'),
(31, 'Asarama Division', NULL, NULL, NULL, '2026-03-23 13:46:19', '2026-03-23 13:46:19'),
(32, 'Emohua Division', NULL, NULL, NULL, '2026-03-23 13:46:19', '2026-03-23 13:46:19'),
(33, 'Ahoada Division', NULL, NULL, NULL, '2026-03-23 13:46:19', '2026-03-23 13:46:19'),
(34, 'Akinima Division', NULL, NULL, NULL, '2026-03-23 13:46:20', '2026-03-23 13:46:20'),
(35, 'Rumuji Division', NULL, NULL, NULL, '2026-03-23 13:46:20', '2026-03-23 13:46:20'),
(36, 'Ndoni Division', NULL, NULL, NULL, '2026-03-23 13:46:20', '2026-03-23 13:46:20'),
(37, 'Omoku Division', NULL, NULL, NULL, '2026-03-23 13:46:21', '2026-03-23 13:46:21'),
(38, 'Okwuzi Division', NULL, NULL, NULL, '2026-03-23 13:46:21', '2026-03-23 13:46:21'),
(39, 'Egi Division', NULL, NULL, NULL, '2026-03-23 13:46:21', '2026-03-23 13:46:21'),
(40, 'Obirikom Division', NULL, NULL, NULL, '2026-03-23 13:46:21', '2026-03-23 13:46:21'),
(41, 'Onne Division', NULL, NULL, NULL, '2026-03-23 13:46:22', '2026-03-23 13:46:22'),
(42, 'Akpajo Division', NULL, NULL, NULL, '2026-03-23 13:46:22', '2026-03-23 13:46:22'),
(43, 'Ogu/Bolo Division', NULL, NULL, NULL, '2026-03-23 13:46:22', '2026-03-23 13:46:22'),
(44, 'Okirika Division', NULL, NULL, NULL, '2026-03-23 13:46:22', '2026-03-23 13:46:22'),
(45, 'Refinery Division', NULL, NULL, NULL, '2026-03-23 13:46:23', '2026-03-23 13:46:23'),
(46, 'Eleme Division', NULL, NULL, NULL, '2026-03-23 13:46:23', '2026-03-23 13:46:23'),
(47, 'Abonnema Division', NULL, NULL, NULL, '2026-03-23 13:46:23', '2026-03-23 13:46:23'),
(48, 'Abua/Odual Division', NULL, NULL, NULL, '2026-03-23 13:46:23', '2026-03-23 13:46:23'),
(49, 'Degema Division', NULL, NULL, NULL, '2026-03-23 13:46:24', '2026-03-23 13:46:24'),
(50, 'Abalama Division', NULL, NULL, NULL, '2026-03-23 13:46:24', '2026-03-23 13:46:24'),
(51, 'Buguma Division', NULL, NULL, NULL, '2026-03-23 13:46:24', '2026-03-23 13:46:24'),
(52, 'Okporo Division', NULL, NULL, NULL, '2026-03-23 13:46:25', '2026-03-23 13:46:25'),
(53, 'Elekahia Division', NULL, NULL, NULL, '2026-03-23 13:46:25', '2026-03-23 13:46:25'),
(54, 'Woji Division', NULL, NULL, NULL, '2026-03-23 13:46:25', '2026-03-23 13:46:25'),
(55, 'Trans-Amadi Division', NULL, NULL, NULL, '2026-03-23 13:46:25', '2026-03-23 13:46:25'),
(56, 'Mini-Okoro Division', NULL, NULL, NULL, '2026-03-23 13:46:26', '2026-03-23 13:46:26'),
(57, 'Elelenwo Division', NULL, NULL, NULL, '2026-03-23 13:46:26', '2026-03-23 13:46:26'),
(58, 'Oyigbo Division', NULL, NULL, NULL, '2026-03-23 13:46:26', '2026-03-23 13:46:26'),
(59, 'Umuebulu Division', NULL, NULL, NULL, '2026-03-23 13:46:26', '2026-03-23 13:46:26'),
(60, 'Eberi Omuma Division', NULL, NULL, NULL, '2026-03-23 13:46:27', '2026-03-23 13:46:27'),
(61, 'Afam Division', NULL, NULL, NULL, '2026-03-23 13:46:27', '2026-03-23 13:46:27'),
(62, 'Elimgbu Division', NULL, NULL, NULL, '2026-03-23 13:46:27', '2026-03-23 13:46:27'),
(63, 'Eneka Division', NULL, NULL, NULL, '2026-03-23 13:46:27', '2026-03-23 13:46:27'),
(64, 'Isiokpo Division', NULL, NULL, NULL, '2026-03-23 13:46:28', '2026-03-23 13:46:28'),
(65, 'Okehi Division', NULL, NULL, NULL, '2026-03-23 13:46:28', '2026-03-23 13:46:28'),
(66, 'Ubima Division', NULL, NULL, NULL, '2026-03-23 13:46:28', '2026-03-23 13:46:28'),
(67, 'Egbeda Division', NULL, NULL, NULL, '2026-03-23 13:46:29', '2026-03-23 13:46:29'),
(68, 'Elele Division', NULL, NULL, NULL, '2026-03-23 13:46:29', '2026-03-23 13:46:29'),
(69, 'Igwuruta Division', NULL, NULL, NULL, '2026-03-23 13:46:29', '2026-03-23 13:46:29'),
(70, 'Ozuzu Division', NULL, NULL, NULL, '2026-03-23 13:46:29', '2026-03-23 13:46:29'),
(71, 'Omagwa Division', NULL, NULL, NULL, '2026-03-23 13:46:30', '2026-03-23 13:46:30'),
(72, 'STATE CID', '08037874806', '435335', '', '2026-03-23 13:50:11', '2026-03-23 13:50:11');

-- --------------------------------------------------------

--
-- Table structure for table `quarters`
--

CREATE TABLE `quarters` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quarters`
--

INSERT INTO `quarters` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'First Quarter', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Second Quarter', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Third Quarter', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Fourth Quarter', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint UNSIGNED NOT NULL,
  `recipient_id` bigint UNSIGNED NOT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` bigint UNSIGNED NOT NULL,
  `report_type_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `status` enum('not_opened','viewed','acknowledged') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_opened',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `officer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `recipient_id`, `reportable_type`, `reportable_id`, `report_type_id`, `title`, `description`, `started_at`, `ended_at`, `status`, `created_at`, `updated_at`, `officer`) VALUES
(1, 98, 'App\\Models\\Profiles\\Commissioner', 1, 1, 'xxdsfdsf', 'dsfdsfdf', '2026-03-14 23:00:00', '2026-03-22 23:00:00', 'not_opened', '2026-03-24 10:44:46', '2026-03-24 10:44:46', 'sdfsdg'),
(2, 99, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', 1, 2, 'centraldjgjjdjjg', 'fdsjfdsjgj', '2026-03-15 23:00:00', '2026-03-22 23:00:00', 'viewed', '2026-03-24 11:33:06', '2026-03-24 12:09:17', 'dsffdsfd'),
(3, 92, 'App\\Models\\Profiles\\Police', 9, 2, 'dfsdf', 'sdfdsfds', '2026-03-08 23:00:00', '2026-03-16 23:00:00', 'not_opened', '2026-03-25 11:12:09', '2026-03-25 11:12:09', 'asdfsdf'),
(4, 92, 'App\\Models\\Profiles\\Police', 1, 2, 'dascdsafz', 'dszfcdsfzc', '2026-03-01 23:00:00', '2026-03-09 23:00:00', 'viewed', '2026-03-25 11:29:17', '2026-03-25 11:29:47', 'zcxcdszcvczc'),
(5, 99, 'App\\Models\\Profiles\\Police', 1, 2, 'dsfsdg', 'fsdfsedf', '2026-03-08 23:00:00', '2026-03-15 23:00:00', 'viewed', '2026-03-25 11:51:15', '2026-03-25 12:07:30', 'sdfdsf'),
(6, 99, 'App\\Models\\Profiles\\Police', 9, 1, 'sdfdsfz', 'sdfazdsfz', '2026-03-09 23:00:00', '2026-03-11 23:00:00', 'viewed', '2026-03-25 12:06:03', '2026-03-25 12:07:48', 'sdzfdsafds'),
(7, 99, 'App\\Models\\Profiles\\Police', 9, 2, 'checheckj', 'checkehckec', '2026-03-02 23:00:00', '2026-03-15 23:00:00', 'not_opened', '2026-03-25 12:08:37', '2026-03-25 12:08:37', 'checjech'),
(8, 95, 'App\\Models\\Profiles\\MagistrateCourt', 2, 2, 'scvs', 'sfdzfsdf', '2026-03-09 23:00:00', '2026-03-24 23:00:00', 'viewed', '2026-03-26 15:15:39', '2026-03-26 19:27:04', 'sfsdf'),
(9, 95, 'App\\Models\\Profiles\\HighCourt', 1, 2, 'sdsdsddsd', 'sddsdsds', '2026-03-02 23:00:00', '2026-03-15 23:00:00', 'viewed', '2026-03-27 00:01:24', '2026-03-27 00:05:27', 'xzxxzxz');

-- --------------------------------------------------------

--
-- Table structure for table `report_suspect`
--

CREATE TABLE `report_suspect` (
  `id` bigint UNSIGNED NOT NULL,
  `report_id` bigint UNSIGNED NOT NULL,
  `suspect_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report_suspect`
--

INSERT INTO `report_suspect` (`id`, `report_id`, `suspect_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, NULL, NULL),
(2, 3, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `report_types`
--

CREATE TABLE `report_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report_types`
--

INSERT INTO `report_types` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Monthly Report', 'Regular monthly status report', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Quarterly Returns', 'Quarterly performance and status report', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Bi-Annual Returns', 'Semi-annual comprehensive report', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Annual Returns', 'Annual summary and performance report', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` bigint UNSIGNED NOT NULL,
  `recipient_id` int NOT NULL,
  `returnable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `returnable_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `return_type_id` int NOT NULL,
  `quarter_id` int DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `status` enum('not_opened','viewed','acknowledged') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_opened',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bf_criminal_charges` int NOT NULL DEFAULT '0',
  `bf_remand_applications` int NOT NULL DEFAULT '0',
  `bf_continued_detention` int NOT NULL DEFAULT '0',
  `bf_private_complaints` int NOT NULL DEFAULT '0',
  `bf_old_dpp_cases` int NOT NULL DEFAULT '0',
  `pending_criminal_charges` int NOT NULL DEFAULT '0',
  `pending_remand_applications` int NOT NULL DEFAULT '0',
  `pending_continued_detention` int NOT NULL DEFAULT '0',
  `pending_private_complaints` int NOT NULL DEFAULT '0',
  `pending_old_dpp_cases` int NOT NULL DEFAULT '0',
  `bf_criminal_cases_hc` int NOT NULL DEFAULT '0',
  `bf_bail_applications` int NOT NULL DEFAULT '0',
  `bf_criminal_appeals` int NOT NULL DEFAULT '0',
  `pending_criminal_cases_hc` int NOT NULL DEFAULT '0',
  `pending_bail_applications` int NOT NULL DEFAULT '0',
  `pending_criminal_appeals` int NOT NULL DEFAULT '0',
  `court_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `magistrate_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judge_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judicial_division` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `returns`
--

INSERT INTO `returns` (`id`, `recipient_id`, `returnable_type`, `returnable_id`, `title`, `return_type_id`, `quarter_id`, `started_at`, `ended_at`, `status`, `created_at`, `updated_at`, `bf_criminal_charges`, `bf_remand_applications`, `bf_continued_detention`, `bf_private_complaints`, `bf_old_dpp_cases`, `pending_criminal_charges`, `pending_remand_applications`, `pending_continued_detention`, `pending_private_complaints`, `pending_old_dpp_cases`, `bf_criminal_cases_hc`, `bf_bail_applications`, `bf_criminal_appeals`, `pending_criminal_cases_hc`, `pending_bail_applications`, `pending_criminal_appeals`, `court_name`, `magistrate_name`, `judge_name`, `judicial_division`) VALUES
(1, 99, 'App\\Models\\Profiles\\MagistrateCourt', 2, '35435', 2, NULL, '2026-03-07 23:00:00', '2026-03-08 23:00:00', 'not_opened', '2026-03-24 16:51:41', '2026-03-24 16:51:41', 232, 23323, 23232, 3232, 3232, 5353, 535, 5335, 3553, 4543, 0, 0, 0, 0, 0, 0, '53535353', '53535', NULL, NULL),
(2, 99, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'sdfdsfds', 1, NULL, '2026-03-14 23:00:00', '2026-03-15 23:00:00', 'not_opened', '2026-03-24 16:54:18', '2026-03-24 16:54:18', 0, 0, 0, 0, 0, 1232, 1331, 13313, 3331, 331, 0, 0, 0, 0, 0, 0, 'dsfdsfdsf', 'sdfdsfds', NULL, NULL),
(3, 99, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'dsds', 2, NULL, '2026-03-09 23:00:00', '2026-03-08 23:00:00', 'not_opened', '2026-03-24 17:18:53', '2026-03-24 17:18:53', 0, 0, 0, 0, 0, 131, 3131, 3131, 33131, 3131, 0, 0, 0, 0, 0, 0, 'dsads', 'ddsads', NULL, NULL),
(4, 99, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'sdfsdf', 2, NULL, '2026-03-09 23:00:00', '2026-03-16 23:00:00', 'not_opened', '2026-03-25 03:22:42', '2026-03-25 03:22:42', 0, 0, 0, 0, 0, 11, 1111, 111, 111, 11, 0, 0, 0, 0, 0, 0, 'sdfdsf', 'sdfsdf', NULL, NULL),
(5, 99, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'dddd', 2, NULL, '2026-03-09 23:00:00', '2026-03-11 23:00:00', 'not_opened', '2026-03-26 18:17:22', '2026-03-26 18:17:22', 0, 0, 0, 0, 0, 444, 222, 1111, 11, 111, 0, 0, 0, 0, 0, 0, 'sdfdsf', 'ddddd', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `return_types`
--

CREATE TABLE `return_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_types`
--

INSERT INTO `return_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Quarterly Return', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'Monthly Return', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(316, 'police', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(317, 'tactical-division', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(318, 'commissioner', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(319, 'pod', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(320, 'dss', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(321, 'efcc', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(322, 'ndlea', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(323, 'naptip', 'web', '2026-03-24 13:53:14', '2026-03-24 13:53:14'),
(324, 'civil-defence', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(325, 'attorney-general', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(326, 'dpp', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(327, 'chief-judge', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(328, 'chief-registrar', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(329, 'high-court', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(330, 'high-court-division', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(331, 'magistrate-court', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(332, 'magistrate-court-division', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(333, 'custodial', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(334, 'non-custodial', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(335, 'admin', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15'),
(336, 'ccrr', 'web', '2026-03-24 13:53:15', '2026-03-24 13:53:15');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(856, 316),
(857, 316),
(858, 316),
(859, 316),
(860, 316),
(861, 316),
(862, 316),
(863, 316),
(864, 316),
(865, 316),
(866, 316),
(867, 316),
(868, 316),
(869, 316),
(870, 316),
(856, 317),
(857, 317),
(858, 317),
(859, 317),
(860, 317),
(861, 317),
(862, 317),
(863, 317),
(864, 317),
(865, 317),
(866, 317),
(867, 317),
(856, 318),
(859, 318),
(861, 318),
(862, 318),
(863, 318),
(864, 318),
(865, 318),
(868, 318),
(869, 318),
(871, 318),
(872, 318),
(873, 318),
(874, 318),
(856, 319),
(864, 319),
(865, 319),
(875, 319),
(856, 320),
(857, 320),
(859, 320),
(860, 320),
(861, 320),
(863, 320),
(864, 320),
(865, 320),
(866, 320),
(867, 320),
(856, 321),
(857, 321),
(859, 321),
(860, 321),
(861, 321),
(863, 321),
(864, 321),
(865, 321),
(866, 321),
(867, 321),
(856, 322),
(857, 322),
(859, 322),
(860, 322),
(861, 322),
(863, 322),
(864, 322),
(865, 322),
(866, 322),
(867, 322),
(856, 323),
(857, 323),
(859, 323),
(860, 323),
(861, 323),
(863, 323),
(864, 323),
(865, 323),
(866, 323),
(867, 323),
(856, 324),
(857, 324),
(859, 324),
(860, 324),
(861, 324),
(863, 324),
(864, 324),
(865, 324),
(866, 324),
(867, 324),
(856, 325),
(864, 325),
(865, 325),
(868, 325),
(869, 325),
(870, 325),
(871, 325),
(873, 325),
(874, 325),
(876, 325),
(856, 326),
(864, 326),
(865, 326),
(876, 326),
(877, 326),
(878, 326),
(879, 326),
(880, 326),
(881, 326),
(882, 326),
(883, 326),
(856, 327),
(864, 327),
(865, 327),
(871, 327),
(872, 327),
(873, 327),
(856, 328),
(863, 328),
(864, 328),
(865, 328),
(869, 328),
(870, 328),
(871, 328),
(872, 328),
(873, 328),
(883, 328),
(884, 328),
(885, 328),
(886, 328),
(887, 328),
(856, 329),
(863, 329),
(864, 329),
(865, 329),
(872, 329),
(882, 329),
(883, 329),
(888, 329),
(889, 329),
(890, 329),
(891, 329),
(856, 330),
(863, 330),
(864, 330),
(865, 330),
(872, 330),
(882, 330),
(883, 330),
(888, 330),
(889, 330),
(890, 330),
(891, 330),
(856, 331),
(863, 331),
(864, 331),
(865, 331),
(872, 331),
(882, 331),
(883, 331),
(887, 331),
(890, 331),
(891, 331),
(892, 331),
(893, 331),
(894, 331),
(856, 332),
(863, 332),
(864, 332),
(865, 332),
(872, 332),
(882, 332),
(883, 332),
(887, 332),
(890, 332),
(891, 332),
(892, 332),
(893, 332),
(894, 332),
(856, 333),
(863, 333),
(864, 333),
(865, 333),
(895, 333),
(896, 333),
(897, 333),
(856, 334),
(863, 334),
(864, 334),
(865, 334),
(898, 334),
(899, 334),
(900, 334),
(901, 334),
(902, 334),
(856, 335),
(859, 335),
(860, 335),
(861, 335),
(862, 335),
(864, 335),
(865, 335),
(868, 335),
(869, 335),
(870, 335),
(871, 335),
(872, 335),
(873, 335),
(874, 335),
(876, 335),
(883, 335),
(884, 335),
(887, 335),
(888, 335),
(896, 335),
(897, 335),
(899, 335),
(902, 335),
(903, 335),
(904, 335),
(905, 335),
(906, 335),
(907, 335),
(908, 335),
(909, 335),
(910, 335),
(911, 335),
(912, 335),
(856, 336),
(863, 336),
(864, 336),
(865, 336),
(872, 336),
(873, 336),
(908, 336);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7zaDOhg097jyHGFWZAFaZPomzUK3hdsWiljpgXn0', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:148.0) Gecko/20100101 Firefox/148.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiU25yWlNzbWNxanNZYzZBTkh0UUN5c0JwRjdjajN4T2UxV0pUQmNFSyI7czoxODoiZmxhc2hlcjo6ZW52ZWxvcGVzIjthOjA6e31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyNzoiaHR0cDovL2Fjam1jLWRldi50ZXN0L2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9fQ==', 1774582777),
('GbXSlyqFJxz3JoXjq9NKTkylIjAahAHC9gw7DT8k', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:148.0) Gecko/20100101 Firefox/148.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidWdhMWdjbDk1OGdCd2ROejM2ak9CRFFqU1hMaTNJZU5iRU1Ua0Z5ZSI7czoxODoiZmxhc2hlcjo6ZW52ZWxvcGVzIjthOjA6e31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyNzoiaHR0cDovL2Fjam1jLWRldi50ZXN0L2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9fQ==', 1774583939);

-- --------------------------------------------------------

--
-- Table structure for table `sureties`
--

CREATE TABLE `sureties` (
  `id` bigint UNSIGNED NOT NULL,
  `suretyable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `suretyable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `occupation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bailed_at` date DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sureties`
--

INSERT INTO `sureties` (`id`, `suretyable_type`, `suretyable_id`, `name`, `gender`, `nationality`, `state`, `lga`, `dob`, `occupation`, `bailed_at`, `address`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Suspect', 2, 'sdfsdfsd', 'Male', 'Nigerian', 'Bayelsa', 'Bayelsa', '1997-03-09', 'sadsffsd', '2026-03-22', 'sdfdgsggsd', '2026-03-24 09:58:38', '2026-03-24 09:58:38'),
(2, 'App\\Models\\Suspect', 4, 'dddddd', 'Male', 'Nigerian', 'Adamawa', 'Adamawa', '2026-03-09', 'dddddd', '2026-03-09', 'dddddddd', '2026-03-26 22:34:55', '2026-03-26 22:34:55');

-- --------------------------------------------------------

--
-- Table structure for table `suspects`
--

CREATE TABLE `suspects` (
  `id` bigint UNSIGNED NOT NULL,
  `profile_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_id` bigint UNSIGNED NOT NULL,
  `creator_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `creator_id` bigint UNSIGNED NOT NULL,
  `suspect_status_id` int NOT NULL,
  `fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` timestamp NULL DEFAULT NULL,
  `nationality` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `search_warrant` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arrest_warrant` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arrested_at` timestamp NULL DEFAULT NULL,
  `detained_at` timestamp NULL DEFAULT NULL,
  `released_at` timestamp NULL DEFAULT NULL,
  `detention_duration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_of_arrest` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `religion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tribe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `items` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `exhibits` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `arrest_officer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suspects`
--

INSERT INTO `suspects` (`id`, `profile_type`, `profile_id`, `creator_type`, `creator_id`, `suspect_status_id`, `fname`, `mname`, `lname`, `phone`, `state`, `lga`, `gender`, `dob`, `nationality`, `search_warrant`, `arrest_warrant`, `occupation`, `arrested_at`, `detained_at`, `released_at`, `detention_duration`, `location_of_arrest`, `religion`, `tribe`, `items`, `exhibits`, `arrest_officer`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Police', 72, 'App\\Models\\Profiles\\Police', 72, 2, 'dfsfdsfdsfd', 'dffddfsfd', 'dffdfdfs', '23524523523', 'Edo', 'Orhionmwon', 'Male', '2016-02-02 23:00:00', 'Nigerian', 'true', 'true', 'sfdssdfzds', '2026-01-31 23:00:00', '2026-02-28 23:00:00', '2026-03-22 23:00:00', '22 days', 'xxxxccedsds', 'sdfsdfsd', 'sfsdsfd', '[\"sdsfdds\"]', '[\"sdzdsds\"]', 'sdsdsd', '2026-03-23 16:18:42', '2026-03-23 16:18:42'),
(2, 'App\\Models\\Profiles\\Police', 72, 'App\\Models\\Profiles\\Police', 72, 4, 'dsfdfsfds', 'dfsfdfd', 'fdsfdfds', '', 'Cross River', 'Boki', 'Male', '1997-03-22 23:00:00', 'Nigerian', 'true', 'true', 'sdefsfsd', '2026-03-15 23:00:00', '2026-03-07 23:00:00', '2026-03-22 23:00:00', '15 days', 'fsssdf', 'sfsddf', 'ddssd', '[\"sdadffd\"]', '[\"sfdfdssd\"]', 'sdafdsdsf', '2026-03-24 09:58:38', '2026-03-24 09:58:38'),
(3, 'App\\Models\\Profiles\\Police', 9, 'App\\Models\\Profiles\\Police', 9, 2, 'wdjv', 'wef', 'wef', '6789876789', 'Enugu', 'Nsukka', 'Male', '2026-03-04 23:00:00', 'Nigerian', 'true', 'false', 'wef', '2026-03-03 23:00:00', '2026-03-03 23:00:00', '2026-03-23 23:00:00', '20 days', 'ewd', 'dwc', 'dwc', '[\"dcw\"]', NULL, 'gfx', '2026-03-24 12:44:25', '2026-03-24 12:44:25'),
(4, 'App\\Models\\Profiles\\Police', 9, 'App\\Models\\Profiles\\Police', 9, 2, 'ggggg', 'gggg', 'ggggg', '', 'Ebonyi', 'Afikpo South (Edda)', 'Male', '2026-03-09 23:00:00', 'Nigerian', 'true', 'true', 'gggg', '2026-03-09 23:00:00', '2026-03-09 23:00:00', '2026-03-08 23:00:00', '', 'gggggg', 'ggggg', 'gggggg', '[\"ggggg\"]', '[\"ggggg\"]', 'ddddddd', '2026-03-26 22:34:55', '2026-03-26 22:34:55');

-- --------------------------------------------------------

--
-- Table structure for table `suspect_statuses`
--

CREATE TABLE `suspect_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suspect_statuses`
--

INSERT INTO `suspect_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Free', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(2, 'In Detention', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(3, 'Transferred to Other Division', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(4, 'Charged to Court', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(5, 'Released on Bail', '2026-03-23 13:46:10', '2026-03-23 13:46:10'),
(6, 'Arrest Has Been Made', '2026-03-23 13:46:10', '2026-03-23 13:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `tactical_divisions`
--

CREATE TABLE `tactical_divisions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tactical_divisions`
--

INSERT INTO `tactical_divisions` (`id`, `name`, `phone`, `id_number`, `location`, `created_at`, `updated_at`) VALUES
(1, 'State Intelligence Department', NULL, NULL, NULL, '2026-03-23 13:46:30', '2026-03-23 13:46:30'),
(2, 'Anti-Cultism', NULL, NULL, NULL, '2026-03-23 13:46:30', '2026-03-23 13:46:30'),
(3, 'C4i Intelligence', NULL, NULL, NULL, '2026-03-23 13:46:30', '2026-03-23 13:46:30'),
(4, 'C.P Monitoring Unit', NULL, NULL, NULL, '2026-03-23 13:46:31', '2026-03-23 13:46:31'),
(5, 'C4i (Zebra)', NULL, NULL, NULL, '2026-03-23 13:46:31', '2026-03-23 13:46:31'),
(6, 'Intelligence Surveillance', NULL, NULL, NULL, '2026-03-23 13:46:31', '2026-03-23 13:46:31'),
(7, 'Operation Sting', NULL, NULL, NULL, '2026-03-23 13:46:31', '2026-03-23 13:46:31'),
(8, 'Anti-Kidnapping', NULL, NULL, NULL, '2026-03-23 13:46:32', '2026-03-23 13:46:32'),
(9, 'C4i Strike Force (Octopus)', NULL, NULL, NULL, '2026-03-23 13:46:32', '2026-03-23 13:46:32'),
(10, 'CP X-Squad', NULL, NULL, NULL, '2026-03-23 13:46:32', '2026-03-23 13:46:32'),
(11, 'Operation Restore', NULL, NULL, NULL, '2026-03-23 13:46:33', '2026-03-23 13:46:33'),
(12, 'Marine', NULL, NULL, NULL, '2026-03-23 13:46:33', '2026-03-23 13:46:33'),
(13, 'State Traffic', NULL, NULL, NULL, '2026-03-23 13:46:33', '2026-03-23 13:46:33'),
(14, 'Rapid Response Squad', NULL, NULL, NULL, '2026-03-23 13:46:33', '2026-03-23 13:46:33'),
(15, 'CP Strike Force', NULL, NULL, NULL, '2026-03-23 13:46:34', '2026-03-23 13:46:34'),
(16, 'Explosive Ordinance Device', NULL, NULL, NULL, '2026-03-23 13:46:34', '2026-03-23 13:46:34'),
(17, 'Commander Hawk', NULL, NULL, NULL, '2026-03-23 13:46:34', '2026-03-23 13:46:34'),
(18, 'Safer Highway', NULL, NULL, NULL, '2026-03-23 13:46:34', '2026-03-23 13:46:34'),
(19, 'Special Operation Intelligence', NULL, NULL, NULL, '2026-03-23 13:46:35', '2026-03-23 13:46:35'),
(20, 'Tiger', NULL, NULL, NULL, '2026-03-23 13:46:35', '2026-03-23 13:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `profileable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `profileable_id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `profileable_type`, `profileable_id`, `email`, `status`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Police', 1, 'borikiri-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:11', '$2y$12$a0gqJvOvvdTci5FYpdau8.F.kajyAVt8k8iqxQTDzSXP4UMZJfnI6', NULL, '2026-03-23 13:46:11', '2026-03-23 13:46:11'),
(2, 'App\\Models\\Profiles\\Police', 2, 'cps-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:12', '$2y$12$cxSr77.z.7MdFfxPCV6MeOzQQchOYYyPTZxrBbo0DleWojGaGhi8e', NULL, '2026-03-23 13:46:12', '2026-03-23 13:46:12'),
(3, 'App\\Models\\Profiles\\Police', 3, 'azikiwe-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:12', '$2y$12$Kh5gIJPRNJV4shS/lXInlOOEl1WRQdmPsByVofsQ441/LAhkqXY2e', NULL, '2026-03-23 13:46:12', '2026-03-23 13:46:12'),
(4, 'App\\Models\\Profiles\\Police', 4, 'diobu-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:12', '$2y$12$sS9CUrAJbqna5HFXkXNwIOflsLEJiGh4koeDIZIuhz5ceqwxFOJDq', NULL, '2026-03-23 13:46:12', '2026-03-23 13:46:12'),
(5, 'App\\Models\\Profiles\\Police', 5, 'oldgra-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:12', '$2y$12$1MB2ssXhCD6BDkCNFJWmbOrYA3Es6rKPdKJrza2ETf7KKoSZofPL.', NULL, '2026-03-23 13:46:12', '2026-03-23 13:46:12'),
(6, 'App\\Models\\Profiles\\Police', 6, 'abalipark-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:13', '$2y$12$wYgiRe8DsXgJjcGeA/4tqOvIWZyGFJLEur6NJ2CpXyh4Qt534nXqu', NULL, '2026-03-23 13:46:13', '2026-03-23 13:46:13'),
(7, 'App\\Models\\Profiles\\Police', 7, 'saniabacha-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:13', '$2y$12$3r1R042.7nCsGo/MZNgZOu.bw5VI0tHkYIEgYWxmjUfT5Ez.Gc8lq', NULL, '2026-03-23 13:46:13', '2026-03-23 13:46:13'),
(8, 'App\\Models\\Profiles\\Police', 8, 'nkpolu-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:13', '$2y$12$7VaS7AHAdsFrAWsRLAqrkeU4ibBBDUstrHLNnPnEk37bW4Qo9vQcK', NULL, '2026-03-23 13:46:13', '2026-03-23 13:46:13'),
(9, 'App\\Models\\Profiles\\Police', 9, 'abuloma-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:13', '$2y$12$yQByL/2gZGCGvsVQTz49GeWjdK2apLfB/pheWGuwvRYZRNOfltbN2', NULL, '2026-03-23 13:46:13', '2026-03-23 13:46:13'),
(10, 'App\\Models\\Profiles\\Police', 10, 'oluobasanjo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:14', '$2y$12$kXu6ACBt6.SKB9x3cjs7duazqd7pqa/mVGEYGk7C/OpEX9.cFyeJW', NULL, '2026-03-23 13:46:14', '2026-03-23 13:46:14'),
(11, 'App\\Models\\Profiles\\Police', 11, 'environmental-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:14', '$2y$12$JayBlV49TUC1ml0vpKQuluKcUoz68WQLzmFQoYk1Nmzzupgc2UFAe', NULL, '2026-03-23 13:46:14', '2026-03-23 13:46:14'),
(12, 'App\\Models\\Profiles\\Police', 12, 'rumuolumeni-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:14', '$2y$12$w7JJxOWxxcEAQIsk2xIRX.qfI/YKQWUQ6nWJEM3BeG6Rttm5XHia6', NULL, '2026-03-23 13:46:14', '2026-03-23 13:46:14'),
(13, 'App\\Models\\Profiles\\Police', 13, 'ozuoba-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:14', '$2y$12$Ke0xiugXYP13i5i1f3w6U.n1xwEwD39VyzpphJGbgDSSs6D7xDJV.', NULL, '2026-03-23 13:46:14', '2026-03-23 13:46:14'),
(14, 'App\\Models\\Profiles\\Police', 14, 'rumukpani-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:15', '$2y$12$M/R5zdBDc51wJ0eDLCdad.yCLojGcqlXOWSdtugbGL4zvoAQiKUHq', NULL, '2026-03-23 13:46:15', '2026-03-23 13:46:15'),
(15, 'App\\Models\\Profiles\\Police', 15, 'rumuepiirikon-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:15', '$2y$12$e0g.RIoBg46DHAfbGGCTAO/VGEOorMV.MwFZTz.2J3R/qIp5YjBda', NULL, '2026-03-23 13:46:15', '2026-03-23 13:46:15'),
(16, 'App\\Models\\Profiles\\Police', 16, 'specialarea-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:15', '$2y$12$0v7UPGiDRNRzKmrxOzIAY.y.dwt1fipbPIFSDyz7TROf92HTEWZFa', NULL, '2026-03-23 13:46:15', '2026-03-23 13:46:15'),
(17, 'App\\Models\\Profiles\\Police', 17, 'eliparanwo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:15', '$2y$12$aqe6Zr4klREqaTTFK4iX6eUK407Cy5asAK9ViY81dRdLtidc9QZV2', NULL, '2026-03-23 13:46:15', '2026-03-23 13:46:15'),
(18, 'App\\Models\\Profiles\\Police', 18, 'choba-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:16', '$2y$12$Xe.zpePdbnFsaaD43QeS..pO0jobHNXmf1t1BxJXaWL0YMOda77iy', NULL, '2026-03-23 13:46:16', '2026-03-23 13:46:16'),
(19, 'App\\Models\\Profiles\\Police', 19, 'agip-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:16', '$2y$12$TSh0dEXFetmtkBkuyoOVK.jlDT00xSGcdlpud9pPgbkEFkfBzuLwK', NULL, '2026-03-23 13:46:16', '2026-03-23 13:46:16'),
(20, 'App\\Models\\Profiles\\Police', 20, 'aluu-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:16', '$2y$12$tRNbXQfSTVcPT26gPVv2T.ew.N9fYPN5fp9SXDAIu49A0LKwphsmK', NULL, '2026-03-23 13:46:16', '2026-03-23 13:46:16'),
(21, 'App\\Models\\Profiles\\Police', 21, 'bori-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:17', '$2y$12$eSRlW3So.3TBqelOYtJsVuHI/8g5CiatTe4Ho0.zEy6yj2qGHIfXK', NULL, '2026-03-23 13:46:17', '2026-03-23 13:46:17'),
(22, 'App\\Models\\Profiles\\Police', 22, 'ngo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:17', '$2y$12$lwChPs9WbNlKNQnnTjV5LeTkNwhRxda6GXm7coKbGBggBvlk62SR.', NULL, '2026-03-23 13:46:17', '2026-03-23 13:46:17'),
(23, 'App\\Models\\Profiles\\Police', 23, 'tai-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:17', '$2y$12$R3rm8R2OuQvkLpxycEpHMeuh/NTr.LlfgiM3GOoB7jxmiwb/8p/uO', NULL, '2026-03-23 13:46:17', '2026-03-23 13:46:17'),
(24, 'App\\Models\\Profiles\\Police', 24, 'unyeada-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:17', '$2y$12$eMDANTEiJpzd21.snFrxKOvR.f4KZiBwaTeHe0KdB//SJo0E0nCJq', NULL, '2026-03-23 13:46:17', '2026-03-23 13:46:17'),
(25, 'App\\Models\\Profiles\\Police', 25, 'koroma-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:18', '$2y$12$tG0iwUzAZI/biHNSralMpe9bOvHSk/SoFot3LhofyEqtzsPuNWWYi', NULL, '2026-03-23 13:46:18', '2026-03-23 13:46:18'),
(26, 'App\\Models\\Profiles\\Police', 26, 'bonny-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:18', '$2y$12$9QNDmSxAIZXonuxqcNTpIO6WpSVrJYcG.zscFhyyZQdScfib1xD3i', NULL, '2026-03-23 13:46:18', '2026-03-23 13:46:18'),
(27, 'App\\Models\\Profiles\\Police', 27, 'kpor-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:18', '$2y$12$/pvVsKyjt2pAPFfCZbEUNey0nfaze1kK64Az0VZPRZjIwR63IGa/C', NULL, '2026-03-23 13:46:18', '2026-03-23 13:46:18'),
(28, 'App\\Models\\Profiles\\Police', 28, 'taabaa-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:18', '$2y$12$mkludVU5bgOzjXnyR6Xo.OqUZS8HWmfoC/O6vO7Ck92UHUvhm.cva', NULL, '2026-03-23 13:46:18', '2026-03-23 13:46:18'),
(29, 'App\\Models\\Profiles\\Police', 29, 'opobo-nkoro-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:19', '$2y$12$CSd.IHVL5O0TT9/41lW14.UbB4j5zzGRrmS2G2StW2kinYbBwCsOO', NULL, '2026-03-23 13:46:19', '2026-03-23 13:46:19'),
(30, 'App\\Models\\Profiles\\Police', 30, 'finima-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:19', '$2y$12$b7hrxhzi7kAO/aZ99saJV.515nwyvyN1H7XTvo6061c2XtUY84aT2', NULL, '2026-03-23 13:46:19', '2026-03-23 13:46:19'),
(31, 'App\\Models\\Profiles\\Police', 31, 'asarama-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:19', '$2y$12$QI9yqEuKVX6VXPtl595e5OqgR2FJ4/eQQT3qrFokqE.gKspUGGltO', NULL, '2026-03-23 13:46:19', '2026-03-23 13:46:19'),
(32, 'App\\Models\\Profiles\\Police', 32, 'emohua-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:19', '$2y$12$YcRgdGSAU/SfZ5uVCEGTreFumzpfrfJ8srXjBI9JoV8oK.yf9jGJO', NULL, '2026-03-23 13:46:19', '2026-03-23 13:46:19'),
(33, 'App\\Models\\Profiles\\Police', 33, 'ahoada-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:20', '$2y$12$wNTB9gcDIqklms7SyK/hZeZGU.zwOuNSO8DWGCg6D2gA9sJwpN9s6', NULL, '2026-03-23 13:46:20', '2026-03-23 13:46:20'),
(34, 'App\\Models\\Profiles\\Police', 34, 'akinima-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:20', '$2y$12$hj2S8xOhZP0mz/Nz8dowduxeCpb12tGQuNQC7Ix.XOuvqAwrYfxUe', NULL, '2026-03-23 13:46:20', '2026-03-23 13:46:20'),
(35, 'App\\Models\\Profiles\\Police', 35, 'rumuji-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:20', '$2y$12$Pz7d1jnCMWRmEIGrbKXrfeXHH0hQuCbB.d8EhcuOOpXLfdfRjbBRi', NULL, '2026-03-23 13:46:20', '2026-03-23 13:46:20'),
(36, 'App\\Models\\Profiles\\Police', 36, 'ndoni-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:21', '$2y$12$6dSUa2yPDmiW20hUrCLfxepx25Oo2WuFs7np1a4g5efZ6919R1ivK', NULL, '2026-03-23 13:46:21', '2026-03-23 13:46:21'),
(37, 'App\\Models\\Profiles\\Police', 37, 'omoku-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:21', '$2y$12$0sXKeHQklqAYb1DmvC3/4.tbhm4LjwLArIXe3qOw./6OagL3dmnqm', NULL, '2026-03-23 13:46:21', '2026-03-23 13:46:21'),
(38, 'App\\Models\\Profiles\\Police', 38, 'okwuzi-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:21', '$2y$12$KvuejagdvPnfMqWjWhH/3e4JiVVSQqNVlaRR9ebOjOp2GsNPacow6', NULL, '2026-03-23 13:46:21', '2026-03-23 13:46:21'),
(39, 'App\\Models\\Profiles\\Police', 39, 'egi-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:21', '$2y$12$TQOxf7DYb0XLLvxz3x/4iuxa5mLgPM000G/rvgZ137M7npVfL4DpO', NULL, '2026-03-23 13:46:21', '2026-03-23 13:46:21'),
(40, 'App\\Models\\Profiles\\Police', 40, 'obirikom-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:22', '$2y$12$m8yEYeVQEW1fEIurhEQtb.lzLzQFzTN4MZbbB44cEXFAhiI7sNFL.', NULL, '2026-03-23 13:46:22', '2026-03-23 13:46:22'),
(41, 'App\\Models\\Profiles\\Police', 41, 'onne-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:22', '$2y$12$uTkVneIsKCoYiBI94w8/9ucCTyqBiyMGl6Ecfiv0eBfoK8JJm2xQa', NULL, '2026-03-23 13:46:22', '2026-03-23 13:46:22'),
(42, 'App\\Models\\Profiles\\Police', 42, 'akpajo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:22', '$2y$12$RcwffmOzAtslS42fCcVUIOte3gAthZ7NXiIVHHH0dTp0CJpWw9.Je', NULL, '2026-03-23 13:46:22', '2026-03-23 13:46:22'),
(43, 'App\\Models\\Profiles\\Police', 43, 'ogu-bolo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:22', '$2y$12$cu3Sv.eI65pIbfhHqPncCOptqJUiCEaP2PbV0QoZ3x4zT0x4qDm8W', NULL, '2026-03-23 13:46:22', '2026-03-23 13:46:22'),
(44, 'App\\Models\\Profiles\\Police', 44, 'okirika-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:23', '$2y$12$7t2Xx4YQyDZEqblmhI7PCufX.w67zaosV9PDKhnDLZj4VnsGTUTa.', NULL, '2026-03-23 13:46:23', '2026-03-23 13:46:23'),
(45, 'App\\Models\\Profiles\\Police', 45, 'refinery-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:23', '$2y$12$dNCJ8ccwYeotcOleYRqUre3rh9Te0bDobpnOjSGAyt93C0GUu9QcO', NULL, '2026-03-23 13:46:23', '2026-03-23 13:46:23'),
(46, 'App\\Models\\Profiles\\Police', 46, 'eleme-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:23', '$2y$12$cjOBycfujd/stw1BLobmXuEanTlEuCmjRYiPmk3Lpl06qS0iA28LW', NULL, '2026-03-23 13:46:23', '2026-03-23 13:46:23'),
(47, 'App\\Models\\Profiles\\Police', 47, 'abonnema-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:23', '$2y$12$iFcZ50iXuk6tMxCG12Ul4eyyJNqy5R7UqwlR0qFTOJViQGKFvp0/a', NULL, '2026-03-23 13:46:23', '2026-03-23 13:46:23'),
(48, 'App\\Models\\Profiles\\Police', 48, 'abua-odual-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:24', '$2y$12$X9sKyPqGBwdF88Pnuawf3OF9vSIYnHxoduh8RrDZgTQzgqJ8m4B.G', NULL, '2026-03-23 13:46:24', '2026-03-23 13:46:24'),
(49, 'App\\Models\\Profiles\\Police', 49, 'degema-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:24', '$2y$12$D1OUT2ekWw0kASEQ9fNeYOpDuos9Ga8QmQt70v6JihvetjE4.eaau', NULL, '2026-03-23 13:46:24', '2026-03-23 13:46:24'),
(50, 'App\\Models\\Profiles\\Police', 50, 'abalama-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:24', '$2y$12$dmnfAAQZjcr.hUhwLE.vvOckg5Ij793nLzK5Kh3m4BeKoaVrkTSsO', NULL, '2026-03-23 13:46:24', '2026-03-23 13:46:24'),
(51, 'App\\Models\\Profiles\\Police', 51, 'buguma-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:25', '$2y$12$Xw7SJAeEDPBgkv8.8G2TWOgR75RSmxru0z/23XoE40bfHtQ288L/O', NULL, '2026-03-23 13:46:25', '2026-03-23 13:46:25'),
(52, 'App\\Models\\Profiles\\Police', 52, 'okporo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:25', '$2y$12$mo5a.7SiIRgQ9MI0VH3X..79yB0tj0dRZ9fwJynMMuDyQ4ZZ4CFLG', NULL, '2026-03-23 13:46:25', '2026-03-23 13:46:25'),
(53, 'App\\Models\\Profiles\\Police', 53, 'elekahia-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:25', '$2y$12$T3e0ihKmQYTBK3DcAGHFIuR400tUWhZepYXr/1N6EGJpq3SWhx0Fy', NULL, '2026-03-23 13:46:25', '2026-03-23 13:46:25'),
(54, 'App\\Models\\Profiles\\Police', 54, 'woji-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:25', '$2y$12$A.bx19xaRFAOMvwIE1z1b.qxWCb8ZgxBNa7/ydkxdtLyy8BWOV1vy', NULL, '2026-03-23 13:46:25', '2026-03-23 13:46:25'),
(55, 'App\\Models\\Profiles\\Police', 55, 'transamadi-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:26', '$2y$12$zTK9AL9TK7.r0erLMVvhS.krQ4/B1LvTZJOp.i3b4/Vazl3rijTgK', NULL, '2026-03-23 13:46:26', '2026-03-23 13:46:26'),
(56, 'App\\Models\\Profiles\\Police', 56, 'miniokoro-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:26', '$2y$12$4J1bTdm5i3HJQqQTFfzDxeuiSc/ToNyS9mZcuP20gWLWz/Jdsjw5O', NULL, '2026-03-23 13:46:26', '2026-03-23 13:46:26'),
(57, 'App\\Models\\Profiles\\Police', 57, 'elelenwo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:26', '$2y$12$DccWPagVhfuCQXnSX0e0WedEpysX/z2i2PwBKTzm4skQFWuZJ8psG', NULL, '2026-03-23 13:46:26', '2026-03-23 13:46:26'),
(58, 'App\\Models\\Profiles\\Police', 58, 'oyigbo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:26', '$2y$12$uzlwaIxz7k30Sze1i0DxeO0Mz2AgS/RTOtxEPrP4HEG1qMedrFA7S', NULL, '2026-03-23 13:46:26', '2026-03-23 13:46:26'),
(59, 'App\\Models\\Profiles\\Police', 59, 'umuebulu-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:27', '$2y$12$hU3mxyT6rnvVbjnpi3fGdeq2c2iIsyAf0xGEIjs5kk8n5MoVkMTcy', NULL, '2026-03-23 13:46:27', '2026-03-23 13:46:27'),
(60, 'App\\Models\\Profiles\\Police', 60, 'eberiomuma-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:27', '$2y$12$2JgZQJIkBjLFjTwQVXBMrengXM2nuXl6lE2LglFC/RhVMI8RjHkq.', NULL, '2026-03-23 13:46:27', '2026-03-23 13:46:27'),
(61, 'App\\Models\\Profiles\\Police', 61, 'afam-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:27', '$2y$12$wWI9W0JLxGIghFPs.d1jseIHfcblSPjIBAOFItfzjgRxBBHrIDOhy', NULL, '2026-03-23 13:46:27', '2026-03-23 13:46:27'),
(62, 'App\\Models\\Profiles\\Police', 62, 'elimgbu-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:27', '$2y$12$ZDuQ2nymQQ8p7zwzCpEBdOqeh/3KhVxC5ZQtHGWLGYb4dvzk8YYji', NULL, '2026-03-23 13:46:27', '2026-03-23 13:46:27'),
(63, 'App\\Models\\Profiles\\Police', 63, 'eneka-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:28', '$2y$12$Q4ieT0eJWIfA4L6nH8Ktsefu73wJRdqhDO.RSwnRKFH6SxoPefrf2', NULL, '2026-03-23 13:46:28', '2026-03-23 13:46:28'),
(64, 'App\\Models\\Profiles\\Police', 64, 'isiokpo-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:28', '$2y$12$0GkGbF8xfuV5In7DYjK1Z.RhuJNn6eeWwWF7./nLMaayW/DFpGKom', NULL, '2026-03-23 13:46:28', '2026-03-23 13:46:28'),
(65, 'App\\Models\\Profiles\\Police', 65, 'okehi-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:28', '$2y$12$2emjeIxStLBa4z.pHmcW9OuS7nJm0/7d7KrGtUMBGnZpZNFJewPLe', NULL, '2026-03-23 13:46:28', '2026-03-23 13:46:28'),
(66, 'App\\Models\\Profiles\\Police', 66, 'ubima-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:29', '$2y$12$fhtL6Rcz5fvF4x/Slk7Ay.lHP80UDRRFerJcT2cyyhzr5oAVi6YPi', NULL, '2026-03-23 13:46:29', '2026-03-23 13:46:29'),
(67, 'App\\Models\\Profiles\\Police', 67, 'egbeda-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:29', '$2y$12$qmXbR.9N9upO6ZmC1IYLDuaIGrxhhxmta4g466zPdVyoUCKVpvT5e', NULL, '2026-03-23 13:46:29', '2026-03-23 13:46:29'),
(68, 'App\\Models\\Profiles\\Police', 68, 'elele-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:29', '$2y$12$/HMe.LtVM.iOINnz6DRpP.5bnoWIdJMhS4LnLMcm9MRZM5SPVxPCm', NULL, '2026-03-23 13:46:29', '2026-03-23 13:46:29'),
(69, 'App\\Models\\Profiles\\Police', 69, 'igwuruta-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:29', '$2y$12$AwJbW5zjA//vUXVu7Ik5RO/Uc/IBCddaC78su74Vn1/skcJSBlPOS', NULL, '2026-03-23 13:46:29', '2026-03-23 13:46:29'),
(70, 'App\\Models\\Profiles\\Police', 70, 'ozuzu-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:30', '$2y$12$7ZJmuO1FjSCQBYP2V9Wguuiy6FQHa6FF6uPwoqOBC5JwD5PWwBrty', NULL, '2026-03-23 13:46:30', '2026-03-23 13:46:30'),
(71, 'App\\Models\\Profiles\\Police', 71, 'omagwa-division@riversstateacjmc.org', 'active', '2026-03-23 13:46:30', '$2y$12$ojQh46XaQ9dA.nXq3npgv.I/D7PRET3dTdeOCyo.jeyYuhV6JvXeO', NULL, '2026-03-23 13:46:30', '2026-03-23 13:46:30'),
(72, 'App\\Models\\Profiles\\TacticalDivision', 1, 'state-intelligence-department@riversstateacjmc.org', 'active', '2026-03-23 13:46:30', '$2y$12$KCoGg1wyaNH/F0BI/DlcWOu3xPOet9pl7SN7eSF.sI9oDRVoDjwX.', NULL, '2026-03-23 13:46:30', '2026-03-23 13:46:30'),
(73, 'App\\Models\\Profiles\\TacticalDivision', 2, 'anti-cultism@riversstateacjmc.org', 'active', '2026-03-23 13:46:30', '$2y$12$FbMWDrrePPEbKtdRStOyoOzJrlh0xG5PhgQZDl.X4nivMSYtx7D4y', NULL, '2026-03-23 13:46:30', '2026-03-23 13:46:30'),
(74, 'App\\Models\\Profiles\\TacticalDivision', 3, 'c4i-intelligence@riversstateacjmc.org', 'active', '2026-03-23 13:46:31', '$2y$12$9FeFagrIhJ6flFySB4lOa.jbrxo.HtzGHEsL0GRyPNW8RnpvsmCj.', NULL, '2026-03-23 13:46:31', '2026-03-23 13:46:31'),
(75, 'App\\Models\\Profiles\\TacticalDivision', 4, 'cp-monitoring-unit@riversstateacjmc.org', 'active', '2026-03-23 13:46:31', '$2y$12$FzI8FA83ac9B86DwEMflTOrHhJ3fm1AhMbH53HHgqHsHg.u2xbwma', NULL, '2026-03-23 13:46:31', '2026-03-23 13:46:31'),
(76, 'App\\Models\\Profiles\\TacticalDivision', 5, 'c4i-zebra@riversstateacjmc.org', 'active', '2026-03-23 13:46:31', '$2y$12$XypcfB8zzVeT7WVg8uC3DexOg5iBaJXj2fI2mkz8WDe.0oYUpTGNC', NULL, '2026-03-23 13:46:31', '2026-03-23 13:46:31'),
(77, 'App\\Models\\Profiles\\TacticalDivision', 6, 'intelligence-surveillance@riversstateacjmc.org', 'active', '2026-03-23 13:46:31', '$2y$12$0oacqbCOWHNo6kSjhizf4.AlUKw2LOygrHq3acspmq5k4LSKoQ7OC', NULL, '2026-03-23 13:46:31', '2026-03-23 13:46:31'),
(78, 'App\\Models\\Profiles\\TacticalDivision', 7, 'operation-sting@riversstateacjmc.org', 'active', '2026-03-23 13:46:32', '$2y$12$.PUh1.M4ggd1plU08icJC.hSCKP48UbIgeRNQ8eGKwCsdgr4I/SKS', NULL, '2026-03-23 13:46:32', '2026-03-23 13:46:32'),
(79, 'App\\Models\\Profiles\\TacticalDivision', 8, 'anti-kidnapping@riversstateacjmc.org', 'active', '2026-03-23 13:46:32', '$2y$12$bIlkkVI96psAJTZc4AI8TeBfoCcN21o3D3qyGy9NnUdbnkQjQrPse', NULL, '2026-03-23 13:46:32', '2026-03-23 13:46:32'),
(80, 'App\\Models\\Profiles\\TacticalDivision', 9, 'c4i-strike-force-octopus@riversstateacjmc.org', 'active', '2026-03-23 13:46:32', '$2y$12$dPY2HQceg12KvaBNQMjXGe11OATWnWgxekPvXDnCetDNmPZ4wke8G', NULL, '2026-03-23 13:46:32', '2026-03-23 13:46:32'),
(81, 'App\\Models\\Profiles\\TacticalDivision', 10, 'cp-x-squad@riversstateacjmc.org', 'active', '2026-03-23 13:46:33', '$2y$12$KRFD8RQqUy15gy37m7w04uus0MdY4NbtzqH8HLlA.I.YGzaVxBkAS', NULL, '2026-03-23 13:46:33', '2026-03-23 13:46:33'),
(82, 'App\\Models\\Profiles\\TacticalDivision', 11, 'operation-restore@riversstateacjmc.org', 'active', '2026-03-23 13:46:33', '$2y$12$GFJyRtLmAwJFzh4vCKy72uEi8O/VF.20/59pq/3ddRRzog1kCy6T2', NULL, '2026-03-23 13:46:33', '2026-03-23 13:46:33'),
(83, 'App\\Models\\Profiles\\TacticalDivision', 12, 'marine@riversstateacjmc.org', 'active', '2026-03-23 13:46:33', '$2y$12$O9zVwetKbMAurkZC4UhUYOtbkQgrYutZ/JPqEJEkFYZMhcTKb/ZM.', NULL, '2026-03-23 13:46:33', '2026-03-23 13:46:33'),
(84, 'App\\Models\\Profiles\\TacticalDivision', 13, 'state-traffic@riversstateacjmc.org', 'active', '2026-03-23 13:46:33', '$2y$12$veDQpxSK1Q1vwIvHuECWsenA7VgFPpEBA4q115PzuPot3ObtPYfnK', NULL, '2026-03-23 13:46:33', '2026-03-23 13:46:33'),
(85, 'App\\Models\\Profiles\\TacticalDivision', 14, 'rapid-response-squad@riversstateacjmc.org', 'active', '2026-03-23 13:46:34', '$2y$12$sgzjtiwOOko//oa9fX2hku7FP1tB42Elb3etGa8w9uGuePhGTWAt2', NULL, '2026-03-23 13:46:34', '2026-03-23 13:46:34'),
(86, 'App\\Models\\Profiles\\TacticalDivision', 15, 'cp-strike-force@riversstateacjmc.org', 'active', '2026-03-23 13:46:34', '$2y$12$nnDzmt9CTYLp4GtqCErIUeHe/.fCyOOlaVIE35Y9jUYJxkvjpFteq', NULL, '2026-03-23 13:46:34', '2026-03-23 13:46:34'),
(87, 'App\\Models\\Profiles\\TacticalDivision', 16, 'explosive-ordinance-device@riversstateacjmc.org', 'active', '2026-03-23 13:46:34', '$2y$12$tuKaBd/iLwiTNZl5Z05oyuyA9Hi5ZAb6MCQML5AaYnFOOBOxGjuBa', NULL, '2026-03-23 13:46:34', '2026-03-23 13:46:34'),
(88, 'App\\Models\\Profiles\\TacticalDivision', 17, 'commander-hawk@riversstateacjmc.org', 'active', '2026-03-23 13:46:34', '$2y$12$QG9KhCK/6k.GpdbKXvdUyOFvihkLAKIitUEcEo8sQ9BN.rd9.CLPC', NULL, '2026-03-23 13:46:34', '2026-03-23 13:46:34'),
(89, 'App\\Models\\Profiles\\TacticalDivision', 18, 'safer-highway@riversstateacjmc.org', 'active', '2026-03-23 13:46:35', '$2y$12$ub/u2yHWuHTyGoQpYUhB.eMXLXEWvNqRBhyqUGywMWExj9bsEb8TG', NULL, '2026-03-23 13:46:35', '2026-03-23 13:46:35'),
(90, 'App\\Models\\Profiles\\TacticalDivision', 19, 'special-operation-intelligence@riversstateacjmc.org', 'active', '2026-03-23 13:46:35', '$2y$12$gSe7BNSUBuowBzYaeMG.iO70yajUwkZovMDBBnvplyCGX1efjeWHa', NULL, '2026-03-23 13:46:35', '2026-03-23 13:46:35'),
(91, 'App\\Models\\Profiles\\TacticalDivision', 20, 'tiger@riversstateacjmc.org', 'active', '2026-03-23 13:46:35', '$2y$12$TH6mVcZHec5RGmLI2fM/keJV3QpZNiJNpmWmcUeChCUxPH2FOATs2', NULL, '2026-03-23 13:46:35', '2026-03-23 13:46:35'),
(92, 'App\\Models\\Profiles\\Commissioner', 1, 'commissionerofpolice@riversstateacjmc.org', 'active', '2026-03-23 13:46:36', '$2y$12$FI4NAU3cWKC6TLU7N9Z90.OSO1Q5i/sEY8NikwNWAVR51uT0Rcmt6', NULL, '2026-03-23 13:46:36', '2026-03-23 13:46:36'),
(93, 'App\\Models\\Profiles\\CentralCriminalRecordRegistry', 1, 'ccrr@riversstateacjmc.org', 'active', '2026-03-23 13:46:36', '$2y$12$QxiY5UnrRkW6XcTnfj9M.upBA7QmJVhYcrIr3o1Pt9x5fRveDCYK.', NULL, '2026-03-23 13:46:36', '2026-03-23 13:46:36'),
(94, 'App\\Models\\Profiles\\Dpp', 1, 'dpp@riversstateacjmc.org', 'active', '2026-03-23 13:46:36', '$2y$12$r6u/AUmG3XixNGcbkiiiSuKJScSX6KlSE2eCXjpgzsOPNc1LeP5OG', NULL, '2026-03-23 13:46:36', '2026-03-23 13:46:36'),
(95, 'App\\Models\\Profiles\\ChiefRegistrar', 1, 'chief-registrar@riversstateacjmc.org', 'active', '2026-03-23 13:46:36', '$2y$12$XCHCO1Eymggg.9UgjYOeK.lEyuo9KtLD4z5W.kU1k3O.i/z4hYzci', NULL, '2026-03-23 13:46:36', '2026-03-23 13:46:36'),
(96, 'App\\Models\\Profiles\\NonCustodial', 1, 'non-custodial@riversstateacjmc.org', 'active', '2026-03-23 13:46:37', '$2y$12$COviFpM2LbMqvchLgSyiI.YUKa9P0.5lkF6CIbBH/O26omyS9pUX.', NULL, '2026-03-23 13:46:37', '2026-03-23 13:46:37'),
(97, 'App\\Models\\Profiles\\Custodial', 1, 'custodial@riversstateacjmc.org', 'active', '2026-03-23 13:46:37', '$2y$12$ctHMawczIqtTiWqfnMvatuR9xztWNjD/Jl8C9EBlziKAQ9adm00bm', NULL, '2026-03-23 13:46:37', '2026-03-23 13:46:37'),
(98, 'App\\Models\\Profiles\\AttorneyGeneral', 1, 'attorney-general@riversstateacjmc.org', 'active', '2026-03-23 13:46:37', '$2y$12$LtVshIvRsZOQvZhjif9ZxOEwSXBMU1/x65Hh1nP7hFhd1mNJEzmWi', NULL, '2026-03-23 13:46:37', '2026-03-23 13:46:37'),
(99, 'App\\Models\\Profiles\\Acjmc', 1, 'acjmc@riversstateacjmc.org', 'active', '2026-03-23 13:46:37', '$2y$12$tH6lPI5ciHfzsEi1eJCvieAEtFyS/zp6KCiZo1kEBnxe2ct/SPgBe', NULL, '2026-03-23 13:46:37', '2026-03-23 13:46:37'),
(100, 'App\\Models\\Profiles\\Dss', 1, 'dss@riversstateacjmc.org', 'active', '2026-03-23 13:46:38', '$2y$12$TqzuWUSmFu1tEP1XyiEFDOITeGOBjXF7IsFFqKJ6Z6zWdeJSBVKuG', NULL, '2026-03-23 13:46:38', '2026-03-23 13:46:38'),
(101, 'App\\Models\\Profiles\\Ndlea', 1, 'ndlea@riversstateacjmc.org', 'active', '2026-03-23 13:46:38', '$2y$12$LlQcboQ9tOVhZUo0SbMqdOFXNPJzgqDimsfn7Lt6w7nGi4ZWIu5ju', NULL, '2026-03-23 13:46:38', '2026-03-23 13:46:38'),
(102, 'App\\Models\\Profiles\\Naptip', 1, 'naptip@riversstateacjmc.org', 'active', '2026-03-23 13:46:38', '$2y$12$qzqyd2lEVV18tLIfkVCJ8e3VjUu45Dzf6JPxjmx3fcAZuXjmFOBJ2', NULL, '2026-03-23 13:46:38', '2026-03-23 13:46:38'),
(103, 'App\\Models\\Profiles\\CivilDefence', 1, 'civildefence@riversstateacjmc.org', 'active', '2026-03-23 13:46:39', '$2y$12$vooSUI51MOsTyrnKfpL2V.cLfzUnaAQmf2hKA2yCYcxtLvGCk8Vm2', NULL, '2026-03-23 13:46:39', '2026-03-23 13:46:39'),
(104, 'App\\Models\\Profiles\\Efcc', 1, 'efcc@riversstateacjmc.org', 'active', '2026-03-23 13:46:39', '$2y$12$VhOn6mTcUXfz4PQr0Vq.kugukjK8oED0bfyqb20ZXEwfa1uepQ23i', NULL, '2026-03-23 13:46:39', '2026-03-23 13:46:39'),
(105, 'App\\Models\\Profiles\\ChiefJudge', 1, 'chief-judge@riversstateacjmc.org', 'active', '2026-03-23 13:46:39', '$2y$12$K30I4vBf0MoZT4yidnAoruihVflYqZzoEGYrkcF7E0kXZvk4P/7lW', NULL, '2026-03-23 13:46:39', '2026-03-23 13:46:39'),
(106, 'App\\Models\\Profiles\\Custodial', 2, 'portharcourt-custodial@riversstateacjmc.org', 'active', '2026-03-23 13:46:39', '$2y$12$oc3v0JJv4LEHvOYGyENTCOfgiYy6QnQjtFBLGgnaZOtVaDrzM.QHi', NULL, '2026-03-23 13:46:39', '2026-03-23 13:46:39'),
(107, 'App\\Models\\Profiles\\HighCourt', 1, 'ahoada-judicial@riversstateacjmc.org', 'active', '2026-03-23 13:46:40', '$2y$12$nE.bzKXYIH3naxUVpM0M3OBQwYcnOpmCuEhSktc9Pv2T7NAD9sfkC', NULL, '2026-03-23 13:46:40', '2026-03-23 13:46:40'),
(108, 'App\\Models\\Profiles\\HighCourt', 2, 'bori-judicial@riversstateacjmc.org', 'active', '2026-03-23 13:46:40', '$2y$12$Q1w3uYj4H8JuKAIOypsnQe6kUr0BSJAf84mP0xV3y4GXmTnsVZnte', NULL, '2026-03-23 13:46:40', '2026-03-23 13:46:40'),
(109, 'App\\Models\\Profiles\\HighCourtFamilyCourt', 1, 'andoni-judicial@riversstateacjmc.org', 'active', '2026-03-23 13:46:40', '$2y$12$2aZFW9X8fnGzRWDcUe/e1efUwzrpYWWjFrZ0gMfeHP7ndTq9hI3Mi', NULL, '2026-03-23 13:46:40', '2026-03-23 13:46:40'),
(110, 'App\\Models\\Profiles\\HighCourtFamilyCourt', 2, 'kogi-judicial@riversstateacjmc.org', 'active', '2026-03-23 13:46:40', '$2y$12$FOIJDJnzhdNX6iCnSoAgrOSrxKDvV2Q9JYGhiM6WMmt9ybj7pU26q', NULL, '2026-03-23 13:46:40', '2026-03-23 13:46:40'),
(111, 'App\\Models\\Profiles\\MagistrateCourt', 1, 'abua@riversstateacjmc.org', 'active', '2026-03-23 13:46:41', '$2y$12$vLJYcgeBq1rPgb6o6mbwLuZMc5AADpEM5XKgu3qq/DYZLWKTqJJh6', NULL, '2026-03-23 13:46:41', '2026-03-23 13:46:41'),
(112, 'App\\Models\\Profiles\\MagistrateCourt', 2, 'abuloma@riversstateacjmc.org', 'active', '2026-03-23 13:46:41', '$2y$12$NC1GkUbQte2nzTkD6Ex03uZfUZMOgDZMlt8B7/QXxHbfH9sj0ug/2', NULL, '2026-03-23 13:46:41', '2026-03-23 13:46:41'),
(113, 'App\\Models\\Profiles\\MagistrateFamilyCourt', 1, 'andoni@riversstateacjmc.org', 'active', '2026-03-23 13:46:41', '$2y$12$FuEEZJkjlQXRDwAlzBEetOE8Z7RkIMlVnv0aUIsdjom69sPZO93G6', NULL, '2026-03-23 13:46:41', '2026-03-23 13:46:41'),
(114, 'App\\Models\\Profiles\\PlaceOfDetention', 1, 'jane@riversstateacjmc.org', 'active', '2026-03-23 13:46:41', '$2y$12$Egmjze4sCzhn94Eie/Wtxu5ZfkxcfIp9leuSC1HnWf1lOTcC3HAD2', NULL, '2026-03-23 13:46:41', '2026-03-23 13:46:41'),
(115, 'App\\Models\\Profiles\\Police', 72, 'state-cid@riversstateacjmc.org', 'active', NULL, '$2y$12$C4t.TJWXrBGAU.ONrLuOpOIG.PPiaclcA/aTXVC90HUfwMKClnWjq', NULL, '2026-03-23 13:50:11', '2026-03-23 13:50:11');

-- --------------------------------------------------------

--
-- Table structure for table `victims`
--

CREATE TABLE `victims` (
  `id` bigint UNSIGNED NOT NULL,
  `victimable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `victimable_id` bigint UNSIGNED NOT NULL,
  `fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `victims`
--

INSERT INTO `victims` (`id`, `victimable_type`, `victimable_id`, `fname`, `lname`, `email`, `phone`, `state`, `lga`, `gender`, `nationality`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Police', 72, 'dddd', 'dddd', '', 'dddd', 'Kaduna', 'Sanga', 'Male', 'Nigerian', '2026-03-26 12:11:35', '2026-03-26 12:11:35');

-- --------------------------------------------------------

--
-- Table structure for table `witnesses`
--

CREATE TABLE `witnesses` (
  `id` bigint UNSIGNED NOT NULL,
  `witnessable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `witnessable_id` bigint UNSIGNED NOT NULL,
  `fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lga` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `witnesses`
--

INSERT INTO `witnesses` (`id`, `witnessable_type`, `witnessable_id`, `fname`, `lname`, `email`, `phone`, `state`, `lga`, `gender`, `nationality`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Profiles\\Police', 72, 'dddd', 'dddd', '', 'dddd', 'Gombe', 'Akko', 'Female', 'Nigerian', '2026-03-26 12:12:14', '2026-03-26 12:12:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `acjmcs`
--
ALTER TABLE `acjmcs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attorney_generals`
--
ALTER TABLE `attorney_generals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bail_statuses`
--
ALTER TABLE `bail_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_posts_slug_unique` (`slug`),
  ADD KEY `blog_posts_user_id_foreign` (`user_id`);

--
-- Indexes for table `blog_post_comments`
--
ALTER TABLE `blog_post_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_post_comments_blog_post_id_foreign` (`blog_post_id`),
  ADD KEY `blog_post_comments_parent_id_foreign` (`parent_id`);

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
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cases_caseable_type_caseable_id_index` (`caseable_type`,`caseable_id`);

--
-- Indexes for table `cases_offence`
--
ALTER TABLE `cases_offence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cases_party`
--
ALTER TABLE `cases_party`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cases_returns`
--
ALTER TABLE `cases_returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `case_categories`
--
ALTER TABLE `case_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `case_files`
--
ALTER TABLE `case_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_files_fileable_type_fileable_id_index` (`fileable_type`,`fileable_id`),
  ADD KEY `case_files_forwardable_type_forwardable_id_index` (`forwardable_type`,`forwardable_id`),
  ADD KEY `case_files_receivable_type_receivable_id_index` (`receivable_type`,`receivable_id`);

--
-- Indexes for table `case_file_party`
--
ALTER TABLE `case_file_party`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `case_statuses`
--
ALTER TABLE `case_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `central_criminal_record_registries`
--
ALTER TABLE `central_criminal_record_registries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `charge_numbers`
--
ALTER TABLE `charge_numbers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `charge_numbers_chargeable_type_chargeable_id_index` (`chargeable_type`,`chargeable_id`);

--
-- Indexes for table `chief_judges`
--
ALTER TABLE `chief_judges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chief_registrars`
--
ALTER TABLE `chief_registrars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `civil_defences`
--
ALTER TABLE `civil_defences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commissioners`
--
ALTER TABLE `commissioners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaints_complaint_type_complaint_id_index` (`complaint_type`,`complaint_id`),
  ADD KEY `complaints_complaint_from_type_complaint_from_id_index` (`complaint_from_type`,`complaint_from_id`),
  ADD KEY `complaints_creator_type_creator_id_index` (`creator_type`,`creator_id`);

--
-- Indexes for table `complaint_offence`
--
ALTER TABLE `complaint_offence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_offence_complaint_id_foreign` (`complaint_id`),
  ADD KEY `complaint_offence_offence_id_foreign` (`offence_id`);

--
-- Indexes for table `complaint_statuses`
--
ALTER TABLE `complaint_statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `complaint_statuses_name_unique` (`name`);

--
-- Indexes for table `complaint_suspect`
--
ALTER TABLE `complaint_suspect`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_suspect_complaint_id_foreign` (`complaint_id`),
  ADD KEY `complaint_suspect_suspect_id_foreign` (`suspect_id`);

--
-- Indexes for table `complaint_victim`
--
ALTER TABLE `complaint_victim`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_victim_complaint_id_foreign` (`complaint_id`),
  ADD KEY `complaint_victim_victim_id_foreign` (`victim_id`);

--
-- Indexes for table `complaint_witness`
--
ALTER TABLE `complaint_witness`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_witness_complaint_id_foreign` (`complaint_id`),
  ADD KEY `complaint_witness_witness_id_foreign` (`witness_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_responder_id_foreign` (`responder_id`);

--
-- Indexes for table `convicts`
--
ALTER TABLE `convicts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `convicts_convictable_type_convictable_id_index` (`convictable_type`,`convictable_id`);

--
-- Indexes for table `convict_categories`
--
ALTER TABLE `convict_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `convict_offence`
--
ALTER TABLE `convict_offence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `convict_offence_convict_id_foreign` (`convict_id`),
  ADD KEY `convict_offence_offence_id_foreign` (`offence_id`);

--
-- Indexes for table `convict_report`
--
ALTER TABLE `convict_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `convict_statuses`
--
ALTER TABLE `convict_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `court_cases`
--
ALTER TABLE `court_cases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `court_cases_caseable_type_caseable_id_index` (`caseable_type`,`caseable_id`);

--
-- Indexes for table `court_case_categories`
--
ALTER TABLE `court_case_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `court_case_offence`
--
ALTER TABLE `court_case_offence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `court_case_party`
--
ALTER TABLE `court_case_party`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `court_case_returns`
--
ALTER TABLE `court_case_returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custodials`
--
ALTER TABLE `custodials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detention_centers`
--
ALTER TABLE `detention_centers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dpps`
--
ALTER TABLE `dpps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dpp_case_files`
--
ALTER TABLE `dpp_case_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dpp_case_files_sendable_type_sendable_id_index` (`sendable_type`,`sendable_id`),
  ADD KEY `dpp_case_files_receivable_type_receivable_id_index` (`receivable_type`,`receivable_id`);

--
-- Indexes for table `dpp_case_file_suspect`
--
ALTER TABLE `dpp_case_file_suspect`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dpp_information_fileds`
--
ALTER TABLE `dpp_information_fileds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dpp_information_fileds_fileable_type_fileable_id_index` (`fileable_type`,`fileable_id`),
  ADD KEY `dpp_information_fileds_receivable_type_receivable_id_index` (`receivable_type`,`receivable_id`);

--
-- Indexes for table `dpp_information_filed_suspect`
--
ALTER TABLE `dpp_information_filed_suspect`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dpp_legal_advice`
--
ALTER TABLE `dpp_legal_advice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dpp_legal_advice_sendable_type_sendable_id_index` (`sendable_type`,`sendable_id`),
  ADD KEY `dpp_legal_advice_receivable_type_receivable_id_index` (`receivable_type`,`receivable_id`);

--
-- Indexes for table `dpp_legal_advice_suspect`
--
ALTER TABLE `dpp_legal_advice_suspect`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dsses`
--
ALTER TABLE `dsses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `efccs`
--
ALTER TABLE `efccs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `files_file_type_file_id_index` (`file_type`,`file_id`);

--
-- Indexes for table `high_courts`
--
ALTER TABLE `high_courts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `high_court_divisions`
--
ALTER TABLE `high_court_divisions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `histories`
--
ALTER TABLE `histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `histories_historyable_type_historyable_id_index` (`historyable_type`,`historyable_id`);

--
-- Indexes for table `history_categories`
--
ALTER TABLE `history_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `history_categories_name_unique` (`name`);

--
-- Indexes for table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `incidents_responder_id_foreign` (`responder_id`);

--
-- Indexes for table `information_fileds`
--
ALTER TABLE `information_fileds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `information_fileds_fileable_type_fileable_id_index` (`fileable_type`,`fileable_id`);

--
-- Indexes for table `information_filed_party`
--
ALTER TABLE `information_filed_party`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inmates`
--
ALTER TABLE `inmates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inmates_inmateable_type_inmateable_id_index` (`inmateable_type`,`inmateable_id`);

--
-- Indexes for table `inmate_categories`
--
ALTER TABLE `inmate_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inmate_offence`
--
ALTER TABLE `inmate_offence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inmate_report`
--
ALTER TABLE `inmate_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inmate_statuses`
--
ALTER TABLE `inmate_statuses`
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
-- Indexes for table `legal_advice`
--
ALTER TABLE `legal_advice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `legal_advice_sendable_type_sendable_id_index` (`sendable_type`,`sendable_id`),
  ADD KEY `legal_advice_forwardable_type_forwardable_id_index` (`forwardable_type`,`forwardable_id`),
  ADD KEY `legal_advice_receivable_type_receivable_id_index` (`receivable_type`,`receivable_id`);

--
-- Indexes for table `legal_advice_party`
--
ALTER TABLE `legal_advice_party`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `legal_advice_statuses`
--
ALTER TABLE `legal_advice_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `magistrate_courts`
--
ALTER TABLE `magistrate_courts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `magistrate_court_divisions`
--
ALTER TABLE `magistrate_court_divisions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_sender_type_sender_id_index` (`sender_type`,`sender_id`),
  ADD KEY `messages_receiver_type_receiver_id_index` (`receiver_type`,`receiver_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `naptips`
--
ALTER TABLE `naptips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nc_assessment_forms`
--
ALTER TABLE `nc_assessment_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_assessment_forms_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_breach_forms`
--
ALTER TABLE `nc_breach_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_breach_forms_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_case_plans`
--
ALTER TABLE `nc_case_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_case_plans_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_completion_forms`
--
ALTER TABLE `nc_completion_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_completion_forms_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_condition_forms`
--
ALTER TABLE `nc_condition_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_condition_forms_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_consent_forms`
--
ALTER TABLE `nc_consent_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_consent_forms_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_fast_delivery_forms`
--
ALTER TABLE `nc_fast_delivery_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_fast_delivery_forms_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_final_warnings`
--
ALTER TABLE `nc_final_warnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_final_warnings_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_intake_forms`
--
ALTER TABLE `nc_intake_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_intake_forms_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_progress_reports`
--
ALTER TABLE `nc_progress_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_progress_reports_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_screening_forms`
--
ALTER TABLE `nc_screening_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_screening_forms_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_service_records`
--
ALTER TABLE `nc_service_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_service_records_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `nc_warning_letters`
--
ALTER TABLE `nc_warning_letters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nc_warning_letters_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `ndleas`
--
ALTER TABLE `ndleas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `non_custodials`
--
ALTER TABLE `non_custodials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `non_custodial_convicts`
--
ALTER TABLE `non_custodial_convicts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `non_custodial_convicts_convictable_type_convictable_id_index` (`convictable_type`,`convictable_id`);

--
-- Indexes for table `non_custodial_convict_categories`
--
ALTER TABLE `non_custodial_convict_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `non_custodial_convict_categories_name_unique` (`name`);

--
-- Indexes for table `non_custodial_convict_offence`
--
ALTER TABLE `non_custodial_convict_offence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `non_custodial_convict_report`
--
ALTER TABLE `non_custodial_convict_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `non_custodial_convict_statuses`
--
ALTER TABLE `non_custodial_convict_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `non_custodial_convict_types`
--
ALTER TABLE `non_custodial_convict_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `offences`
--
ALTER TABLE `offences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offence_categories`
--
ALTER TABLE `offence_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offence_category_suspect`
--
ALTER TABLE `offence_category_suspect`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offence_category_suspect_offence_category_id_foreign` (`offence_category_id`),
  ADD KEY `offence_category_suspect_suspect_id_foreign` (`suspect_id`);

--
-- Indexes for table `offence_party`
--
ALTER TABLE `offence_party`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offence_party_offence_id_foreign` (`offence_id`),
  ADD KEY `offence_party_party_id_foreign` (`party_id`);

--
-- Indexes for table `parties`
--
ALTER TABLE `parties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parties_partyable_type_partyable_id_index` (`partyable_type`,`partyable_id`);

--
-- Indexes for table `party_categories`
--
ALTER TABLE `party_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `party_statuses`
--
ALTER TABLE `party_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `permission_models`
--
ALTER TABLE `permission_models`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permission_models_unique_constraint` (`permission_id`,`role_id`,`model`),
  ADD KEY `permission_models_role_id_foreign` (`role_id`);

--
-- Indexes for table `place_of_detentions`
--
ALTER TABLE `place_of_detentions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pod_reports`
--
ALTER TABLE `pod_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pod_reports_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`);

--
-- Indexes for table `police`
--
ALTER TABLE `police`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quarters`
--
ALTER TABLE `quarters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_recipient_id_foreign` (`recipient_id`),
  ADD KEY `reports_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`),
  ADD KEY `reports_report_type_id_foreign` (`report_type_id`);

--
-- Indexes for table `report_suspect`
--
ALTER TABLE `report_suspect`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_suspect_report_id_foreign` (`report_id`),
  ADD KEY `report_suspect_suspect_id_foreign` (`suspect_id`);

--
-- Indexes for table `report_types`
--
ALTER TABLE `report_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `returns_returnable_type_returnable_id_index` (`returnable_type`,`returnable_id`);

--
-- Indexes for table `return_types`
--
ALTER TABLE `return_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sureties`
--
ALTER TABLE `sureties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sureties_suretyable_type_suretyable_id_index` (`suretyable_type`,`suretyable_id`);

--
-- Indexes for table `suspects`
--
ALTER TABLE `suspects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `suspects_profile_type_profile_id_index` (`profile_type`,`profile_id`),
  ADD KEY `suspects_creator_type_creator_id_index` (`creator_type`,`creator_id`);

--
-- Indexes for table `suspect_statuses`
--
ALTER TABLE `suspect_statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tactical_divisions`
--
ALTER TABLE `tactical_divisions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_profileable_type_profileable_id_index` (`profileable_type`,`profileable_id`);

--
-- Indexes for table `victims`
--
ALTER TABLE `victims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `victims_victimable_type_victimable_id_index` (`victimable_type`,`victimable_id`);

--
-- Indexes for table `witnesses`
--
ALTER TABLE `witnesses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `witnesses_witnessable_type_witnessable_id_index` (`witnessable_type`,`witnessable_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `acjmcs`
--
ALTER TABLE `acjmcs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attorney_generals`
--
ALTER TABLE `attorney_generals`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bail_statuses`
--
ALTER TABLE `bail_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_post_comments`
--
ALTER TABLE `blog_post_comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cases_offence`
--
ALTER TABLE `cases_offence`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cases_party`
--
ALTER TABLE `cases_party`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `cases_returns`
--
ALTER TABLE `cases_returns`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `case_categories`
--
ALTER TABLE `case_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `case_files`
--
ALTER TABLE `case_files`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `case_file_party`
--
ALTER TABLE `case_file_party`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `case_statuses`
--
ALTER TABLE `case_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `central_criminal_record_registries`
--
ALTER TABLE `central_criminal_record_registries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `charge_numbers`
--
ALTER TABLE `charge_numbers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chief_judges`
--
ALTER TABLE `chief_judges`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chief_registrars`
--
ALTER TABLE `chief_registrars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `civil_defences`
--
ALTER TABLE `civil_defences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `commissioners`
--
ALTER TABLE `commissioners`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `complaint_offence`
--
ALTER TABLE `complaint_offence`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `complaint_statuses`
--
ALTER TABLE `complaint_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `complaint_suspect`
--
ALTER TABLE `complaint_suspect`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `complaint_victim`
--
ALTER TABLE `complaint_victim`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `complaint_witness`
--
ALTER TABLE `complaint_witness`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `convicts`
--
ALTER TABLE `convicts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `convict_categories`
--
ALTER TABLE `convict_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `convict_offence`
--
ALTER TABLE `convict_offence`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `convict_report`
--
ALTER TABLE `convict_report`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `convict_statuses`
--
ALTER TABLE `convict_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `court_cases`
--
ALTER TABLE `court_cases`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `court_case_categories`
--
ALTER TABLE `court_case_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `court_case_offence`
--
ALTER TABLE `court_case_offence`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `court_case_party`
--
ALTER TABLE `court_case_party`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `court_case_returns`
--
ALTER TABLE `court_case_returns`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `custodials`
--
ALTER TABLE `custodials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `detention_centers`
--
ALTER TABLE `detention_centers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dpps`
--
ALTER TABLE `dpps`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dpp_case_files`
--
ALTER TABLE `dpp_case_files`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `dpp_case_file_suspect`
--
ALTER TABLE `dpp_case_file_suspect`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `dpp_information_fileds`
--
ALTER TABLE `dpp_information_fileds`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `dpp_information_filed_suspect`
--
ALTER TABLE `dpp_information_filed_suspect`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `dpp_legal_advice`
--
ALTER TABLE `dpp_legal_advice`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `dpp_legal_advice_suspect`
--
ALTER TABLE `dpp_legal_advice_suspect`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `dsses`
--
ALTER TABLE `dsses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `efccs`
--
ALTER TABLE `efccs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `high_courts`
--
ALTER TABLE `high_courts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `high_court_divisions`
--
ALTER TABLE `high_court_divisions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `histories`
--
ALTER TABLE `histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT for table `history_categories`
--
ALTER TABLE `history_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `information_fileds`
--
ALTER TABLE `information_fileds`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `information_filed_party`
--
ALTER TABLE `information_filed_party`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `inmates`
--
ALTER TABLE `inmates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inmate_categories`
--
ALTER TABLE `inmate_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inmate_offence`
--
ALTER TABLE `inmate_offence`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inmate_report`
--
ALTER TABLE `inmate_report`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inmate_statuses`
--
ALTER TABLE `inmate_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=215;

--
-- AUTO_INCREMENT for table `legal_advice`
--
ALTER TABLE `legal_advice`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `legal_advice_party`
--
ALTER TABLE `legal_advice_party`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `legal_advice_statuses`
--
ALTER TABLE `legal_advice_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `magistrate_courts`
--
ALTER TABLE `magistrate_courts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `magistrate_court_divisions`
--
ALTER TABLE `magistrate_court_divisions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `naptips`
--
ALTER TABLE `naptips`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `nc_assessment_forms`
--
ALTER TABLE `nc_assessment_forms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_breach_forms`
--
ALTER TABLE `nc_breach_forms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_case_plans`
--
ALTER TABLE `nc_case_plans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_completion_forms`
--
ALTER TABLE `nc_completion_forms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_condition_forms`
--
ALTER TABLE `nc_condition_forms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_consent_forms`
--
ALTER TABLE `nc_consent_forms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_fast_delivery_forms`
--
ALTER TABLE `nc_fast_delivery_forms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_final_warnings`
--
ALTER TABLE `nc_final_warnings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_intake_forms`
--
ALTER TABLE `nc_intake_forms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_progress_reports`
--
ALTER TABLE `nc_progress_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_screening_forms`
--
ALTER TABLE `nc_screening_forms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_service_records`
--
ALTER TABLE `nc_service_records`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nc_warning_letters`
--
ALTER TABLE `nc_warning_letters`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ndleas`
--
ALTER TABLE `ndleas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `non_custodials`
--
ALTER TABLE `non_custodials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `non_custodial_convicts`
--
ALTER TABLE `non_custodial_convicts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `non_custodial_convict_categories`
--
ALTER TABLE `non_custodial_convict_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `non_custodial_convict_offence`
--
ALTER TABLE `non_custodial_convict_offence`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `non_custodial_convict_report`
--
ALTER TABLE `non_custodial_convict_report`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `non_custodial_convict_statuses`
--
ALTER TABLE `non_custodial_convict_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `non_custodial_convict_types`
--
ALTER TABLE `non_custodial_convict_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `offences`
--
ALTER TABLE `offences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=521;

--
-- AUTO_INCREMENT for table `offence_categories`
--
ALTER TABLE `offence_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `offence_category_suspect`
--
ALTER TABLE `offence_category_suspect`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `offence_party`
--
ALTER TABLE `offence_party`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parties`
--
ALTER TABLE `parties`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `party_categories`
--
ALTER TABLE `party_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `party_statuses`
--
ALTER TABLE `party_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=913;

--
-- AUTO_INCREMENT for table `permission_models`
--
ALTER TABLE `permission_models`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9100;

--
-- AUTO_INCREMENT for table `place_of_detentions`
--
ALTER TABLE `place_of_detentions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pod_reports`
--
ALTER TABLE `pod_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `police`
--
ALTER TABLE `police`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `quarters`
--
ALTER TABLE `quarters`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `report_suspect`
--
ALTER TABLE `report_suspect`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `report_types`
--
ALTER TABLE `report_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `return_types`
--
ALTER TABLE `return_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=337;

--
-- AUTO_INCREMENT for table `sureties`
--
ALTER TABLE `sureties`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `suspects`
--
ALTER TABLE `suspects`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `suspect_statuses`
--
ALTER TABLE `suspect_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tactical_divisions`
--
ALTER TABLE `tactical_divisions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `victims`
--
ALTER TABLE `victims`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `witnesses`
--
ALTER TABLE `witnesses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_post_comments`
--
ALTER TABLE `blog_post_comments`
  ADD CONSTRAINT `blog_post_comments_blog_post_id_foreign` FOREIGN KEY (`blog_post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_post_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `blog_post_comments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_offence`
--
ALTER TABLE `complaint_offence`
  ADD CONSTRAINT `complaint_offence_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaint_offence_offence_id_foreign` FOREIGN KEY (`offence_id`) REFERENCES `offences` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_suspect`
--
ALTER TABLE `complaint_suspect`
  ADD CONSTRAINT `complaint_suspect_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaint_suspect_suspect_id_foreign` FOREIGN KEY (`suspect_id`) REFERENCES `suspects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_victim`
--
ALTER TABLE `complaint_victim`
  ADD CONSTRAINT `complaint_victim_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaint_victim_victim_id_foreign` FOREIGN KEY (`victim_id`) REFERENCES `victims` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_witness`
--
ALTER TABLE `complaint_witness`
  ADD CONSTRAINT `complaint_witness_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaint_witness_witness_id_foreign` FOREIGN KEY (`witness_id`) REFERENCES `witnesses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_responder_id_foreign` FOREIGN KEY (`responder_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `convict_offence`
--
ALTER TABLE `convict_offence`
  ADD CONSTRAINT `convict_offence_convict_id_foreign` FOREIGN KEY (`convict_id`) REFERENCES `convicts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `convict_offence_offence_id_foreign` FOREIGN KEY (`offence_id`) REFERENCES `offences` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `incidents`
--
ALTER TABLE `incidents`
  ADD CONSTRAINT `incidents_responder_id_foreign` FOREIGN KEY (`responder_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `offence_category_suspect`
--
ALTER TABLE `offence_category_suspect`
  ADD CONSTRAINT `offence_category_suspect_offence_category_id_foreign` FOREIGN KEY (`offence_category_id`) REFERENCES `offence_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `offence_category_suspect_suspect_id_foreign` FOREIGN KEY (`suspect_id`) REFERENCES `suspects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `offence_party`
--
ALTER TABLE `offence_party`
  ADD CONSTRAINT `offence_party_offence_id_foreign` FOREIGN KEY (`offence_id`) REFERENCES `offences` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `offence_party_party_id_foreign` FOREIGN KEY (`party_id`) REFERENCES `parties` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permission_models`
--
ALTER TABLE `permission_models`
  ADD CONSTRAINT `permission_models_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_models_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_report_type_id_foreign` FOREIGN KEY (`report_type_id`) REFERENCES `report_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `report_suspect`
--
ALTER TABLE `report_suspect`
  ADD CONSTRAINT `report_suspect_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_suspect_suspect_id_foreign` FOREIGN KEY (`suspect_id`) REFERENCES `suspects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
