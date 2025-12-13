-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- 생성 시간: 25-12-13 11:33
-- 서버 버전: 10.4.32-MariaDB
-- PHP 버전: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 데이터베이스: `userdb`
--

-- --------------------------------------------------------

--
-- 테이블 구조 `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `writer` varchar(50) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 테이블의 덤프 데이터 `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `writer`, `content`, `created_at`) VALUES
(3, 42, 'gjstndla', '123', '2025-12-13 09:28:11'),
(4, 42, 'gjstndla', 'sdg', '2025-12-13 09:41:12'),
(5, 49, 'gjstndla', '12a', '2025-12-13 09:58:31'),
(6, 40, 'gjstndla', 'rqew', '2025-12-13 09:58:40'),
(7, 41, 'gjstndla', '44', '2025-12-13 09:58:46'),
(8, 50, 'gjstndla', 'qwr', '2025-12-13 10:24:40');

-- --------------------------------------------------------

--
-- 테이블 구조 `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `writer` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `category` varchar(50) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 테이블의 덤프 데이터 `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `writer`, `created_at`, `category`, `image_path`) VALUES
(40, '안녕하세요', '123', 'gjstndla', '2025-12-10 17:37:01', '자유', NULL),
(41, '2번째 게시글', '이것은 게시글', 'gjstndla', '2025-12-10 17:37:17', '공지', NULL),
(42, '뭘 적어야할까', '흠sdg', 'gjstndla', '2025-12-10 17:37:31', '질문', NULL),
(49, '후기 입니다', '123', 'gjstndla', '2025-12-13 09:41:50', '후기', NULL),
(50, 'dsaga', 'adsgadsg', 'gjstndla', '2025-12-13 10:24:32', '자유', NULL);

-- --------------------------------------------------------

--
-- 테이블 구조 `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 테이블의 덤프 데이터 `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'testuser', 'testpass123', 'test@example.com', '2025-04-11 22:56:38'),
(2, 'gjstndla', '$2y$10$o5t7Ul9Y1eqvWIUnlg8OeOp2Baavu0V2KprxX/zcf.8eqJvrqKFGe', NULL, '2025-04-11 23:06:50'),
(3, 'tlsgusgh', '5e07d67929e97156e29b2530efdfea5ee07266d60b9942878ac1727b9c73eabb', NULL, '2025-04-12 22:30:31'),
(4, '', 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855', NULL, '2025-04-14 07:36:30'),
(5, 'rhksflwk', 'c05065087d35e590218f15b2f6e5fa14b85afc3a24508a62d8b244dad0d9b19b', NULL, '2025-04-14 07:37:12'),
(6, 'rladbs', '6a33a61a19e5b52065c179653cfbf176bd363badebc4e966512f6d98310264d9', NULL, '2025-06-08 15:45:12'),
(7, 'rladbstn', '04c957271cb52a459b82d70eb888213d6a276b16550172d682935625475ccbd3', NULL, '2025-06-08 15:47:37'),
(8, 'qlkasml', '44c0364d9a276c68718470889af0be59fba82bd625af075d9cca211b33cb03f7', NULL, '2025-06-08 15:48:40'),
(9, 'dbstn', 'a39a4f5765ecad8174c40e37decee523394516dc6bc58fa406668e0edb92a1f9', NULL, '2025-06-09 19:03:07'),
(10, 'thdwnsdh', '$2y$10$AHLnGMumJlj/J0KHdyhAkOP4o.rqHLoDA4/C1BoH9w6yPWMN08uqe', NULL, '2025-12-13 09:30:48'),
(11, 'origui', '$2y$10$/koK4Tj978CDOHaMIQGOkeCHpJAtjt3vMM5ubkMANkhlfB2wGT2cC', NULL, '2025-12-13 09:31:39'),
(12, 'dhalswo', '$2y$10$qYgu0ZSpjmNOesqZlx98XuFD5Vrf2IdXB64Mw0DfMK.7Dr35Mg3cS', NULL, '2025-12-13 10:25:17');

--
-- 덤프된 테이블의 인덱스
--

--
-- 테이블의 인덱스 `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`);

--
-- 테이블의 인덱스 `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- 테이블의 인덱스 `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- 덤프된 테이블의 AUTO_INCREMENT
--

--
-- 테이블의 AUTO_INCREMENT `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- 테이블의 AUTO_INCREMENT `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- 테이블의 AUTO_INCREMENT `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- 덤프된 테이블의 제약사항
--

--
-- 테이블의 제약사항 `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
