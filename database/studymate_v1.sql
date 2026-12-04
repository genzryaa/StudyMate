-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2026 at 12:31 PM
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
-- Database: `studymate_v1`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` enum('General','Academic','Events','News') NOT NULL DEFAULT 'General',
  `status` enum('Published','Draft') NOT NULL DEFAULT 'Draft',
  `content` text NOT NULL,
  `author_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `category`, `status`, `content`, `author_id`, `created_at`, `image`) VALUES
(3, '7 Secret Methods for Studying Effectively', 'Academic', 'Published', 'Do you ever feel that following effective methods for studying is worthwhile? Well, following effective methods for studying can make a significant difference in your academic success. Several secret methods can enhance your learning experience and boost your retention and comprehension. In this blog, we’ll unveil 7 secret methods for studying that can help you achieve your academic goals.\r\n\r\n7 Secret Methods for Studying Effectively \r\n1. Active Recall\r\nActive recall is a powerful technique that involves actively engaging with the material you’re studying. Instead of passively reading or highlighting text, actively recall information from memory. This can be done through flashcards, self-quizzing, or summarizing what you’ve learned in your own words. Active recall strengthens memory retention by forcing your brain to retrieve information, reinforcing neural connections.\r\n\r\n2. Spaced Repetition\r\nSpaced repetition is a scientifically proven method for long-term retention. Instead of cramming all your studying into one session, distribute it over multiple sessions. Review and revisit the material at increasing intervals over time, with longer gaps between each review. This approach leverages the spacing effect, which enhances memory consolidation and helps you remember information for the long haul.\r\n\r\n3. Mind Mapping\r\nMind mapping is an excellent method for visual learners. Create diagrams or mind maps to organize complex information hierarchically. Start with a central concept and branch out with related ideas, connecting them with lines or arrows. This technique helps you grasp the big picture while also breaking down complex topics into digestible parts.\r\n\r\n4. Pomodoro Technique\r\nThe Pomodoro Technique is designed to combat this by breaking your study sessions into focused intervals. Work for 25 minutes, then take a 5-minute break. Repeat this cycle three times, and after completing four cycles, take a more extended break of 15-30 minutes. This method enhances productivity and prevents burnout.\r\n\r\n5. Cornell Note-Taking System\r\nEffective note-taking is crucial for retaining information during lectures or while reading textbooks. The Cornell Note-Taking System is a structured method that divides your notes into three sections: the main notes, cues or questions, and a summary. This organisation makes it easier to review and study your notes effectively.\r\n\r\n6. Teaching Someone Else\r\nOne of the most effective ways from 7 Secret Methods for Studying to solidify your understanding of a subject is to teach it to someone else. Whether it’s a friend, family member, or even an imaginary student, explaining concepts in your own words forces you to clarify your understanding and identify any gaps in your knowledge. Teaching others reinforces your own learning.\r\n\r\n7. Optimise Your Environment\r\nYour study environment plays a crucial role in your productivity. Ensure your study space is well-lit, comfortable, and free from distractions. If needed, use tools like noise-cancelling headphones, ambient music, or white noise. Keep your study area organized to minimize distractions and maximize focus.\r\n\r\nFollowing the effective 7 secret methods for studying can hone your academic performance. Also, this can provide you with a strong foundation to enhance your learning experience. Whether you’re preparing for exams, pursuing a new hobby, or acquiring new skills, incorporating these techniques into your study routine can make a significant difference in your success. You know the key to effective studying is consistency and adaptability. ', 3, '2026-01-04 10:49:27', '1767523767_blog.png');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `class_name` varchar(255) DEFAULT NULL,
  `mode` enum('Physical','Online') DEFAULT NULL,
  `teacher_name` varchar(255) DEFAULT NULL,
  `room` varchar(100) DEFAULT NULL,
  `building` varchar(100) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `user_id`, `subject`, `class_name`, `mode`, `teacher_name`, `room`, `building`, `date`, `start_time`, `end_time`, `status`) VALUES
(1, 4, 'TESTING', 'Web Lab', 'Online', '', '', '', '2026-01-05', '11:51:00', '12:52:00', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `exam_name` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `type` enum('Final Exam','Quiz','Test') DEFAULT NULL,
  `mode` enum('Physical','Online') DEFAULT NULL,
  `date` date DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `place` varchar(255) DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `user_id`, `exam_name`, `subject`, `type`, `mode`, `date`, `duration`, `place`, `status`) VALUES
(1, 2, 'Web Application', 'Web Application', 'Final Exam', 'Physical', '2026-01-26', '2 hours', 'F2', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `extra_activities`
--

CREATE TABLE `extra_activities` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` enum('Academic','Non-Academic') DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `details` text DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `help_messages`
--

CREATE TABLE `help_messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `admin_reply` text DEFAULT NULL,
  `status` enum('pending','replied') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `admin_reply` text DEFAULT NULL,
  `status` enum('pending','resolved') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `support_tickets`
--

INSERT INTO `support_tickets` (`id`, `user_id`, `subject`, `message`, `admin_reply`, `status`, `created_at`) VALUES
(3, 4, 'Account Issue', 'Profile picture glitching', NULL, 'pending', '2026-01-03 19:03:25'),
(4, 4, 'Bug Report', 'Glitching in focus timer', 'Updated', 'resolved', '2026-01-03 19:04:05');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `type` enum('Assignment','Revision','Reminder','Group Project') DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `due_time` time DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `title`, `details`, `subject`, `type`, `due_date`, `due_time`, `status`) VALUES
(1, 2, 'Assignment 1', '', 'English', 'Assignment', '2026-01-01', '00:00:00', 'pending'),
(2, 4, 'Task 1', '', 'English', 'Group Project', '2026-01-07', '00:00:00', 'completed'),
(3, 4, 'Task 0', '', 'Web Application', 'Revision', '2026-01-04', '17:45:00', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT 'default.png',
  `created_at` datetime DEFAULT current_timestamp(),
  `user_level` int(11) DEFAULT 0,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `streak` int(11) DEFAULT 0,
  `last_login` datetime DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `profile_image`, `created_at`, `user_level`, `reset_token`, `reset_expires`, `streak`, `last_login`, `google_id`, `profile_pic`, `role`) VALUES
(1, 'Test Student', 'test@student.uthm.edu.my', '$2y$10$wS9/j.t.0.i.x.x.x.x.x.x.x.x.x.x.x.x.x.x.x.x.x.x', 'default.png', '2026-01-01 16:07:20', 1, NULL, NULL, 0, NULL, NULL, NULL, 'user'),
(3, 'admin', 'admin@gmail.com', '$2y$10$VnFREpzYjHAbJPK0FeJ5xuUBmFN.t/VMgsIZar2HoTEa8qPH0Kqyy', 'default.png', '2026-01-04 00:58:56', 0, NULL, NULL, 0, '2026-01-05 16:30:05', NULL, NULL, 'admin'),
(4, 'test', 'heytws@gmail.com', '$2y$10$OD82Q9hGy1bs/m9xWclD8.MPVQf5z1Nb3ZhWdeU9XSbrf4DhYB43i', 'default.png', '2026-01-03 23:25:30', 0, NULL, NULL, 1, '2026-01-06 00:00:00', NULL, NULL, 'user'),
(8, 'piqa', 'tayfinew@gmail.com', '$2y$10$Np7xb5rsdIrys5yXse4wGOlyUZ48TG1cS58eE7Yopzq5u/muho61a', 'default.png', '2026-01-05 15:39:33', 0, NULL, NULL, 1, '2026-01-05 00:00:00', '103085874000895739095', NULL, 'user'),
(9, 'nurul shafiqah', 'shafiqahnzm@gmail.com', '$2y$10$XRhQ8zGYK091bQf23pZ98OqDqPimpU7PtvJpSYeDy63lpnuUbSTBq', 'default.png', '2026-01-05 15:40:20', 0, NULL, NULL, 1, '2026-01-05 00:00:00', '100601712988209107923', NULL, 'user'),
(11, 'fxy', 'testing@gmial.com', '$2y$10$osqtaHGKbSeRNyUDLdHc1OyZbHOyWY1AdlBenFrWoooMI8Tvo4NDi', 'user_11.jpeg', '2026-06-09 18:28:40', 0, NULL, NULL, 1, '2026-06-09 00:00:00', NULL, NULL, 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `extra_activities`
--
ALTER TABLE `extra_activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `help_messages`
--
ALTER TABLE `help_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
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
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `extra_activities`
--
ALTER TABLE `extra_activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `help_messages`
--
ALTER TABLE `help_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `help_messages`
--
ALTER TABLE `help_messages`
  ADD CONSTRAINT `help_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
