-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 13, 2026 at 04:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-02-13 13:18:59');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `author` varchar(100) NOT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `available_qty` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `category_id`, `author`, `isbn`, `price`, `quantity`, `available_qty`, `created_at`, `image`) VALUES
(1, 'Mastering PHP 8', 4, 'John Doe', 'PHP-001', 500.00, 10, 10, '2026-01-12 06:58:51', 'book_php.jpg'),
(2, 'JavaScript Essentials', 4, 'Jane Smith', 'JS-002', 450.00, 5, 4, '2026-01-12 06:58:51', 'book_js.jpg'),
(3, 'The Great Gatsby', 1, 'F. Scott Fitzgerald', 'FIC-001', 300.00, 5, 5, '2026-01-12 07:02:06', 'book_fic-001.jpg'),
(4, '1984', 1, 'George Orwell', 'FIC-002', 350.00, 8, 8, '2026-01-12 07:02:08', 'book_fic-002.jpg'),
(5, 'A Brief History of Time', 2, 'Stephen Hawking', 'SCI-001', 450.00, 4, 4, '2026-01-12 07:02:09', 'book_sci-001.jpg'),
(6, 'Sapiens', 3, 'Yuval Noah Harari', 'HIS-001', 550.00, 12, 11, '2026-01-12 07:02:10', 'book_his-001.jpg'),
(7, 'Clean Code', 4, 'Robert C. Martin', 'TECH-001', 700.00, 10, 9, '2026-01-12 07:02:13', 'book_tech-001.jpg'),
(8, 'The Pragmatic Programmer', 4, 'Andrew Hunt', 'TECH-002', 650.00, 6, 6, '2026-01-12 07:02:14', 'book_tech-002.jpg'),
(9, 'Dune', 1, 'Frank Herbert', 'FIC-003', 400.00, 7, 7, '2026-01-12 07:02:18', 'book_fic-003.jpg'),
(10, 'Cosmos', 2, 'Carl Sagan', 'SCI-002', 500.00, 5, 5, '2026-01-12 07:02:20', 'book_sci-002.jpg'),
(11, 'The Art of War', 3, 'Sun Tzu', 'HIS-002', 250.00, 15, 14, '2026-01-12 07:02:23', 'book_his-002.jpg'),
(12, 'Introduction to Algorithms', 4, 'Thomas H. Cormen', 'TECH-003', 900.00, 11, 1, '2026-01-12 07:02:24', 'book_tech-003.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `status`, `created_at`) VALUES
(1, 'Fiction', 1, '2026-02-13 13:18:59'),
(2, 'Science', 1, '2026-02-13 13:18:59'),
(3, 'History', 1, '2026-02-13 13:18:59'),
(4, 'Technology', 1, '2026-02-13 13:18:59');

-- --------------------------------------------------------

--
-- Table structure for table `issued_books`
--

CREATE TABLE `issued_books` (
  `id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `return_date` date NOT NULL,
  `return_status` enum('pending','issued','returned','rejected','canceled') DEFAULT 'pending',
  `actual_return_date` date DEFAULT NULL,
  `fine` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issued_books`
--

INSERT INTO `issued_books` (`id`, `book_id`, `user_id`, `issue_date`, `return_date`, `return_status`, `actual_return_date`, `fine`, `created_at`) VALUES
(1, 11, 1, '2026-01-21', '2026-02-18', 'returned', '2026-01-12', 0.00, '2026-01-12 07:04:08'),
(2, 2, 1, '2026-01-12', '2026-01-26', 'issued', NULL, 0.00, '2026-01-12 07:09:05'),
(4, 6, 1, '2026-01-13', '2026-01-16', 'issued', NULL, 0.00, '2026-01-12 07:20:34'),
(5, 7, 1, '2026-01-18', '2026-01-21', 'issued', NULL, 0.00, '2026-01-12 07:42:00'),
(6, 11, 2, '2026-01-22', '2026-01-25', 'issued', NULL, 0.00, '2026-01-12 07:47:40'),
(7, 12, 2, '2026-01-12', '2026-01-26', 'issued', NULL, 0.00, '2026-01-12 08:00:21'),
(8, 11, 1, '2026-01-12', '2026-01-26', 'returned', '2026-01-12', 0.00, '2026-01-12 08:02:20'),
(9, 12, 1, '2026-02-13', '2026-02-14', 'pending', NULL, 0.00, '2026-02-13 15:15:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','blocked') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `status`, `created_at`) VALUES
(1, 'sanghani akshit', 'sa@gmail.com', '$2y$10$dtJ6mPha.vNtTwDY64Boz.bcq8IyDiaoZrjkAmKnaiSHYGIrwRmqO', '9265278241', 'kalavad', 'active', '2026-01-12 05:57:11'),
(2, 'rahul', 'ra@gmail.com', '$2y$10$JsYv1J02jDNV2ra4Eoh16uIQ1ixTcs4xtYP.3KJr2X2ooQ7oRtn66', '45565656510', 'gondal', 'active', '2026-01-12 07:47:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `issued_books`
--
ALTER TABLE `issued_books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `issued_books`
--
ALTER TABLE `issued_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `issued_books`
--
ALTER TABLE `issued_books`
  ADD CONSTRAINT `issued_books_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `issued_books_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
