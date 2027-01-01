-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 01 يناير 2027 الساعة 17:52
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `madartech_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `cert_code` varchar(50) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `course_title` varchar(150) NOT NULL,
  `issue_date` date NOT NULL,
  `hours` varchar(50) DEFAULT 'معتمدة'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `certificates`
--

INSERT INTO `certificates` (`id`, `cert_code`, `student_name`, `course_title`, `issue_date`, `hours`) VALUES
(1, 'MT-2026-1001', 'محمد محمود الأسطل', 'Full Stack Web Development & AI', '2026-12-15', 'معتمدة'),
(2, 'MDR-2027-0AB4A3', 'اسيا زيدان', 'Full Stack Web Development & AI', '2027-01-01', '120');

-- --------------------------------------------------------

--
-- بنية الجدول `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `instructor` varchar(100) NOT NULL,
  `hours` varchar(50) NOT NULL,
  `lessons_count` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `type` enum('free','paid') NOT NULL,
  `video_url` varchar(255) DEFAULT 'https://youtube.com',
  `level` enum('مبتدئ','متوسط','متقدم') DEFAULT 'مبتدئ',
  `what_you_learn` text DEFAULT NULL,
  `syllabus` text DEFAULT NULL,
  `instructor_bio` text DEFAULT NULL,
  `intro_video` varchar(255) DEFAULT NULL,
  `trainer_bio` text DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `image` varchar(255) DEFAULT 'assets/img/fullstack.jpg',
  `learn` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`learn`)),
  `units` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`units`)),
  `theme` varchar(20) DEFAULT 'navy',
  `videos` varchar(50) DEFAULT '12 فيديو',
  `trainer` varchar(100) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `courses`
--

INSERT INTO `courses` (`id`, `title`, `category`, `instructor`, `hours`, `lessons_count`, `price`, `type`, `video_url`, `level`, `what_you_learn`, `syllabus`, `instructor_bio`, `intro_video`, `trainer_bio`, `summary`, `image`, `learn`, `units`, `theme`, `videos`, `trainer`) VALUES
(1, 'Full Stack Web Development & AI', 'برمجة الويب', 'م. أحمد العامودي', '120 ساعة', 45, 150.00, 'paid', 'https://youtube.com', 'مبتدئ', NULL, NULL, NULL, NULL, NULL, NULL, 'assets/img/fullstack.jpg', NULL, NULL, 'navy', '12 فيديو', ''),
(2, 'أساسيات تصميم واجهات المستخدم UX/UI', 'التصميم', 'أ. سارة النجار', '20 ساعة', 12, 0.00, 'free', 'https://youtube.com', 'مبتدئ', NULL, NULL, NULL, NULL, NULL, NULL, 'assets/img/fullstack.jpg', NULL, NULL, 'navy', '12 فيديو', ''),
(3, 'الذكاء الاصطناعي للمعلّمات', 'الذكاء الاصطناعي', 'أ. آلاء الحاج', '25 ساعة', 15, 100.00, 'paid', 'https://youtube.com', 'مبتدئ', NULL, NULL, NULL, NULL, NULL, 'كيف تستخدمي أدوات الذكاء الاصطناعي بتحضير الدروس والأنشطة والتقييم خطوة بخطوة.', 'assets/img/trainees-women.jpg', NULL, NULL, 'navy', '12 فيديو', ''),
(4, 'أساسيات Front-End: HTML · CSS · JS', 'برمجة الويب', 'م. أحمد العامودي', '30 ساعة', 20, 0.00, 'free', 'https://youtube.com', 'مبتدئ', NULL, NULL, NULL, NULL, NULL, 'أول خطوة بعالم البرمجة: بتبني أول صفحة ويب إلك وبتفهم كيف بتشتغل المواقع.', 'assets/img/frontend.jpg', NULL, NULL, 'navy', '12 فيديو', ''),
(5, 'دليل العمل الحر وبناء البورتفوليو', 'العمل الحر', 'م. كريم الشوا', '18 ساعة', 10, 70.00, 'paid', 'https://youtube.com', 'مبتدئ', NULL, NULL, NULL, NULL, NULL, 'كيف تجهّز ملف أعمال احترافي وتبدأ بالحصول على أول عميل أونلاين.', 'assets/img/meeting-room.jpg', NULL, NULL, 'navy', '12 فيديو', ''),
(6, 'لقاء: معمارية الويب Web Architecture', 'لقاءات مسجّلة', 'م. أحمد العامودي', 'ساعتان', 1, 0.00, 'free', 'https://youtube.com', 'متوسط', NULL, NULL, NULL, NULL, NULL, 'تسجيل لقاء مدار المفتوح عن كيف بتنبنى أنظمة الويب وقواعد البيانات من الداخل.', 'assets/img/hero-space.jpg', NULL, NULL, 'navy', '12 فيديو', '');

-- --------------------------------------------------------

--
-- بنية الجدول `discussions`
--

CREATE TABLE `discussions` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `question` text NOT NULL,
  `reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `student_progress`
--

CREATE TABLE `student_progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` varchar(50) NOT NULL,
  `lesson_title` varchar(150) NOT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `github_link` varchar(255) NOT NULL,
  `status` enum('قيد المراجعة','مقبول') DEFAULT 'قيد المراجعة',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `plan_type` enum('course','monthly') NOT NULL,
  `course_id` varchar(50) DEFAULT NULL,
  `payment_method` enum('بنك فلسطين','جوال باي','PayPal','كاش بمقر مدار') NOT NULL,
  `reference_no` varchar(100) NOT NULL,
  `status` enum('قيد المراجعة','مفعّل','مرفوض') DEFAULT 'قيد المراجعة',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','admin') DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`) VALUES
(1, 'asia', 'a053656565@gmail.com', '$2y$10$K8CGfGnQW9s29Hi7eB4/UOjKnsKIxS.0P37bDmFqGYOKB02v99gca', 'admin'),
(3, 'asia zeidan', 'asia0599@gmail.com', '$2y$10$GT3XWaojgsQ3HYOUYOaVo.lHLv2mAOaabX6khqOsJHNKlfniIvy96', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cert_code` (`cert_code`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `discussions`
--
ALTER TABLE `discussions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_progress`
--
ALTER TABLE `student_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_progress` (`user_id`,`course_id`,`lesson_title`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `discussions`
--
ALTER TABLE `discussions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_progress`
--
ALTER TABLE `student_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
