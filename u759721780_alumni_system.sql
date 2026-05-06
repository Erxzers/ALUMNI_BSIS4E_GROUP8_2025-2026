-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 06, 2026 at 11:26 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u759721780_alumni_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_requests`
--

CREATE TABLE `account_requests` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `password_plain` varchar(255) DEFAULT NULL,
  `email_token` varchar(64) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `company_name` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `company_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_accounts`
--

CREATE TABLE `admin_accounts` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'Admin',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `campus` varchar(50) NOT NULL DEFAULT 'Malolos'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_accounts`
--

INSERT INTO `admin_accounts` (`id`, `username`, `password`, `role`, `created_at`, `status`, `campus`) VALUES
(1, 'Admin', '@user01', 'Campus Administrator', '2025-11-23 05:33:43', 'active', 'Malolos'),
(9, 'bocaue', 'userb', 'Admin', '2026-02-09 01:48:36', 'inactive', 'Bocaue'),
(10, 'Tracer', '1234', 'Researcher', '2026-03-24 14:29:42', 'inactive', 'Malolos'),
(11, 'pandi', 'userp', 'Admin', '2026-03-24 14:41:39', 'inactive', 'Pandi'),
(12, 'obando', 'user0', 'Admin', '2026-03-24 14:42:33', 'inactive', 'Obando'),
(13, 'sanrafael', 'users', 'Admin', '2026-03-24 14:43:07', 'inactive', 'San Rafael'),
(14, 'sanmiguel', 'userm', 'Admin', '2026-03-24 14:43:25', 'inactive', 'San Miguel'),
(15, 'sjdm', 'usersj', 'Admin', '2026-03-24 14:43:48', 'inactive', 'SJDM'),
(16, 'Tracerb', 'userb', 'Researcher', '2026-03-24 14:51:22', 'inactive', 'Bocaue');

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_logs`
--

CREATE TABLE `admin_activity_logs` (
  `id` int(11) NOT NULL,
  `admin_username` varchar(100) NOT NULL,
  `activity_text` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_activity_logs`
--

INSERT INTO `admin_activity_logs` (`id`, `admin_username`, `activity_text`, `created_at`) VALUES
(463, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-11 07:26:20'),
(464, 'Admin', 'Logged out of the system', '2026-02-11 07:26:38'),
(465, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-11 07:26:52'),
(466, 'bocaue', 'Logged out of the system', '2026-02-11 07:26:57'),
(467, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-11 07:27:16'),
(468, 'Admin', 'Logged out of the system', '2026-02-11 07:28:02'),
(469, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-11 07:32:23'),
(470, 'bocaue', 'Logged out of the system', '2026-02-11 07:32:39'),
(471, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-11 07:35:51'),
(472, 'bocaue', 'Logged out of the system', '2026-02-11 07:40:35'),
(473, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-11 07:40:55'),
(474, 'bocaue', 'Logged out of the system', '2026-02-11 07:49:51'),
(475, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-11 07:50:30'),
(476, 'bocaue', 'Logged out of the system', '2026-02-11 07:59:52'),
(477, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-11 08:01:35'),
(478, 'bocaue', 'Logged out of the system', '2026-02-11 08:05:52'),
(479, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-11 08:06:05'),
(480, 'Admin', 'Logged out of the system', '2026-02-11 08:23:23'),
(481, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-11 14:20:57'),
(482, 'Admin', 'Logged out of the system', '2026-02-11 14:22:25'),
(483, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-12 06:31:58'),
(484, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-12 10:25:57'),
(485, 'bocaue', 'Logged out of the system', '2026-02-12 10:26:47'),
(486, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-13 06:04:19'),
(487, 'Admin', 'Logged out of the system', '2026-02-13 06:04:25'),
(488, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-13 07:19:45'),
(489, 'Admin', 'Logged out of the system', '2026-02-13 07:19:49'),
(490, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-14 01:35:06'),
(491, 'Admin', 'Logged out of the system', '2026-02-14 03:14:54'),
(492, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-14 03:15:31'),
(493, 'bocaue', 'Logged out of the system', '2026-02-14 03:16:14'),
(494, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-14 03:16:26'),
(495, 'Admin', 'Logged out of the system', '2026-02-14 03:35:15'),
(496, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-14 03:35:28'),
(497, 'Admin', 'Logged out of the system', '2026-02-14 04:05:16'),
(498, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-17 04:24:51'),
(499, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-17 06:57:31'),
(500, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-21 11:45:42'),
(501, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-21 11:56:06'),
(502, 'Admin', 'Admin \'Admin\' logged in.', '2026-02-21 12:40:40'),
(503, 'Admin', 'Logged out of the system', '2026-02-21 12:41:56'),
(504, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-02-21 12:42:30'),
(505, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-15 04:11:13'),
(506, 'Admin', 'Logged out of the system', '2026-03-15 08:58:55'),
(507, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-15 09:14:21'),
(508, 'Admin', 'Logged out of the system', '2026-03-15 09:53:59'),
(509, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-18 05:29:28'),
(510, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-18 05:59:59'),
(511, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-18 06:14:19'),
(512, 'Admin', 'Logged out of the system', '2026-03-18 06:24:17'),
(513, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-03-18 06:25:40'),
(514, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-18 07:32:53'),
(515, 'Admin', 'Logged out of the system', '2026-03-18 10:23:22'),
(516, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-18 10:23:41'),
(517, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-18 10:23:47'),
(518, 'Admin', 'Logged out of the system', '2026-03-18 10:31:25'),
(519, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-03-18 10:31:42'),
(520, 'bocaue', 'Logged out of the system', '2026-03-18 10:41:48'),
(521, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-20 02:50:48'),
(522, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-20 03:53:32'),
(523, 'Admin', 'Logged out of the system', '2026-03-20 05:31:48'),
(524, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-20 08:40:32'),
(525, 'Admin', 'Logged out of the system', '2026-03-20 09:17:06'),
(526, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-03-20 09:17:23'),
(527, 'bocaue', 'Logged out of the system', '2026-03-20 09:18:40'),
(528, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-20 09:18:52'),
(529, 'Admin', 'Logged out of the system', '2026-03-20 11:20:06'),
(530, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-20 12:20:14'),
(531, 'Admin', 'Logged out of the system', '2026-03-20 12:27:59'),
(532, 'Admin', 'Logged out of the system', '2026-03-20 12:32:55'),
(533, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-20 12:35:21'),
(534, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-03-20 12:36:22'),
(535, 'bocaue', 'Logged out of the system', '2026-03-20 12:48:24'),
(536, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-20 12:57:11'),
(537, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-20 13:34:30'),
(538, 'Admin', 'Logged out of the system', '2026-03-20 14:05:42'),
(539, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 07:06:59'),
(540, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 08:38:54'),
(541, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 09:27:24'),
(542, 'Admin', 'Logged out of the system', '2026-03-22 10:42:02'),
(543, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 10:56:07'),
(544, 'Admin', 'Logged out of the system', '2026-03-22 11:10:54'),
(545, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 11:11:17'),
(546, 'Admin', 'Logged out of the system', '2026-03-22 12:21:04'),
(547, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 12:22:48'),
(548, 'Admin', 'Logged out of the system', '2026-03-22 12:37:22'),
(549, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 12:37:50'),
(550, 'Admin', 'Logged out of the system', '2026-03-22 14:24:39'),
(551, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-03-22 14:25:07'),
(552, 'bocaue', 'Logged out of the system', '2026-03-22 14:26:22'),
(553, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 14:26:45'),
(554, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 14:28:02'),
(555, 'Admin', 'Logged out of the system', '2026-03-22 14:29:26'),
(556, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-22 15:10:51'),
(557, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 00:22:40'),
(558, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 02:55:56'),
(559, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 07:40:48'),
(560, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 08:24:49'),
(561, 'Admin', 'Logged out of the system', '2026-03-23 09:03:39'),
(562, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 11:06:12'),
(563, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 12:52:29'),
(564, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 14:21:22'),
(565, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 15:49:49'),
(566, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-23 16:46:49'),
(567, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 00:02:47'),
(568, 'Admin', 'Logged out of the system', '2026-03-24 00:05:57'),
(569, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 00:31:01'),
(570, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 08:11:38'),
(571, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 09:07:37'),
(572, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 11:01:33'),
(573, 'Admin', 'Logged out of the system', '2026-03-24 12:31:08'),
(574, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-03-24 12:31:33'),
(575, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-03-24 12:31:35'),
(576, 'bocaue', 'Logged out of the system', '2026-03-24 12:32:10'),
(577, 'bocaue', 'Logged out of the system', '2026-03-24 12:33:12'),
(578, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 12:33:18'),
(579, 'Admin', 'Logged out of the system', '2026-03-24 12:57:12'),
(580, 'Analyst', 'Admin \'Analyst\' logged in.', '2026-03-24 12:57:28'),
(581, 'Analyst', 'Admin \'Analyst\' logged in.', '2026-03-24 12:59:05'),
(582, 'Analyst', 'Logged out of the system', '2026-03-24 13:23:34'),
(583, 'Analyst', 'Logged out of the system', '2026-03-24 13:23:41'),
(584, 'Admin', 'Logged out of the system', '2026-03-24 13:23:43'),
(585, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 13:24:29'),
(586, 'Admin', 'Logged out of the system', '2026-03-24 13:44:28'),
(587, 'Analyst', 'Admin \'Analyst\' logged in.', '2026-03-24 13:44:52'),
(588, 'Analyst', 'Logged out of the system', '2026-03-24 13:45:52'),
(589, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 13:46:08'),
(590, 'Analyst', 'Admin \'Analyst\' logged in.', '2026-03-24 13:48:13'),
(591, 'Admin', 'Logged out of the system', '2026-03-24 13:48:45'),
(592, 'Analyst', 'Logged out of the system', '2026-03-24 13:49:11'),
(593, 'Analyst', 'Admin \'Analyst\' logged in.', '2026-03-24 13:49:32'),
(594, 'Analyst', 'Logged out of the system', '2026-03-24 14:10:29'),
(595, 'bocaue', 'Admin \'bocaue\' logged in.', '2026-03-24 14:11:02'),
(596, 'bocaue', 'Logged out of the system', '2026-03-24 14:11:30'),
(597, 'Analyst', 'Admin \'Analyst\' logged in.', '2026-03-24 14:11:47'),
(598, 'Analyst', 'Admin \'Analyst\' logged in.', '2026-03-24 14:19:03'),
(599, 'Analyst', 'Logged out of the system', '2026-03-24 14:20:39'),
(600, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 14:20:55'),
(601, 'Admin', 'Logged out of the system', '2026-03-24 14:29:58'),
(602, 'Tracer', 'Admin \'Tracer\' logged in.', '2026-03-24 14:31:14'),
(603, 'Tracer', 'Logged out of the system', '2026-03-24 14:31:54'),
(604, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 14:32:20'),
(605, 'Analyst', 'Logged out of the system', '2026-03-24 14:36:11'),
(606, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 14:36:21'),
(607, 'Admin', 'Logged out of the system', '2026-03-24 14:53:50'),
(608, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 15:26:16'),
(609, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 15:37:35'),
(610, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 15:37:49'),
(611, 'Admin', 'Logged out of the system', '2026-03-24 15:48:21'),
(612, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 15:56:36'),
(613, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 15:57:49'),
(614, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 16:11:41'),
(615, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 16:15:23'),
(616, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 16:16:06'),
(617, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 16:23:59'),
(618, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 16:36:18'),
(619, 'Admin', 'Logged out of the system', '2026-03-24 16:45:56'),
(620, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 23:16:50'),
(621, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-24 23:30:59'),
(622, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-25 00:39:46'),
(623, 'Admin', 'Logged out of the system', '2026-03-25 04:01:35'),
(624, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-25 04:28:12'),
(625, 'Admin', 'Logged out of the system', '2026-03-25 04:40:42'),
(626, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-25 05:21:00'),
(627, 'Admin', 'Logged out of the system', '2026-03-25 05:38:14'),
(628, 'Admin', 'Admin \'Admin\' logged in.', '2026-03-25 14:54:08'),
(629, 'Admin', 'Logged out of the system', '2026-03-25 14:59:37'),
(630, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-02 10:03:05'),
(631, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-04 02:17:08'),
(632, 'Admin', 'Logged out of the system', '2026-04-04 02:20:07'),
(633, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-05 15:58:32'),
(634, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-06 07:46:47'),
(635, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-06 08:48:42'),
(636, 'Admin', 'Logged out of the system', '2026-04-06 08:51:49'),
(637, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-07 02:08:42'),
(638, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-07 14:14:55'),
(639, 'Admin', 'Logged out of the system', '2026-04-07 14:20:07'),
(640, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-07 14:21:07'),
(641, 'Admin', 'Logged out of the system', '2026-04-07 14:36:10'),
(642, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-07 14:46:37'),
(643, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-07 15:00:25'),
(644, 'Admin', 'Logged out of the system', '2026-04-07 15:09:07'),
(645, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-07 16:08:24'),
(646, 'Admin', 'Logged out of the system', '2026-04-07 16:15:55'),
(647, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-08 01:46:40'),
(648, 'Admin', 'Logged out of the system', '2026-04-08 01:48:51'),
(649, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-08 01:51:04'),
(650, 'Admin', 'Logged out of the system', '2026-04-08 03:07:57'),
(651, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-14 01:59:22'),
(652, 'Admin', 'Logged out of the system', '2026-04-14 02:13:38'),
(653, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-14 02:49:03'),
(654, 'Admin', 'Logged out of the system', '2026-04-14 03:09:01'),
(655, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-14 03:42:56'),
(656, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-14 05:03:34'),
(657, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-14 06:22:49'),
(658, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-14 08:51:17'),
(659, 'Admin', 'Logged out of the system', '2026-04-14 11:06:11'),
(660, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-15 01:18:39'),
(661, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-15 02:23:02'),
(662, 'Admin', 'Logged out of the system', '2026-04-15 02:24:26'),
(663, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-15 02:30:05'),
(664, 'Admin', 'Logged out of the system', '2026-04-15 02:30:48'),
(665, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-15 10:43:21'),
(666, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-15 13:38:28'),
(667, 'Admin', 'Logged out of the system', '2026-04-15 13:42:28'),
(668, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-16 02:51:55'),
(669, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-16 08:48:11'),
(670, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-16 13:53:44'),
(671, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-16 14:13:05'),
(672, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-16 14:19:43'),
(673, 'Admin', 'Logged out of the system', '2026-04-16 15:26:30'),
(674, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-17 06:35:51'),
(675, 'Admin', 'Admin \'Admin\' logged in.', '2026-04-17 09:55:01');

-- --------------------------------------------------------

--
-- Table structure for table `admin_security`
--

CREATE TABLE `admin_security` (
  `id` int(11) NOT NULL,
  `pin_hash` varchar(255) NOT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_security`
--

INSERT INTO `admin_security` (`id`, `pin_hash`, `updated_at`) VALUES
(1, '$2y$10$cfhBu7wLXCwB0jHKPqdtROQWemuhcf/kEwXKUCaRiLbyaKDV4GGty', '2026-03-23 08:25:13');

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_initial` varchar(10) DEFAULT NULL,
  `course` varchar(150) NOT NULL,
  `campus` varchar(100) NOT NULL DEFAULT '',
  `date_graduated` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`id`, `student_id`, `email`, `last_name`, `first_name`, `middle_initial`, `course`, `campus`, `date_graduated`, `created_at`) VALUES
(379, 'SR21012938', 'christian deinielle.angeles @gmail.com', 'ANGELES', 'CHRISTIAN DEINIELLE', 'ADRIANO', 'ACT', 'SAN RAFAEL', '2022-01-01', '2026-03-24 15:06:50'),
(380, 'MA22013054', 'jerome jayson.arellano@gmail.com', 'ARELLANO', 'JEROME JAYSON', 'DOMINGO', 'BSIS', 'MALOLOS', '2021-01-02', '2026-03-24 15:06:50'),
(381, 'MA22012345', 'amielazares29@gmail.com', 'AZARES', 'AZARIEL', 'DELA CRUZ', 'BSOM', 'MALOLOS', '2019-05-07', '2026-03-24 15:06:50'),
(382, 'MA22014248', 'azaresamiel@gmail.com', 'AZARES', 'AMIEL', 'DELA CRUZ', 'BSIS', 'MALOLOS', '2020-01-01', '2026-03-24 15:06:50'),
(383, 'SM22014663', 'john brian.bautista@gmail.com', 'BAUTISTA', 'JOHN BRIAN', 'FABOL', 'HRS', 'SAN MIGUEL', '2024-01-01', '2026-03-24 15:06:50'),
(384, 'OB22014329', 'ma. aurelia.benarez@gmail.com', 'BENAREZ', 'MA. AURELIA', 'BEGORNIA', 'BTVTED', 'OBANDO', '2023-01-01', '2026-03-24 15:06:50'),
(385, 'PA22014475', 'jane frecious.berceles@gmail.com', 'BERCELES', 'JANE FRECIOUS', 'ASELDO', 'BSOM', 'PANDI', '2021-01-01', '2026-03-24 15:06:50'),
(386, 'BO22014249', 'ignacius israel.bocado@gmail.com', 'BOCADO', 'IGNACIUS ISRAEL', 'BALENA', 'ACT', 'BOCAUE', '2022-01-01', '2026-03-24 15:06:50'),
(387, 'SJ22013046', 'jermaine.buendia@gmail.com', 'BUENDIA', 'JERMAINE', 'MANUEL', 'BSIS', 'SJDM', '2021-01-02', '2026-03-24 15:06:50'),
(388, 'MA22014476', 'cmbustos0012@gmail.com', 'BUSTOS', 'CARLOS MIGUEL', 'TOLOSA', 'BSIS', 'SAN RAFAEL', '2020-01-01', '2026-03-24 15:06:50'),
(389, 'MA22014748', 'mark david.cabigao@gmail.com', 'CABIGAO', 'MARK DAVID', 'CASTRO', 'HRS', 'MALOLOS', '2024-01-01', '2026-03-24 15:06:50'),
(390, 'MA22014557', 'drex.cajucom@gmail.com', 'CAJUCOM', 'DREX', 'TOMACRUZ', 'BTVTED', 'MALOLOS', '2023-01-01', '2026-03-24 15:06:50'),
(391, 'SM22014456', 'justine paul.capili@gmail.com', 'CAPILI', 'JUSTINE PAUL', 'ANOBA', 'BSOM', 'SAN MIGUEL', '2021-01-01', '2026-03-24 15:06:50'),
(392, 'OB22013240', 'monique.carating@gmail.com', 'CARATING', 'MONIQUE', 'SABADO', 'ACT', 'OBANDO', '2022-01-01', '2026-03-24 15:06:50'),
(393, 'PA22014725', 'jhomel.carreon@gmail.com', 'CARREON', 'JHOMEL', 'POLINTAN', 'BSIS', 'PANDI', '2021-01-02', '2026-03-24 15:06:50'),
(394, 'BO22014486', 'carl vincent.cayari@gmail.com', 'CAYARI', 'CARL VINCENT', 'BOHOL', 'BSIS', 'BOCAUE', '2020-01-01', '2026-03-24 15:06:50'),
(395, 'SJ22014586', 'kelvin.centeno@gmail.com', 'CENTENO', 'KELVIN', 'DE GUZMAN', 'HRS', 'SJDM', '2024-01-01', '2026-03-24 15:06:50'),
(396, 'SR22014256', 'john loid.collantes@gmail.com', 'COLLANTES', 'JOHN LOID', 'LEODONES', 'BTVTED', 'SAN RAFAEL', '2023-01-01', '2026-03-24 15:06:50'),
(397, 'MA22014559', 'edson.crisostomo@gmail.com', 'CRISOSTOMO', 'EDSON', 'MAGBANUA', 'BSOM', 'MALOLOS', '2021-01-01', '2026-03-24 15:06:50'),
(398, 'MA22014457', 'mark justine.cruz@gmail.com', 'CRUZ', 'MARK JUSTINE', 'N/A', 'ACT', 'MALOLOS', '2022-01-01', '2026-03-24 15:06:50'),
(399, 'SM22014555', 'shenna.cruz@gmail.com', 'CRUZ', 'SHENNA', 'MANAHAN', 'BSIS', 'SAN MIGUEL', '2021-01-02', '2026-03-24 15:06:50'),
(400, 'OB22014553', 'mack jervin.cuerpo@gmail.com', 'CUERPO', 'MACK JERVIN', 'GENIOSO', 'BSIS', 'OBANDO', '2020-01-01', '2026-03-24 15:06:50'),
(401, 'PA22014580', 'jessica.de austria@gmail.com', 'DE AUSTRIA', 'JESSICA', 'BALINDAN', 'HRS', 'PANDI', '2024-01-01', '2026-03-24 15:06:50'),
(402, 'BO22014439', 'emmanuel jhon.de regla @gmail.com', 'DE REGLA', 'EMMANUEL JHON', 'PISCASIO', 'BTVTED', 'BOCAUE', '2023-01-01', '2026-03-24 15:06:50'),
(403, 'SJ22014331', 'ken brian.del barrio@gmail.com', 'DEL BARRIO', 'KEN BRIAN', 'VILLIARAMA', 'BSOM', 'SJDM', '2021-01-01', '2026-03-24 15:06:50'),
(404, 'SR22014551', 'chino.dela cruz@gmail.com', 'DELA CRUZ', 'CHINO', 'GUANZON', 'ACT', 'SAN RAFAEL', '2022-01-01', '2026-03-24 15:06:50'),
(405, 'MA22014271', 'john marvic.dumalos@gmail.com', 'DUMALOS', 'JOHN MARVIC', 'PASCUAL', 'BSIS', 'MALOLOS', '2021-01-02', '2026-03-24 15:06:50'),
(406, 'MA22014461', 'justine rose.enriquez@gmail.com', 'ENRIQUEZ', 'JUSTINE ROSE', 'VALENZUELA', 'BSIS', 'MALOLOS', '2020-01-01', '2026-03-24 15:06:50'),
(407, 'SM22014278', 'adrian.evangelista@gmail.com', 'EVANGELISTA', 'ADRIAN', 'LINGAD', 'HRS', 'SAN MIGUEL', '2024-01-01', '2026-03-24 15:06:50'),
(408, 'OB22014246', 'ken jullian.gatmaitan@gmail.com', 'GATMAITAN', 'KEN JULLIAN', 'DELA CRUZ', 'BTVTED', 'OBANDO', '2023-01-01', '2026-03-24 15:06:50'),
(409, 'PA22014253', 'ranier.hernandez@gmail.com', 'HERNANDEZ', 'RANIER', 'JAMERO', 'BSOM', 'PANDI', '2021-01-01', '2026-03-24 15:06:50'),
(410, 'BO22014579', 'ronnel.hernando@gmail.com', 'HERNANDO', 'RONNEL', 'BRASE', 'ACT', 'BOCAUE', '2022-01-01', '2026-03-24 15:06:50'),
(411, 'SJ22014471', 'john dave .lacson@gmail.com', 'LACSON', 'JOHN DAVE', 'MORILLO', 'BSIS', 'SJDM', '2021-01-02', '2026-03-24 15:06:50'),
(412, 'SR22014662', 'jan paul.leano@gmail.com', 'LEANO', 'JAN PAUL', 'ADRIANO', 'BSIS', 'SAN RAFAEL', '2020-01-01', '2026-03-24 15:06:50'),
(413, 'MA22013302', 'jayrus.mangalindan@gmail.com', 'MANGALINDAN', 'JAYRUS', 'MABBUN', 'HRS', 'MALOLOS', '2024-01-01', '2026-03-24 15:06:50'),
(414, 'MA22014612', 'john julian.martin@gmail.com', 'MARTIN', 'JOHN JULIAN', 'SANTIAGO', 'BTVTED', 'MALOLOS', '2023-01-01', '2026-03-24 15:06:50'),
(415, 'SM22014659', 'joshua.mendiola@gmail.com', 'MENDIOLA', 'JOSHUA', 'DELA CRUZ', 'BSOM', 'SAN MIGUEL', '2021-01-01', '2026-03-24 15:06:50'),
(416, 'OB22014735', 'andrei.mendoza@gmail.com', 'MENDOZA', 'ANDREI', 'CRUZ', 'ACT', 'OBANDO', '2022-01-01', '2026-03-24 15:06:50'),
(417, 'PA22013617', 'jane heart.montalban@gmail.com', 'MONTALBAN', 'JANE HEART', 'DUHAYLUNGS', 'BSIS', 'PANDI', '2021-01-02', '2026-03-24 15:06:50'),
(418, 'BO22014558', 'mark rafael.naguit@gmail.com', 'NAGUIT', 'MARK RAFAEL', 'GONZALES', 'BSIS', 'BOCAUE', '2020-01-01', '2026-03-24 15:06:50'),
(419, 'SJ22013296', 'joanna marie.ong@gmail.com', 'ONG', 'JOANNA MARIE', 'BROJAN', 'HRS', 'SJDM', '2024-01-01', '2026-03-24 15:06:50'),
(420, 'SR22014334', 'mark anthony.oronos@gmail.com', 'ORONOS', 'MARK ANTHONY', 'OLARTE', 'BTVTED', 'SAN RAFAEL', '2023-01-01', '2026-03-24 15:06:50'),
(421, 'MA22014488', 'jhustine.pineda@gmail.com', 'PINEDA', 'JHUSTINE', 'TUBIG', 'BSOM', 'MALOLOS', '2021-01-01', '2026-03-24 15:06:50'),
(422, 'MA220123', 'desrobles4@gmail.com', 'ROBLES', 'DESIREE', 'SANTOS', 'BSIS', 'Malolos', '2019-05-07', '2026-03-24 15:06:50'),
(423, 'MA22014664', 'aljer mark.san juan@gmail.com', 'SAN JUAN', 'ALJER MARK', 'MENDOZA', 'ACT', 'MALOLOS', '2022-01-01', '2026-03-24 15:06:50'),
(424, 'SM22014666', 'loren miguel.santos@gmail.com', 'SANTOS', 'LOREN MIGUEL', 'DE GUZMAN', 'BSIS', 'SAN MIGUEL', '2021-01-02', '2026-03-24 15:06:50'),
(425, 'OB22014554', 'richard derek.soriano@gmail.com', 'SORIANO', 'RICHARD DEREK', 'CANJA', 'BSIS', 'OBANDO', '2020-01-01', '2026-03-24 15:06:50'),
(426, 'PA22013250', 'rona mae.springael@gmail.com', 'SPRINGAEL', 'RONA MAE', 'BENDAL', 'HRS', 'PANDI', '2024-01-01', '2026-03-24 15:06:50'),
(427, 'BO22013626', 'ianatjob1@gmail.com', 'TAN', 'IAN CELSON', 'CARTALLA', 'BTVTED', 'Bocaue', '2023-01-01', '2026-03-24 15:06:50'),
(428, 'SJ21012844', 'jericho.trinidad@gmail.com', 'TRINIDAD', 'JERICHO', 'GALSIM', 'BSOM', 'SJDM', '2021-01-01', '2026-03-24 15:06:50'),
(429, 'SR22014250', 'mark emerson.umali@gmail.com', 'UMALI', 'MARK EMERSON', 'YBANEZ', 'ACT', 'SAN RAFAEL', '2022-01-01', '2026-03-24 15:06:50'),
(430, 'BO22014247', 'capstonealumni@gmail.com', 'manong', 'ai', 'pala', 'ACT', 'BOCAUE', '2022-01-02', '2026-03-24 15:06:50');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_accounts`
--

CREATE TABLE `alumni_accounts` (
  `id` int(11) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password_display` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni_accounts`
--

INSERT INTO `alumni_accounts` (`id`, `student_id`, `username`, `password_hash`, `created_at`, `password_display`) VALUES
(117, 'SR21012938', 'SR21012938', '@mastudent01', '2026-03-24 15:09:44', ''),
(119, 'MA22013054', 'MA22013054', '@mastudent01', '2026-03-24 15:22:17', ''),
(120, 'SM22014663', 'SM22014663', '@mastudent01', '2026-03-24 15:39:47', ''),
(122, 'BO22014249', 'BO22014249', '@mastudent01', '2026-03-24 15:52:29', ''),
(123, 'PA22014475', 'PA22014475', '@mastudent01', '2026-03-24 15:59:38', ''),
(124, 'SR22014256', 'SR22014256', '@mastudent01', '2026-03-24 16:07:13', ''),
(125, 'SR22014250', 'SR22014250', '@mastudent01', '2026-03-24 16:25:31', ''),
(126, 'MA22013302', 'MA22013302', '@mastudent01', '2026-03-24 23:20:18', ''),
(128, 'MA22014476', 'MA22014476', '@mastudent01', '2026-04-07 02:10:21', ''),
(129, 'BO22013626', 'BO22013626', '@mastudent01', '2026-04-14 03:54:04', ''),
(130, 'MA22014248', 'MA22014248', '@mastudent01', '2026-04-16 13:44:35', ''),
(131, 'MA22012345', 'MA22012345', '@mastudent01', '2026-04-17 06:42:08', '');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_archive`
--

CREATE TABLE `alumni_archive` (
  `id` int(11) NOT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `middle_initial` varchar(10) DEFAULT NULL,
  `course` varchar(255) DEFAULT NULL,
  `campus` varchar(255) DEFAULT NULL,
  `date_graduated` date DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `community_groups`
--

CREATE TABLE `community_groups` (
  `id` int(11) NOT NULL,
  `group_name` varchar(100) NOT NULL,
  `group_description` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `community_groups`
--

INSERT INTO `community_groups` (`id`, `group_name`, `group_description`, `created_by`, `created_at`) VALUES
(1, 'General Discussion', 'Talk about anything with fellow alumni.', 0, '2025-11-26 10:46:30'),
(2, 'Job Opportunities', 'Share job openings, hiring posts, and career guidance.', 0, '2025-11-26 10:46:30'),
(3, 'Tech Help & Programming', 'Ask tech questions and help each other.', 0, '2025-11-26 10:46:30'),
(4, 'Alumni Interaction Group', 'Official chat for alumni.', 0, '2025-11-26 10:46:30'),
(5, 'Learning Community', 'A space where alumni can ask questions, share knowledge, give advice, and support one another in learning, technology, and career-related topics.', 0, '2025-11-26 10:46:30');

-- --------------------------------------------------------

--
-- Table structure for table `group_members`
--

CREATE TABLE `group_members` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `joined_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `group_messages`
--

CREATE TABLE `group_messages` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `group_messages`
--

INSERT INTO `group_messages` (`id`, `group_id`, `user_id`, `message`, `image`, `created_at`) VALUES
(67, 3, 121, 'Hello', NULL, '2026-03-25 07:05:10'),
(68, 4, 127, 't@ngnamo', NULL, '2026-03-25 23:03:18');

-- --------------------------------------------------------

--
-- Table structure for table `insights`
--

CREATE TABLE `insights` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('success','achievement','job') NOT NULL,
  `title` varchar(255) NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `posted_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_notifications`
--

INSERT INTO `user_notifications` (`id`, `username`, `message`, `is_read`, `created_at`) VALUES
(1, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-23 15:50:16'),
(2, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-23 16:47:27'),
(3, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-23 17:05:19'),
(4, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-24 00:31:38'),
(5, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-24 00:39:28'),
(6, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-24 08:46:33'),
(7, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-24 09:00:05'),
(8, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-25 08:40:03'),
(9, 'SR22014250', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-25 08:40:03'),
(10, 'SR22014256', 'Admin sent you a reminder to update your alumni profile information.', 0, '2026-03-25 08:40:03'),
(11, 'PA22014475', 'Admin sent you a reminder to update your alumni profile information.', 0, '2026-03-25 08:40:03'),
(12, 'BO22014249', 'Admin sent you a reminder to update your alumni profile information.', 0, '2026-03-25 08:40:03'),
(13, 'MA22014476', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-25 08:40:03'),
(14, 'SM22014663', 'Admin sent you a reminder to update your alumni profile information.', 0, '2026-03-25 08:40:03'),
(15, 'MA22013054', 'Admin sent you a reminder to update your alumni profile information.', 0, '2026-03-25 08:40:03'),
(16, 'MA22014248', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-25 08:40:03'),
(17, 'SR21012938', 'Admin sent you a reminder to update your alumni profile information.', 0, '2026-03-25 08:40:03'),
(18, 'MA22014248', 'Admin sent you a reminder to update your alumni profile information.', 1, '2026-03-25 12:32:10');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` int(11) NOT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `civil_status` varchar(50) DEFAULT NULL,
  `program` varchar(255) DEFAULT NULL,
  `year` varchar(50) DEFAULT NULL,
  `campus` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `company_address` varchar(255) DEFAULT NULL,
  `date_started` date DEFAULT NULL,
  `employment_status` varchar(100) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `salary` varchar(100) DEFAULT NULL,
  `time_before_first_job` varchar(100) DEFAULT NULL,
  `unemployment_reason` varchar(255) DEFAULT NULL,
  `looking_for_work` varchar(10) DEFAULT NULL,
  `pursuing_further_studies` varchar(10) DEFAULT NULL,
  `job` varchar(255) DEFAULT NULL,
  `other_job_title` varchar(255) DEFAULT NULL,
  `job_alignment` varchar(50) DEFAULT NULL,
  `job_alignment_reason` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `student_id`, `username`, `name`, `email`, `phone`, `address`, `birth_date`, `age`, `civil_status`, `program`, `year`, `campus`, `company`, `company_address`, `date_started`, `employment_status`, `role`, `salary`, `time_before_first_job`, `unemployment_reason`, `looking_for_work`, `pursuing_further_studies`, `job`, `other_job_title`, `job_alignment`, `job_alignment_reason`, `experience`, `profile_pic`, `is_published`, `facebook`, `linkedin`) VALUES
(46, 'SR21012938', 'SR21012938', 'CHRISTIAN DEINIELLE ADRIANO ANGELES', 'christiandeinielleangeles@gmail.com', '09707563428', 'MALOLOS BULACAN', NULL, NULL, NULL, 'ACT', '2022', 'San Rafael', 'TaskUs', 'MEYCAUAYAN', '2022-08-01', 'Employed', 'Contract', '₱40,001 - ₱50,000', NULL, NULL, NULL, NULL, 'Executive Assistant', NULL, NULL, NULL, '3 years, 7 months', 'uploads/69c2a961e666b_544815623_1497771381411672_3915931455814441354_n.jpg', 1, NULL, NULL),
(48, 'MA22013054', 'MA22013054', 'JEROME JAYSON DOMINGO ARELLANO', 'jeromejaysonarellano@gmail.com', '09123456768', 'MALOLOS BULACAN', NULL, NULL, NULL, 'BSIS', '2021', 'Malolos', 'Sample Tech Company', 'city of malolos', '2022-05-01', 'Employed', 'Permanent', '₱30,001 - ₱40,000', NULL, NULL, NULL, NULL, 'Financial Analyst', NULL, NULL, NULL, '3 years, 10 months', 'uploads/69c2ac772e282_d368330d-f4d1-49e6-aed9-720b61d06b62.jpeg', 1, NULL, NULL),
(49, 'SM22014663', 'SM22014663', 'JOHN BRIAN FABOL BAUTISTA', 'capstonehosting3@gmail.com', NULL, NULL, NULL, NULL, NULL, 'HRS', '2024', 'San Miguel', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL),
(51, 'BO22014249', 'BO22014249', 'IGNACIUS ISRAEL BALENA BOCADO', 'ignaciusisraelbocado@gmail.com', '', 'Santisima Malolos Bulacan', NULL, NULL, NULL, 'ACT', '2022', 'Bocaue', 'Lancaster', 'N/A', '2024-06-01', 'Employed', 'Freelance', '₱20,001 - ₱30,000', NULL, NULL, NULL, NULL, 'Hardware Technician', NULL, NULL, NULL, '1 year, 9 months', 'uploads/69c2b3845bda2_547712690_1784697828854319_7924640585637874455_n.jpg', 1, NULL, NULL),
(52, 'PA22014475', 'PA22014475', 'JANE FRECIOUS ASELDO BERCELES', 'janefreciousberceles@gmail.com', '09123456789', 'Sta Maria, Bulacan', NULL, NULL, NULL, 'BSOM', '2021', 'Pandi', 'VERIZON', '', '2022-10-01', 'Employed', 'Part-Time', '₱50,001 - ₱70,000', NULL, NULL, NULL, NULL, 'Software Developer', NULL, NULL, NULL, '3 years, 5 months', 'uploads/69c2b55dbece8_aa11a755-c776-49f2-973a-461df12f6682.jpeg', 1, NULL, NULL),
(53, 'SR22014256', 'SR22014256', 'JOHN LOID LEODONES COLLANTES', 'johnloidcollantes@gmail.com', '09123456789', 'Dakila Malolos, Bulacan', NULL, NULL, NULL, 'BTVTED', '2023', 'San Rafael', 'Scopely', 'United Kingdom', '2024-11-01', 'Employed', 'Freelance', 'Above ₱100,000', NULL, NULL, NULL, NULL, 'Monopoly', NULL, NULL, NULL, '1 year, 4 months', 'uploads/69c2b6f1a5f6a_c4c2f81d-65ec-433b-bf09-de59e25baf66.jpeg', 1, NULL, NULL),
(54, 'SR22014250', 'SR22014250', 'MARK EMERSON YBANEZ UMALI', 'markemersonumali@gmail.com', '09123456789', 'Meycauayan Bulacan', NULL, NULL, NULL, 'ACT', '2022', 'San Rafael', 'Scopely', 'United Kingdom', '2023-10-01', 'Employed', 'Self-Employed', 'Above ₱100,000', NULL, NULL, NULL, NULL, 'Monopoly middleman', NULL, NULL, NULL, '2 years, 5 months', 'uploads/69c2bc6a90e0c_13195a74-b29a-4e3b-b886-5cc21ab14e76.jpeg', 1, NULL, NULL),
(55, 'MA22013302', 'MA22013302', 'JAYRUS MABBUN MANGALINDAN', 'cmbustos0012@gmail.com', NULL, NULL, NULL, NULL, NULL, 'HRS', '2024', 'Malolos', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL),
(57, 'MA22014476', 'MA22014476', 'CARLOS MIGUEL TOLOSA BUSTOS', 'cmbustos0012@gmail.com', '09123123322', 'MALOLOS CITY', '2002-05-02', 23, 'Single', 'BSIS', '2020', 'San Rafael', '', '', '0000-00-00', 'Unemployed', '', NULL, '', '', '', '', '', NULL, NULL, NULL, '', 'uploads/69d467d2206b3_carlosdev.png', 0, NULL, NULL),
(58, 'BO22013626', 'BO22013626', 'IAN CELSON CARTALLA TAN', 'ianatjob1@gmail.com', '09123456489', 'Guiguinto, Bulacan', '2003-02-25', 23, 'Single', 'BTVTED', '2023', 'Bocaue', 'sample', 'Manila', '2024-03-01', 'Employed', 'Permanent', NULL, '7 months to 1 year', '', '', '', 'Others', 'IT TEACHER', NULL, NULL, '2 years, 1 month', 'uploads/69ddbcc291811_iandev.png', 0, NULL, NULL),
(59, 'MA22014248', 'MA22014248', 'AMIEL DELA CRUZ AZARES', 'azaresamiel@gmail.com', '09691282070', '305 ZONE 2', '2003-03-13', 23, '', 'BSIS', '2020', 'Malolos', 'Sample Tech Company', '305 ZONE 2', '2023-10-01', 'Employed', 'Permanent', NULL, '', '', '', '', 'Others', 'IT', NULL, NULL, '2 years, 6 months', 'uploads/69e0e807d59f0_d964c801-abab-4cbf-9956-4bcca9647a41.jpeg', 0, NULL, NULL),
(60, 'MA22012345', 'MA22012345', 'AZARIEL DELA CRUZ AZARES', 'azaresamiel@gmail.com', NULL, NULL, NULL, NULL, NULL, 'BSOM', '2019', 'Malolos', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_requests`
--
ALTER TABLE `account_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_accounts`
--
ALTER TABLE `admin_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_username` (`username`);

--
-- Indexes for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_security`
--
ALTER TABLE `admin_security`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `alumni_accounts`
--
ALTER TABLE `alumni_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `alumni_archive`
--
ALTER TABLE `alumni_archive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `community_groups`
--
ALTER TABLE `community_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `group_members`
--
ALTER TABLE `group_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `group_messages`
--
ALTER TABLE `group_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `insights`
--
ALTER TABLE `insights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_requests`
--
ALTER TABLE `account_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `admin_accounts`
--
ALTER TABLE `admin_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=676;

--
-- AUTO_INCREMENT for table `admin_security`
--
ALTER TABLE `admin_security`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=431;

--
-- AUTO_INCREMENT for table `alumni_accounts`
--
ALTER TABLE `alumni_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `alumni_archive`
--
ALTER TABLE `alumni_archive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `community_groups`
--
ALTER TABLE `community_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `group_members`
--
ALTER TABLE `group_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `group_messages`
--
ALTER TABLE `group_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `insights`
--
ALTER TABLE `insights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `insights`
--
ALTER TABLE `insights`
  ADD CONSTRAINT `insights_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `alumni_accounts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
