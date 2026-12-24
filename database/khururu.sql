USE np03cs4a250252;
-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 01:57 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250252`
--

-- --------------------------------------------------------

--
-- Table structure for table `CourseLevel`
--

DROP TABLE IF EXISTS `CourseLevel`;
CREATE TABLE `CourseLevel` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CourseLevel`
--

INSERT INTO `CourseLevel` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

DROP TABLE IF EXISTS `Courses`;
CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `LevelID` int(11) NOT NULL,
  `DurationWeeks` int(11) NOT NULL,
  `ImagePath` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `CourseName`, `Description`, `LevelID`, `DurationWeeks`, `ImagePath`) VALUES
(1, 'Python', 'Python is a programming language which is easy for beginners. Learn some basic codes and try making small programs.', 1, 6, 'saap.jpg'),
(2, 'Java', 'In this course you will learn about Java and how it works. You can also learn about classes, objects and other basic things.', 1, 8, 'java.jpg'),
(3, 'Web Development', 'Learn how to make a website using HTML, CSS and JavaScript. You can try making your own website after learning.', 1, 6, 'html css.jpg'),
(4, 'Cybersecurity', 'Learn about online safety, hacking and how to protect your computer and data from different threats.', 2, 8, 'taalja.jpg'),
(5, 'Database', 'Understand how data is stored and managed. Learn some SQL commands and how databases are used in different applications.', 2, 5, 'data.jpg'),
(6, 'Artificial Intelligence', 'AI is becoming popular nowadays. Learn how it works and how computers can learn from different types of data.', 3, 10, 'AI.jpg');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_details_view`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `course_details_view`;
CREATE TABLE `course_details_view` (
`CourseID` int(11)
,`CourseName` varchar(100)
,`LevelName` varchar(30)
,`DurationWeeks` int(11)
);

-- --------------------------------------------------------

--
-- Table structure for table `Testimonials`
--

DROP TABLE IF EXISTS `Testimonials`;
CREATE TABLE `Testimonials` (
  `TestimonialID` int(11) NOT NULL,
  `StudentName` varchar(100) NOT NULL,
  `Feedback` text NOT NULL,
  `Rating` tinyint(3) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Testimonials`
--

INSERT INTO `Testimonials` (`TestimonialID`, `StudentName`, `Feedback`, `Rating`) VALUES
(1, 'Supriya', 'I started learning Python from here and it was quite helpful. The lessons were simple and easy to follow. ToT', NULL),
(2, 'Ami', 'It\'s only been a week and now i can build professional website on my own now!!!', NULL),
(3, 'Shakshi', 'Im amazed how quickly ive learned so much about all these coding languages. Might drop out because of this :D :)', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CourseLevel`
--
ALTER TABLE `CourseLevel`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD UNIQUE KEY `CourseName` (`CourseName`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Testimonials`
--
ALTER TABLE `Testimonials`
  ADD PRIMARY KEY (`TestimonialID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `CourseLevel`
--
ALTER TABLE `CourseLevel`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Testimonials`
--
ALTER TABLE `Testimonials`
  MODIFY `TestimonialID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- --------------------------------------------------------

--
-- Structure for view `course_details_view`
--
DROP TABLE IF EXISTS `course_details_view`;

DROP VIEW IF EXISTS `course_details_view`;
CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250252`@`localhost` SQL SECURITY DEFINER VIEW `course_details_view`  AS SELECT `Courses`.`CourseID` AS `CourseID`, `Courses`.`CourseName` AS `CourseName`, `CourseLevel`.`LevelName` AS `LevelName`, `Courses`.`DurationWeeks` AS `DurationWeeks` FROM (`Courses` join `CourseLevel` on(`Courses`.`LevelID` = `CourseLevel`.`LevelID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Courses`
--
ALTER TABLE `Courses`
  ADD CONSTRAINT `Courses_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `CourseLevel` (`LevelID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
