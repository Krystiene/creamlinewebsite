-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2026 at 09:59 AM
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
-- Database: `dbcreamline`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblfooter`
--

CREATE TABLE `tblfooter` (
  `footer_id` int(11) NOT NULL,
  `caption` text NOT NULL,
  `instagram_link` varchar(255) NOT NULL,
  `facebook_link` varchar(255) NOT NULL,
  `twitter_link` varchar(255) NOT NULL,
  `copyright` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblfooter`
--

INSERT INTO `tblfooter` (`footer_id`, `caption`, `instagram_link`, `facebook_link`, `twitter_link`, `copyright`) VALUES
(1, 'Creamline Cool Smashers\r\nOfficial website of the Premier Volleyball League champions', 'https://www.instagram.com/coolsmashers?igsh=MWNvYWg4bXhxNmNkcw==', 'https://www.facebook.com/profile.php?id=61554119617892', 'https://x.com/CoolSmashers', '© 2026 Creamline Cool Smashers. All Rights Reserved.');

-- --------------------------------------------------------

--
-- Table structure for table `tblhistory`
--

CREATE TABLE `tblhistory` (
  `history_id` int(11) NOT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `title` varchar(100) NOT NULL,
  `history_content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblhistory`
--

INSERT INTO `tblhistory` (`history_id`, `video_link`, `title`, `history_content`) VALUES
(1, 'https://www.youtube.com/embed/5Ax_dHYdS2w', 'How They Were Formed', 'The Creamline Cool Smashers are a Filipino professional women\'s volleyball team owned by Rebisco. The team competes in the Premier Volleyball League (PVL), where they were one of the six original women\'s teams in 2017. The team is named after Creamline Creamy Ice Cream, one of Rebisco\'s products. dshlfdfedd'),
(2, '', 'Success Story', 'The Cool Smashers saw instant success under head coach Tai Bundit, which later continued into the professional era under Sherwin Meneses. The team has won ten PVL championships, more than any other team in the league, and are the only franchise to have accomplished the rare Grand Slam by winning all three conferences in the 2024 season. From 2017 to 2025, the team also had a podium streak that lasted for nineteen conferences.'),
(3, '', 'The Avengers Team', 'Many star players have competed for the team, including Alyssa Valdez, Jia de Guzman, Jema Galanza, Jeanette Panaga, and Michele Gumabao among others. The Cool Smashers also have a sister team in the Choco Mucho Flying Titans. The two teams contest the Rebisco Clasico, the league\'s most popular active rivalry. They also had a rivalry with the now-inactive Petro Gazz Angels, with both teams being the league\'s two most successful teams.'),
(4, '', '2017–2021: Tai Bundit Era, Early Success', 'The Creamline Cool Smashers were one of two expansion teams during the Shakey\'s V-League\'s rebrand to the current Premier Volleyball League, alongside the Perlas Spikers. The team is owned by Rebisco, which named the team after their ice cream brand Creamline. For their inaugural season, the team appointed Tai Bundit as head coach and signed three-time UAAP women\'s volleyball MVP Alyssa Valdez as team captain');

-- --------------------------------------------------------

--
-- Table structure for table `tblhome`
--

CREATE TABLE `tblhome` (
  `home_id` int(11) NOT NULL,
  `headline` varchar(255) NOT NULL,
  `tagline` text NOT NULL,
  `background_link` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblhome`
--

INSERT INTO `tblhome` (`home_id`, `headline`, `tagline`, `background_link`) VALUES
(1, 'Creamline Cool Smashers', 'Experience the journey of one of the most dominant volleyball teams in Philippine history. Discover our legacy, meet our players, and celebrate our victories.', 'https://www.youtube.com/embed/XV8gyAU332s&t=2s?autoplay=1&mute=1&loop=1&playlist=XV8gyAU332s&t=2s&controls=0');

-- --------------------------------------------------------

--
-- Table structure for table `tblmedia_photos`
--

CREATE TABLE `tblmedia_photos` (
  `photo_id` int(11) NOT NULL,
  `image_link` varchar(255) NOT NULL,
  `caption` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblmedia_photos`
--

INSERT INTO `tblmedia_photos` (`photo_id`, `image_link`, `caption`) VALUES
(1, 'images/all2.jpg', 'Champions again! Yeey!'),
(2, 'images/cream.jpg', 'Creamline reclaims All-Filipino crown, outlasts Cignal'),
(3, 'images/cream2.jpg', 'Creamline marches past Farm Fresh to complete PVL on Tour semis cast'),
(4, 'images/win3.jpg', 'Winners!');

-- --------------------------------------------------------

--
-- Table structure for table `tblmedia_videos`
--

CREATE TABLE `tblmedia_videos` (
  `video_id` int(11) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `video_title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblmedia_videos`
--

INSERT INTO `tblmedia_videos` (`video_id`, `video_url`, `video_title`) VALUES
(1, 'https://www.youtube.com/embed/XV8gyAU332s', 'Best of Cool Smashers!'),
(2, 'https://www.youtube.com/embed/yEo65gR_ykw', ' Creamline holds on to force set 5 | 2023 PVL Invitational Conference'),
(3, 'https://www.youtube.com/embed/Eo7Z3L6Jn0w', 'F2 Logistics vs. Creamline semis highlights | 2023 PVL Invitational Conference');

-- --------------------------------------------------------

--
-- Table structure for table `tblplayer_awards`
--

CREATE TABLE `tblplayer_awards` (
  `playeraward_id` int(11) NOT NULL,
  `team_id` int(11) NOT NULL,
  `award_title` varchar(100) NOT NULL,
  `league` varchar(255) NOT NULL,
  `year_achieved` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblplayer_awards`
--

INSERT INTO `tblplayer_awards` (`playeraward_id`, `team_id`, `award_title`, `league`, `year_achieved`) VALUES
(1, 1, 'MVP', 'PVL Reinforced Conference', '2017'),
(2, 1, 'MVP', 'PVL Open Conference', '2018'),
(3, 1, 'MVP', 'PVL Open Finals', '2022'),
(4, 5, 'MVP', 'PVL Open Conference', '2022'),
(5, 5, 'MVP', 'PVL Invitational Conference', '2022'),
(8, 5, 'MVP', 'PVL Invitational Conference', '2024');

-- --------------------------------------------------------

--
-- Table structure for table `tblteam`
--

CREATE TABLE `tblteam` (
  `team_id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `height` float NOT NULL,
  `school` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblteam`
--

INSERT INTO `tblteam` (`team_id`, `firstname`, `lastname`, `position`, `role`, `height`, `school`) VALUES
(1, 'Alyssa', 'Valdez', 'Opposite Hitter', 'Team Captain', 175, 'UST'),
(2, 'Kyla', 'Atienza', 'Libero', 'Player', 167, 'FEU'),
(3, 'Lorie', 'Bernardo', 'Middle Blocker', 'Player', 183, 'UP'),
(4, 'Theo Bea', 'Bonafe', 'Setter', 'Player', 173, 'UP Diliman'),
(5, 'Diana Mae', 'Carlos', 'Opposite Hitter', 'Player', 170, 'UP Diliman'),
(6, 'Ella', 'de Jesus', 'Libero', 'Player', 154, 'Ateneo'),
(7, 'Bea', 'de Leon', 'Middle Blocker', 'Player', 181, 'Ateneo'),
(8, 'Jema', 'Galanza', 'Outside Hitter', 'Player', 170, 'Adamson University'),
(9, 'Maria Fe', 'Galanza', 'Setter', 'Player', 163, 'UP'),
(10, 'Michele', 'Gumabao', 'Opposite Hitter', 'Player', 178, 'De La Salle'),
(11, 'dcfdgf', 'csdcds', 'Opposite Hitter', 'Player', 145, 'UST');

-- --------------------------------------------------------

--
-- Table structure for table `tblteam_achievements`
--

CREATE TABLE `tblteam_achievements` (
  `teamachieve_id` int(11) NOT NULL,
  `video_link` varchar(255) NOT NULL,
  `achievement_title` varchar(100) NOT NULL,
  `league` varchar(255) NOT NULL,
  `year_achieved` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblteam_achievements`
--

INSERT INTO `tblteam_achievements` (`teamachieve_id`, `video_link`, `achievement_title`, `league`, `year_achieved`) VALUES
(1, 'https://www.youtube.com/embed/KoDYAgSN85g', 'Champions', 'PVL Reinforced Conference', '2017'),
(2, '', 'Champions', 'PVL All-Filipino Conference', '2020'),
(3, '', 'Champions', 'PVL Open Conference', '2022'),
(4, '', 'Champions', 'PVL Reinforced Conference', '2024');

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

CREATE TABLE `tblusers` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'pablonase', '$2y$10$aq9XpsY3WEYdlsYqibllGuPU6pk0B3PNnTvY1IrS17tdPLb8yzEmq', 'Admin'),
(2, 'thynne', 'f76043a74ec33b6aefbb289050faf7aa8d482095477397e3e63345125d49f527', 'Admin'),
(3, 'snowball', '2dc0269fa54d269a87536810ec453cb095b4b92f45e63826a21dff1c2e76f169', 'Admin'),
(4, 'strawberry', '831d606c1ff4cd3b74522885194fc0ded5f5be1e043a6a46e59b08896f452657', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblfooter`
--
ALTER TABLE `tblfooter`
  ADD PRIMARY KEY (`footer_id`);

--
-- Indexes for table `tblhistory`
--
ALTER TABLE `tblhistory`
  ADD PRIMARY KEY (`history_id`);

--
-- Indexes for table `tblhome`
--
ALTER TABLE `tblhome`
  ADD PRIMARY KEY (`home_id`);

--
-- Indexes for table `tblmedia_photos`
--
ALTER TABLE `tblmedia_photos`
  ADD PRIMARY KEY (`photo_id`);

--
-- Indexes for table `tblmedia_videos`
--
ALTER TABLE `tblmedia_videos`
  ADD PRIMARY KEY (`video_id`);

--
-- Indexes for table `tblplayer_awards`
--
ALTER TABLE `tblplayer_awards`
  ADD PRIMARY KEY (`playeraward_id`),
  ADD KEY `fk_tblplayeraward_tblteam_teamid` (`team_id`);

--
-- Indexes for table `tblteam`
--
ALTER TABLE `tblteam`
  ADD PRIMARY KEY (`team_id`);

--
-- Indexes for table `tblteam_achievements`
--
ALTER TABLE `tblteam_achievements`
  ADD PRIMARY KEY (`teamachieve_id`);

--
-- Indexes for table `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblfooter`
--
ALTER TABLE `tblfooter`
  MODIFY `footer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblhistory`
--
ALTER TABLE `tblhistory`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblhome`
--
ALTER TABLE `tblhome`
  MODIFY `home_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblmedia_photos`
--
ALTER TABLE `tblmedia_photos`
  MODIFY `photo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblmedia_videos`
--
ALTER TABLE `tblmedia_videos`
  MODIFY `video_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblplayer_awards`
--
ALTER TABLE `tblplayer_awards`
  MODIFY `playeraward_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblteam`
--
ALTER TABLE `tblteam`
  MODIFY `team_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tblteam_achievements`
--
ALTER TABLE `tblteam_achievements`
  MODIFY `teamachieve_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblplayer_awards`
--
ALTER TABLE `tblplayer_awards`
  ADD CONSTRAINT `fk_tblplayeraward_tblteam_teamid` FOREIGN KEY (`team_id`) REFERENCES `tblteam` (`team_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
