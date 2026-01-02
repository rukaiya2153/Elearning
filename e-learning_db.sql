-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jan 02, 2026 at 05:55 AM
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
-- Database: `e-learning_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `name`) VALUES
(4, 'hirali', 'hirali@123', '');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `category`, `description`, `price`, `duration`, `created_at`, `image`) VALUES
(3, 'java', 'java', 'tutorials', 2000.00, '60 days', '2025-12-08 18:08:07', 'uploads/courses/17652203301116.png'),
(4, 'python', 'full course', 'full course', 3000.00, '100 days', '2025-12-08 19:00:32', 'uploads/courses/1765220432110.png'),
(5, 'php', 'php', 'php brief course', 3500.00, '45 days', '2025-12-08 19:02:25', 'uploads/courses/1765220545228.png'),
(6, 'SQL', 'SQL', 'full course', 3000.00, '15 days', '2025-12-21 15:02:27', 'uploads/courses/1766329347487.png'),
(11, 'web development', 'Tech', 'html, css, js', 500.00, '15 days', '2026-01-02 04:33:46', 'uploads/courses/1767328426430.png');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `completed` tinyint(1) DEFAULT 0,
  `score` int(11) DEFAULT 0,
  `progress_percentage` int(11) DEFAULT 0,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_accessed` timestamp NULL DEFAULT NULL,
  `total_time_spent` int(11) DEFAULT 0 COMMENT 'in minutes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `type` enum('percent','fixed') DEFAULT NULL,
  `value` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `course_id`, `type`, `value`, `start_date`, `end_date`) VALUES
(11, 1, 'percent', 50.00, '2020-01-01', '2035-12-31'),
(12, 5, 'percent', 20.00, '2025-12-24', '2025-12-04'),
(14, 3, 'fixed', 500.00, '2026-01-01', '2026-01-05');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `course_id`, `amount`, `payment_date`) VALUES
(1, 1, 3, 2000.00, '2025-12-31 11:20:43'),
(2, 1, 3, 2000.00, '2025-12-31 11:23:12'),
(3, 1, 6, 3000.00, '2025-12-31 11:25:19'),
(4, 1, 6, 3000.00, '2025-12-31 11:28:43'),
(5, 1, 5, 3500.00, '2025-12-31 11:32:58'),
(6, 1, 6, 3000.00, '2025-12-31 11:34:11'),
(7, 1, 5, 3500.00, '2025-12-31 20:16:32'),
(8, 1, 6, 3000.00, '2025-12-31 20:23:53'),
(9, 1, 6, 3000.00, '2025-12-31 20:39:15'),
(10, 1, 4, 3000.00, '2025-12-31 20:40:00'),
(11, 1, 4, 3000.00, '2025-12-31 20:40:05'),
(12, 1, 6, 3000.00, '2025-12-31 20:41:09'),
(13, 1, 6, 3000.00, '2025-12-31 20:45:05'),
(14, 1, 6, 3000.00, '2025-12-31 20:50:49'),
(15, 1, 6, 3000.00, '2025-12-31 20:51:24'),
(16, 1, 5, 3500.00, '2025-12-31 20:51:50'),
(17, 1, 5, 3500.00, '2025-12-31 20:56:45'),
(18, 1, 5, 3500.00, '2025-12-31 20:58:05'),
(19, 1, 6, 3000.00, '2025-12-31 20:59:33'),
(20, 1, 6, 3000.00, '2025-12-31 20:59:37'),
(21, 1, 6, 3000.00, '2025-12-31 21:09:56'),
(22, 1, 4, 3000.00, '2025-12-31 21:10:23'),
(23, 1, 6, 3000.00, '2025-12-31 22:32:05'),
(24, 1, 6, 3000.00, '2025-12-31 22:39:39'),
(25, 1, 6, 3000.00, '2025-12-31 22:39:49'),
(26, 1, 4, 3000.00, '2025-12-31 22:40:14'),
(27, 1, 4, 3000.00, '2025-12-31 22:52:33'),
(28, 1, 3, 2000.00, '2025-12-31 22:53:43'),
(29, 1, 3, 2000.00, '2025-12-31 23:01:41'),
(30, 1, 3, 2000.00, '2025-12-31 23:05:43'),
(31, 1, 3, 2000.00, '2025-12-31 23:06:48'),
(32, 1, 3, 2000.00, '2025-12-31 23:32:59'),
(33, 1, 4, 3000.00, '2025-12-31 23:33:54'),
(34, 1, 6, 3000.00, '2025-12-31 23:34:20'),
(35, 1, 6, 3000.00, '2025-12-31 23:44:52'),
(36, 1, 6, 3000.00, '2025-12-31 23:45:25'),
(37, 1, 6, 3000.00, '2025-12-31 23:45:31'),
(38, 1, 6, 3000.00, '2025-12-31 23:46:40'),
(39, 1, 6, 3000.00, '2025-12-31 23:51:54'),
(40, 1, 6, 3000.00, '2025-12-31 23:55:28'),
(41, 1, 3, 2000.00, '2025-12-31 23:59:22'),
(42, 1, 3, 2000.00, '2025-12-31 23:59:29'),
(43, 1, 6, 3000.00, '2026-01-01 00:26:53'),
(44, 1, 3, 2000.00, '2026-01-01 00:43:32'),
(45, 1, 6, 3000.00, '2026-01-01 01:04:58'),
(46, 1, 6, 3000.00, '2026-01-01 01:17:30'),
(47, 1, 6, 3000.00, '2026-01-01 01:18:07'),
(48, 1, 6, 3000.00, '2026-01-01 01:21:52'),
(49, 1, 3, 2000.00, '2026-01-01 01:28:34'),
(50, 1, 3, 2000.00, '2026-01-01 01:34:16'),
(51, 1, 3, 2000.00, '2026-01-01 01:34:55'),
(52, 1, 3, 2000.00, '2026-01-01 01:40:28'),
(53, 1, 6, 3000.00, '2026-01-01 01:40:59'),
(54, 1, 3, 2000.00, '2026-01-01 01:49:59'),
(55, 1, 3, 2000.00, '2026-01-01 01:58:13'),
(56, 1, 3, 2000.00, '2026-01-01 01:58:52'),
(57, 1, 6, 3000.00, '2026-01-01 02:00:54'),
(58, 1, 6, 3000.00, '2026-01-01 02:04:06'),
(59, 1, 6, 3000.00, '2026-01-01 02:15:12'),
(60, 1, 6, 3000.00, '2026-01-01 02:31:38'),
(61, 1, 6, 3000.00, '2026-01-01 02:34:14'),
(62, 1, 6, 3000.00, '2026-01-01 02:43:42'),
(63, 1, 6, 3000.00, '2026-01-01 02:51:04'),
(64, 1, 3, 2000.00, '2026-01-01 07:52:21'),
(65, 1, 4, 3000.00, '2026-01-01 12:05:33'),
(66, 1, 6, 3000.00, '2026-01-01 12:50:09'),
(67, 1, 6, 3000.00, '2026-01-01 12:50:32'),
(68, 1, 3, 2000.00, '2026-01-02 08:30:32'),
(69, 1, 4, 3000.00, '2026-01-02 10:01:34'),
(70, 1, 4, 3000.00, '2026-01-02 10:02:12'),
(71, 1, 4, 3000.00, '2026-01-02 10:02:30');

-- --------------------------------------------------------

--
-- Table structure for table `qna`
--

CREATE TABLE `qna` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `option1` varchar(255) NOT NULL,
  `option2` varchar(255) NOT NULL,
  `option3` varchar(255) NOT NULL,
  `option4` varchar(255) NOT NULL,
  `correct_ans` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `answer` text DEFAULT NULL,
  `answered_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qna`
--

INSERT INTO `qna` (`id`, `course_id`, `question`, `option1`, `option2`, `option3`, `option4`, `correct_ans`, `created_at`, `answer`, `answered_at`) VALUES
(1, 3, 'Which keyword is used to inherit a class in Java?', 'extends', 'implements', 'inherits', 'super', 1, '2025-12-31 05:50:32', NULL, NULL),
(2, 3, 'Which method is the entry point of Java program?', 'start()', 'main()', 'run()', 'init()', 2, '2025-12-31 05:50:32', NULL, NULL),
(3, 3, 'Which datatype is used to store decimal values?', 'int', 'float', 'char', 'boolean', 2, '2025-12-31 05:50:32', NULL, NULL),
(4, 4, 'Which keyword is used to define a function in Python?', 'function', 'define', 'def', 'func', 3, '2025-12-31 05:50:32', NULL, NULL),
(5, 4, 'Which data type is immutable?', 'List', 'Dictionary', 'Set', 'Tuple', 4, '2025-12-31 05:50:32', NULL, NULL),
(6, 4, 'Which symbol is used for comments in Python?', '//', '#', '/* */', '--', 2, '2025-12-31 05:50:32', NULL, NULL),
(7, 5, 'Which symbol is used to declare a variable in PHP?', '$', '@', '#', '%', 1, '2025-12-31 05:50:32', NULL, NULL),
(8, 5, 'Which function is used to connect MySQL in PHP?', 'mysqli_connect()', 'mysql_connect()', 'pdo_connect()', 'db_connect()', 1, '2025-12-31 05:50:32', NULL, NULL),
(9, 5, 'Which method is used to send form data securely?', 'GET', 'POST', 'REQUEST', 'FETCH', 2, '2025-12-31 05:50:32', NULL, NULL),
(10, 6, 'Which SQL command is used to retrieve data?', 'INSERT', 'UPDATE', 'SELECT', 'DELETE', 3, '2025-12-31 05:50:32', NULL, NULL),
(11, 6, 'Which constraint ensures unique values?', 'PRIMARY KEY', 'FOREIGN KEY', 'NOT NULL', 'CHECK', 1, '2025-12-31 05:50:32', NULL, NULL),
(12, 6, 'Which command removes all records but keeps table structure?', 'DROP', 'DELETE', 'TRUNCATE', 'REMOVE', 3, '2025-12-31 05:50:32', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_attempts`
--

CREATE TABLE `quiz_attempts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT 0,
  `course_id` int(11) NOT NULL,
  `qna_id` int(11) NOT NULL,
  `selected_option` tinyint(4) NOT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_attempts`
--

INSERT INTO `quiz_attempts` (`id`, `user_id`, `course_id`, `qna_id`, `selected_option`, `attempted_at`) VALUES
(1, 1, 5, 7, 1, '2025-12-31 06:03:14'),
(2, 1, 5, 8, 1, '2025-12-31 06:03:14'),
(3, 1, 5, 9, 2, '2025-12-31 06:03:14'),
(4, 1, 4, 4, 1, '2025-12-31 15:10:25'),
(5, 1, 4, 5, 1, '2025-12-31 15:10:25'),
(6, 1, 4, 6, 3, '2025-12-31 15:10:25'),
(7, 1, 3, 1, 1, '2025-12-31 17:36:02'),
(8, 1, 3, 2, 2, '2025-12-31 17:36:02'),
(9, 1, 3, 3, 2, '2025-12-31 17:36:02'),
(10, 1, 3, 1, 1, '2025-12-31 17:37:00'),
(11, 1, 3, 2, 2, '2025-12-31 17:37:00'),
(12, 1, 3, 3, 2, '2025-12-31 17:37:00'),
(13, 1, 6, 10, 3, '2025-12-31 18:04:42'),
(14, 1, 6, 11, 1, '2025-12-31 18:04:42'),
(15, 1, 6, 12, 3, '2025-12-31 18:04:42'),
(16, 1, 6, 10, 3, '2025-12-31 18:15:15'),
(17, 1, 6, 11, 1, '2025-12-31 18:15:15'),
(18, 1, 6, 12, 3, '2025-12-31 18:15:15'),
(19, 1, 6, 10, 3, '2025-12-31 18:15:44'),
(20, 1, 6, 11, 1, '2025-12-31 18:15:44'),
(21, 1, 6, 12, 3, '2025-12-31 18:15:44'),
(22, 1, 6, 10, 3, '2025-12-31 18:22:10'),
(23, 1, 6, 11, 1, '2025-12-31 18:22:10'),
(24, 1, 6, 12, 3, '2025-12-31 18:22:10'),
(25, 1, 6, 10, 3, '2025-12-31 18:25:45'),
(26, 1, 6, 11, 1, '2025-12-31 18:25:45'),
(27, 1, 6, 12, 3, '2025-12-31 18:25:45'),
(28, 1, 3, 1, 1, '2025-12-31 18:29:38'),
(29, 1, 3, 2, 2, '2025-12-31 18:29:38'),
(30, 1, 3, 3, 2, '2025-12-31 18:29:38'),
(31, 1, 6, 10, 3, '2025-12-31 19:35:12'),
(32, 1, 6, 11, 1, '2025-12-31 19:35:12'),
(33, 1, 6, 12, 3, '2025-12-31 19:35:12'),
(34, 1, 6, 10, 3, '2025-12-31 19:48:20'),
(35, 1, 6, 11, 1, '2025-12-31 19:48:20'),
(36, 1, 6, 12, 3, '2025-12-31 19:48:20'),
(37, 1, 3, 1, 1, '2025-12-31 19:58:46'),
(38, 1, 3, 2, 2, '2025-12-31 19:58:46'),
(39, 1, 3, 3, 2, '2025-12-31 19:58:46'),
(40, 1, 3, 1, 1, '2025-12-31 20:04:27'),
(41, 1, 3, 2, 2, '2025-12-31 20:04:27'),
(42, 1, 3, 3, 2, '2025-12-31 20:04:27'),
(43, 1, 3, 1, 1, '2025-12-31 20:20:11'),
(44, 1, 3, 2, 2, '2025-12-31 20:20:11'),
(45, 1, 3, 3, 2, '2025-12-31 20:20:11'),
(46, 1, 3, 1, 1, '2025-12-31 20:28:22'),
(47, 1, 3, 2, 2, '2025-12-31 20:28:22'),
(48, 1, 3, 3, 2, '2025-12-31 20:28:22'),
(49, 1, 6, 10, 3, '2025-12-31 20:34:16'),
(50, 1, 6, 11, 1, '2025-12-31 20:34:16'),
(51, 1, 6, 12, 3, '2025-12-31 20:34:16'),
(52, 1, 6, 10, 3, '2025-12-31 20:45:23'),
(53, 1, 6, 11, 1, '2025-12-31 20:45:23'),
(54, 1, 6, 12, 3, '2025-12-31 20:45:23'),
(55, 1, 6, 10, 3, '2025-12-31 21:01:53'),
(56, 1, 6, 11, 1, '2025-12-31 21:01:53'),
(57, 1, 6, 12, 3, '2025-12-31 21:01:53'),
(58, 1, 6, 10, 3, '2025-12-31 21:04:33'),
(59, 1, 6, 11, 1, '2025-12-31 21:04:33'),
(60, 1, 6, 12, 3, '2025-12-31 21:04:33'),
(61, 1, 6, 10, 3, '2025-12-31 21:13:54'),
(62, 1, 6, 11, 1, '2025-12-31 21:13:54'),
(63, 1, 6, 12, 3, '2025-12-31 21:13:54'),
(64, 1, 6, 10, 3, '2025-12-31 21:21:15'),
(65, 1, 6, 11, 1, '2025-12-31 21:21:15'),
(66, 1, 6, 12, 3, '2025-12-31 21:21:15'),
(67, 1, 3, 1, 1, '2026-01-01 02:22:34'),
(68, 1, 3, 2, 2, '2026-01-01 02:22:34'),
(69, 1, 3, 3, 2, '2026-01-01 02:22:34'),
(70, 1, 4, 4, 4, '2026-01-01 06:36:47'),
(71, 1, 4, 5, 4, '2026-01-01 06:36:47'),
(72, 1, 4, 6, 3, '2026-01-01 06:36:47'),
(73, 1, 6, 10, 3, '2026-01-01 07:20:45'),
(74, 1, 6, 11, 1, '2026-01-01 07:20:45'),
(75, 1, 6, 12, 3, '2026-01-01 07:20:45'),
(76, 1, 3, 1, 1, '2026-01-02 03:00:42'),
(77, 1, 3, 2, 2, '2026-01-02 03:00:42'),
(78, 1, 3, 3, 2, '2026-01-02 03:00:42'),
(79, 1, 4, 4, 3, '2026-01-02 04:31:49'),
(80, 1, 4, 5, 1, '2026-01-02 04:31:49'),
(81, 1, 4, 6, 2, '2026-01-02 04:31:49'),
(82, 1, 4, 4, 4, '2026-01-02 04:32:21'),
(83, 1, 4, 5, 3, '2026-01-02 04:32:21'),
(84, 1, 4, 6, 4, '2026-01-02 04:32:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `joined` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `profile_photo`, `created_at`, `joined`) VALUES
(1, 'Raj Patel', 'rajvi@example.com', NULL, '2025-12-09 00:06:32', '2025-12-08 15:47:59'),
(2, 'Diya Shah', 'divya@example.com', NULL, '2025-12-09 00:06:32', '2025-12-08 15:47:59'),
(3, 'Hiral Mehta', 'hiral@example.com', NULL, '2025-12-09 00:06:32', '2025-12-08 15:47:59'),
(4, 'Aarav Patel', 'aarav@example.com', NULL, '2025-12-09 00:06:32', '2025-12-08 16:07:16'),
(5, 'Krisha Mehta', 'krisha@example.com', NULL, '2025-12-09 00:06:32', '2025-12-08 16:07:16');

-- --------------------------------------------------------

--
-- Table structure for table `users_login`
--

CREATE TABLE `users_login` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_login`
--

INSERT INTO `users_login` (`id`, `name`, `email`) VALUES
(1, 'Purvesh Sakdecha', 'purvesh12@gmail.com'),
(2, 'Diya Gajjar', 'diya1220@gmail.com'),
(3, 'Meena Gajjar', 'meena12345@gmail.com'),
(4, 'Dhanush Gajjar', 'dhanush123@gmail.com'),
(5, 'Rukaiya', 'rukaiyasirpurwal@gmail.com'),
(6, 'Harry Potter', 'harry1@gmail.com'),
(7, 'Raja Sharma', 'raja134@gmail.com'),
(8, 'Marry', 'marry12@gmail.com'),
(9, 'Rukaiya', 'rukaiya1@gmail.com'),
(10, 'Diya', 'diya@gmail.com'),
(11, 'hirali', 'hirali123@gmail.com'),
(12, 'abc', 'abc@gamil.com'),
(13, 'Diya Gajjar', 'diyagajjar1220@gmail.com'),
(14, 'Hirali', 'hirali1@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `users_user`
--

CREATE TABLE `users_user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_achievements`
--

CREATE TABLE `user_achievements` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `achievement_type` enum('course_completion','perfect_score','fast_learner','streak') NOT NULL,
  `achievement_data` text DEFAULT NULL COMMENT 'JSON data',
  `earned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_certificates`
--

CREATE TABLE `user_certificates` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `certificate_name` varchar(255) DEFAULT NULL,
  `issued_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_certificates`
--

INSERT INTO `user_certificates` (`id`, `user_id`, `course_id`, `certificate_name`, `issued_at`) VALUES
(1, 7, 6, 'Figma Certificate', '2025-12-22 18:06:52'),
(2, 7, 101, 'Web Development Certificate', '2025-12-22 18:34:24'),
(3, 7, 2, 'Python Programming Certificate', '2025-12-22 18:38:53'),
(4, 7, 4, 'Critical Thinking Certificate', '2025-12-22 18:39:20'),
(5, 1, 2, 'Python Programming Certificate', '2025-12-23 11:44:53'),
(6, 1, 2, 'Python Programming Certificate', '2025-12-23 12:05:26'),
(7, 1, 5, 'php_Certificate.pdf', '2025-12-31 06:03:16'),
(8, 1, 3, 'java_Certificate.pdf', '2026-01-01 02:22:40'),
(9, 1, 6, 'SQL_Certificate.pdf', '2026-01-01 07:20:50'),
(10, 1, 3, 'java_Certificate.pdf', '2026-01-02 03:00:46'),
(11, 1, 4, 'python_Certificate.pdf', '2026-01-02 04:31:52');

-- --------------------------------------------------------

--
-- Table structure for table `user_progress`
--

CREATE TABLE `user_progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `module_type` enum('video','quiz','assignment') NOT NULL,
  `module_id` int(11) NOT NULL,
  `completed` tinyint(1) DEFAULT 0,
  `score` decimal(5,2) DEFAULT 0.00,
  `time_spent` int(11) DEFAULT 0 COMMENT 'in minutes',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_progress`
--

INSERT INTO `user_progress` (`id`, `user_id`, `course_id`, `module_type`, `module_id`, `completed`, `score`, `time_spent`, `completed_at`, `created_at`) VALUES
(1, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 15:09:15'),
(2, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 18:21:55'),
(30, 1, 3, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 20:04:16'),
(31, 1, 3, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 20:04:55'),
(32, 1, 3, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 20:10:28'),
(33, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 20:10:59'),
(34, 1, 3, 'video', 1, 1, 10.00, 1, NULL, '2025-12-31 20:19:59'),
(37, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 20:30:54'),
(38, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 20:34:06'),
(40, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 21:01:38'),
(41, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 21:04:14'),
(42, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 21:13:42'),
(43, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2025-12-31 21:21:04'),
(44, 1, 3, 'video', 0, 0, 0.00, 0, NULL, '2026-01-01 02:22:21'),
(45, 1, 4, 'video', 0, 0, 0.00, 0, NULL, '2026-01-01 06:35:33'),
(46, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2026-01-01 07:20:09'),
(47, 1, 6, 'video', 0, 0, 0.00, 0, NULL, '2026-01-01 07:20:32'),
(48, 1, 3, 'video', 0, 0, 0.00, 0, NULL, '2026-01-02 03:00:32'),
(49, 1, 4, 'video', 0, 0, 0.00, 0, NULL, '2026-01-02 04:31:34'),
(50, 1, 4, 'video', 0, 0, 0.00, 0, NULL, '2026-01-02 04:32:12'),
(51, 1, 4, 'video', 0, 0, 0.00, 0, NULL, '2026-01-02 04:32:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qna`
--
ALTER TABLE `qna`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users_login`
--
ALTER TABLE `users_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_user`
--
ALTER TABLE `users_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_achievements`
--
ALTER TABLE `user_achievements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_achievements` (`user_id`);

--
-- Indexes for table `user_certificates`
--
ALTER TABLE `user_certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `user_progress`
--
ALTER TABLE `user_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `idx_user_progress` (`user_id`,`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `qna`
--
ALTER TABLE `qna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users_login`
--
ALTER TABLE `users_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users_user`
--
ALTER TABLE `users_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_achievements`
--
ALTER TABLE `user_achievements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_certificates`
--
ALTER TABLE `user_certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user_progress`
--
ALTER TABLE `user_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `user_achievements`
--
ALTER TABLE `user_achievements`
  ADD CONSTRAINT `user_achievements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users_login` (`id`);

--
-- Constraints for table `user_certificates`
--
ALTER TABLE `user_certificates`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users_login` (`id`),
  ADD CONSTRAINT `user_certificates_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users_login` (`id`);

--
-- Constraints for table `user_progress`
--
ALTER TABLE `user_progress`
  ADD CONSTRAINT `user_progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users_login` (`id`),
  ADD CONSTRAINT `user_progress_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
