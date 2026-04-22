-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 20, 2026 at 02:50 PM
-- Server version: 5.7.39
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `musicstream_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `metadata` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `admin_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('super_admin','admin','moderator','editor') COLLATE utf8mb4_unicode_ci DEFAULT 'moderator',
  `permissions` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `albums`
--

CREATE TABLE `albums` (
  `album_id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `album_title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `album_slug` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `album_type` enum('album','ep','single','compilation') COLLATE utf8mb4_unicode_ci DEFAULT 'album',
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `genre` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `record_label` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `language` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'English',
  `total_tracks` int(11) DEFAULT '0',
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `producer` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `composer` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_credits` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','published','scheduled','archived') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `visibility` enum('public','private','unlisted') COLLATE utf8mb4_unicode_ci DEFAULT 'public',
  `is_featured` tinyint(1) DEFAULT '0',
  `is_explicit` tinyint(1) DEFAULT '0',
  `price_type` enum('free','premium','purchase') COLLATE utf8mb4_unicode_ci DEFAULT 'free',
  `price` decimal(10,2) DEFAULT '0.00',
  `total_plays` int(11) DEFAULT '0',
  `total_likes` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `published_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `albums`
--

INSERT INTO `albums` (`album_id`, `artist_id`, `album_title`, `album_slug`, `album_type`, `cover_image`, `description`, `genre`, `release_date`, `record_label`, `language`, `total_tracks`, `tags`, `producer`, `composer`, `additional_credits`, `status`, `visibility`, `is_featured`, `is_explicit`, `price_type`, `price`, `total_plays`, `total_likes`, `created_at`, `updated_at`, `published_at`) VALUES
(21, 15, 'Ikkis (Original Motion Picture Soundtrack)', 'ikkis-ost', 'album', 'images/albums/ikkis_ost.jpg', 'The official soundtrack of biographical war drama Ikkis (2026) directed by Sriram Raghavan, featuring Agastya Nanda and Dharmendra. Music by White Noise Collectives with Arijit Singh on vocals.', 'Film Score', '2025-12-03', 'Sony Music India', 'Hindi', 2, 'ikkis, arijit singh, war, drama, sriram raghavan, 2026', 'White Noise Collectives', 'White Noise Collectives', 'Lyrics: Amitabh Bhattacharya | Film Dir: Sriram Raghavan', 'published', 'public', 1, 0, 'free', '0.00', 38000000, 2400000, '2025-12-03 00:30:00', '2026-04-10 04:30:00', '2025-12-03 00:30:00'),
(23, 19, 'Dil-Luminati', 'dil-luminati', 'album', '1774762664293-590680436.jpg', 'Diljit Dosanjhs massive global album featuring chart-topping Punjabi-Hindi bangers that broke streaming records worldwide. The sound of his sold-out Dil-Luminati world tour.', 'Punjabi', '2025-10-15', 'Famous Studios', 'Hindi', 2, 'diljit, dil-luminati, global, tour, punjabi, bhangra, 2025', 'Diljit Dosanjh', 'Diljit Dosanjh', 'Global Tour: Dil-Luminati World Tour 2024-2025', 'published', 'public', 1, 0, 'free', '0.00', 120000000, 5500000, '2025-10-15 00:30:00', '2026-04-18 07:17:33', '2025-10-15 00:30:00'),
(24, 22, 'Aakhri Ishq - Single', 'aakhri-ishq-single', 'single', 'images/albums/aakhri_ishq.jpg', 'The emotional single Aakhri Ishq from Dhurandhar by Jubin Nautiyal that has gone viral across all streaming platforms. A heart-wrenching ballad composed by Shashwat Sachdev.', 'Romantic', '2026-03-15', 'Saregama', 'Hindi', 2, 'jubin, aakhri ishq, dhurandhar, emotional, viral, 2026', 'Shashwat Sachdev', 'Shashwat Sachdev', 'Lyrics: Irshad Kamil | Film: Dhurandhar', 'published', 'public', 1, 0, 'free', '0.00', 32000000, 2100000, '2026-03-15 00:30:00', '2026-04-10 04:30:00', '2026-03-15 00:30:00'),
(26, 24, 'Shreya Ghoshal Classics 2025', 'shreya-ghoshal-classics-2025', 'album', 'images/albums/shreya_classics_2025.jpg', 'Shreya Ghoshals latest collection of soulful Bollywood melodies released in 2025. A mix of new film songs and timeless romantic tracks.', 'Romantic', '2025-11-20', 'Sony Music India', 'Hindi', 2, 'shreya, classics, 2025, romantic, bollywood, queen', 'Various', 'Shreya Ghoshal', 'Featuring latest Bollywood film tracks and independent singles', 'published', 'public', 1, 0, 'free', '0.00', 28000000, 1900000, '2025-11-20 00:30:00', '2026-04-10 04:30:00', '2025-11-20 00:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `artists`
--

CREATE TABLE `artists` (
  `artist_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `artist_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `artist_slug` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `genres` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `formed_year` year(4) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT '0',
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spotify` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `soundcloud` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_followers` int(11) DEFAULT '0',
  `total_plays` int(11) DEFAULT '0',
  `total_songs` int(11) DEFAULT '0',
  `total_albums` int(11) DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `artists`
--

INSERT INTO `artists` (`artist_id`, `user_id`, `artist_name`, `artist_slug`, `bio`, `profile_image`, `cover_image`, `country`, `genres`, `formed_year`, `is_verified`, `website`, `facebook`, `instagram`, `twitter`, `youtube`, `spotify`, `soundcloud`, `total_followers`, `total_plays`, `total_songs`, `total_albums`, `is_active`, `created_at`, `updated_at`) VALUES
(14, NULL, 'jay santoki', 'jay-santoki', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 1, '2026-03-31 10:27:14', '2026-03-31 10:27:14'),
(15, 26, 'Shashwat Sachdev', 'arijit-singh', 'Indias most-streamed singer. The voice behind Tum Hi Ho, Kesariya, Channa Mereya, Phir Se and countless iconic Bollywood melodies that define a generation.', 'arijit.jpg', 'images/artists/covers/arijit_singh_cover.jpg', 'India', 'Bollywood, Romantic, Pop, Sufi', 2005, 1, 'https://arijitsingh.com', 'https://facebook.com/arijitsingh', 'https://instagram.com/arijitsingh', 'https://twitter.com/aaborned', 'https://youtube.com/@arijitsingh', 'https://open.spotify.com/artist/arijitsingh', 'https://soundcloud.com/arijitsingh', 8500000, 150000000, 2, 1, 1, '2025-01-15 00:30:00', '2026-04-16 11:54:56'),
(19, 30, 'Diljit Dosanjh', 'diljit-dosanjh', 'Global Punjabi superstar, actor and lead of Dhurandhar movie. Born To Shine, GOAT, Lover - chart-topping artist who has broken barriers worldwide with Dil-Luminati Tour.', 'diljit.jpg', 'images/artists/covers/diljit_dosanjh_cover.jpg', 'India', 'Punjabi, Bollywood, Pop, Bhangra', 2004, 1, 'https://diljitdosanjh.com', 'https://facebook.com/diljitdosanjh', 'https://instagram.com/diljitdosanjh', 'https://twitter.com/daborned', 'https://youtube.com/@diljitdosanjh', 'https://open.spotify.com/artist/diljitdosanjh', 'https://soundcloud.com/diljitdosanjh', 9500000, 180000000, 2, 1, 1, '2025-02-05 00:30:00', '2026-04-18 07:19:58'),
(22, 33, 'Jubin Nautiyal', 'jubin-nautiyal', 'Award-winning playback singer known for Raataan Lambiyan, Lut Gaye, and the emotional Aakhri Ishq from Dhurandhar. One of Indias most-streamed voices.', 'jubin_Nautiyal.jpg', 'jubin_Nautiyal.jpg', 'India', 'Bollywood, Romantic, Indie, Sufi', 2014, 1, 'https://jubinnautiyal.com', 'https://facebook.com/jubinnautiyal', 'https://instagram.com/jubinnautiyal', 'https://twitter.com/JubinNautiyal', 'https://youtube.com/@jubinnautiyal', 'https://open.spotify.com/artist/jubinnautiyal', 'https://soundcloud.com/jubinnautiyal', 5800000, 110000000, 2, 1, 1, '2025-03-01 00:30:00', '2026-04-15 09:27:58'),
(24, 35, 'Shreya Ghoshal', 'shreya-ghoshal', 'National Award-winning queen of Bollywood playback singing. Known for Deewani Mastani, Ghoomar, Sun Raha Hai Na Tu and timeless melodies spanning decades.', 'shreya_ghosal.jpg', 'images/artists/covers/shreya_ghoshal_cover.jpg', 'India', 'Bollywood, Classical, Romantic, Devotional', 2002, 1, 'https://shreyaghoshal.com', 'https://facebook.com/shreyaghoshal', 'https://instagram.com/shreyaghoshal', 'https://twitter.com/shraborned', 'https://youtube.com/@shreyaghoshal', 'https://open.spotify.com/artist/shreyaghoshal', 'https://soundcloud.com/shreyaghoshal', 6200000, 120000000, 2, 1, 1, '2025-03-10 00:30:00', '2026-04-15 09:26:49');

-- --------------------------------------------------------

--
-- Table structure for table `artist_earnings`
--

CREATE TABLE `artist_earnings` (
  `earning_id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `total_revenue` decimal(10,2) DEFAULT '0.00',
  `available_balance` decimal(10,2) DEFAULT '0.00',
  `withdrawn_amount` decimal(10,2) DEFAULT '0.00',
  `pending_amount` decimal(10,2) DEFAULT '0.00',
  `payment_method` enum('bank_transfer','paypal','stripe','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_details` text COLLATE utf8mb4_unicode_ci,
  `last_payout_date` timestamp NULL DEFAULT NULL,
  `next_payout_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `artist_withdrawals`
--

CREATE TABLE `artist_withdrawals` (
  `withdrawal_id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','failed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `payment_method` enum('bank_transfer','paypal','stripe','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `requested_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `processed_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auto_albums`
--

CREATE TABLE `auto_albums` (
  `auto_album_id` int(11) NOT NULL,
  `artist_id` int(11) NOT NULL,
  `album_title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Top Hits',
  `description` text COLLATE utf8mb4_unicode_ci,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_tracks` int(11) DEFAULT '0',
  `generated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auto_albums`
--

INSERT INTO `auto_albums` (`auto_album_id`, `artist_id`, `album_title`, `description`, `cover_image`, `total_tracks`, `generated_at`, `updated_at`) VALUES
(1, 19, 'Diljit Dosanjh – Top Hits', 'Auto-generated collection of the most played songs by Diljit Dosanjh. Updated on April 18, 2026.', 'properPatola.jpg', 1, '2026-04-18 07:05:09', '2026-04-18 07:21:19');

-- --------------------------------------------------------

--
-- Table structure for table `auto_album_songs`
--

CREATE TABLE `auto_album_songs` (
  `id` int(11) NOT NULL,
  `auto_album_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `rank_position` int(11) NOT NULL,
  `play_count` int(11) DEFAULT '0',
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auto_album_songs`
--

INSERT INTO `auto_album_songs` (`id`, `auto_album_id`, `song_id`, `rank_position`, `play_count`, `added_at`) VALUES
(4, 1, 13, 1, 2, '2026-04-18 07:21:19');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `commentable_type` enum('song','album','playlist') COLLATE utf8mb4_unicode_ci NOT NULL,
  `commentable_id` int(11) NOT NULL,
  `parent_comment_id` int(11) DEFAULT NULL,
  `comment_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_approved` tinyint(1) DEFAULT '1',
  `is_pinned` tinyint(1) DEFAULT '0',
  `likes_count` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `daily_stats`
--

CREATE TABLE `daily_stats` (
  `stat_id` int(11) NOT NULL,
  `stat_date` date NOT NULL,
  `total_users` int(11) DEFAULT '0',
  `new_users` int(11) DEFAULT '0',
  `active_users` int(11) DEFAULT '0',
  `premium_users` int(11) DEFAULT '0',
  `total_songs` int(11) DEFAULT '0',
  `new_songs` int(11) DEFAULT '0',
  `total_plays` int(11) DEFAULT '0',
  `total_downloads` int(11) DEFAULT '0',
  `revenue` decimal(10,2) DEFAULT '0.00',
  `subscriptions_revenue` decimal(10,2) DEFAULT '0.00',
  `purchases_revenue` decimal(10,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `featured_songs`
--

CREATE TABLE `featured_songs` (
  `id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `priority` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `featured_songs`
--

INSERT INTO `featured_songs` (`id`, `song_id`, `priority`, `created_at`) VALUES
(4, 6, 3, '2026-04-10 04:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `genre_id` int(11) NOT NULL,
  `genre_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `genre_slug` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `display_order` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`genre_id`, `genre_name`, `genre_slug`, `description`, `icon`, `color`, `is_active`, `display_order`, `created_at`) VALUES
(1, 'Pop', 'pop', NULL, 'fa-star', '#FF69B4', 1, 1, '2026-03-26 12:32:32'),
(2, 'Rock', 'rock', NULL, 'fa-guitar', '#8B0000', 1, 2, '2026-03-26 12:32:32'),
(3, 'Hip Hop', 'hip-hop', NULL, 'fa-microphone', '#FFD700', 1, 3, '2026-03-26 12:32:32'),
(4, 'Electronic', 'electronic', NULL, 'fa-bolt', '#00BFFF', 1, 4, '2026-03-26 12:32:32'),
(5, 'Jazz', 'jazz', NULL, 'fa-saxophone', '#DAA520', 1, 5, '2026-03-26 12:32:32'),
(6, 'Classical', 'classical', NULL, 'fa-music', '#8B4513', 1, 6, '2026-03-26 12:32:32'),
(7, 'Country', 'country', NULL, 'fa-hat-cowboy', '#B8860B', 1, 7, '2026-03-26 12:32:32'),
(8, 'R&B', 'rnb', NULL, 'fa-heart', '#DC143C', 1, 8, '2026-03-26 12:32:32'),
(9, 'Indie', 'indie', NULL, 'fa-compact-disc', '#9370DB', 1, 9, '2026-03-26 12:32:32'),
(10, 'Reggae', 'reggae', NULL, 'fa-leaf', '#228B22', 1, 10, '2026-03-26 12:32:32');

-- --------------------------------------------------------

--
-- Table structure for table `new_releases`
--

CREATE TABLE `new_releases` (
  `id` int(11) NOT NULL,
  `album_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `new_releases`
--

INSERT INTO `new_releases` (`id`, `album_id`, `created_at`) VALUES
(4, 21, '2025-12-03 00:30:00'),
(6, 24, '2026-03-15 00:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `notification_type` enum('info','success','warning','error') COLLATE utf8mb4_unicode_ci DEFAULT 'info',
  `action_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action_text` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci DEFAULT 'USD',
  `payment_method` enum('credit_card','paypal','stripe','bank_transfer','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('pending','completed','failed','refunded') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `payment_type` enum('subscription','song_purchase','album_purchase','tip') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `gateway` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_response` text COLLATE utf8mb4_unicode_ci,
  `payment_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `refund_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `permission_id` int(11) NOT NULL,
  `permission_name` varchar(100) NOT NULL,
  `permission_slug` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`permission_id`, `permission_name`, `permission_slug`, `description`, `created_at`) VALUES
(1, 'Upload Music', 'music.upload', NULL, '2026-03-26 12:32:32'),
(2, 'Manage Songs', 'music.manage', NULL, '2026-03-26 12:32:32'),
(3, 'View Analytics', 'analytics.view', NULL, '2026-03-26 12:32:32'),
(4, 'Manage Users', 'users.manage', NULL, '2026-03-26 12:32:32'),
(5, 'Payout Access', 'financial.payout', NULL, '2026-03-26 12:32:32'),
(6, 'Global Settings', 'admin.settings', NULL, '2026-03-26 12:32:32');

-- --------------------------------------------------------

--
-- Table structure for table `playlists`
--

CREATE TABLE `playlists` (
  `playlist_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `playlist_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `playlist_slug` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `playlist_type` enum('user','admin','featured','trending','mood','genre') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mood` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visibility` enum('public','private','unlisted') COLLATE utf8mb4_unicode_ci DEFAULT 'public',
  `is_collaborative` int(1) DEFAULT '0',
  `is_featured` tinyint(1) DEFAULT '0',
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_songs` int(11) DEFAULT '0',
  `total_duration` int(11) DEFAULT '0',
  `total_plays` int(11) DEFAULT '0',
  `total_likes` int(11) DEFAULT '0',
  `total_followers` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `playlists`
--

INSERT INTO `playlists` (`playlist_id`, `user_id`, `playlist_name`, `playlist_slug`, `description`, `cover_image`, `icon`, `playlist_type`, `category`, `mood`, `visibility`, `is_collaborative`, `is_featured`, `tags`, `total_songs`, `total_duration`, `total_plays`, `total_likes`, `total_followers`, `created_at`, `updated_at`) VALUES
(19, 2, 'summer vibes', 'summer-vibes-1776245805514', '', NULL, NULL, 'user', NULL, NULL, 'public', 0, 0, NULL, 0, 0, 0, 0, 0, '2026-04-15 09:36:45', '2026-04-15 09:36:45'),
(21, 2, 'gym', 'gym-1776344419312', '', 'images/playlist_cover_image/1776344419306-521374542.jpg', NULL, 'user', NULL, NULL, 'private', 0, 0, NULL, 2, 161, 1, 1, 0, '2026-04-16 13:00:19', '2026-04-16 13:19:44'),
(24, 30, 'ssff', 'ssff-1776505305814', 'sdffs', 'images/playlist_cover_image/1776505305810-112272542.jpg', NULL, 'user', NULL, NULL, 'public', 0, 0, NULL, 0, 0, 0, 0, 0, '2026-04-18 09:41:45', '2026-04-18 09:41:45');

-- --------------------------------------------------------

--
-- Table structure for table `playlist_songs`
--

CREATE TABLE `playlist_songs` (
  `playlist_song_id` int(11) NOT NULL,
  `playlist_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `position` int(11) NOT NULL,
  `added_by` int(11) DEFAULT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `playlist_songs`
--

INSERT INTO `playlist_songs` (`playlist_song_id`, `playlist_id`, `song_id`, `position`, `added_by`, `added_at`) VALUES
(1, 21, 13, 1, 2, '2026-04-16 13:00:41');

-- --------------------------------------------------------

--
-- Table structure for table `play_history`
--

CREATE TABLE `play_history` (
  `play_id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `song_id` int(11) NOT NULL,
  `played_duration` int(11) DEFAULT NULL,
  `total_duration` int(11) DEFAULT NULL,
  `completion_rate` decimal(5,2) DEFAULT NULL,
  `source` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` int(11) DEFAULT NULL,
  `device_type` enum('web','mobile','desktop','tablet') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `counted_for_revenue` tinyint(1) DEFAULT '0',
  `played_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `play_history`
--

INSERT INTO `play_history` (`play_id`, `user_id`, `song_id`, `played_duration`, `total_duration`, `completion_rate`, `source`, `source_id`, `device_type`, `counted_for_revenue`, `played_at`) VALUES
(4, 2, 13, 5, NULL, NULL, 'IP:::1', NULL, 'web', 0, '2026-04-16 12:37:40'),
(6, 2, 13, 5, NULL, NULL, 'IP:::1', NULL, 'web', 0, '2026-04-16 12:49:03');

-- --------------------------------------------------------

--
-- Table structure for table `reported_content`
--

CREATE TABLE `reported_content` (
  `report_id` int(11) NOT NULL,
  `reporter_id` int(11) NOT NULL,
  `content_type` enum('song','album','playlist','comment','review','user') COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_id` int(11) NOT NULL,
  `reason` enum('spam','inappropriate','copyright','harassment','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','reviewing','resolved','dismissed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `reviewed_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `resolved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reviewable_type` enum('song','album','artist') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviewable_id` int(11) NOT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `review_text` text COLLATE utf8mb4_unicode_ci,
  `is_approved` tinyint(1) DEFAULT '1',
  `is_featured` tinyint(1) DEFAULT '0',
  `helpful_count` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role` enum('listener','artist','admin') NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role`, `permission_id`) VALUES
('artist', 1),
('admin', 1),
('admin', 2),
('artist', 3),
('admin', 3),
('admin', 4),
('artist', 5),
('admin', 5),
('admin', 6);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `refresh_token` varchar(255) DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `user_agent` text,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `refresh_token`, `ip_address`, `user_agent`, `is_active`, `created_at`) VALUES
(13, 2, 'ed928307953452d0ee7904cb6e0e238b2b292ef29ca065fee396424f85da4cfa', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-27 12:30:41'),
(14, 2, '1d6511d0eefae778e9ff3fed43c614330c52c6fd4e294ea1bc01d8e40d85c68e', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 02:15:45'),
(15, 2, '449c1f35108c87b7193bc29cbdacf913f390cb1a965158066165acb9f568fb1e', '::1', 'PostmanRuntime/7.51.1', 0, '2026-03-28 02:49:17'),
(16, 2, 'd4add5e19b9f41ed77372afbaae07c53f9dff17e47ecc97fea9c3adbcdf7c071', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 02:59:20'),
(17, 2, '38a4017a5dffaf8d9f7bdc56ea848c86562667c970333e71d0a2225eeffb8549', '::1', 'PostmanRuntime/7.51.1', 0, '2026-03-28 03:26:53'),
(18, 2, '35a93f435128e476bc1e5f30086557a2b2ed39bd28316d5e6f693dd2b951f3c0', '::1', 'PostmanRuntime/7.51.1', 0, '2026-03-28 04:01:18'),
(19, 2, '01bd2fd9003f7c6b8a64336a78a087aa1949a73f4623ea91128312da17d561b6', '::1', 'PostmanRuntime/7.51.1', 0, '2026-03-28 04:01:37'),
(20, 2, '03c2f9905098e8d55577f761975f71b06599f0a19150cceb49c99f4f34132b87', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 04:02:59'),
(21, 2, '176584b787e213f93605e7082c89f1be34b09b3237ea9de1c41e8c6ba08e864c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 08:06:06'),
(22, 2, 'bf008a603149830669dea49d7e5e4ece323ae542e017d40e0bff3d523ec0623f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 08:40:09'),
(23, 2, '3595d3408af70f77c2b7c7e644afee27a00b27399013867ba735676bade86d21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 11:03:23'),
(24, 2, 'e1770af542f1a1eb9abbd5db3a8abbbf059632c34ce2657fd086ad2367f7544d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 13:33:00'),
(25, 2, '931934c907dff14b8ad1c7f9f0299b0b7f402dd74f3ba38d4bcfad0c01c920b6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 14:12:46'),
(26, 2, 'dae554f25aaa6e61ad84bd3acf415713881d5b78a0a3dacba8db3656bf7fd4d1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-28 14:48:54'),
(27, 2, '2231225e1b01e922bd9f1159e5b10ac18a7850898d7af0e472c522b3fc0201b8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 02:15:26'),
(28, 2, '84c5e275ca0292e87261dee34fa20bf501f803b32998705c65b43cb04ba04a87', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 02:53:01'),
(29, 2, '46f87a6aa748189483d08359e672bb07ef6ef8c725187c8514ccb27e8f67aab3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:25:12'),
(30, 2, 'f4968b11a82f4980b08ee19e0b1824c51cdf5fb5365f015d63a21cd2ff188a98', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:48:06'),
(31, 2, '52f2c3f9d3eb4ee900bfbcc0078132e9cc9b05cd966ee989bc413e8acca38d61', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:49:00'),
(32, 2, '2f02f7b4b596fa6abc638786b3e612710029df25bacd282d4feafb3591332d37', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:49:53'),
(33, 2, '2141397196a10f7e7f53b2062a969b7f9a23e2ed51a164246989382c00981d9a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:50:20'),
(34, 2, '388d9884fa7959ea8692d2a9870f125b3086337a9df0a64bea4c9fc9ac7ad480', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:51:02'),
(35, 2, 'a428bd2941e2c76b74ac7a3533fa6f3a499e53fecd728d88db336cd526dd2440', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:51:38'),
(36, 2, 'd77bcf65ecab831c2379bf72e45f31108c37af860a139b9199dbdb2214329be0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:54:55'),
(37, 2, '6c145a47392850eb673e4e5bb0dc47ddb6458237072782883edb3b81a818e911', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 03:56:18'),
(38, 2, '3e80cadfca07e9bd08545cdfd6c4d4a5101f2731215c1bc2e2095693cf513792', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 04:16:38'),
(39, 2, '62d8aeac06307f9c875ee02a7d793f84a4c0657402c8bd2d77ac3603d6c907e5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 04:25:52'),
(40, 2, '24520c3fa275cd67c4142580bc927d14148f0d806843ebf84db9c76fa9c57c6a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 05:15:56'),
(41, 2, '7f20bbd2346974a4228fa5a734c27d2b3676f31f5e7922797564a585462e3b55', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 05:32:10'),
(42, 2, '442a5f58153f61595605bac2ecfa594109db1b1f98e9001c367faf4238487501', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 07:35:34'),
(43, 2, '12e6f506c75f3f8dbab4dfec66bd8853840a144fa8c9c6705a35fccdcd5d79e1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 08:15:49'),
(44, 2, '2a479d4c76e77c218b62ed75e3f5d71aa5262f90c8c59a49f794650821dde1b3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 08:16:22'),
(45, 2, '9476433f8a954cfc770f3d201804f6ed02a5b43e6ba13bb1c199c0c7ba7e3d19', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 08:36:44'),
(46, 2, 'd47483577b959ee5cf5c5a2bf09f79e9ea96d386080a68601d2cb28af64ab40c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 10:34:05'),
(47, 2, '2f6bc7563a951047e0562bde8b500c186be05593d753866296a58799c6e34606', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 10:51:26'),
(48, 2, '3a53accb7f6e72899ecdc4bdf144ca73aa41f92be3a8379de7c5ba8fa2544ef0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 11:20:32'),
(49, 2, '4a1b53f4572df1b5bf1ed5496d932c0d49612cc8a9b2616ec2c692014a1febee', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 11:35:53'),
(50, 2, '1b986f90ec1779e5a2891fcb04e35cd41fe21905c64dccf1d790ab0e1516e81d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 11:36:09'),
(51, 2, '3a1877f509621960fa02eb62ceea67c8738a4109fcc8f059fc7c99a4bf4ed314', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 11:39:09'),
(52, 2, '78238fb290a06485ef3de2351c4074226750024595b0c361b67e6f359ab3a16b', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 11:44:19'),
(53, 2, 'ca4f31223b1301312adbb319554e75e55e1e0bddfcb57701f3bdf81dc56b8eaa', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 12:06:40'),
(54, 2, 'bb82bfb1cbabde939949f5be56d6e93e095ebd0f51b677763f388ee44f45c9a2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 12:22:04'),
(55, 2, 'f024cb207313b4aaaff4580d301db39198707685cfbee9919ea0ca93b3223fec', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 12:43:33'),
(56, 2, 'b66cfd369dcacf8d4c4a45c3b3a3492c485204e39766a1b3bd807fe4f366e36c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 12:58:01'),
(57, 2, 'c05c2f4855059ce6966470a642f2dcfd74a48dc6e92d5d0db46c7989ae4a1c5c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 13:21:07'),
(58, 2, '8efd2962aed20db1c816f25914b5eaba91bd8187c6dfe0021f335c7b970419ce', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 13:36:51'),
(59, 2, 'e32ac1fb16207786389bac5a34af5cb876a26f875d61ec6b1823735ae9f719b6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 13:52:40'),
(60, 2, '8b280d3b727ae5d9a98f3f9acbc8bce563f79c2b42625187171e9fe32a8b195f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-29 14:11:28'),
(61, 2, 'aeae160d0e9af2757b7c318604ce12eb8b12dc48e2c193648fba9ee213e1155d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 08:38:31'),
(62, 2, '473a54754a3afc528619412371a629fe1d52479ca019a7874bf5aaa48c464f52', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:05:29'),
(63, 2, 'cbeecb62c03896550a5c9cee0235d5bb371af2fe7b322ac78a966c5f920b862d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:06:29'),
(64, 2, '74ecadc93bb6891233cffd7ff1e1bca028b95ff3e015b7a49b6609bfef5b95fb', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:21:09'),
(65, 2, '92f5c31e81fed7522d36d376c8b0f76d907b3a6b9a44dca9ce41a24560128706', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:21:32'),
(66, 2, '13b46183008adacd17ddc2d3407ecbac5d4f3b17e7d6e949a3255662f2e640a1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:22:14'),
(67, 2, '1dc5fe1e87f6fc9e081f13ab4efffc7aca4a0267602001dba61786c3330e1bbb', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:23:48'),
(68, 2, 'a2b8d1ddc440c6c975fd280c9d4fcfcb97ca795a878a1aca8e352d8c93db2f33', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:27:32'),
(69, 2, '96a2744001609daacd9000b0e5227d0bb3aef9624103c1b732629a8e5b4dddc6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:34:05'),
(70, 2, '3272dcb2eeebf3699734275ded57746db8e01174dd0e62907495e1575fcf3c8d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:35:46'),
(71, 2, '8fccd8773a5619b485abe979575a9680d2982e9f0df3b232aaacb09fe115b36a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:37:11'),
(72, 2, '823cda6824d992e5faaaa73d82c8107097b81dc7de0c582a14e5f98f67f3aefc', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:40:33'),
(73, 2, 'cc42e5c74fb94a6d0e1b717594225fdd6e2690ba7dafda8ab228a599f12e7fdc', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:42:58'),
(74, 2, '0b583f6d0861db573b9e6408cbe3fed4db991287bd81505c0d0bd09aaaf254d2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:49:42'),
(75, 2, 'f87ec55f5a6177ee94ac249dbde0d319ffcbb4c6d87e93af6114e69593bdf636', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:51:36'),
(76, 2, '22eb911ef4bf3d2ddb5d7803f1019500179e5bd529ed0f49d75a5dab18368adf', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:53:23'),
(77, 2, '24ec3614d6623b291214955eff2c0f61c250bf73742b1da8fa4d32d0e559378d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:54:23'),
(78, 2, '12bdbf48c1242bed393b3d8408fcb2dd2bd7b96f68d9408cbdfa10b2284d39ce', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 09:55:10'),
(79, 2, '5d2a119a3f09a274cb381f1c7fdda2655b017e831566aabbdd70f0bef6a942af', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:08:31'),
(80, 2, 'ef73483b08d9d9c69cfaeff44e7dedf8905721928673a376b670ed6b74dbb823', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:14:02'),
(81, 2, '13b107b7eb25dbd419d917ef59e0c831e77c2f7ed17c1ce9ed345f97e79da391', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:17:00'),
(82, 2, 'dc065f81987937b07f62fb0a049a3cd389920f3b0e592b0e25a114013986408c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:17:43'),
(83, 2, '3c2cb8b5dc311a362d0b5a3554458d19a141f557b6a53aafbcee8cf4875262bb', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:18:43'),
(84, 2, '1df7eb2f7f59952c906026b5667cec46e25e83295bad56364d56ce577661d512', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:19:24'),
(85, 2, 'b7c6fd8044db6e57543b32d96db8afc1fc5c0f72910e0276bd6fbea0b397cca5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:20:35'),
(86, 2, '2a9cdd6ab2a2f06df9dfd2f85928f34fbb174fde3152285e9d8d70ee79233188', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:24:36'),
(87, 2, '5d6a02085fdff398c8319d4649fdcab72052c331fbbe494e43bb2a5fef251cba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 10:27:21'),
(88, 2, '82b51cdb25c1a3a35ea93d96b602ac1820ddd90012bfa31920461d980ff6a08c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:42:08'),
(89, 2, '4ceaefdcccd9ef294a2c2ffd9454cda895b9e3cc254406ee0862690cdd12bd7f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:43:00'),
(90, 2, 'eec100d63750bae9ab5f445f62a1927a317ff07a261261bd021358cd6c67bc02', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:45:03'),
(91, 2, '5ce36988e7edad089518e4941dedd84742b7976b168832cad2803d27e81623f8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:47:19'),
(92, 2, 'dcb3b0adbdeb9c10062116ce23a3e4b24c2a62014d64acc8a67eea6a126c4e07', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:47:30'),
(93, 2, 'bba075a12ffb3b38da233fd0b5d7a873164d00e18898686d7b9ed8fa3c5bca51', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:50:00'),
(94, 2, '89703830ad8cd32105e53380ad727c8bfe595e5ed5ca885165f6418f524d6e76', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:50:12'),
(95, 2, 'ab563ccf99c94dd9e1f691639d7039ab4801e0a642f7a0ca62bcd34f02941f59', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:50:39'),
(96, 2, '262f21ad477e17acbdb4878826933f8455adef01789544e230407b53a83b08ae', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 13:51:59'),
(97, 2, 'bccd39adb1282cbbd83b7721d2ea6c1610956f3fd3bd34f38f3136e8b46484c5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 15:08:32'),
(98, 2, '790335a0ea22274cb33aee8d543dc5f0d16e38f969658d4e36551a18475f58f2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 15:24:29'),
(99, 2, '8e75a7d8a8a1e382590596e1edce0eb4ad8571a1663a4290883fa4a911bb2790', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 16:12:27'),
(100, 2, '186bc49238a25ee3b3749f497fe5afed11acc732587c2205591846e930b123b1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 16:36:19'),
(101, 2, '8ed1b146950bcc3dd345f61228454685a54481708c1a423532385f0e0c346b2e', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 16:51:51'),
(102, 2, '8f8114807feb0a40a37233874d854519881f5d92ce6b06af37a98d7f3c1c4a5f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 17:09:25'),
(103, 2, '59476139458a3a5bb17bcca6d85edd2fbf987ad00dc646308c3cb357662c2fff', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 17:32:37'),
(104, 2, '09d91ef34a3e0a5fa3c7f6547fe3da0555e9834f61aa1fea4f1390f375a335aa', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-30 18:28:31'),
(105, 2, 'dae8f58db51ae3c0cfbcade1bff25a1dd185b63d1e266ab75799f8aa33236f3c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 09:53:52'),
(106, 2, '3122b888ffbe22c6bf5cb544622826c48aa00881028ff27df09123a789728236', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 09:55:36'),
(107, 2, 'e5467361eb30e68a13777b29fcfdbb8d19f6cdb5b41c33536fb415e292cd7a05', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 09:55:54'),
(108, 2, '77e6fa71f90321ee5e980c95118b33a5544be6b8b46e24b7c56aa00c42077213', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 09:56:50'),
(109, 22, '48dd3e9dcb2e27007c6637164e8bc155a575865abd10f81ac4d217d18f598f68', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 10:06:51'),
(110, 22, '785e32bd5a986a9a98031bf4853ee04544df627f85d2f459e65627411abd3c01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 1, '2026-03-31 10:07:25'),
(111, 2, '40b61fef1f71279dbae41f079f8857b294e59ad4a83cb2c30797d545561669b4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 10:08:03'),
(112, 2, 'bee871b2f9a312054568533155d4f8f6e3482d81b044ef1eaaf2bdd0ca824383', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 10:23:22'),
(113, 2, 'b70c65a9e9b2a328f7d94adf06189c48baf9f47609bddc1d75b248643c821c44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 15:24:52'),
(114, 2, '47e76c9ccf9e3c876f474e2887df67fd8ad2925172f211d800310beace8ea5dd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 15:25:53'),
(115, 2, 'bd26473a551e97289254e2451359072ffb0e8be4a23ab36c5f5308d691af2815', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 15:27:30'),
(116, 2, '588656956a3b2d5a01980ea68eec2e7365455d2ad66c8ca7538d95dce6e9cb02', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 16:33:52'),
(117, 2, '848e013d72ec70b16cff822154a3522da1a21b541efd5e83db031aa7e2637da9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 16:38:52'),
(118, 2, 'd953e2d3f90e1a65a615c0d856624fff420bf75b6da5a68088a51d130f9eeec4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 16:40:35'),
(119, 24, '97646fe5e52340cd302ff449bc0dace8165a2d702b10354cc98d0c36d570061a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:21:26'),
(120, 24, 'e31b0951ec986848b53366ea4ae0b4b147dab650c09a372bd27f5ba323df7334', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:21:47'),
(121, 24, '6fd0f87b36653cc2dff9971d0838d955938ea51e2f5517d4d6290b800cecff89', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:23:10'),
(122, 24, 'f6c88cf9f20c17d48acd371166ec4235d8ebc1e694bcecfc4bc6eaa6f752faca', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:23:35'),
(123, 24, '7dce2da4c4039e76b6728cb4a1cc3e65b39ad45c1763c00ff4eef293ee81da85', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:25:29'),
(124, 2, '070836dc49961d928a7724f28bad8836d88a7011d03c3c4cafe84121ef3527f8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:35:03'),
(125, 24, 'd6c9049767858630318d70ebf2ec0e96bcc47f8f540e20296e7a793a57653cea', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:35:26'),
(126, 24, '797c8919e6c683517d6624b83cffbd7ce900f6452d67f151d2b6d6898f7dbfd8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:35:47'),
(127, 24, '9f02da039551bcdf45e568ccc1aa47a77da69c46e1296efd7951eab917e9f787', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:36:40'),
(128, 24, 'a2cb89d69c2b52f2f6ffb0744eb4829fe37dcd09ec57e28dd9ba703cd92df11a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:38:35'),
(129, 24, '23affd5774f6926cac35914f1b2eb305da9935b6ca8b4fad96758314f33c045d', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-03-31 17:39:06'),
(130, 24, '8f64c08ff865356cb9591983bdeb6ea827212a53d030e338a1388c13efdf9b32', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 1, '2026-03-31 17:40:43'),
(131, 2, 'd2e5797bba93177316b0d7e1641346b92de40a551f7d427509fdbe0978e21533', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-04-11 09:43:07'),
(132, 2, '6dcddf2972f85d19754b4bcf7f6cadf3751d664f866384a6731de16534b57e4f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-04-11 09:44:01'),
(133, 2, '55fbc2b729d485ed6833b5e3683590cf34e514325767335b48cc888d28656b62', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-04-11 09:46:26'),
(134, 2, '6eb9533e6b7d5d5d6f8320fda210d1101ce37e4d92405fd558fdfaf41671245a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-04-11 12:24:28'),
(135, 2, '4ec66b43036aa35e8aad1fd5d7078c9b9bc931f07b0e52bdc0c32fdc3dac6e16', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-04-11 12:25:54'),
(136, 2, 'ca603e82b9b2fe085461322d52cda8345f91e3fdf55e6effd6e432528082bc3c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 0, '2026-04-12 08:04:02'),
(137, 2, 'dc0fcb89ddc052e61a026611e255d7d58eaa93839a058ac756ddc76b111ff681', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-15 06:11:59'),
(138, 2, '0461915bd3bf438fed4ec84b099bb95740d2d925b09e695ea4b22075b8f3e588', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-15 06:15:03'),
(139, 2, '597fc6aa2cee987708b5ad0451c3adaaf0d9452f973b7b1982ec8e8fd196959c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-15 06:16:37'),
(140, 2, '1c55da3ee598de3974446ef83a9cfe465f1256409dfaa5bb836bba50bb0e9cfc', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-15 07:42:06'),
(141, 2, '7cfe502036cfc497fe3baaa6cdf68f28900f41c9971c7f6e61484430da69d70c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-15 07:44:02'),
(142, 2, 'af9d1615239d287d1a3a55963206e559f603b78d702e61582646b69b367c607e', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-15 08:17:00'),
(143, 2, '3bd4d55e29f9ee58af0306677b0b1c208e62a8c7befb872fe70b4ab253bc6921', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-15 08:44:39'),
(144, 2, '50966dd16d89eaedce5245eb76f02f175c0ff729f0ff29ca87038f110e80b99c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-15 08:46:38'),
(145, 2, '5a9648163a3d5cc8e310e598ad5fd091e9c6ca1003cb554d8ae7616b67b6c5b0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-16 10:10:36'),
(146, 2, '91f932b841b200db2cf3af9b0938af7c3ab5e262ae69d4e1a242889b539de155', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 06:51:50'),
(147, 2, 'c1bc4ef35dedf7b7f45f5389d7f807f9f836ee5eed1dea7fbdc5cdd117284343', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 06:54:06'),
(148, 30, 'cf2a02868f6d52e83d320fb24d3a9575dc6adb177d51ca81b42f3e998e5980ab', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 07:04:52'),
(149, 2, '0651efd041211ab78b2bda7a9f2aba9d37b52c4a32ef6609df659f23d629df16', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 09:44:09'),
(150, 2, '70434bc1484347d3e9db0e1b023609b6d740e0c5d1dee9f0435179076499da3f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 10:24:16'),
(151, 2, 'd5a5593c89b9cf879d0d10b8e661c74eaff99861654d8f40de487c46b3088d6a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 10:33:05'),
(152, 2, '3874a0124e225021f4500bc3c6d13bba3cce7c1ce595507d9845b5e11cb44ceb', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 11:59:56'),
(153, 2, '355dc097bfb0a544e0ed2f72682a77555e897ecd004acb2271d3eef069ef0363', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-18 12:02:48'),
(154, 2, '7c2bf61902d616c656ab45c282f734428326ed66e82205cc67b92c301f677ce9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, '2026-04-19 16:31:02'),
(155, 2, 'c9c49e3afdb07bb0347f5221072b2965a25d92c8c6287847a238fffde7fe36e0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 1, '2026-04-19 17:17:44');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `setting_id` int(11) NOT NULL,
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  `setting_type` enum('string','number','boolean','json') COLLATE utf8mb4_unicode_ci DEFAULT 'string',
  `description` text COLLATE utf8mb4_unicode_ci,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`setting_id`, `setting_key`, `setting_value`, `setting_type`, `description`, `updated_at`) VALUES
(1, 'site_name', 'SoundSphere', 'string', 'Website name', '2026-03-26 12:32:32'),
(2, 'site_tagline', 'Your Music, Your Vibe', 'string', 'Website tagline', '2026-03-26 12:32:32'),
(3, 'enable_registration', 'true', 'boolean', 'Allow new user registration', '2026-03-26 12:32:32'),
(4, 'require_email_verification', 'true', 'boolean', 'Require email verification for new users', '2026-03-26 12:32:32'),
(5, 'default_subscription_plan', 'free', 'string', 'Default subscription plan for new users', '2026-03-26 12:32:32'),
(6, 'max_upload_size', '52428800', 'number', 'Maximum file upload size in bytes (50MB)', '2026-03-26 12:32:32'),
(7, 'allowed_audio_formats', 'mp3,wav,flac,m4a', 'string', 'Allowed audio file formats', '2026-03-26 12:32:32'),
(8, 'allowed_image_formats', 'jpg,jpeg,png,webp', 'string', 'Allowed image file formats', '2026-03-26 12:32:32'),
(9, 'plays_per_revenue', '1000', 'number', 'Number of plays required for revenue count', '2026-03-26 12:32:32'),
(10, 'revenue_per_play', '0.004', 'number', 'Revenue per play in USD', '2026-03-26 12:32:32');

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `song_id` int(11) NOT NULL,
  `album_id` int(11) DEFAULT NULL,
  `artist_id` int(11) NOT NULL,
  `song_title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `song_slug` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `track_number` int(11) DEFAULT NULL,
  `audio_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lyrics_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lyrics` text COLLATE utf8mb4_unicode_ci,
  `genre` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mood` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `language` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'English',
  `release_year` year(4) DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `composer` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `producer` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published','scheduled','archived') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `visibility` enum('public','private','unlisted') COLLATE utf8mb4_unicode_ci DEFAULT 'public',
  `is_featured` tinyint(1) DEFAULT '0',
  `is_explicit` tinyint(1) DEFAULT '0',
  `price_type` enum('free','premium','purchase') COLLATE utf8mb4_unicode_ci DEFAULT 'free',
  `price` decimal(10,2) DEFAULT '0.00',
  `total_plays` bigint(11) DEFAULT '0',
  `total_downloads` bigint(11) DEFAULT '0',
  `total_likes` bigint(11) DEFAULT '0',
  `total_shares` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `published_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `songs`
--

INSERT INTO `songs` (`song_id`, `album_id`, `artist_id`, `song_title`, `song_slug`, `duration`, `track_number`, `audio_file`, `cover_image`, `lyrics_file`, `lyrics`, `genre`, `mood`, `language`, `release_year`, `description`, `tags`, `composer`, `producer`, `status`, `visibility`, `is_featured`, `is_explicit`, `price_type`, `price`, `total_plays`, `total_downloads`, `total_likes`, `total_shares`, `created_at`, `updated_at`, `published_at`) VALUES
(6, NULL, 15, 'DEEWANIYAT Title Track', 'DEEWANIYAT Title Track', 257, 1, 'Deewaniyat.mp3', 'deewaniyat_cover.jpg', 'Deewaniyat.lrc', 'Deewaniyat.lrc', 'Romantic', 'Emotional', 'Hindi', 2025, 'Soulful romantic ballad from Dhurandhar by Arijit Singh with Armaan Khan and Shashwat Sachdev. One of the biggest emotional hits of 2025-2026.', 'gehra hua, dhurandhar, arijit singh, romantic, emotional, soulful, 2025', 'Shashwat Sachdev', 'Shashwat Sachdev', 'published', 'public', 1, 0, 'free', '0.00', 35200000, 1100000, 4500001, 1800000, '2025-12-20 00:30:00', '2026-04-20 13:50:48', '2025-12-20 00:30:00'),
(11, NULL, 22, 'Humnava Mere', 'humnava-mere', 330, 1, 'Humnava Mere.mp3', 'humnava.jpg', 'humnava_mere.lrc', 'humnava-mere-1776617753181.lrc', 'Indian Pop, Romantic Sad Ballad', 'deeply melancholic, romantic mood', 'Hindi', 2018, '\"Humnava Mere\" is a soulful Hindi romantic ballad that tells a poignant story of unrequited love and longing. Released in 2018 under the T-Series label, the song has become one of Jubin Nautiyal\'s most iconic tracks, surpassing over 1 billion views on YouTube', '#HumnavaMere,#JubinNautiyal,#SadSongs,#BollywoodSongs', 'ocky – Shiv', 'Aditya Dev', 'published', 'public', 0, 0, 'free', '0.00', 150000000, 100000, 2000001, 0, '2026-04-16 12:24:22', '2026-04-19 17:38:27', '2026-04-16 12:24:22'),
(13, NULL, 19, ' Proper Patola (feat. Badshah)', 'proper-patola', 163, 1, 'ProperPatola.mp3', 'properPatola.jpg', 'proper-patola.lrc', '', 'R&B / Urban Punjabi', 'High-energy, Swag, Party', 'English', 2013, ' A trendsetting Punjabi track that blends urban R&B sounds with charismatic Punjabi lyrics. It was later recreated for the Bollywood film Namaste England in 2018.', '#Diljit Dosanjh, #Badshah, #Punjabi Swag, #Party Anthem, #Urban Punjabi', 'Badshah', ' Sony Music India', 'published', 'public', 0, 0, 'free', '0.00', 25000002, 150000, 200002, 0, '2026-04-16 12:33:53', '2026-04-19 17:33:45', NULL),
(14, NULL, 15, 'Ishq Jalakar', 'ishq jalakar', 250, 1, 'Ishq Jalakar.mp3', 'ishaq_jalakar_cover.jpg', 'Ishq Jalakar.lrc', 'Ishq Jalakar.lrc', 'Fusion (Qawwali-Rock / Bollywood)', 'Soulful, Intense, Powerful, and Energetic', 'Hindi', 2025, 'The song \"Ishq Jalakar - Karvaan\" is a high-octane track from the 2025 spy action thriller Dhurandhar. It is a modern, explosive reimagining of the classic qawwali \"Na To Karwan Ki Talash Hai\" from the 1960 film Barsaat Ki Raat.Here are the details you requested:Song OverviewGenre: Fusion (Qawwali-Rock / Bollywood)Mood: Soulful, Intense, Powerful, and EnergeticRelease Year: 2025 (Official release: November 25, 2025)Producer: Jyoti Deshpande, Aditya Dhar, and Lokesh Dhar (B62 Studios / Jio Studios)Composer: Shashwat Sachdev (Original melody by Roshan)Singers: Shashwat Sachdev, Shahzad Ali, Subhadeep Das Chowdhury, and Armaan KhanLyrics: Irshad Kamil (with original verses by Sahir Ludhianvi)DescriptionThe song blends traditional Sufi qawwali elements with aggressive modern rock instrumentation, including heavy electric guitars and powerful drums. It serves as a thematic backdrop for the film\'s intense narrative, featuring lead actor Ranveer Singh. The lyrics evoke themes of resilience, heartbreak, and a \"burn it all down\" attitude toward love and obstacles.', '#IshqJalakar #Dhurandhar #RanveerSingh #ShashwatSachdev #BollywoodRock #Karvaan #SaregamaMusic #ActionThriller', 'Shashwat Sachdev', 'Jyoti Deshpande, Aditya Dhar, and Lokesh Dhar', 'published', 'public', 0, 0, 'free', '0.00', 150000000, 2500000, 5000000, 100000, '2026-04-20 13:23:23', '2026-04-20 13:26:22', NULL),
(16, NULL, 24, 'Dangal', 'Dangal', 307, 1, 'Dangal - Title Track.mp3', 'dangal.jpg', 'Dangal.lrc', 'dangal-1776692565203.lrc', 'Genre: Folk-Rock / Motivational', 'Inspiring, Energetic, Intense, and Empowering', 'Hindi', 2016, 'The title track of the 2016 sports biopic Dangal is one of the most iconic motivational anthems in Indian cinema. It features the powerful vocals of Daler Mehndi and celebrates the grit and spirit of wrestling.Here are the details for the Dangal Title Track:Song OverviewGenre: Folk-Rock / MotivationalMood: Inspiring, Energetic, Intense, and EmpoweringRelease Year: 2016 (Released officially on December 14, 2016)Producer: Aamir Khan, Kiran Rao, and Siddharth Roy Kapur (Aamir Khan Productions / Walt Disney Pictures India)Composer: PritamSinger: Daler MehndiLyricist: Amitabh BhattacharyaDescriptionThe song is characterized by its heavy use of earthy, rustic Haryanvi sounds blended with modern rock beats and strong percussion. It serves as the backbone of the film, capturing the grueling training process and the mental toughness required for wrestling. Daler Mehndi’s high-pitched, resonant voice adds a layer of raw power that has made it a staple in sports and workout playlists.', '#Dangal #AamirKhan #DalerMehndi #Pritam #MotivationalSong #BollywoodAnthem #Wrestling #HaryanviVibe #ZeeMusicCompany', 'Pritam', 'Aamir Khan, Kiran Rao, and Siddharth Roy Kapur', 'published', 'public', 0, 0, 'free', '0.00', 800000000, 1200000, 600001, 0, '2026-04-20 13:34:50', '2026-04-20 13:42:45', NULL),
(18, NULL, 15, 'Gehra hua', 'Gehra hua', 362, 1, 'Gehra hua.mp3', 'Gehra hua.jpg', 'Gehra hua.lrc', 'Gehra hua.lrc', 'Romantic Ballad / Sufi-Pop', 'Soothing, Deeply Emotional, and Melancholic', 'Hindi', 2025, '\"Gehra Hua\" (translated as Deepened) is a 6-minute epic that explores the profound intensity of love amidst chaos. The song is known for its intricate vocal modulations by Arijit Singh and a unique blend of traditional instruments like the Sarangi and Tabla with modern synth layers. It features a poetic bridge (Sargam) that highlights the classical training of the vocalists.', '#GehraHua #Dhurandhar #ArijitSingh #ShashwatSachdev #IrshadKamil #ArmaanKhan #SaregamaMusic #RomanticAnthem2025 #SoulfulMusic', 'Shashwat Sachdev', 'Shashwat Sachdev', 'published', 'public', 0, 0, 'free', '0.00', 280000000, 800000, 400000, 0, '2026-04-20 13:56:44', '2026-04-20 13:56:44', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `song_analytics`
--

CREATE TABLE `song_analytics` (
  `analytics_id` bigint(20) NOT NULL,
  `song_id` int(11) NOT NULL,
  `stat_date` date NOT NULL,
  `plays` int(11) DEFAULT '0',
  `unique_listeners` int(11) DEFAULT '0',
  `downloads` int(11) DEFAULT '0',
  `likes` int(11) DEFAULT '0',
  `shares` int(11) DEFAULT '0',
  `top_country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `top_age_group` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revenue_generated` decimal(10,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `subscription_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_type` enum('free','premium','pro') COLLATE utf8mb4_unicode_ci NOT NULL,
  `billing_cycle` enum('monthly','yearly','lifetime') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci DEFAULT 'USD',
  `status` enum('active','cancelled','expired','suspended') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `start_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `end_date` timestamp NULL DEFAULT NULL,
  `next_billing_date` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `payment_method` enum('credit_card','paypal','stripe','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_payment_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trending_songs`
--

CREATE TABLE `trending_songs` (
  `id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `rank_order` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `trending_songs`
--

INSERT INTO `trending_songs` (`id`, `song_id`, `rank_order`, `created_at`) VALUES
(4, 6, 4, '2026-04-10 04:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `firstname` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other','prefer_not_to_say') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('listener','artist','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'listener',
  `subscription_plan` enum('free','premium','pro') COLLATE utf8mb4_unicode_ci DEFAULT 'free',
  `is_verified` tinyint(1) DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `email_verified` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  `verification_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_expires` datetime DEFAULT NULL,
  `reset_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `email`, `password_hash`, `username`, `phone`, `profile_picture`, `bio`, `date_of_birth`, `gender`, `country`, `city`, `role`, `subscription_plan`, `is_verified`, `is_active`, `email_verified`, `created_at`, `updated_at`, `last_login`, `verification_token`, `verification_expires`, `reset_token`, `reset_expires`, `google_id`) VALUES
(2, 'Jays', 'santoki', 'jaysantoki785@gmail.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'jay_santoki_111', '1234567890', 'https://lh3.googleusercontent.com/a/ACg8ocLWC1N6bPUif8UqDhrz0yY54txH6a8JIyhAlOORjI57UmibwQ=s96-c', 'hip hop , pop song lover', '2007-04-06', 'male', 'India', 'Rajkot', 'listener', 'free', 1, 1, 0, '2026-03-26 13:27:01', '2026-04-18 12:03:36', NULL, '', '2026-03-26 19:12:02', NULL, NULL, NULL),
(24, 'jay', 'rajdangariya', 'jtrivedi635@rku.ac.in', '$2b$12$ZYNvGUk.gJV2YCE0o8IJVuF6IZDa8pfbn48cXCQbEKgd1xn6Wo1RO', 'jtrivedi', '1234567890', NULL, NULL, NULL, NULL, NULL, NULL, 'listener', 'free', 1, 1, 0, '2026-03-31 17:20:42', '2026-03-31 17:37:58', NULL, NULL, NULL, NULL, NULL, NULL),
(25, 'Test', 'User', 'testuser@example.com', '$2b$12$.hwNFHdPGtM/USwIXtBayuOJO9u4A56QgZAXlD/Hvdf7PQWsTHhKy', 'testuser', '1234567890', NULL, NULL, NULL, NULL, NULL, NULL, 'listener', 'free', 0, 1, 0, '2026-04-11 09:34:33', '2026-04-11 09:34:33', NULL, 'eef0c361b74348791c2b34da02b7e8285e79ea9394963c745828a3c2c011dd81', '2026-04-11 15:19:33', NULL, NULL, NULL),
(26, 'Arijit', 'Singh', 'arijit.singh@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'arijit_singh', '9876543210', 'images/artists/arijit_singh.jpg', 'Indias most streamed singer. Known for Tum Hi Ho, Kesariya, Channa Mereya and hundreds of soulful Bollywood hits.', '1987-04-25', 'male', 'India', 'Mumbai', 'artist', 'pro', 1, 1, 1, '2025-01-15 00:30:00', '2026-04-10 04:30:00', '2026-04-10 02:30:00', NULL, NULL, NULL, NULL, NULL),
(27, 'Shashwat', 'Sachdev', 'shashwat.sachdev@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'shashwat_sachdev', '9876543211', 'images/artists/shashwat_sachdev.jpg', 'Music composer behind the blockbuster Dhurandhar soundtrack. Known for fresh, genre-blending Bollywood compositions.', '1990-08-20', 'male', 'India', 'Mumbai', 'artist', 'pro', 1, 1, 1, '2025-01-16 00:30:00', '2026-04-10 04:30:00', '2026-04-10 03:30:00', NULL, NULL, NULL, NULL, NULL),
(28, 'Vishal', 'Mishra', 'vishal.mishra@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'vishal_mishra', '9876543212', 'images/artists/vishal_mishra.jpg', 'Singer-songwriter behind Pehla Pyaar, Kaise Hua, and the Deewaniyat title track. Reigning indie-Bollywood crossover king.', '1993-01-12', 'male', 'India', 'Lucknow', 'artist', 'pro', 1, 1, 1, '2025-01-17 00:30:00', '2026-04-10 04:30:00', '2026-04-10 01:30:00', NULL, NULL, NULL, NULL, NULL),
(29, 'Jasmine', 'Sandlas', 'jasmine.sandlas@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'jasmine_sandlas', '9876543213', 'images/artists/jasmine_sandlas.jpg', 'Punjabi-Hindi crossover sensation. Featured vocalist on Shararat and Vaari Jaavan from Dhurandhar. Raw, powerful voice.', '1988-08-18', 'female', 'India', 'Jalandhar', 'artist', 'premium', 1, 1, 1, '2025-02-01 00:30:00', '2026-04-10 04:30:00', '2026-04-10 00:30:00', NULL, NULL, NULL, NULL, NULL),
(30, 'Diljit', 'Dosanjh', 'diljit.dosanjh@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'diljit_dosanjh', '9876543214', 'diljit.jpg', 'Global Punjabi superstar and Bollywood actor. Lead of Dhurandhar movie. Born To Shine, GOAT, Lover and chart-topping artist worldwide.', '1984-01-06', 'male', 'India', 'Ludhiana', 'artist', 'pro', 1, 1, 1, '2025-02-05 00:30:00', '2026-04-18 09:21:38', '2026-04-10 04:30:00', NULL, NULL, NULL, NULL, NULL),
(31, 'Vishal', 'Dadlani', 'vishal.dadlani@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'vishal_dadlani', '9876543215', 'images/artists/vishal_dadlani.jpg', 'One half of Vishal-Shekhar. Legendary Bollywood music composer and vocalist behind Dhoom, Bang Bang, War and Tu Meri Main Tera soundtrack.', '1973-06-28', 'male', 'India', 'Mumbai', 'artist', 'pro', 1, 1, 1, '2025-02-10 00:30:00', '2026-04-10 04:30:00', '2026-04-09 09:30:00', NULL, NULL, NULL, NULL, NULL),
(32, 'Madhubanti', 'Bagchi', 'madhubanti@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'madhubanti_bagchi', '9876543216', 'images/artists/madhubanti_bagchi.jpg', 'Rising Bollywood playback singer with a distinctive powerful voice. Known for Shararat and Rambha Ho from Dhurandhar OST.', '1995-03-22', 'female', 'India', 'Kolkata', 'artist', 'premium', 1, 1, 1, '2025-02-15 00:30:00', '2026-04-10 04:30:00', '2026-04-08 06:30:00', NULL, NULL, NULL, NULL, NULL),
(33, 'Jubin', 'Nautiyal', 'jubin.nautiyal@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'jubin_nautiyal', '9876543217', 'images/artists/jubin_nautiyal.jpg', 'Award-winning playback singer known for Raataan Lambiyan, Lut Gaye, and Aakhri Ishq from Dhurandhar. Soul-stirring vocals.', '1989-06-14', 'male', 'India', 'Dehradun', 'artist', 'premium', 1, 1, 1, '2025-03-01 00:30:00', '2026-04-10 04:30:00', '2026-04-09 23:30:00', NULL, NULL, NULL, NULL, NULL),
(34, 'Hanumankind', 'Artist', 'hanumankind@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'hanumankind', '9876543218', 'images/artists/hanumankind.jpg', 'Indian rapper who went viral globally with Big Dawgs. Featured on Dhurandhar Title Track and Ez-Ez. Redefining Indian hip-hop.', '1994-10-15', 'male', 'India', 'Bangalore', 'artist', 'premium', 1, 1, 1, '2025-03-05 00:30:00', '2026-04-10 04:30:00', '2026-04-09 12:30:00', NULL, NULL, NULL, NULL, NULL),
(35, 'Shreya', 'Ghoshal', 'shreya.ghoshal@soundsphere.com', '$2b$12$dcL8zaczHlyZ0vSsq/RshuF9KdOb27X.18Qn2Qknl27Meg.pWkv92', 'shreya_ghoshal', '9876543219', 'images/artists/shreya_ghoshal.jpg', 'National Award-winning queen of Bollywood playback singing. Known for Deewani Mastani, Ghoomar, Sun Raha Hai Na Tu and timeless classics.', '1984-03-12', 'female', 'India', 'Mumbai', 'artist', 'pro', 1, 1, 1, '2025-03-10 00:30:00', '2026-04-10 04:30:00', '2026-04-09 22:30:00', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_downloads`
--

CREATE TABLE `user_downloads` (
  `download_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `device_type` enum('web','mobile','desktop','tablet') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `downloaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_follows`
--

CREATE TABLE `user_follows` (
  `follow_id` int(11) NOT NULL,
  `follower_id` int(11) NOT NULL,
  `following_id` int(11) NOT NULL,
  `following_type` enum('user','artist') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_likes`
--

CREATE TABLE `user_likes` (
  `like_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `likeable_type` enum('song','album','playlist','artist') COLLATE utf8mb4_unicode_ci NOT NULL,
  `likeable_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_likes`
--

INSERT INTO `user_likes` (`like_id`, `user_id`, `likeable_type`, `likeable_id`, `created_at`) VALUES
(8, 2, 'song', 4, '2026-04-11 09:56:59'),
(23, 2, 'album', 18, '2026-04-15 08:47:05'),
(24, 2, 'song', 25, '2026-04-15 08:47:22'),
(25, 2, 'song', 19, '2026-04-15 08:47:25'),
(33, 2, 'song', 3, '2026-04-15 09:17:34'),
(45, 2, 'playlist', 21, '2026-04-16 13:03:48'),
(46, 30, 'song', 13, '2026-04-18 07:57:00'),
(47, 30, 'playlist', 22, '2026-04-18 07:57:00'),
(48, 30, 'song', 9, '2026-04-18 09:23:59'),
(54, 2, 'song', 8, '2026-04-18 09:57:53'),
(57, 2, 'song', 6, '2026-04-19 16:31:12'),
(62, 2, 'song', 9, '2026-04-19 17:07:33'),
(70, 2, 'song', 13, '2026-04-19 17:33:45'),
(73, 2, 'song', 11, '2026-04-19 17:38:27'),
(74, 2, 'song', 16, '2026-04-20 13:37:51');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `profile_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `favorite_genres` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favorite_artists` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `listening_hours` decimal(10,2) DEFAULT '0.00',
  `profile_visibility` enum('public','private','friends') COLLATE utf8mb4_unicode_ci DEFAULT 'public',
  `show_listening_activity` tinyint(1) DEFAULT '1',
  `show_playlists` tinyint(1) DEFAULT '1',
  `language` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'en',
  `theme` enum('light','dark','auto') COLLATE utf8mb4_unicode_ci DEFAULT 'dark',
  `explicit_content` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `session_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `device_type` enum('web','mobile','desktop','tablet') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`session_id`, `user_id`, `session_token`, `ip_address`, `user_agent`, `device_type`, `is_active`, `expires_at`, `created_at`) VALUES
(1, 2, '515735796ef9befacf4837edf92ecf6e50ab5b4ef0fcb58d343896e788fa9a57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 13:27:40', '2026-03-26 13:27:40'),
(2, 2, '3c97ecaf70f14babbfdf90c5705592312ade40c0797544421d9ab944329164c3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 13:28:21', '2026-03-26 13:28:21'),
(3, 2, 'bad6a8b16be94c40c937abac8c4ebdb7d9577d67213d1bf617e63f6a1669905c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 13:32:40', '2026-03-26 13:32:40'),
(4, 2, 'a94fefec1b71dffab0cc27ca0638ba1064f83e0e5cbe9d99cbffe8e18780b460', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 13:34:01', '2026-03-26 13:34:01'),
(6, 2, '2a02e4f0493a1541f0f13c603d8791f422af27055810f12334ffa8e23fd76059', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 14:59:19', '2026-03-26 14:59:19'),
(8, 2, '0241e82b682dc875fc5df3d3d7a540da2bca81b30b83add6ffb7e836f89e81c9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 15:23:04', '2026-03-26 15:23:04'),
(18, 2, '1087e2ac26982fc37cc24d15313a8e1ef5036f0c3d5c563256e8df7f8e3b9b40', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 15:58:10', '2026-03-26 15:58:10'),
(19, 2, '3836d96724c8faaa8d66fab5490b84066b440409c3be40729d5d38422f110790', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 16:46:29', '2026-03-26 16:46:29'),
(20, 2, 'f7bd3fdad518ac9a7fb98d266cbed15a543113bab36f28eb14d662f3c0dedb7b', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 16:47:52', '2026-03-26 16:47:52'),
(21, 2, 'e2db4b18c78f83d80d8db3360185d03aa82f97844258f1823600ae5692bf41df', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 16:49:04', '2026-03-26 16:49:04'),
(22, 2, 'cf6dd6d812694953f8b72f17f7a64dac95fdd5cd6a615731fae2eaf540481089', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 16:49:52', '2026-03-26 16:49:52'),
(23, 2, '8dd941603c967c13930a2f440435a198ae07a4daacd0e3750d661639ae4bf1d6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 16:50:05', '2026-03-26 16:50:05'),
(24, 2, '7f7c7480ab41f375805ee2c987776710d0653d7a55a72d2ab91df10b3898c110', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 16:50:47', '2026-03-26 16:50:47'),
(25, 2, 'fab4e296d379349d09b750abb751385061e6ba5b15dbbba61cc6406893e80016', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 16:52:20', '2026-03-26 16:52:20'),
(26, 2, '203103ffa2d56ac5d8e9fe146af1318023b26def744a87fc5b35c228d1863ff1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 16:52:33', '2026-03-26 16:52:33'),
(28, 2, '93acd669b365ce9d28400e5ca4bd5f69808917a1b702befcddfded4ad8b2704f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:08:44', '2026-03-26 17:08:44'),
(29, 2, 'd37096cc62a038e3073c3df0b5c1789fa7b37e2f0f0e14e6cb11fadcc26ff91a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:09:08', '2026-03-26 17:09:08'),
(30, 2, 'cf0d5bb8cc184e29bc0acedb3a26af9b1aefef838caeb0e2f8c3db76dca885b7', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:12:22', '2026-03-26 17:12:22'),
(31, 2, '4682679950e399267c115fda87cae090184fe388010375f9abc78ab321ae481e', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:13:33', '2026-03-26 17:13:33'),
(32, 2, '85a1af2b329a20e4ff5fe8100a85d617459f089197231508237fcf1d394252d4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:14:54', '2026-03-26 17:14:54'),
(33, 2, '281af95dcf7aa32ce9563c361f4cce08354695c584f090f4fe9dbfc238921d05', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:15:41', '2026-03-26 17:15:41'),
(34, 2, '21c1e70f778680d0fad15a3ce010cacf07878196dccae23ea24b48f0f09d5bca', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:16:05', '2026-03-26 17:16:05'),
(35, 2, '695e5b607e580850d24805d9e90a730cc0ce0dafb46750e9b575cc4fd60b4618', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:17:03', '2026-03-26 17:17:03'),
(36, 2, '6333e0e783ebdfcb2f74059382c30624168fbd823ce859e03f908640adaced6f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:17:46', '2026-03-26 17:17:46'),
(38, 2, '836f20a68b0e95b67690093627813b18affa7677482e0f45c2c9ff3bb76fafdd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:32:32', '2026-03-26 17:32:32'),
(39, 2, '85976a5fa3ff5cfd2c2586bab7475b14111058bf544f1f5e805a849f9a5361f1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:34:11', '2026-03-26 17:34:11'),
(40, 2, '8e886a7f9e35d22e71979ec5a81a1e55178b38d052028e1bd5d8ab3d2efc396b', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 17:44:09', '2026-03-26 17:44:09'),
(41, 2, 'c2d7a193a842a7458034327abed82ce4a917ecd5ea36de299f5589403f28f116', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 0, '2026-04-02 17:47:38', '2026-03-26 17:47:38'),
(42, 2, 'c8d83b55b45749bc32b74c556dec46242f64b12b67bfe91ff6a5720cced142af', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 0, '2026-04-02 17:52:57', '2026-03-26 17:52:57'),
(43, 2, 'c1937ebc5bbef60f074f8079cb644cc9387df4dd6c8e85f7a2d96ce2631bb72d', '::1', 'PostmanRuntime/7.51.1', NULL, 1, '2026-04-02 17:55:29', '2026-03-26 17:55:29'),
(44, 2, '7ebc968ce3263d3996138b159f7e52ab37fc67ea177b1221d8fafdf05d7c868f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 0, '2026-04-02 17:59:58', '2026-03-26 17:59:58'),
(45, 2, '186176b3259fb43732d806e2565701b5d8d6ab6e929f72da3d292c5d9d1d6bad', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 18:00:20', '2026-03-26 18:00:20'),
(46, 2, '5bc8515f5fb6f6935cb8f725f0ae34ed6f8dfb294c8a7a938cf1111017a5c3e9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 18:21:41', '2026-03-26 18:21:41'),
(47, 2, '5f7c2152b505031df9775b1a572087cd9c8746c64c25ff401bf2ae9f933f2cdd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-02 18:37:28', '2026-03-26 18:37:28'),
(48, 2, 'a52778d24935e760e194d2d4cfc3c1b5b70373d267b24067bebc71564952626c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 10:52:46', '2026-03-27 10:52:46'),
(49, 2, '805603a07513066b68ca20c306d31343d3937ceebabb04fb67a2e102f2cf707c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 10:53:01', '2026-03-27 10:53:01'),
(50, 2, '48d5b85c0a89e3e0f34f1283833ae030b7fcb8ef04cd6b3c8b13e237342c2e7f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 10:56:14', '2026-03-27 10:56:14'),
(51, 2, '9d14c1ac34d46058ca2068adc4c9d1ff043715a8bafba1426e83a6e54959833f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 10:56:52', '2026-03-27 10:56:52'),
(52, 2, '68abfebe0ada83d3a1b1236c007a3768ade3cc875733c82efa8ddf70dc5c7439', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 10:57:45', '2026-03-27 10:57:45'),
(53, 2, 'b327b231a7bc748bc35660354092e7c913d471cc7a3ce4f5427f5485e7da6188', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 10:58:54', '2026-03-27 10:58:54'),
(54, 2, '78982748dadb6fd6660134652e05f95b1aae41fe4f88898e7441b23761999034', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 11:02:02', '2026-03-27 11:02:02'),
(55, 2, '542347245e8fc6bf5a2c1eea395237cebfe156240768473cebfb1cacab2097fb', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 11:07:44', '2026-03-27 11:07:44'),
(56, 2, '074eac266a745ef77ad370ef457c7f400a22764f8d9ea55b930ca7deac5f12ba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 1, '2026-04-03 11:11:22', '2026-03-27 11:11:22'),
(57, 2, 'e7d4fd3565811513b45cf25e957e70a534ca6a3d75aac2479ca9749e7ed7fd42', '::1', 'PostmanRuntime/7.51.1', NULL, 1, '2026-04-03 11:16:52', '2026-03-27 11:16:52'),
(58, 2, '9704bfa20d4e05aa5763d1b5d1aab854801d1e40cac3e42a7b56d965b2976334', '::1', 'PostmanRuntime/7.51.1', NULL, 1, '2026-04-03 11:19:08', '2026-03-27 11:19:08'),
(59, 2, '69d6aeedf072f737e2f3b3d39986608683f6fa4106d8aaccae64ba87eab33ca1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, 1, '2026-05-18 11:42:34', '2026-04-18 11:42:34'),
(60, 2, '7716d59543305b86e324b6cfcea76c2fc5123780a4fbf0c850e97bc71bf79500', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, 1, '2026-05-18 11:44:23', '2026-04-18 11:44:23'),
(61, 2, '07b429c8e05344425043865a0eb48ed649044632b6e6cba3c0b73c4e613a5271', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, 1, '2026-05-18 11:45:56', '2026-04-18 11:45:56'),
(62, 2, '2da2242a1c039cf6054b52d0e95fa6faa93b5f4f9de29793ecb0ccef93d888e0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, 1, '2026-05-18 11:52:19', '2026-04-18 11:52:19'),
(63, 2, '0d21aced56b5e524b0043de7a77d2af558c83b86429fbac025f663528c2f9e07', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, 1, '2026-05-18 11:52:46', '2026-04-18 11:52:46'),
(64, 2, '704ed92cf23cd8be9ff6cc9350abfbc8edb8e51ed5f1d7ac653b430008566568', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, 1, '2026-05-18 11:53:17', '2026-04-18 11:53:17'),
(65, 2, '6101c7ddb1c5dcdfbe1d6830da51d6b533e93824719f67059a35760bb715d975', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, 1, '2026-05-18 11:54:01', '2026-04-18 11:54:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`album_id`),
  ADD KEY `idx_slug` (`album_slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_artist` (`artist_id`);

--
-- Indexes for table `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`artist_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `artist_slug` (`artist_slug`),
  ADD KEY `idx_slug` (`artist_slug`),
  ADD KEY `idx_name` (`artist_name`);

--
-- Indexes for table `artist_earnings`
--
ALTER TABLE `artist_earnings`
  ADD PRIMARY KEY (`earning_id`),
  ADD KEY `artist_id` (`artist_id`);

--
-- Indexes for table `artist_withdrawals`
--
ALTER TABLE `artist_withdrawals`
  ADD PRIMARY KEY (`withdrawal_id`),
  ADD KEY `artist_id` (`artist_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `auto_albums`
--
ALTER TABLE `auto_albums`
  ADD PRIMARY KEY (`auto_album_id`),
  ADD UNIQUE KEY `unique_artist_auto_album` (`artist_id`);

--
-- Indexes for table `auto_album_songs`
--
ALTER TABLE `auto_album_songs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_auto_song` (`auto_album_id`,`song_id`),
  ADD KEY `song_id` (`song_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_commentable` (`commentable_type`,`commentable_id`),
  ADD KEY `idx_parent` (`parent_comment_id`);

--
-- Indexes for table `daily_stats`
--
ALTER TABLE `daily_stats`
  ADD PRIMARY KEY (`stat_id`),
  ADD UNIQUE KEY `unique_date` (`stat_date`),
  ADD KEY `idx_date` (`stat_date`);

--
-- Indexes for table `featured_songs`
--
ALTER TABLE `featured_songs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `song_id` (`song_id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`genre_id`),
  ADD UNIQUE KEY `genre_name` (`genre_name`),
  ADD UNIQUE KEY `genre_slug` (`genre_slug`),
  ADD KEY `idx_slug` (`genre_slug`);

--
-- Indexes for table `new_releases`
--
ALTER TABLE `new_releases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `album_id` (`album_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_read` (`is_read`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_status` (`payment_status`),
  ADD KEY `idx_transaction` (`transaction_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`permission_id`),
  ADD UNIQUE KEY `permission_name` (`permission_name`),
  ADD UNIQUE KEY `permission_slug` (`permission_slug`);

--
-- Indexes for table `playlists`
--
ALTER TABLE `playlists`
  ADD PRIMARY KEY (`playlist_id`),
  ADD KEY `idx_slug` (`playlist_slug`),
  ADD KEY `idx_type` (`playlist_type`),
  ADD KEY `idx_user` (`user_id`);

--
-- Indexes for table `playlist_songs`
--
ALTER TABLE `playlist_songs`
  ADD PRIMARY KEY (`playlist_song_id`),
  ADD UNIQUE KEY `unique_playlist_song` (`playlist_id`,`song_id`),
  ADD KEY `song_id` (`song_id`),
  ADD KEY `added_by` (`added_by`),
  ADD KEY `idx_playlist` (`playlist_id`),
  ADD KEY `idx_position` (`position`);

--
-- Indexes for table `play_history`
--
ALTER TABLE `play_history`
  ADD PRIMARY KEY (`play_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_song` (`song_id`),
  ADD KEY `idx_played_at` (`played_at`);

--
-- Indexes for table `reported_content`
--
ALTER TABLE `reported_content`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `reporter_id` (`reporter_id`),
  ADD KEY `reviewed_by` (`reviewed_by`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_content` (`content_type`,`content_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `unique_review` (`user_id`,`reviewable_type`,`reviewable_id`),
  ADD KEY `idx_reviewable` (`reviewable_type`,`reviewable_id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `idx_key` (`setting_key`);

--
-- Indexes for table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`song_id`),
  ADD KEY `album_id` (`album_id`),
  ADD KEY `idx_slug` (`song_slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_artist` (`artist_id`),
  ADD KEY `idx_genre` (`genre`);

--
-- Indexes for table `song_analytics`
--
ALTER TABLE `song_analytics`
  ADD PRIMARY KEY (`analytics_id`),
  ADD UNIQUE KEY `unique_song_date` (`song_id`,`stat_date`),
  ADD KEY `idx_song` (`song_id`),
  ADD KEY `idx_date` (`stat_date`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`subscription_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_plan` (`plan_type`);

--
-- Indexes for table `trending_songs`
--
ALTER TABLE `trending_songs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `song_id` (`song_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username_2` (`username`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_username` (`firstname`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `user_downloads`
--
ALTER TABLE `user_downloads`
  ADD PRIMARY KEY (`download_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_song` (`song_id`);

--
-- Indexes for table `user_follows`
--
ALTER TABLE `user_follows`
  ADD PRIMARY KEY (`follow_id`),
  ADD UNIQUE KEY `unique_follow` (`follower_id`,`following_type`,`following_id`),
  ADD KEY `idx_follower` (`follower_id`),
  ADD KEY `idx_following` (`following_type`,`following_id`);

--
-- Indexes for table `user_likes`
--
ALTER TABLE `user_likes`
  ADD PRIMARY KEY (`like_id`),
  ADD UNIQUE KEY `unique_like` (`user_id`,`likeable_type`,`likeable_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_likeable` (`likeable_type`,`likeable_id`),
  ADD KEY `idx_album_like` (`likeable_type`,`likeable_id`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`profile_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD UNIQUE KEY `session_token` (`session_token`),
  ADD KEY `idx_token` (`session_token`),
  ADD KEY `idx_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `albums`
--
ALTER TABLE `albums`
  MODIFY `album_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `artists`
--
ALTER TABLE `artists`
  MODIFY `artist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `artist_earnings`
--
ALTER TABLE `artist_earnings`
  MODIFY `earning_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `artist_withdrawals`
--
ALTER TABLE `artist_withdrawals`
  MODIFY `withdrawal_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auto_albums`
--
ALTER TABLE `auto_albums`
  MODIFY `auto_album_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `auto_album_songs`
--
ALTER TABLE `auto_album_songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `daily_stats`
--
ALTER TABLE `daily_stats`
  MODIFY `stat_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `featured_songs`
--
ALTER TABLE `featured_songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `genre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `new_releases`
--
ALTER TABLE `new_releases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `permission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `playlists`
--
ALTER TABLE `playlists`
  MODIFY `playlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `playlist_songs`
--
ALTER TABLE `playlist_songs`
  MODIFY `playlist_song_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `play_history`
--
ALTER TABLE `play_history`
  MODIFY `play_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reported_content`
--
ALTER TABLE `reported_content`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `songs`
--
ALTER TABLE `songs`
  MODIFY `song_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `song_analytics`
--
ALTER TABLE `song_analytics`
  MODIFY `analytics_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `subscription_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trending_songs`
--
ALTER TABLE `trending_songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `user_downloads`
--
ALTER TABLE `user_downloads`
  MODIFY `download_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_follows`
--
ALTER TABLE `user_follows`
  MODIFY `follow_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_likes`
--
ALTER TABLE `user_likes`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `profile_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD CONSTRAINT `admin_users_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `albums`
--
ALTER TABLE `albums`
  ADD CONSTRAINT `albums_ibfk_1` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`artist_id`) ON DELETE CASCADE;

--
-- Constraints for table `artists`
--
ALTER TABLE `artists`
  ADD CONSTRAINT `artists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `artist_earnings`
--
ALTER TABLE `artist_earnings`
  ADD CONSTRAINT `artist_earnings_ibfk_1` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`artist_id`) ON DELETE CASCADE;

--
-- Constraints for table `artist_withdrawals`
--
ALTER TABLE `artist_withdrawals`
  ADD CONSTRAINT `artist_withdrawals_ibfk_1` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`artist_id`) ON DELETE CASCADE;

--
-- Constraints for table `auto_albums`
--
ALTER TABLE `auto_albums`
  ADD CONSTRAINT `auto_albums_ibfk_1` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`artist_id`) ON DELETE CASCADE;

--
-- Constraints for table `auto_album_songs`
--
ALTER TABLE `auto_album_songs`
  ADD CONSTRAINT `auto_album_songs_ibfk_1` FOREIGN KEY (`auto_album_id`) REFERENCES `auto_albums` (`auto_album_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auto_album_songs_ibfk_2` FOREIGN KEY (`song_id`) REFERENCES `songs` (`song_id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`parent_comment_id`) REFERENCES `comments` (`comment_id`) ON DELETE CASCADE;

--
-- Constraints for table `featured_songs`
--
ALTER TABLE `featured_songs`
  ADD CONSTRAINT `featured_songs_ibfk_1` FOREIGN KEY (`song_id`) REFERENCES `songs` (`song_id`) ON DELETE CASCADE;

--
-- Constraints for table `new_releases`
--
ALTER TABLE `new_releases`
  ADD CONSTRAINT `new_releases_ibfk_1` FOREIGN KEY (`album_id`) REFERENCES `albums` (`album_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `playlists`
--
ALTER TABLE `playlists`
  ADD CONSTRAINT `playlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `playlist_songs`
--
ALTER TABLE `playlist_songs`
  ADD CONSTRAINT `playlist_songs_ibfk_1` FOREIGN KEY (`playlist_id`) REFERENCES `playlists` (`playlist_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `playlist_songs_ibfk_2` FOREIGN KEY (`song_id`) REFERENCES `songs` (`song_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `playlist_songs_ibfk_3` FOREIGN KEY (`added_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `play_history`
--
ALTER TABLE `play_history`
  ADD CONSTRAINT `play_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `play_history_ibfk_2` FOREIGN KEY (`song_id`) REFERENCES `songs` (`song_id`) ON DELETE CASCADE;

--
-- Constraints for table `reported_content`
--
ALTER TABLE `reported_content`
  ADD CONSTRAINT `reported_content_ibfk_1` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reported_content_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `admin_users` (`admin_id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`permission_id`) ON DELETE CASCADE;

--
-- Constraints for table `songs`
--
ALTER TABLE `songs`
  ADD CONSTRAINT `songs_ibfk_1` FOREIGN KEY (`album_id`) REFERENCES `albums` (`album_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `songs_ibfk_2` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`artist_id`) ON DELETE CASCADE;

--
-- Constraints for table `song_analytics`
--
ALTER TABLE `song_analytics`
  ADD CONSTRAINT `song_analytics_ibfk_1` FOREIGN KEY (`song_id`) REFERENCES `songs` (`song_id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `trending_songs`
--
ALTER TABLE `trending_songs`
  ADD CONSTRAINT `trending_songs_ibfk_1` FOREIGN KEY (`song_id`) REFERENCES `songs` (`song_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_downloads`
--
ALTER TABLE `user_downloads`
  ADD CONSTRAINT `user_downloads_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_downloads_ibfk_2` FOREIGN KEY (`song_id`) REFERENCES `songs` (`song_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_follows`
--
ALTER TABLE `user_follows`
  ADD CONSTRAINT `user_follows_ibfk_1` FOREIGN KEY (`follower_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_likes`
--
ALTER TABLE `user_likes`
  ADD CONSTRAINT `user_likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
