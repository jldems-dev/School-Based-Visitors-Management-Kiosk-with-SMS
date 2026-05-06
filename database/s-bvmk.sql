-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 12, 2023 at 07:01 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `s-bvmk`
--

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `id` int(11) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `id_no` int(15) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `mname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `position` varchar(50) NOT NULL,
  `work_status` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `date_birth` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone_no` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `dp_office` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`id`, `photo`, `id_no`, `fname`, `mname`, `lname`, `position`, `work_status`, `gender`, `date_birth`, `email`, `phone_no`, `address`, `dp_office`, `date`) VALUES
(12, '2147483647.jpg', 2147483647, 'Joseph', 'Q', 'Dalinay', 'Coordinator', 'Full Time', 'Male', '4444-04-04', 'sbvmksystem@gmail.com', '09469177463', 'Victorias City', 'Information Technology', '2023-01-25 04:44:52 PM'),
(14, '125107973.jpg', 125107973, 'Casimir', 'Q', 'Bogan', 'Faculty', 'Full Time', 'Male', '1987-08-05', 'korey52@roob.org', '09469177466', 'Cadiz City', 'Faculty', '2023-01-26 04:03:38 PM'),
(16, '123412333.jpg', 123412333, 'Emily', 'R', 'Johnson', 'Program Heads', 'Full Time', 'Female', '1985-04-02', 'emilyjohnson@gmail.com', '05812322222', 'Cadiz City', 'None', '2023-03-29 06:59:59 AM'),
(17, '3333333333.jpg', 2147483647, 'Samantha', 'Q', 'Lee', 'Faculty', 'Full Time', 'Female', '1993-02-03', 'samanthalee@gmail.com', '09000000000', 'Bacolod City', 'Faculty', '2023-03-29 08:04:02 AM'),
(18, '094123412.jpg', 94123412, 'Sherna', 'R', 'Beronio', 'Faculty', 'Full Time', 'Female', '1993-09-04', 'shernaberonio@gmail.com', '09517681499', 'Manapla', 'Information Technology', '2023-04-12 05:32:13 PM');

-- --------------------------------------------------------

--
-- Table structure for table `employee_schedule`
--

CREATE TABLE `employee_schedule` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `day` varchar(50) NOT NULL,
  `time` varchar(50) NOT NULL,
  `time_to` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `employee_schedule`
--

INSERT INTO `employee_schedule` (`id`, `employee_id`, `day`, `time`, `time_to`, `status`) VALUES
(52, 125107973, 'M', '04:03 PM', '04:03 AM', 'Input1');

-- --------------------------------------------------------

--
-- Table structure for table `label`
--

CREATE TABLE `label` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `roll` varchar(50) NOT NULL,
  `value` varchar(50) NOT NULL,
  `photo_link` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `label`
--

INSERT INTO `label` (`id`, `name`, `status`, `roll`, `value`, `photo_link`) VALUES
(5, 'LAB3', 'Room', 'B5', '2nd Floor', 'room_photo/Lab3.png'),
(7, 'LAB2', 'Room', 'B4', '2nd Floor', 'room_photo/Lab2.jpg'),
(36, 'LAB1', 'Room', 'B3', '2nd Floor', 'room_photo/Lab1.jpg'),
(55, 'ROOM2', 'Room', 'D8', '4th Floor', 'room_photo/ROOM2.jpg'),
(56, 'ROOM1', 'Room', 'D9', '4th Floor', 'room_photo/ROOM1.jpg'),
(58, 'INFORMATION TECHNOLOGY', 'Department', 'C1', '3rd Floor', 'department_photo/Information Technology.jpg'),
(66, 'FACULTY', 'Office', 'A18', 'Ground', 'department_photo/Faculty.jpg'),
(67, 'FINANCE', 'Office', 'E3', 'Is', 'department_photo/Finance.jpg'),
(69, 'REGISTRAR', 'Office', 'E4', 'Is', 'department_photo/Registrar.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `log_type` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `subject` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `date`, `log_type`, `status`, `subject`) VALUES
(2, '2023-03-27 22:22:48', 'visitor', 'john D. Doe', 'Success'),
(3, '2023-03-29 01:17:10', 'edit', 'Admin', 'Room'),
(4, '2023-03-29 06:49:34', 'add', 'Admin', 'Office'),
(27, '2023-03-29 08:15:52', 'edit', 'Admin', 'Office'),
(38, '2023-03-31 17:04:54', 'edit', 'Admin', 'Room'),
(39, '2023-03-31 17:07:24', 'edit', 'Admin', 'Department'),
(40, '2023-03-31 17:31:51', 'add', 'Admin', 'Office'),
(41, '2023-04-12 17:32:13', 'add', 'Admin', 'Employee'),
(42, '2023-04-12 17:34:00', 'visitor', 'John R. Doe', 'Success'),
(43, '2023-04-12 17:37:50', 'edit', 'Admin', 'Employee'),
(44, '2023-04-12 17:38:03', 'edit', 'Admin', 'Employee'),
(45, '2023-04-12 23:06:16', 'visitor', 'john P. Doe', 'Success'),
(46, '2023-04-13 00:49:21', 'edit', 'Admin', 'Visitor'),
(47, '2023-04-13 00:53:59', 'edit', 'Admin', 'Profile'),
(48, '2023-04-13 00:59:26', 'edit', 'Admin', 'Profile');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(30) NOT NULL,
  `title` text NOT NULL,
  `url` text NOT NULL,
  `description` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'unsent',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `url`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'New Visitor Form Submission Received', 'http://localhost/S-BVMKSMS/all_visitor.php', 'New visitor has just filled out visitor\'s form. The visitor\'s name is Joseph R. Dalinay Thank you! ', 'sent', '2023-02-03 20:14:19', '2023-02-03 20:17:36'),
(2, 'New Visitor Form Submission Received', 'http://localhost/S-BVMKSMS/all_visitor.php', 'New visitor has just filled out visitor\'s form. The visitor\'s name is John P. Dakota Thank you! ', 'sent', '2023-02-04 11:48:25', '2023-02-04 12:33:16'),
(3, 'New Visitor Form Submission Received', 'http://localhost/S-BVMKSMS/all_visitor.php', 'New visitor has just filled out visitor\'s form. The visitor\'s name is john Lyric I. Demegillo Thank you! ', 'sent', '2023-02-25 13:39:42', '2023-02-25 13:39:46'),
(4, 'New Visitor Form Submission Received', 'http://localhost/S-BVMKSMS/all_visitor.php', 'New visitor has just filled out visitor\'s form. The visitor\'s name is John Lyric L. Demegillo Thank you! ', 'sent', '2023-02-27 20:08:06', '2023-02-27 20:08:07'),
(5, 'New Visitor Form Submission Received', 'http://localhost/S-BVMKSMS/all_visitor.php', 'New visitor has just filled out visitor\'s form. The visitor\'s name is John Lyric S. Demegillo Thank you! ', 'sent', '2023-02-27 20:16:10', '2023-02-27 20:16:35'),
(6, 'New Visitor Form Submission Received', 'http://localhost/S-BVMKSMS/all_visitor.php', 'New visitor has just filled out visitor\'s form. The visitor\'s name is john D. Doe Thank you! ', 'sent', '2023-03-27 22:22:48', '2023-03-28 19:10:04'),
(7, 'New Visitor Form Submission Received', 'http://localhost/S-BVMKSMS/all_visitor.php', 'New visitor has just filled out visitor\'s form. The visitor\'s name is John R. Doe Thank you! ', 'sent', '2023-04-12 17:34:00', '2023-04-12 17:34:08'),
(8, 'New Visitor Form Submission Received', 'http://localhost/S-BVMKSMS/all_visitor.php', 'New visitor has just filled out visitor\'s form. The visitor\'s name is john P. Doe Thank you! ', 'sent', '2023-04-12 23:06:16', '2023-04-12 23:06:46');

-- --------------------------------------------------------

--
-- Table structure for table `sms`
--

CREATE TABLE `sms` (
  `id` int(11) NOT NULL,
  `number` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sms`
--

INSERT INTO `sms` (`id`, `number`, `name`, `message`, `date`, `status`) VALUES
(3, '09469177465', 'john D. Doe', 'Hi Joseph Q. Dalinay This is an automated message to let you know that someone named john D. Doe wan\'t to visit you at the school. Thank you', '2023-03-27 22:22:48', '1'),
(4, '09465123412', 'John R. Doe', 'Hi Sherna R. Beronio This is an automated message to let you know that someone named John R. Doe wan\'t to visit you at the school. Thank you', '2023-04-12 17:34:00', '1');

-- --------------------------------------------------------

--
-- Table structure for table `sms_sent`
--

CREATE TABLE `sms_sent` (
  `id` int(11) NOT NULL,
  `froms` varchar(50) NOT NULL,
  `number` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_dp_office`
--

CREATE TABLE `tbl_dp_office` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `head` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_dp_office`
--

INSERT INTO `tbl_dp_office` (`id`, `name`, `head`, `photo`, `status`) VALUES
(40, 'Faculty', 'John DOe', 'Faculty.jpg', 'Office'),
(41, 'Information Technology', 'John DOe', 'Information Technology.jpg', 'Department'),
(42, 'Arts and Sciences', 'jhgjg jhgjghj', 'Arts and Sciences.jpg', 'Department'),
(46, 'Registrar', 'Emily Johnson', 'Registrar.jpg', 'Office'),
(50, 'Finance', 'Emily Johnson', 'Finance.jpg', 'Office');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rooms`
--

CREATE TABLE `tbl_rooms` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_rooms`
--

INSERT INTO `tbl_rooms` (`id`, `name`, `photo`, `status`) VALUES
(1, 'ROOM3', 'ROOM3.jpg', 'Room'),
(2, 'ROOM101', 'ROOM101.jpg', 'Room'),
(3, 'LAB3', 'Lab3.png', 'Room'),
(4, 'LAB1', 'Lab1.jpg', 'Room'),
(5, 'LAB2', 'Lab2.jpg', 'Room'),
(6, 'ROOM1', 'ROOM1.jpg', 'Room'),
(7, 'ROOM2', 'ROOM2.jpg', 'Room');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_visitors`
--

CREATE TABLE `tbl_visitors` (
  `id` int(11) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `mname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `date_birth` varchar(50) NOT NULL,
  `phone_no` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `appointment` varchar(50) NOT NULL,
  `name_person` varchar(50) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_visitors`
--

INSERT INTO `tbl_visitors` (`id`, `photo`, `fname`, `mname`, `lname`, `gender`, `date_birth`, `phone_no`, `address`, `appointment`, `name_person`, `date`) VALUES
(1, 'Dalinay, Joseph.jpg', 'Joseph', 'R', 'Dalinay', 'Male', '2322-09-04', '09469177465', 'Victorias City', 'Personal', 'Joseph Q. Dalinay', '2023-02-03 20:14:18'),
(2, 'Dakota, John.jpg', 'John', 'P', 'Dakota', 'Male', '2222-05-23', '09469177465', 'Victorias City', 'Educational Purpose', 'Joseph Q. Dalinay', '2023-02-04 11:48:03'),
(6, 'Doe, john.jpg', 'john', 'D', 'Doe', 'Male', '1997-09-23', '09469177465', 'Barangay 2 , Victorias City', 'Personal', 'Joseph Q. Dalinay', '2023-03-27 22:22:05'),
(8, 'Doe, john.jpg', 'john', 'P', 'Doe', 'Male', '1993-09-04', '09412341222', 'Barangay 3 , Victorias City', 'Personal', 'Joseph Q. Dalinay', '2023-04-12 23:06:16');

-- --------------------------------------------------------

--
-- Table structure for table `user_data`
--

CREATE TABLE `user_data` (
  `id` int(11) NOT NULL,
  `id_no` varchar(50) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `mname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `position` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `date_birth` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone_no` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `code` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_data`
--

INSERT INTO `user_data` (`id`, `id_no`, `fname`, `mname`, `lname`, `position`, `gender`, `date_birth`, `email`, `phone_no`, `address`, `photo`, `code`) VALUES
(1, '12345678', 'John', 'S', 'Doe', 'HR', 'Male', '2002-09-04', 'johndoe@gmail.com', '09469177465', 'Victorias City', 'admin12345678.jpg', '0'),
(2, '12345679', 'Olive', 'D', 'Yew', 'HR', 'Female', '1992-09-04', 'oliveyew@gmail.com', '09452312341', 'Victorias City', 'admin12345679.jpg', '0');

-- --------------------------------------------------------

--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `id_no` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_login`
--

INSERT INTO `user_login` (`id`, `username`, `password`, `id_no`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', '1'),
(2, '12345', '827ccb0eea8a706c4c34a16891f84e7b', '2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_schedule`
--
ALTER TABLE `employee_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `label`
--
ALTER TABLE `label`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms`
--
ALTER TABLE `sms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_sent`
--
ALTER TABLE `sms_sent`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_dp_office`
--
ALTER TABLE `tbl_dp_office`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_rooms`
--
ALTER TABLE `tbl_rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_visitors`
--
ALTER TABLE `tbl_visitors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_data`
--
ALTER TABLE `user_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `employee_schedule`
--
ALTER TABLE `employee_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `label`
--
ALTER TABLE `label`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sms`
--
ALTER TABLE `sms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sms_sent`
--
ALTER TABLE `sms_sent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_dp_office`
--
ALTER TABLE `tbl_dp_office`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `tbl_rooms`
--
ALTER TABLE `tbl_rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_visitors`
--
ALTER TABLE `tbl_visitors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_data`
--
ALTER TABLE `user_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_login`
--
ALTER TABLE `user_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
