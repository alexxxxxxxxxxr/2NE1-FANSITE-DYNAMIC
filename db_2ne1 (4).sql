-- phpMyAdmin SQL Dump
-- version 5.0.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 05, 2026 at 03:48 PM
-- Server version: 10.4.14-MariaDB
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_2ne1`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '7a0f3d974140b07624fee2fde2a32a8fafa6140f5102282b638478111acc887a', '2026-05-27 09:29:07'),
(2, 'firstadmin', '$2y$10$je9BCjGxbZYBccvoxB.dgO1Nre2gANUT.UaL2.wYIrKXigXhD7pNS', '2026-05-27 10:40:40'),
(3, 'secondadmin', 'a9bfc0347142c2a03880cf6a943a205fc7f86dce6da4dd5ec0d4152975e49587', '2026-05-27 21:42:48'),
(4, 'testcodeadmin', 'ecd71870d1963316a97e3ac3408c9835ad8cf0f3c1bc703527c30265534f75ae', '2026-05-27 22:03:43'),
(7, 'optestadmin', '$2y$10$./9XKVPNCxViX.Z9711iq.cbm3jJ74RVYnbsMXNITzXTV33JH66Q.', '2026-05-27 22:49:38'),
(8, 'maamchinkee', '$2y$10$eXwzIGYAbmDwdGToGUTC9uFc4WfT9iAb.grl8Vleoge3bkoydTi.a', '2026-05-28 16:35:58');

-- --------------------------------------------------------

--
-- Table structure for table `albums`
--

CREATE TABLE `albums` (
  `album_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `album_type` enum('EP','Studio Album','Digital Single','Debut Single','Promotional Single','Live Album','Compilation','Compilation / Japanese Album') DEFAULT 'EP',
  `release_date` date DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `producers` varchar(255) DEFAULT NULL,
  `genre` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `spotify_url` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `albums`
--

INSERT INTO `albums` (`album_id`, `title`, `album_type`, `release_date`, `cover_image`, `description`, `label`, `producers`, `genre`, `youtube_url`, `spotify_url`) VALUES
(1, '2NE1 1st Mini Album', 'EP', '2009-05-06', 'assets/photo_assets/albums/1stMini.jpg', 'The debut EP that introduced 2NE1\'s bold and innovative sound to the world. Featuring the explosive hit \"Fire\" and the chart-topping \"I Don\'t Care,\" this album established the group as revolutionary forces in K-pop.', 'YG Entertainment', 'Teddy Park, Kush', 'K-pop, Hip-Hop, Electronic', 'https://www.youtube.com/playlist?list=PLGzOvdJ1wrMnNg8K_p2MBtQambwMtNNjV', 'https://open.spotify.com/album/4vR1jW8mY80O1X9R6Q6W1v'),
(2, '2NE1 2nd Mini Album', 'EP', '2011-07-28', 'assets/photo_assets/albums/2ndMini.jpg', 'Featuring the iconic anthem \"I Am The Best,\" this EP solidified 2NE1\'s position as K-pop\'s most fierce and confident girl group. The album showcases their versatility with powerful tracks like \"Lonely\" and \"Ugly.\"', 'YG Entertainment', 'Teddy Park, Kush, Choi Pil-kang', 'K-pop, EDM, Hip-Hop', 'https://www.youtube.com/playlist?list=PL18CE568A0905C170', 'https://open.spotify.com/album/5WyEkWi7ZPMrVSbU1Cabba'),
(3, 'To Anyone', 'Studio Album', '2010-09-09', 'assets/photo_assets/albums/ToAnyoneAlbum.jpg', '2NE1\'s first full-length studio album showcasing their signature hip-hop and electronic sound. Features multiple title tracks including \"Can\'t Nobody\" and \"Go Away,\" demonstrating the group\'s bold approach to K-pop.', 'YG Entertainment', 'Teddy Park, Kush, E.Knock', 'K-pop, Hip-Hop, Electronic, Dance', 'https://www.youtube.com/playlist?list=PLJimpkhAVrQw9I-cq1bK359phTxbHOtLD', 'https://open.spotify.com/album/2SNSGfhfcfBLyQDTXMCPXG'),
(4, 'Crush', 'Studio Album', '2014-02-26', 'assets/photo_assets/albums/CrushAlbum.jpg', '2NE1\'s final Korean studio album and a testament to their evolution as artists. Featuring \"Come Back Home\" and the energetic title track \"Crush,\" this album represents their maturity and artistic growth.', 'YG Entertainment', 'Teddy Park, Choice37, Dee.P', 'K-pop, EDM, R&B', 'https://www.youtube.com/playlist?list=PLiMAkjqsDYt4Dj-CSyqnHT0PToQOKov0A', 'https://open.spotify.com/album/4OviNx5CqaeGhARVtHYtDL'),
(5, 'LIVE CONCERT [NOLZA!]', 'Live Album', '2011-12-01', 'assets/photo_assets/albums/Nolza.jpg', 'The first live concert album capturing 2NE1\'s explosive stage presence and energy.', 'YG Entertainment', 'YG Entertainment', 'Live Performance, K-pop', 'https://www.youtube.com/watch?v=XqATuEo1rzo', 'https://open.spotify.com/album/1l0mKo96Jh9HVYONcRl3Yp'),
(6, 'New Evolution', 'Live Album', '2012-12-01', 'assets/photo_assets/albums/NewEvolution.jpg', 'Live recordings from 2NE1\'s global New Evolution tour, showcasing their evolution as international K-pop superstars.', 'YG Entertainment', 'YG Entertainment', 'Live Performance, K-pop', 'https://www.youtube.com/results?search_query=2ne1+new+evolution+tour', NULL),
(7, 'All Or Nothing In Seoul', 'Live Album', '2014-09-01', 'assets/photo_assets/albums/AllOrNothing.jpg', 'The final concert album capturing 2NE1\'s powerful performances from their All Or Nothing concert in Seoul.', 'YG Entertainment', 'YG Entertainment', 'Live Performance, K-pop', 'https://www.youtube.com/results?search_query=2ne1+all+or+nothing+seoul', NULL),
(8, 'Collection', 'Compilation / Japanese Album', '2012-08-01', 'assets/photo_assets/albums/Collectionn.jfif', 'Japanese compilation album featuring re-recorded hits and new tracks specifically for the Japanese market.', 'YGEX', 'Teddy Park, Various', 'J-pop, K-pop', 'https://www.youtube.com/results?search_query=2ne1+collection+japanese', NULL),
(9, 'Fire', 'Debut Single', '2009-05-06', 'assets/photo_assets/albums/Fire.jfif', '2NE1\'s explosive debut single that set the K-pop world on fire with its bold sound and fierce choreography.', 'YG Entertainment', 'Teddy Park', 'K-pop, Hip-Hop', 'https://www.youtube.com/watch?v=49AfuuRbgGo', 'https://open.spotify.com/track/3fVdVhJRw1RZNPKvSjUIx6'),
(10, 'Lollipop', 'Promotional Single', '2009-03-13', 'assets/photo_assets/albums/Lollipop.jfif', 'Collaboration with Big Bang for LG Cyon phone promotion, marking 2NE1\'s introduction to the public.', 'YG Entertainment', 'Teddy Park', 'K-pop, Electropop', 'https://www.youtube.com/watch?v=zIRW_elc-rY', 'https://open.spotify.com/track/7kHWFJu6GJyGbZ0vZhqRx8'),
(11, 'Follow Me', 'Digital Single', '2010-09-09', 'assets/photo_assets/albums/Follow Me.jfif', 'A fierce track showcasing 2NE1\'s confident style and commanding stage presence.', 'YG Entertainment', 'Teddy Park', 'K-pop, Hip-Hop', 'https://www.youtube.com/watch?v=nB_uvGa3_RI', 'https://open.spotify.com/track/1vWvKGlxZWbOGzKZdGbKLs'),
(12, 'Lonely', 'Digital Single', '2011-07-28', 'assets/photo_assets/albums/Lonely.jfif', 'An emotional ballad showing 2NE1\'s vulnerable side, highlighting their vocal abilities.', 'YG Entertainment', 'Teddy Park', 'K-pop, Ballad', 'https://www.youtube.com/watch?v=5n4V3lGEyG4', 'https://open.spotify.com/track/5RlJk17K7HGhSWuNba0fvK'),
(13, 'I Am the Best', 'Digital Single', '2011-06-24', 'assets/photo_assets/albums/IAmTheBest.jfif', '2NE1\'s most iconic anthem about self-confidence and empowerment, becoming their signature song.', 'YG Entertainment', 'Teddy Park, Kush', 'K-pop, EDM, Hip-Hop', 'https://www.youtube.com/watch?v=j7_lSP8Vc3o', 'https://open.spotify.com/track/5W5f9c1xcbJdPEpsjeR8yN'),
(14, 'Hate You', 'Digital Single', '2011-07-28', 'assets/photo_assets/albums/HateYou.jfif', 'A powerful breakup anthem with emotional depth and relatable lyrics.', 'YG Entertainment', 'Teddy Park', 'K-pop, Pop', 'https://www.youtube.com/watch?v=4MgAxMO1KD0', 'https://open.spotify.com/track/6wGQc7FnRhZL0yEx3hTDJF'),
(15, 'Ugly', 'Digital Single', '2011-07-28', 'assets/photo_assets/albums/Ugly.jfif', 'A raw and honest track about self-image and insecurity, showcasing 2NE1\'s emotional range.', 'YG Entertainment', 'Teddy Park', 'K-pop, Pop', 'https://www.youtube.com/watch?v=NGe0hHvAGkc', 'https://open.spotify.com/track/1wBuRjZZ0GzKcFVLxCjYQG'),
(16, 'I Love You', 'Digital Single', '2012-05-06', 'assets/photo_assets/albums/ILoveYou.jfif', 'A sweet reggae-influenced love song showing a softer, more romantic side of 2NE1.', 'YG Entertainment', 'Teddy Park', 'K-pop, Reggae, Pop', 'https://www.youtube.com/watch?v=LUrUPzLm5SI', 'https://open.spotify.com/track/7p93t3Zh8cNqv0KKJyTkCY'),
(17, 'Do You Love Me', 'Digital Single', '2012-07-05', 'assets/photo_assets/albums/DoYouLoveMe.jfif', 'An upbeat, energetic track with a catchy hook that became one of 2NE1\'s most recognizable songs.', NULL, NULL, NULL, 'https://www.youtube.com/watch?v=3QPBLKq6D7I', NULL),
(18, 'Missing You', 'Digital Single', '2012-12-20', 'assets/photo_assets/albums/MissingYou.jfif', 'A heartfelt ballad released near Christmas, showcasing the emotional depth of all four members.', NULL, NULL, NULL, 'https://www.youtube.com/watch?v=4TWR90KJl84', NULL),
(19, 'Come Back Home', 'Digital Single', '2014-02-26', 'assets/photo_assets/albums/ComeBackhome.jfif', 'A powerful comeback single blending EDM and hip-hop, accompanied by a visually stunning music video.', NULL, NULL, NULL, 'https://www.youtube.com/watch?v=vLbfv-AAyvQ', NULL),
(20, 'Goodbye', 'Digital Single', '2016-11-21', 'assets/photo_assets/albums/Goodbye.jfif', '2NE1\'s final single and farewell to their fans, released as the group officially disbanded.', NULL, NULL, NULL, 'https://youtu.be/uyC8mS5MHkk?si=PJomfeMecBXgb54p', NULL),
(21, 'Gotta Be You', 'Digital Single', '2014-02-26', 'assets/photo_assets/albums/GottaBeYou.jfif', 'A bright and catchy pop track from the Crush album era, showing 2NE1\'s lighter side.', NULL, NULL, NULL, 'https://www.youtube.com/watch?v=erdV0nTtLiE', NULL),
(22, 'Happy', 'Digital Single', '2014-02-26', 'assets/photo_assets/albums/Happy.jfif', 'An upbeat retro-pop track filled with colorful energy and fun choreography.', NULL, NULL, NULL, 'https://www.youtube.com/watch?v=KFX7x0HJqG8', NULL),
(23, 'If I Were You', 'Digital Single', '2014-02-26', 'assets/photo_assets/albums/IfIWereyou.jfif', 'A melodic mid-tempo track highlighting the vocal harmonies of all four members.', NULL, NULL, NULL, 'https://www.youtube.com/watch?v=9wMqtONHDzM', NULL),
(24, 'I Don\'t Care', 'Digital Single', '2009-07-08', 'assets/photo_assets/albums/IDontCareAward.webp', 'A breakup anthem with a carefree attitude that became one of 2NE1\'s most awarded songs.', NULL, NULL, NULL, 'https://www.youtube.com/watch?v=4MgAxMO1KD0', NULL),
(26, 'The comeback', 'Digital Single', '2026-05-28', '', 'The comeback album of 2ne1', NULL, NULL, NULL, 'assets\\photo_assets\\members\\Dara.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `event_type` enum('Concert','Tour','Award Show','Festival','Other') DEFAULT 'Concert',
  `status` enum('Upcoming','Completed','Cancelled') DEFAULT 'Upcoming',
  `event_image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `event_name`, `event_date`, `venue`, `location`, `event_type`, `status`, `event_image`, `description`) VALUES
(1, '2NE1 Debut Showcase', '2009-05-06', 'YG Entertainment Stage', 'Seoul, South Korea', 'Concert', 'Completed', 'assets/photo_assets/events/Recent1.jpg', 'The official debut showcase of 2NE1, marking the beginning of their legendary career in K-pop.'),
(2, '2NE1 Live [NOLZA!] Concert', '2011-08-26', 'Olympic Gymnastics Arena', 'Seoul, South Korea', 'Concert', 'Completed', 'assets/photo_assets/events/Recent2.jpeg', '2NE1\'s first solo concert in Korea, a high-energy two-day event that sold out immediately and became the basis for their live album.'),
(3, 'New Evolution World Tour', '2012-06-02', 'Various Venues', 'Worldwide', 'Tour', 'Completed', 'assets/photo_assets/events/Recent3.jpg', '2NE1\'s first world tour spanning North America, Asia, and Australia, cementing their status as a global K-pop act.'),
(4, 'All Or Nothing World Tour', '2014-02-28', 'Olympic Gymnastics Arena', 'Seoul, South Korea', 'Tour', 'Completed', 'assets/photo_assets/events/Recent4.avif', 'The group\'s second and final world tour, supporting their Crush album. The tour covered Korea, Japan, North America, and Southeast Asia.'),
(5, 'MAMA 2014 Performance', '2014-12-03', 'AsiaWorld-Expo', 'Hong Kong', 'Award Show', 'Completed', 'assets/photo_assets/events/Recent5.jpg', 'One of 2NE1\'s most memorable award show performances, delivering a powerful medley of their biggest hits.'),
(6, '2NE1 Coachella Reunion', '2022-04-16', 'Empire Polo Club', 'Indio, California, USA', 'Festival', 'Cancelled', 'assets/photo_assets/events/RecentConcert4.png', 'A surprise reunion performance at Coachella 2022, 7 years after their disbandment. The performance sent shockwaves through the K-pop world and trended globally.');

-- --------------------------------------------------------

--
-- Table structure for table `invite_codes`
--

CREATE TABLE `invite_codes` (
  `code_id` int(11) NOT NULL,
  `code` varchar(32) NOT NULL,
  `created_by` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `used` tinyint(1) DEFAULT 0,
  `used_by` varchar(100) DEFAULT NULL,
  `used_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `invite_codes`
--

INSERT INTO `invite_codes` (`code_id`, `code`, `created_by`, `created_at`, `used`, `used_by`, `used_at`) VALUES
(1, '2NE1-67D4-E2A3', 'firstadmin', '2026-05-27 22:02:42', 1, 'testcodeadmin', '2026-05-27 22:03:43'),
(2, '2NE1-9866-D8FE', 'firstadmin', '2026-05-27 22:48:12', 1, 'optestadmin', '2026-05-27 22:49:38'),
(3, '2NE1-59B6-2CB5', 'optestadmin', '2026-05-28 11:21:18', 0, NULL, NULL),
(4, '2NE1-BB6B-70A5', 'firstadmin', '2026-05-28 16:33:57', 1, 'maamchinkee', '2026-05-28 16:35:58');

-- --------------------------------------------------------

--
-- Table structure for table `legacy`
--

CREATE TABLE `legacy` (
  `legacy_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `legacy`
--

INSERT INTO `legacy` (`legacy_id`, `title`, `description`, `image_path`, `sort_order`) VALUES
(1, '4 Daesangs (Grand Prizes)', 'Won at the biggest Korean music awards ceremonies.', 'assets/photo_assets/DeasangAward.jpg', 1),
(2, '80 Total Awards Won (2009–2016)', 'Consistent award winners across their entire career.', 'assets/photo_assets/TotalAwards.jpg', 2),
(3, '160 Total Nominations (2009–2016)', 'Recognized across every major award body in Korea.', 'assets/photo_assets/NominatedAward.webp', 3),
(4, 'Multiple MAMA Wins (2009–2014)', 'Dominated the Mnet Asian Music Awards for years.', 'assets/photo_assets/MAMAAwards.jpg', 4);

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `stage_name` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `birthdate` date DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `stage_name`, `full_name`, `birthdate`, `position`, `bio`, `profile_image`) VALUES
(1, 'CL', 'Lee Chae-rin', '1991-02-26', 'Leader, Main Rapper, Lead Vocalist', 'CL, born Lee Chae-rin, is the fierce leader of 2NE1. Known for her commanding stage presence and sharp rap delivery, she was often called \"The Baddest Female\" in K-pop. She pursued a solo career in both Korea and the US. CL is widely regarded as one of the most influential female artists in K-pop history.', 'assets/photo_assets/members/Cl2.jpg'),
(2, 'Dara', 'Sandara Park', '1984-11-12', 'Lead Vocalist, Sub Rapper', 'Sandara Park, known as Dara, is the charming and bright-spirited member of 2NE1. Before joining YG Entertainment, she was already a celebrity in the Philippines, winning the talent competition Star in a Million in 2004. Her warm personality and iconic hairstyles made her a beloved fashion icon across Asia.', 'assets/photo_assets/members/Dara.jpg'),
(3, 'Bom', 'Park Bom', '1984-03-24', 'Main Vocalist', 'Park Bom is the powerhouse vocalist of 2NE1, known for her emotional range and distinctive voice. She studied at Berklee College of Music in Boston before her debut. Her solo singles \"You and I\" and \"Don\'t Cry\" topped Korean charts and showcased her ability to carry deeply emotional ballads.', 'assets/photo_assets/members/Bom.jpg'),
(4, 'Minzy', 'Gong Minji', '1994-01-18', 'Main Dancer, Lead Rapper, Sub Vocalist', 'Minzy, born Gong Minji, is the youngest member of 2NE1 and is widely considered one of the best dancers in K-pop. She joined the group at just 15 years old and quickly became known for her explosive performances. After leaving 2NE1 in 2016, she pursued a solo career and continues to perform internationally.', 'assets/photo_assets/members/Minzy2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `member_socials`
--

CREATE TABLE `member_socials` (
  `social_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `platform` varchar(100) NOT NULL,
  `handle` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `member_socials`
--

INSERT INTO `member_socials` (`social_id`, `member_id`, `platform`, `handle`, `sort_order`) VALUES
(16, 1, 'X', '@chaelinCL', 1),
(17, 1, 'Instagram', '@chaelincl', 2),
(18, 1, 'Facebook', 'CL', 3),
(19, 1, 'YouTube', 'CL', 4),
(20, 2, 'X', '@krungy21', 1),
(21, 2, 'Instagram', 'daraxxi', 2),
(22, 2, 'Weibo', 'daraxxicn', 3),
(23, 2, 'YouTube', 'Dara TV', 4),
(24, 3, 'X', '@haroobomkum', 1),
(25, 3, 'Instagram', '@newharoobompark', 2),
(26, 3, 'TikTok', '@officialparkbom', 3),
(27, 3, 'Vlive', '박봄(Park Bom)', 4),
(28, 4, 'X', '@mingkki21', 1),
(29, 4, 'Instagram', '@_minzy_mz', 2),
(30, 4, 'YouTube', 'MINZY TV', 3);

-- --------------------------------------------------------

--
-- Table structure for table `member_stats`
--

CREATE TABLE `member_stats` (
  `stat_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `label` varchar(100) NOT NULL,
  `value` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `member_stats`
--

INSERT INTO `member_stats` (`stat_id`, `member_id`, `label`, `value`, `sort_order`) VALUES
(57, 1, 'Stage Name', 'CL (씨엘)', 1),
(58, 1, 'Birth Name', 'Lee Chae-rin (이채린) / Faith Lee', 2),
(59, 1, 'Nicknames', 'Cl-roo, Pig Rabbit', 3),
(60, 1, 'Position', 'Leader, Main Rapper, Lead Vocalist', 4),
(61, 1, 'Birthday', 'February 26, 1991', 5),
(62, 1, 'Zodiac Sign', 'Pisces', 6),
(63, 1, 'Birthplace', 'Seoul, South Korea', 7),
(64, 1, 'Blood Type', 'A', 8),
(65, 1, 'Height', '162 cm (5\'3¾\")', 9),
(66, 1, 'Weight', '48 kg (106 lbs)', 10),
(67, 1, 'Specialties', 'Rap, Dance, Song-writing', 11),
(68, 1, 'Mic Color', 'Metallic Gold', 12),
(69, 1, 'Languages', 'Korean, Japanese, English, French', 13),
(70, 1, 'MBTI', 'INFP', 14),
(71, 2, 'Stage Name', 'Dara (다라)', 1),
(72, 2, 'Birth Name', 'Park Sandara (박산다라)', 2),
(73, 2, 'Nicknames', 'Sandy, Krung-krung', 3),
(74, 2, 'Position', 'Vocalist, Sub-Rapper, Visual', 4),
(75, 2, 'Birthday', 'November 12, 1984', 5),
(76, 2, 'Zodiac Sign', 'Scorpio', 6),
(77, 2, 'Birthplace', 'Busan, South Korea', 7),
(78, 2, 'Blood Type', 'A', 8),
(79, 2, 'Height', '162 cm (5 ft 3¾ in)', 9),
(80, 2, 'Weight', '45 kg (99 lbs)', 10),
(81, 2, 'Specialties', 'Dancing, Singing, Acting', 11),
(82, 2, 'Mic Color', 'Metallic Orange', 12),
(83, 2, 'Languages', 'Korean, English, Tagalog, Chinese, Japanese', 13),
(84, 2, 'MBTI', 'INFJ', 14),
(85, 3, 'Stage Name', 'Park Bom (박봄)', 1),
(86, 3, 'Birth Name', 'Park Bom (박봄)', 2),
(87, 3, 'Nicknames', 'Bbang Bom, Jenny Park, Bommie', 3),
(88, 3, 'Position', 'Main Vocalist', 4),
(89, 3, 'Birthday', 'March 24, 1984', 5),
(90, 3, 'Zodiac Sign', 'Aries', 6),
(91, 3, 'Birthplace', 'Seoul, South Korea', 7),
(92, 3, 'Blood Type', 'AB', 8),
(93, 3, 'Height', '165 cm (5\'5\")', 9),
(94, 3, 'Weight', '59 kg (130 lbs)', 10),
(95, 3, 'Specialties', 'Singing, Piano, Flute, Cello', 11),
(96, 3, 'Mic Color', 'Pearl Green / Pink', 12),
(97, 3, 'Languages', 'Korean, English, Japanese', 13),
(98, 3, 'Education', 'Berklee College of Music', 14),
(99, 4, 'Stage Name', 'Minzy (민지)', 1),
(100, 4, 'Birth Name', 'Gong Minji (공민지)', 2),
(101, 4, 'Nickname', 'Minkki', 3),
(102, 4, 'Position', 'Main Dancer, Lead Vocalist, Lead Rapper, Maknae', 4),
(103, 4, 'Birthday', 'January 18, 1994', 5),
(104, 4, 'Zodiac Sign', 'Capricorn', 6),
(105, 4, 'Birthplace', 'Seoul, South Korea', 7),
(106, 4, 'Blood Type', 'O', 8),
(107, 4, 'Height', '162 cm (5 ft 3¾ in)', 9),
(108, 4, 'Weight', '49 kg (108 lbs)', 10),
(109, 4, 'Specialties', 'Dancing (all genres), Knitting, Photography', 11),
(110, 4, 'Mic Color', 'Metallic Purple', 12),
(111, 4, 'Languages', 'Korean, English, Japanese, Chinese', 13),
(112, 4, 'Agency', 'MZ Entertainment (Founder)', 14);

-- --------------------------------------------------------

--
-- Table structure for table `member_trivia`
--

CREATE TABLE `member_trivia` (
  `trivia_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `fact` text NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `member_trivia`
--

INSERT INTO `member_trivia` (`trivia_id`, `member_id`, `fact`, `sort_order`) VALUES
(33, 1, 'ilajdfasld;fkjadmo;fklmeaf', 1),
(34, 1, 'A \"clean freak\" who was responsible for cleaning the 2NE1 dorm.', 2),
(35, 1, 'Muse for fashion icons Jeremy Scott, Alexander Wang, and Chanel.', 3),
(36, 1, 'Wrote 2NE1\'s final single, \"Goodbye,\" in only 10 minutes.', 4),
(37, 1, 'Considers Sandara Park her best friend (though she jokingly calls her \"ahjumma\").', 5),
(38, 1, 'Recorded over 200 songs and owns a prestigious platinum credit card.', 6),
(39, 1, 'Acted in the 2018 American movie \"Mile 22\" playing the character Queen.', 7),
(40, 1, 'Doesn\'t know how to use a computer well, but is an expert with iTunes.', 8),
(41, 2, 'Moved to the Philippines at age 10; her 3-syllable name was inspired by General Kim Yushin\'s childhood name.', 1),
(42, 2, 'Dubbed the \"BoA of the Philippines\" after rising to fame on the talent show Star Circle Quest in 2004.', 2),
(43, 2, 'Known as the industry\'s \"Baby Face\" and a modern South Korean beauty icon for her youthful looks.', 3),
(44, 2, 'An obsessive shoe collector with over 1,000 pairs; her favorite 2NE1 song is \"Fire.\"', 4),
(45, 2, 'Prefers texting over calling and will delete contacts who don\'t reply to her messages.', 5),
(46, 2, 'Was once an obsessive fan of Lee Hyori; now close friends with Super Junior\'s Donghae and Heechul.', 6),
(47, 2, 'A multi-talented polyglot fluent in Korean, English, and Tagalog, with conversational Japanese and Chinese.', 7),
(48, 2, 'Released her first solo EP \"SANDARA PARK\" in 2023 after signing with her new agency, Abyss Company.', 8),
(49, 3, 'Auditioned for YG Entertainment three times before being accepted; she also auditioned for SM.', 1),
(50, 3, 'A classically trained musician who studied Psychology at Lesley University before transferring to Berklee.', 2),
(51, 3, 'Known for her \"4D\" personality and her famous Moomin doll named Poong-Poong.', 3),
(52, 3, 'Loves Alexander McQueen and was uniquely permitted by his family to wear his final fashion creation.', 4),
(53, 3, 'A licensed scuba diver who also played competitive soccer for four years during her youth.', 5),
(54, 3, 'Her unique, powerful voice made her the most popular 2NE1 member in South Korea during their peak.', 6),
(55, 3, 'Was originally supposed to debut as a soloist in 2007 with the song \"Scarecrow\" before joining 2NE1.', 7),
(56, 3, 'Re-established her solo career in 2018 under D-Nation Entertainment and ranked #6 on the show Queendom.', 8),
(57, 4, 'Granddaughter of the legendary traditional dancer Gong Ok-jin; dance is in her DNA.', 1),
(58, 4, 'Discovered by YG via a viral dance audition clip; she trained for 5 years before debuting at age 15.', 2),
(59, 4, 'A \"Dancing Machine\" who can dance sexy to any song, even children\'s music.', 3),
(60, 4, 'Launched her own agency, MZ Entertainment, in 2020 after leaving Music Works.', 4),
(61, 4, 'Has a creative side that includes photography, knitting, and a massive Gundam collection.', 5),
(62, 4, 'Openly shared her journey with mental health to help fans, specifically regarding her early debut years.', 6),
(63, 4, 'Was the school announcer and class president during her elementary school days.', 7),
(64, 4, 'Her favorite color is purple, and she is a huge fan of Usher and Michael Jackson.', 8);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `name`, `email`, `message`, `created_at`) VALUES
(3, 'Test2', 'hi@gmail.com', 'Hi test 2..', '2026-05-27 08:49:43'),
(4, 'Alex', 'xeavillanera@gmail.com', 'hiiiii helooooo testtest', '2026-05-28 08:33:12');

-- --------------------------------------------------------

--
-- Table structure for table `photos`
--

CREATE TABLE `photos` (
  `photo_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `category` enum('Discography','Members','Events') NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `album_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `photos`
--

INSERT INTO `photos` (`photo_id`, `image_path`, `caption`, `category`, `member_id`, `album_id`, `event_id`, `uploaded_at`) VALUES
(29, 'assets/photo_assets/galleryphoto1.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(30, 'assets/photo_assets/galleryphoto2.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(31, 'assets/photo_assets/galleryphoto3.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(32, 'assets/photo_assets/galleryphoto4.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(33, 'assets/photo_assets/galleryphoto5.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(34, 'assets/photo_assets/galleryphoto6.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(35, 'assets/photo_assets/galleryphoto7.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(36, 'assets/photo_assets/galleryphoto8.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(37, 'assets/photo_assets/galleryphoto9.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(38, 'assets/photo_assets/galleryphoto10.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(39, 'assets/photo_assets/galleryphoto11.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(40, 'assets/photo_assets/galleryphoto12.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(41, 'assets/photo_assets/galleryphoto13.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(42, 'assets/photo_assets/galleryphoto14.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(43, 'assets/photo_assets/galleryphoto15.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(44, 'assets/photo_assets/galleryphoto17.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(45, 'assets/photo_assets/galleryphoto18.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(46, 'assets/photo_assets/galleryphoto19.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(47, 'assets/photo_assets/galleryphoto20.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(49, 'assets/photo_assets/galleryphoto22.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(50, 'assets/photo_assets/galleryphoto23.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(51, 'assets/photo_assets/galleryphoto24.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(52, 'assets/photo_assets/galleryphoto25.jpg', 'Gallery', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(53, 'assets/photo_assets/2ne1.jpg', '2NE1', 'Discography', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(56, 'assets/photo_assets/event1.jpg', 'Event Photo', 'Events', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(57, 'assets/photo_assets/event2.jpg', 'Event Photo', 'Events', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(58, 'assets/photo_assets/event3.png', 'Event Photo', 'Events', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(59, 'assets/photo_assets/DeasangAward.jpg', 'Daesang Award', 'Events', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(60, 'assets/photo_assets/MAMAAwards.jpg', 'MAMA Awards', 'Events', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(61, 'assets/photo_assets/TotalAwards.jpg', 'Total Awards', 'Events', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(62, 'assets/photo_assets/NominatedAward.webp', 'Nominations', 'Events', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(63, 'assets/photo_assets/bong.jpg', 'Group Photo', 'Events', NULL, NULL, NULL, '2026-05-27 15:16:13'),
(67, 'assets/photo_assets/members/Cl-BioPhoto2.jpg', NULL, 'Members', 1, NULL, NULL, '2026-05-27 17:29:24'),
(68, 'assets/photo_assets/members/Cl-BioPhoto1.jpg', NULL, 'Members', 1, NULL, NULL, '2026-05-27 17:29:24'),
(70, 'assets/photo_assets/members/Cl-BioPhoto4.jpg', NULL, 'Members', 1, NULL, NULL, '2026-05-27 17:29:24'),
(71, 'assets/photo_assets/members/Cl-BioPhoto6.jpg', NULL, 'Members', 1, NULL, NULL, '2026-05-27 17:29:24'),
(72, 'assets/photo_assets/members/Dara-BioPhoto4.jpg', NULL, 'Members', 2, NULL, NULL, '2026-05-27 17:29:24'),
(73, 'assets/photo_assets/members/Dara-BioPhoto1.jpg', NULL, 'Members', 2, NULL, NULL, '2026-05-27 17:29:24'),
(74, 'assets/photo_assets/members/Dara-BioPhoto2.jpg', NULL, 'Members', 2, NULL, NULL, '2026-05-27 17:29:24'),
(75, 'assets/photo_assets/members/Dara-BioPhoto6.jpg', NULL, 'Members', 2, NULL, NULL, '2026-05-27 17:29:24'),
(78, 'assets/photo_assets/members/Bom-BioPhoto4.jpg', NULL, 'Members', 3, NULL, NULL, '2026-05-27 17:29:24'),
(79, 'assets/photo_assets/members/Bom-BioPhoto7.jpg', NULL, 'Members', 3, NULL, NULL, '2026-05-27 17:29:24'),
(80, 'assets/photo_assets/members/Bom-BioPhoto6.jpg', NULL, 'Members', 3, NULL, NULL, '2026-05-27 17:29:24'),
(81, 'assets/photo_assets/members/Bom-BioPhoto2.jpg', NULL, 'Members', 3, NULL, NULL, '2026-05-27 17:29:24'),
(83, 'assets/photo_assets/members/Minzy-BioPhoto8.jpg', NULL, 'Members', 4, NULL, NULL, '2026-05-27 17:29:24'),
(84, 'assets/photo_assets/members/Minzy-BioPhoto1.jpg', NULL, 'Members', 4, NULL, NULL, '2026-05-27 17:29:24'),
(85, 'assets/photo_assets/members/Minzy-BioPhoto6.jpg', NULL, 'Members', 4, NULL, NULL, '2026-05-27 17:29:24'),
(87, 'assets/photo_assets/members/Minzy-BioPhoto3.jpg', NULL, 'Members', 4, NULL, NULL, '2026-05-27 17:29:24'),
(88, 'assets/photo_assets/uploads/members/1779877267_6a16c59384bf1.jpg', 'CL_BioPhoto_New1', 'Members', 1, NULL, NULL, '2026-05-27 18:21:07'),
(89, 'assets/photo_assets/uploads/members/1779877287_6a16c5a731f55.jpg', 'Dara_BioPhoto_New1', 'Members', 2, NULL, NULL, '2026-05-27 18:21:27'),
(90, 'assets/photo_assets/uploads/members/1779877306_6a16c5ba2ecfa.jpg', 'Bom_BioPhoto_New1', 'Members', 3, NULL, NULL, '2026-05-27 18:21:46'),
(91, 'assets/photo_assets/uploads/members/1779877323_6a16c5cb87b8d.jpg', 'Minzy_BioPhoto_New1', 'Members', 4, NULL, NULL, '2026-05-27 18:22:03');

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `song_id` int(11) NOT NULL,
  `album_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `track_number` int(11) DEFAULT NULL,
  `duration` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `songs`
--

INSERT INTO `songs` (`song_id`, `album_id`, `title`, `track_number`, `duration`) VALUES
(1, 1, 'Fire', 1, '3:50'),
(2, 1, 'I Don\'t Care', 2, '3:39'),
(3, 1, 'In the Club', 3, '3:18'),
(4, 1, 'Let\'s Go Party', 4, '3:32'),
(5, 1, 'Pretty Boy', 5, '3:48'),
(6, 1, 'Stay Together', 6, '3:46'),
(7, 1, 'Lollipop', 7, '3:36'),
(8, 2, 'Hate You', 1, '3:42'),
(9, 2, 'Lonely', 2, '3:54'),
(10, 2, 'I Am the Best', 3, '3:29'),
(11, 2, 'Ugly', 4, '3:31'),
(12, 2, 'Don\'t Stop the Music', 5, '3:48'),
(13, 2, 'Hate You (Unplugged Ver.)', 6, '3:50'),
(14, 3, 'Can\'t Nobody', 1, '3:51'),
(15, 3, 'Go Away', 2, '3:51'),
(16, 3, 'Clap Your Hands', 3, '3:35'),
(17, 3, 'Please Don\'t Go', 4, '3:24'),
(18, 3, 'Kiss', 5, '3:47'),
(19, 3, 'Love Is Ouch', 6, '3:23'),
(20, 3, 'Try to Follow Me', 7, '3:39'),
(21, 3, 'Director', 8, '3:28'),
(22, 3, 'Can\'t Nobody (English Ver.)', 9, '3:51'),
(23, 3, 'It Hurts (Slow)', 10, '3:47'),
(24, 3, 'Go Away (Remix)', 11, '3:29'),
(25, 3, 'I\'ll Be Missing You', 12, '2:28'),
(26, 4, 'Crush', 1, '3:28'),
(27, 4, 'Come Back Home', 2, '3:26'),
(28, 4, 'Gotta Be You', 3, '3:26'),
(29, 4, 'If I Were You', 4, '3:37'),
(30, 4, 'Happy', 5, '3:42'),
(31, 4, 'Scream', 6, '3:33'),
(32, 4, 'Good to You', 7, '3:57'),
(33, 4, 'Missing You', 8, '3:45'),
(34, 4, 'Come Back Home (Unplugged Ver.)', 9, '3:47'),
(35, 4, 'If I Were You (Reggae Ver.)', 10, '3:43'),
(36, 5, 'Fire (Live)', 1, '3:45'),
(37, 5, 'Can\'t Nobody (Live)', 2, '3:37'),
(38, 5, 'Let\'s Go Party (Live)', 3, '3:51'),
(39, 5, 'I Don\'t Care (Live)', 4, '5:00'),
(40, 5, 'Kiss (Live)', 5, '3:26'),
(41, 5, 'You And I (Live)', 6, '3:06'),
(42, 5, 'Don\'t Cry (Live)', 7, '2:18'),
(43, 5, 'It Hurts (Live)', 8, '4:45'),
(44, 5, 'Lonely (Live)', 9, '3:34'),
(45, 5, 'Pretty Boy (Live)', 10, '4:44'),
(46, 5, 'Don\'t Stop The Music (Live)', 11, '3:51'),
(47, 5, 'Clap Your Hands (Live)', 12, '3:43'),
(48, 5, 'I Am the Best (Live)', 13, '3:31'),
(49, 5, 'Ugly (Live)', 14, '5:13'),
(50, 5, 'Go Away (Live)', 15, '4:48'),
(51, 6, 'Intro (Live)', 1, '3:00'),
(52, 6, 'I Am the Best (Live)', 2, '4:05'),
(53, 6, 'Ugly (Live)', 3, '4:10'),
(54, 6, 'Lonely (Live)', 4, '4:30'),
(55, 6, 'Hate You (Live)', 5, '4:15'),
(56, 6, 'Fire (Live)', 6, '4:20'),
(57, 7, 'Intro (Live)', 1, '2:45'),
(58, 7, 'Come Back Home (Live)', 2, '4:00'),
(59, 7, 'Crush (Live)', 3, '4:10'),
(60, 7, 'Gotta Be You (Live)', 4, '4:05'),
(61, 7, 'Missing You (Live)', 5, '4:20'),
(62, 7, 'Happy (Live)', 6, '4:15'),
(63, 8, 'I Am the Best (Japanese Ver.)', 1, '3:29'),
(64, 8, 'Go Away (Japanese Ver.)', 2, '3:51'),
(65, 8, 'Lonely (Japanese Ver.)', 3, '3:54'),
(66, 8, 'Ugly (Japanese Ver.)', 4, '3:31'),
(67, 8, 'I Love You (Japanese Ver.)', 5, '3:40'),
(68, 9, 'Fire', 1, '3:50'),
(69, 10, 'Lollipop (feat. Big Bang)', 1, '3:36'),
(70, 11, 'Follow Me', 1, '3:25'),
(71, 12, 'Lonely', 1, '3:54'),
(72, 13, 'I Am the Best', 1, '3:29'),
(73, 14, 'Hate You', 1, '3:42'),
(74, 15, 'Ugly', 1, '3:31'),
(75, 16, 'I Love You', 1, '3:40'),
(76, 17, 'Do You Love Me', 1, '3:35'),
(77, 18, 'Missing You', 1, '3:45'),
(78, 19, 'Come Back Home', 1, '3:26'),
(79, 20, 'Goodbye', 1, '3:38'),
(80, 21, 'Gotta Be You', 1, '3:26'),
(81, 22, 'Happy', 1, '3:42'),
(82, 23, 'If I Were You', 1, '3:37'),
(83, 24, 'I Don\'t Care', 1, '3:39'),
(84, 26, 'Comeback Song', 1, '3.00');

-- --------------------------------------------------------

--
-- Table structure for table `timeline`
--

CREATE TABLE `timeline` (
  `timeline_id` int(11) NOT NULL,
  `year_label` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `timeline`
--

INSERT INTO `timeline` (`timeline_id`, `year_label`, `title`, `content`, `sort_order`) VALUES
(1, '2004–2008', 'The Formation Years', '<p>The story began when Yang Hyun-suk, founder of YG Entertainment, envisioned a girl group that would break every convention in K-pop. Unlike the typical \"cute and innocent\" concept dominating the industry, he wanted something bold, fierce, and unprecedented.</p>\r\n<p><strong>The members were carefully selected:</strong></p>\r\n<ul>\r\n<li><strong>Park Bom</strong> auditioned three times for YG and was initially set to debut as a solo artist in 2007.</li>\r\n<li><strong>Sandara Park</strong> returned from the Philippines where she was already a celebrity, joining YG in 2007.</li>\r\n<li><strong>CL (Lee Chae-rin)</strong> trained for 4 years and was chosen as the leader for her charisma and rap skills.</li>\r\n<li><strong>Minzy (Gong Minji)</strong> was discovered through an audition video at age 13, becoming the youngest member.</li>\r\n</ul>', 1),
(2, '2009', 'The Name: 2NE1', '<p>The name \"2NE1\" holds multiple meanings, reflecting the group\'s innovative spirit:</p>\r\n<ul>\r\n<li><strong>\"New Evolution of the 21st Century\"</strong> — Representing their mission to revolutionize K-pop</li>\r\n<li><strong>\"To Anyone\"</strong> — The Korean pronunciation, symbolizing music for everyone</li>\r\n<li><strong>\"Twenty-One\"</strong> — The English pronunciation, representing youth and prime years</li>\r\n<li><strong>2 (NE) 1</strong> — Four distinct individuals creating one powerful force</li>\r\n</ul>\r\n<p class=\"highlight_text\">The unconventional spelling with \"NE\" instead of \"N\" made them instantly recognizable and unforgettable.</p>', 2),
(3, 'ESTABLISHED 2009', 'BlackJacks: The Unbreakable Bond', '<p>On August 7, 2009, 2NE1\'s official fandom was named <strong>\"BlackJacks\"</strong> — inspired by the strongest hand in the card game Blackjack.</p>\r\n<ul>\r\n<li>2NE1 = The Ace (best card in the deck)</li>\r\n<li>Fans = The Jack (worth 10 points)</li>\r\n<li>Together = Blackjack, the unbeatable combination</li>\r\n</ul>\r\n<p>The official fandom color is <strong>Hot Pink</strong>, representing the group\'s bold, passionate, and vibrant energy.</p>\r\n<p class=\"highlight_text\">BlackJacks remain one of K-pop\'s most dedicated fandoms, keeping 2NE1\'s legacy alive even during their hiatus.</p>', 3),
(4, '2016 – PRESENT', 'The End, and The Return', '<p>On November 25, 2016, YG Entertainment officially announced 2NE1\'s disbandment, ending an era. CL released the farewell song \"Goodbye,\" written in just 10 minutes as an emotional final message to fans.</p>\r\n<p><strong>But the story didn\'t end there...</strong></p>\r\n<p>In April 2022, 2NE1 reunited for a surprise performance at Coachella, becoming the first K-pop girl group to perform at the festival. In 2024, the group officially reunited as a complete four-member group for their <strong>\"Welcome Back\"</strong> tour.</p>\r\n<p class=\"highlight_text\">\"We were apart, but we were never broken. 2NE1 is forever.\" — CL</p>', 4),
(5, '2026 Comeback', 'Comeback', '<P>Comeback Song and performance <p>', 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`album_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `invite_codes`
--
ALTER TABLE `invite_codes`
  ADD PRIMARY KEY (`code_id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `legacy`
--
ALTER TABLE `legacy`
  ADD PRIMARY KEY (`legacy_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `member_socials`
--
ALTER TABLE `member_socials`
  ADD PRIMARY KEY (`social_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `member_stats`
--
ALTER TABLE `member_stats`
  ADD PRIMARY KEY (`stat_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `member_trivia`
--
ALTER TABLE `member_trivia`
  ADD PRIMARY KEY (`trivia_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`photo_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `album_id` (`album_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`song_id`),
  ADD KEY `album_id` (`album_id`);

--
-- Indexes for table `timeline`
--
ALTER TABLE `timeline`
  ADD PRIMARY KEY (`timeline_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `albums`
--
ALTER TABLE `albums`
  MODIFY `album_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `invite_codes`
--
ALTER TABLE `invite_codes`
  MODIFY `code_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `legacy`
--
ALTER TABLE `legacy`
  MODIFY `legacy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `member_socials`
--
ALTER TABLE `member_socials`
  MODIFY `social_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `member_stats`
--
ALTER TABLE `member_stats`
  MODIFY `stat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `member_trivia`
--
ALTER TABLE `member_trivia`
  MODIFY `trivia_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `photos`
--
ALTER TABLE `photos`
  MODIFY `photo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `songs`
--
ALTER TABLE `songs`
  MODIFY `song_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `timeline`
--
ALTER TABLE `timeline`
  MODIFY `timeline_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member_socials`
--
ALTER TABLE `member_socials`
  ADD CONSTRAINT `member_socials_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE;

--
-- Constraints for table `member_stats`
--
ALTER TABLE `member_stats`
  ADD CONSTRAINT `member_stats_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE;

--
-- Constraints for table `member_trivia`
--
ALTER TABLE `member_trivia`
  ADD CONSTRAINT `member_trivia_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE;

--
-- Constraints for table `photos`
--
ALTER TABLE `photos`
  ADD CONSTRAINT `photos_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `photos_ibfk_2` FOREIGN KEY (`album_id`) REFERENCES `albums` (`album_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `photos_ibfk_3` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE SET NULL;

--
-- Constraints for table `songs`
--
ALTER TABLE `songs`
  ADD CONSTRAINT `songs_ibfk_1` FOREIGN KEY (`album_id`) REFERENCES `albums` (`album_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
