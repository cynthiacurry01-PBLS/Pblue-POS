-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 01:48 AM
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
-- Database: `post`
--

-- --------------------------------------------------------

--
-- Table structure for table `cashier_shift`
--

CREATE TABLE `cashier_shift` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `initial_cash` decimal(10,2) NOT NULL,
  `login_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `date_created`) VALUES
(9, 'Drinks', '2023-01-25 03:17:18'),
(10, 'Lunch', '2023-01-27 08:40:26'),
(11, 'Dinner', '2023-01-27 08:40:35'),
(12, 'Breakfast', '2023-01-27 08:40:50'),
(24, 'Main', '2023-08-09 14:41:59'),
(25, 'Toppings', '2023-08-09 14:42:07'),
(27, 'Others', '2023-08-09 14:42:20'),
(29, 'Salad', '2023-08-09 14:42:30'),
(32, 'Drinks', '2023-08-09 14:43:04'),
(35, 'Noodles', '2024-04-12 20:09:42'),
(37, 'Sushi', '2024-05-01 18:53:30'),
(38, 'Sashimi', '2024-05-01 18:59:31'),
(39, 'Donburi', '2024-05-01 19:05:45'),
(40, 'Nabe Ryori', '2024-05-01 19:11:22'),
(41, 'Dessert', '2024-05-01 21:03:19');

-- --------------------------------------------------------

--
-- Table structure for table `customer_visit`
--

CREATE TABLE `customer_visit` (
  `id` int(11) NOT NULL,
  `order_number` varchar(10) NOT NULL,
  `table_number` int(11) NOT NULL,
  `cust_name` varchar(60) NOT NULL,
  `pax` tinyint(3) UNSIGNED NOT NULL,
  `age_group` varchar(20) NOT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `cashier_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_visit`
--

INSERT INTO `customer_visit` (`id`, `order_number`, `table_number`, `cust_name`, `pax`, `age_group`, `sex`, `cashier_id`, `created_at`) VALUES
(20, 'VHM955', 1, 'lanseha', 2, '13-17', 'Male', 23, '2026-12-11 03:39:20'),
(21, 'XQK587', 2, 'naya', 2, '18-24', 'Male', 23, '2026-12-11 04:05:21'),
(22, 'EEZ906', 3, 'wedw', 1, '13-17', 'Male', 23, '2026-12-11 04:08:50'),
(23, 'ACY631', 4, 'sdw', 3, '35-44', 'Male', 23, '2026-12-11 05:18:01'),
(24, 'VCU539', 5, 'Tito mong daga', 2, '13-17', 'Male', 23, '2026-12-11 05:40:40'),
(25, 'MCK911', 6, '2sad', 3, '35-44', 'Male', 23, '2026-12-11 05:51:56'),
(26, 'BXO758', 7, 'bombaclat pussy waggon chicken nugget', 2, '45-54', 'Male', 23, '2026-12-11 05:53:41');

-- --------------------------------------------------------

--
-- Table structure for table `orderlist`
--

CREATE TABLE `orderlist` (
  `id` int(11) NOT NULL,
  `table_number` varchar(10) NOT NULL,
  `order_number` varchar(20) NOT NULL,
  `order_details` varchar(500) NOT NULL,
  `order_quantity` int(5) NOT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `order_stat` int(1) NOT NULL,
  `date_ordered` date NOT NULL DEFAULT current_timestamp(),
  `order_option` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderlist`
--

INSERT INTO `orderlist` (`id`, `table_number`, `order_number`, `order_details`, `order_quantity`, `total_price`, `order_stat`, `date_ordered`, `order_option`) VALUES
(706, '2', 'RIP102', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(707, '3', 'ZHM312', '', 0, 0.00, 0, '2023-02-17', ''),
(708, '3', 'BTS321', '', 0, 0.00, 0, '2023-02-17', ''),
(709, '1', 'FMI130', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(710, '2', 'VHR143', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(711, '1', 'ONG403', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(712, '2', 'XST214', '', 0, 0.00, 0, '2023-02-17', ''),
(713, '2', 'DEJ240', '', 0, 0.00, 0, '2023-02-17', ''),
(714, '2', 'KAQ403', '', 0, 0.00, 0, '2023-02-17', ''),
(715, '3', 'AJN042', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(716, '1', 'RGT310', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(717, '', 'RGT310', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(718, '4', 'DKZ412', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(719, '4', 'BIV142', 'Mocktail', 1, 50.00, 0, '2023-02-17', ''),
(720, '5', 'QBC014', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(721, '6', 'AIK214', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(722, '1', 'QYM342', '', 0, 0.00, 0, '2023-02-17', ''),
(724, '2', 'HPD024', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(725, '2', 'HPD024', 'Cocktail', 1, 50.00, 0, '2023-02-17', ''),
(726, '1', 'RCH304', '', 0, 0.00, 0, '2023-02-17', ''),
(727, '2', 'BNG430', '', 0, 0.00, 0, '2023-02-18', ''),
(728, '2', 'QEN231', '', 0, 0.00, 0, '2023-02-18', ''),
(729, '2', 'HYB304', '', 0, 0.00, 0, '2023-02-18', ''),
(730, '2', 'UCO320', '', 0, 0.00, 0, '2023-02-18', ''),
(731, '2', 'WEG134', '', 0, 0.00, 0, '2023-02-18', ''),
(732, '2', 'GTB314', '', 0, 0.00, 0, '2023-02-18', ''),
(733, '2', 'UCD012', '', 0, 0.00, 0, '2023-02-18', ''),
(734, '2', 'TWQ240', '', 0, 0.00, 0, '2023-02-18', ''),
(735, '2', 'SLE143', '', 0, 0.00, 0, '2023-02-18', ''),
(736, '2', 'SZG320', '', 0, 0.00, 0, '2023-02-18', ''),
(737, '2', 'HRO210', '', 0, 0.00, 0, '2023-02-18', ''),
(738, '2', 'ZTC431', '', 0, 0.00, 0, '2023-02-18', ''),
(739, '2', 'IGM014', '', 0, 0.00, 0, '2023-02-18', ''),
(740, '3', 'GOR043', '', 0, 0.00, 0, '2023-02-18', ''),
(741, '4', 'HZB201', '', 0, 0.00, 0, '2023-02-24', ''),
(742, '4', 'YZU103', '', 0, 0.00, 0, '2023-02-24', ''),
(743, '5', 'TQR032', 'Cocktail', 1, 50.00, 0, '2023-02-24', ''),
(744, '6', 'JSQ034', 'Cocktail', 1, 50.00, 0, '2023-02-24', ''),
(745, '7', 'MCK402', '', 0, 0.00, 0, '2023-02-24', ''),
(746, '7', 'ONY412', '', 0, 0.00, 0, '2023-02-24', ''),
(747, '8', 'SNL432', '', 0, 0.00, 0, '2023-02-24', ''),
(748, '8', 'ZLH124', '', 0, 0.00, 0, '2023-02-24', ''),
(749, '8', 'ICW132', '', 0, 0.00, 0, '2023-02-24', ''),
(750, '8', 'PTS123', '', 0, 0.00, 0, '2023-02-24', ''),
(751, '8', 'DYQ412', '', 0, 0.00, 0, '2023-02-24', ''),
(752, '8', 'PQC123', '', 0, 0.00, 0, '2023-02-24', ''),
(753, '8', 'LWQ024', '', 0, 0.00, 0, '2023-02-24', ''),
(754, '8', 'RZV143', '', 0, 0.00, 0, '2023-02-24', ''),
(755, '10', 'KRY124', '', 0, 0.00, 0, '2023-02-24', ''),
(756, '10', 'PFH324', '', 0, 0.00, 0, '2023-02-24', ''),
(757, '8', 'OBA234', '', 0, 0.00, 0, '2023-02-24', ''),
(758, '8', 'EUR031', '', 0, 0.00, 0, '2023-02-24', ''),
(759, '8', 'XZV430', '', 0, 0.00, 0, '2023-02-24', ''),
(760, '8', 'FCT104', '', 0, 0.00, 0, '2023-02-24', ''),
(761, '11', 'VIJ301', 'Cocktail', 1, 50.00, 0, '2023-02-24', ''),
(762, '8', 'QIM032', '', 0, 0.00, 0, '2023-02-24', ''),
(763, '8', 'GOM213', '', 0, 0.00, 0, '2023-02-24', ''),
(764, '8', 'AOB023', '', 0, 0.00, 0, '2023-02-24', ''),
(765, '1', 'UYR420', 'Cocktail', 1, 50.00, 0, '2023-02-24', ''),
(766, '1', 'UYR420', 'Cocktail', 1, 50.00, 0, '2023-02-24', ''),
(767, '1', 'XHQ231', 'Cocktail', 1, 50.00, 0, '2023-02-24', ''),
(768, '2', 'AZQ412', '', 0, 0.00, 0, '2023-02-25', ''),
(769, '2', 'CLJ241', '', 0, 0.00, 0, '2023-02-25', ''),
(770, '2', 'RED034', '', 0, 0.00, 0, '2023-02-25', ''),
(771, '2', 'YJX134', '', 0, 0.00, 0, '2023-02-25', ''),
(772, '2', 'NVS321', '', 0, 0.00, 0, '2023-02-25', ''),
(773, '2', 'TGQ301', '', 0, 0.00, 0, '2023-02-25', ''),
(774, '2', 'GBT042', '', 0, 0.00, 0, '2023-02-25', ''),
(775, '2', 'YRS234', '', 0, 0.00, 0, '2023-02-25', ''),
(776, '2', 'SXC314', '', 0, 0.00, 0, '2023-02-25', ''),
(777, '2', 'VUM031', '', 0, 0.00, 0, '2023-02-25', ''),
(778, '2', 'GST201', '', 0, 0.00, 0, '2023-02-25', ''),
(779, '2', 'UTS421', '', 0, 0.00, 0, '2023-02-25', ''),
(780, '2', 'SDB102', '', 0, 0.00, 0, '2023-02-25', ''),
(781, '2', 'NQH420', '', 0, 0.00, 0, '2023-02-25', ''),
(782, '2', 'COJ324', '', 0, 0.00, 0, '2023-02-25', ''),
(783, '2', 'ZGN124', '', 0, 0.00, 0, '2023-02-25', ''),
(784, '2', 'YUI410', '', 0, 0.00, 0, '2023-02-25', ''),
(785, '2', 'BRI032', '', 0, 0.00, 0, '2023-02-25', ''),
(786, '2', 'GZR140', '', 0, 0.00, 0, '2023-02-25', ''),
(787, '2', 'ZWB314', '', 0, 0.00, 0, '2023-02-25', ''),
(788, '2', 'LWR410', '', 0, 0.00, 0, '2023-02-25', ''),
(789, '2', 'TSY413', '', 0, 0.00, 0, '2023-02-25', ''),
(790, '2', 'ABL310', '', 0, 0.00, 0, '2023-02-25', ''),
(791, '2', 'LHT201', '', 0, 0.00, 0, '2023-02-26', ''),
(792, '2', 'ZTJ403', '', 0, 0.00, 0, '2023-02-26', ''),
(793, '2', 'FNT203', '', 0, 0.00, 0, '2023-02-26', ''),
(794, '2', 'RMF120', '', 0, 0.00, 0, '2023-02-26', ''),
(795, '2', 'QYA031', '', 0, 0.00, 0, '2023-02-26', ''),
(796, '2', 'PGR041', '', 0, 0.00, 0, '2023-02-26', ''),
(797, '2', 'MVL032', '', 0, 0.00, 0, '2023-02-26', ''),
(798, '2', 'CFS230', '', 0, 0.00, 0, '2023-02-26', ''),
(799, '2', 'EUG031', '', 0, 0.00, 0, '2023-02-26', ''),
(800, '2', 'TGX412', '', 0, 0.00, 0, '2023-02-26', ''),
(801, '2', 'DMG042', '', 0, 0.00, 0, '2023-02-26', ''),
(802, '2', 'CMN430', '', 0, 0.00, 0, '2023-02-26', ''),
(803, '2', 'UIZ430', '', 0, 0.00, 0, '2023-02-26', ''),
(804, '2', 'USE230', '', 0, 0.00, 0, '2023-02-26', ''),
(805, '2', 'UNY013', '', 0, 0.00, 0, '2023-02-26', ''),
(806, '2', 'CFE201', '', 0, 0.00, 0, '2023-02-26', ''),
(807, '2', 'PIO012', '', 0, 0.00, 0, '2023-02-26', ''),
(808, '2', 'DWZ043', '', 0, 0.00, 0, '2023-02-26', ''),
(809, '2', 'UQE130', '', 0, 0.00, 0, '2023-02-26', ''),
(810, '2', 'EYD124', '', 0, 0.00, 0, '2023-02-26', ''),
(811, '2', 'WSO012', '', 0, 0.00, 0, '2023-02-26', ''),
(812, '2', 'AMC132', '', 0, 0.00, 0, '2023-02-26', ''),
(813, '2', 'NAZ432', 'Cocktail', 1, 50.00, 0, '2023-02-26', ''),
(814, '2', 'EQM324', '', 0, 0.00, 0, '2023-02-26', ''),
(815, '2', 'GHT340', '', 0, 0.00, 0, '2023-02-26', ''),
(816, '2', 'KTP312', '', 0, 0.00, 0, '2023-02-26', ''),
(817, '2', 'GKV340', '', 0, 0.00, 0, '2023-02-26', ''),
(818, '2', 'PFX234', '', 0, 0.00, 0, '2023-02-26', ''),
(819, '2', 'JKG420', '', 0, 0.00, 0, '2023-02-26', ''),
(820, '2', 'QON403', '', 0, 0.00, 0, '2023-02-26', ''),
(821, '', 'SVC310', '', 0, 0.00, 0, '2023-02-26', ''),
(822, '3', 'YNT312', '', 0, 0.00, 0, '2023-02-26', ''),
(823, '3', 'VPW302', '', 0, 0.00, 0, '2023-02-26', ''),
(824, '', 'FKU320', '', 0, 0.00, 0, '2023-02-26', ''),
(825, '', 'ABU421', '', 0, 0.00, 0, '2023-02-26', ''),
(826, '', 'AUI402', '', 0, 0.00, 0, '2023-02-26', ''),
(827, '', 'BYP142', '', 0, 0.00, 0, '2023-02-26', ''),
(828, '', 'XRF314', 'Mocktail', 5, 250.00, 0, '2023-02-26', ''),
(830, '3', 'XJW012', '', 0, 0.00, 0, '2023-02-26', ''),
(831, '8', 'WNX432', '', 0, 0.00, 0, '2023-02-26', ''),
(832, '1', 'NCI214', '', 0, 0.00, 0, '2023-02-28', ''),
(833, '2', 'PYA243', 'Cocktail', 2, 100.00, 0, '2023-03-05', ''),
(834, '1', 'MOI301', 'Mocktail', 2, 100.00, 0, '2023-03-05', ''),
(837, '1', 'HXT962', '', 0, 0.00, 0, '2026-12-10', ''),
(838, '2', 'WWP424', '', 0, 0.00, 0, '2026-12-10', ''),
(839, '3', 'VCT257', '', 0, 0.00, 0, '2026-12-10', ''),
(840, '4', 'CVU744', '', 0, 0.00, 0, '2026-12-10', ''),
(841, '5', 'YSS879', '', 0, 0.00, 0, '2026-12-10', ''),
(842, '6', 'HMT788', '', 0, 0.00, 0, '2026-12-10', ''),
(843, '7', 'IVG485', '', 0, 0.00, 0, '2026-12-10', ''),
(844, '8', 'ZNU427', '', 0, 0.00, 0, '2026-12-10', ''),
(845, '9', 'QIP293', '', 0, 0.00, 0, '2026-12-10', ''),
(846, '1', 'STA759', '', 0, 0.00, 0, '2026-12-10', ''),
(847, '2', 'JML620', '', 0, 0.00, 0, '2026-12-10', ''),
(848, '3', 'EZV761', '', 0, 0.00, 0, '2026-12-10', ''),
(849, '4', 'QGK679', '', 0, 0.00, 0, '2026-12-10', ''),
(850, '5', 'GQZ322', '', 0, 0.00, 0, '2026-12-10', ''),
(851, '6', 'VDH276', '', 0, 0.00, 0, '2026-12-11', ''),
(852, '7', 'XVX808', '', 0, 0.00, 0, '2026-12-11', ''),
(853, '8', 'IOZ164', '', 0, 0.00, 0, '2026-12-11', ''),
(854, '9', 'DXS255', '', 0, 0.00, 0, '2026-12-11', ''),
(855, '10', 'ZFU934', '', 0, 0.00, 0, '2026-12-11', ''),
(856, '1', 'VHM955', '', 0, 0.00, 0, '2026-12-11', ''),
(857, '2', 'XQK587', '', 0, 0.00, 0, '2026-12-11', ''),
(858, '3', 'EEZ906', '', 0, 0.00, 0, '2026-12-11', ''),
(859, '4', 'ACY631', '', 0, 0.00, 1, '2026-12-11', ''),
(860, '4', 'ACY631', 'BLUE LEMONADE', 1, 60.00, 1, '2026-12-11', ''),
(861, '4', 'ACY631', 'Mocktail', 1, 50.00, 1, '2026-12-11', ''),
(862, '4', 'ACY631', 'COCA-COLA', 1, 60.00, 1, '2026-12-11', ''),
(863, '5', 'VCU539', '', 0, 0.00, 1, '2026-12-11', ''),
(876, '5', 'VCU539', 'COCA-COLA', 1, 60.00, 1, '2026-12-11', ''),
(877, '5', 'VCU539', 'BLUE LEMONADE', 1, 60.00, 1, '2026-12-11', ''),
(878, '5', 'VCU539', 'Chiken Curry', 1, 180.00, 1, '2026-12-11', ''),
(879, '5', 'VCU539', 'Sizzling', 1, 190.00, 1, '2026-12-11', ''),
(880, '5', 'VCU539', 'TIGER  BLACK STR', 1, 60.00, 1, '2026-12-11', ''),
(881, '5', 'VCU539', 'SAN MIGUEL  LIGHT', 1, 90.00, 1, '2026-12-11', ''),
(882, '6', 'MCK911', '', 0, 0.00, 3, '2026-12-11', ''),
(892, '7', 'BXO758', '', 0, 0.00, 0, '2026-12-11', ''),
(893, '6', 'MCK911', 'BLUE LEMONADE', 1, 60.00, 3, '2026-12-11', ''),
(894, '6', 'MCK911', 'Chiken Curry', 1, 180.00, 3, '2026-12-11', ''),
(895, '6', 'MCK911', 'Sizzling', 1, 190.00, 3, '2026-12-11', ''),
(896, '6', 'MCK911', 'Ramen', 1, 120.00, 3, '2026-12-11', ''),
(897, '6', 'MCK911', 'COCA-COLA', 1, 60.00, 3, '2026-12-11', ''),
(898, '6', 'MCK911', 'CREAMY POTATO SALAD', 1, 180.00, 3, '2026-12-11', ''),
(899, '6', 'MCK911', 'Grape Salad', 1, 180.00, 3, '2026-12-11', ''),
(900, '6', 'MCK911', 'SPICY CRUNCHY CHICKEN SALAD', 1, 230.00, 3, '2026-12-11', ''),
(901, '6', 'MCK911', 'SPICY CRUNCHY TUNA SALAD', 1, 230.00, 3, '2026-12-11', '');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `product_name` varchar(500) NOT NULL,
  `product_price` varchar(15) NOT NULL,
  `product_type` varchar(100) NOT NULL,
  `product_pic` varchar(255) NOT NULL,
  `order_qty` int(10) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('enabled','disabled') NOT NULL DEFAULT 'enabled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `product_name`, `product_price`, `product_type`, `product_pic`, `order_qty`, `date_added`, `status`) VALUES
(18, 'Ramen', '120', 'Breakfast', 'Ramen.jpeg', 0, '2023-01-27 16:21:54', 'enabled'),
(19, 'Pork curry', '180', 'Lunch', 'Pork Curry.jpg', 0, '2023-01-27 16:23:57', 'enabled'),
(20, 'Sizzling', '190', 'Dinner', 'Sizzling.jpg', 0, '2023-01-27 16:24:40', 'enabled'),
(21, 'Vegtable Curry', '180', 'Lunch', 'Vegtable Curry.jpg', 0, '2023-01-27 16:25:38', 'enabled'),
(22, 'Chiken Curry', '180', 'Dinner', 'Chiken Curry.jpg', 0, '2023-01-27 16:26:10', 'enabled'),
(23, 'Beef Massaman', '200', 'Dinner', 'Adobado.jpeg', 0, '2023-01-27 16:30:21', 'enabled'),
(24, 'Cocktail', '50', 'Drinks', 'Coctail.jpg', 0, '2023-01-27 16:33:31', 'disabled'),
(25, 'Mocktail', '50', 'Drinks', 'Mocktail.jpg', 0, '2023-01-27 16:33:55', 'enabled'),
(38, 'yumburger', '80', 'Breakfast', 'chilli 5.jpg', 0, '2023-02-26 16:06:37', 'enabled'),
(86, 'Vegetable Curry w/ Rice', '190', 'Main', '1000000341_e83c43626d73964b611df43fe16e4045-11_18_2023, 6_01_29 PM.jpg', 0, '2023-12-01 16:28:59', 'enabled'),
(89, 'Stewed Chicken Curry w/ Rice', '200', 'Main', '03031624_603f39c208e1d (1).jpg', 0, '2023-12-01 16:37:33', 'enabled'),
(90, 'HAMBURGE CURRY WITH RICE', '260', 'Main', '1.jpg', 0, '2023-12-01 16:41:32', 'enabled'),
(91, 'Sausage Curry w/ Rice', '220', 'Main', '406268219_918148046590841_2225825219849188604_n.jpg', 0, '2023-12-01 16:53:33', 'enabled'),
(93, 'Curry Udon', '220', 'Noodles', 'Curry-Udon-1024x683.jpg', 0, '2023-12-01 17:08:39', 'enabled'),
(102, 'MANGO SALAD', '220', 'Salad', 'Smoked-mango-salad.jpg', 0, '2023-12-01 17:57:04', 'enabled'),
(103, 'POMELO SALAD', '200', 'Salad', 'POMELO SALAD.jpg', 0, '2023-12-01 18:03:08', 'enabled'),
(105, 'BLUE LEMONADE', '60', 'Drinks', 'BLUE LEMONADE (1).avif', 0, '2023-12-01 18:11:46', 'enabled'),
(111, 'Curry Rice', '160', 'Main', '0001756637-001.jpg', 0, '2023-12-07 15:32:28', 'enabled'),
(116, 'Stewed Pork Curry w/ Rice', '200', 'Main', '4550512874720_1260 (2).jpg', 0, '2023-12-07 16:07:39', 'enabled'),
(117, 'Curry Spaghetti', '220', 'Noodles', '360_395ace5b-c6fb-40e1-b1a9-4dc7371c5614_645x.jpg', 0, '2023-12-07 16:13:27', 'enabled'),
(120, 'COCA-COLA', '60', 'Drinks', '371001415_882871073279018_4126785036972757975_n.jpg', 0, '2023-12-08 10:07:22', 'enabled'),
(122, 'SAN MIGUEL  LYCHEE', '90', 'Drinks', '400091234_1068177447551420_7754092533178372123_n.jpg', 0, '2023-12-08 10:08:46', 'enabled'),
(123, 'SAN MIGUEL PALE PILSEN', '90', 'Drinks', '406906825_1034035204501098_258008118317735381_n.jpg', 0, '2023-12-08 10:10:56', 'enabled'),
(124, 'SAN MIGUEL  LEMON', '90', 'Drinks', 'Lemon_Juice.jpg', 0, '2023-12-08 10:11:45', 'enabled'),
(125, 'SAN MIGUEL  APPLE', '90', 'Drinks', '406866489_651372223594250_1762427407931933586_n.jpg', 0, '2023-12-08 10:12:21', 'enabled'),
(126, 'SAN MIGUEL  LIGHT', '90', 'Drinks', '377122037_606683374878363_1308764796158066151_n.jpg', 0, '2023-12-08 10:12:53', 'enabled'),
(127, 'TIGER  BLACK STR', '60', 'Drinks', '371535482_369358552247776_3550625766749902216_n.jpg', 0, '2023-12-08 10:15:36', 'enabled'),
(128, 'LE MINERALE', '25', 'Drinks', '422841383_907740624150531_1144368423513525785_n.jpg', 0, '2023-12-08 11:46:46', 'enabled'),
(130, 'Open Sandwich', '160', 'Others', 'opensand.jpg', 0, '2023-12-09 16:28:59', 'disabled'),
(131, 'COKE ZERO', '60', 'Drinks', '385533495_1272183973419637_4860025290441643573_n.jpg', 0, '2023-12-10 15:07:21', 'enabled'),
(132, 'COKE LIGHT', '60', 'Drinks', '386886584_374626484960723_2765823865780339736_n.jpg', 0, '2023-12-10 15:08:04', 'enabled'),
(133, 'SPRITE', '60', 'Drinks', '385527899_839620511275979_6680242288424192040_n.jpg', 0, '2023-12-10 15:08:36', 'enabled'),
(134, 'Fruits', '150', 'Others', 'FRUIT PLATTER.jpg', 0, '2023-12-19 17:04:52', 'disabled'),
(137, 'CHICKEN KATSU (CUTLET) CURRY WITH RICE', '230', 'Main', 'images.jpeg', 0, '2023-12-20 19:35:38', 'enabled'),
(138, 'TONKATSU (CUTLET) CURRY WITH RICE', '250', 'Main', '4550512874720_1260 (1).jpg', 0, '2023-12-20 20:16:37', 'enabled'),
(139, 'Grilled Chicken Curry w/ Rice', '220', 'Main', 'IMG_6668D 2 (1).jpg', 0, '2023-12-20 20:19:21', 'enabled'),
(141, 'ONIGIRI', '60', 'Others', 'Ume_Onigiri.png', 0, '2023-12-21 22:18:29', 'enabled'),
(142, 'Rice', '30', 'Others', 'rice.jpg', 0, '2023-12-23 19:01:01', 'enabled'),
(143, 'BREAD', '30', 'Others', 'french bread.jpg', 0, '2023-12-24 20:29:08', 'enabled'),
(145, 'CURRY RAMEN', '220', 'Noodles', '20171208-spicesramen01.jpg', 0, '2023-12-26 20:15:00', 'enabled'),
(146, 'CHICKEN KATSU (CUTLET)', '230', 'Toppings', 'chicken katsu.jpg', 0, '2023-12-28 18:43:07', 'enabled'),
(147, 'TONKATSU (CUTLET)', '250', 'Toppings', 'download.jpg', 0, '2023-12-28 18:45:19', 'enabled'),
(148, 'HAMBURGE STEAK', '260', 'Toppings', '1.jpg', 0, '2023-12-28 18:47:39', 'enabled'),
(149, 'SAUSAGE A LA CARTE', '220', 'Toppings', '406268219_918148046590841_2225825219849188604_n.jpg', 0, '2023-12-28 18:48:05', 'enabled'),
(151, 'SAKE', '250', 'Drinks', 'Sake.png', 0, '2023-12-28 21:04:56', 'enabled'),
(155, 'Salmon Sushi', '220', 'Others', 'salmon shushi.jpg', 0, '2023-12-29 18:19:25', 'enabled'),
(157, 'Zaru Soba', '200', 'Others', '1000003285_e6e2ca494a088c4a0b42838287c62caf-12_30_2023, 7_38_12 PM.jpg', 0, '2023-12-30 18:53:28', 'enabled'),
(158, 'Zaru Udon', '200', 'Others', 'Zaru_Udon.png', 0, '2023-12-30 18:53:49', 'enabled'),
(159, 'Hiyashi Udon (Hiya Mugi)', '200', 'Others', '1000003289_cffc2f8c81ce93a8d858921f22e56458-12_30_2023, 7_41_47 PM.jpg', 0, '2023-12-30 18:54:09', 'enabled'),
(160, 'Tako Sushi', '180', 'Others', '1000003284_aad32cc2359ba8a961f1fb2860d966ec-12_30_2023, 7_33_31 PM.jpg', 0, '2023-12-30 18:54:53', 'disabled'),
(163, 'HOT TEA (JAPANESE TEA)', '60', 'Drinks', 'Hot_Tea.jpg', 0, '2024-01-02 21:01:15', 'enabled'),
(166, 'SPICY CRUNCHY TUNA SALAD', '230', 'Salad', '3e04ce94ea7c760c2aab_1024.jpg', 0, '2024-01-07 19:43:02', 'enabled'),
(167, 'CURRY BREAD', '220', 'Main', 'curry bread.jpg', 0, '2024-01-07 19:50:51', 'enabled'),
(169, 'Shrimp Curry', '250', 'Others', 'OIP (6).jpg', 0, '2024-01-09 20:25:10', 'enabled'),
(170, 'ASAHI', '120', 'Drinks', 'OIP (1).jpg', 0, '2024-01-11 22:24:58', 'enabled'),
(171, 'Maguro Sashimi', '230', 'Others', 'OIP (3).jpg', 0, '2024-01-11 22:32:02', 'enabled'),
(172, 'Futo Maki', '280', 'Others', 'Futo_Maki.png', 0, '2024-01-12 15:08:47', 'enabled'),
(173, 'Salmon Miso Soup', '120', 'Others', 'R (1).jpg', 0, '2024-01-13 18:26:50', 'enabled'),
(174, 'SAN MIGUEL APPLE', '90', 'Drinks', '3666227.png', 0, '2024-01-17 20:53:34', 'enabled'),
(175, 'Jumbo EbiFry', '400', 'Main', 'ebi.webp', 0, '2024-01-19 20:26:30', 'enabled'),
(176, 'Gyudon', '220', 'Others', 'gyu.webp', 0, '2024-01-21 17:37:01', 'enabled'),
(177, 'ROYAL', '60', 'Drinks', 'RoyalTruOrange11.16fl.oz_330ml_1024x1024.webp', 0, '2024-01-21 22:34:26', 'enabled'),
(178, 'Pineapple Juice', '60', 'Drinks', '420201381_911530240593778_404792066298238128_n.jpg', 0, '2024-01-25 17:11:27', 'enabled'),
(179, 'Oyako Domburi', '180', 'Others', 'oyako.jpg', 0, '2024-01-27 20:15:38', 'enabled'),
(181, 'LATO SALAD', '180', 'Others', '4f7a496a02d8fac1f8de2d09ea62d033[1].jpg', 0, '2024-01-27 21:09:19', 'enabled'),
(182, 'Stewed Beef Curry w/ Rice', '230', 'Main', 'IMG_5559-1140x1520.jpeg', 0, '2024-02-01 20:56:44', 'enabled'),
(184, 'Tamago Nigiri', '120', 'Others', 'Tamago_Nigiri.png', 0, '2024-02-03 19:55:29', 'enabled'),
(185, 'Maguro Sushi', '180', 'Others', 'maguro-sushi-17455123.webp', 0, '2024-02-08 21:49:26', 'enabled'),
(186, 'RICE WINE', '220', 'Drinks', '3666227 (1).png', 0, '2024-02-14 22:20:05', 'enabled'),
(188, 'SPICY CRUNCHY SALMON SALAD', '260', 'Salad', '423599992_309761941730859_4888940514332942914_n.jpg', 0, '2024-02-18 18:01:36', 'enabled'),
(190, 'Jumbo Grilled Chicken Curry w/ Rice', '260', 'Main', 'shutterstock_101642626[1].jpg', 0, '2024-02-23 20:44:45', 'enabled'),
(191, 'Salmon Maki', '280', 'Others', 'OIP (4).jpg', 0, '2024-02-25 20:05:08', 'enabled'),
(192, 'Kampyo Maki', '200', 'Others', 'R (2).jpg', 0, '2024-02-28 20:24:45', 'enabled'),
(193, 'Tamago Maki', '200', 'Others', 'Tamagoyaki-Roll-1.png', 0, '2024-03-05 20:21:41', 'enabled'),
(194, 'BOILED EGG', '30', 'Toppings', 'a917338cd268b5b3004d351a4416def1.jpg', 0, '2024-03-06 19:31:00', ''),
(195, 'Tako Sashimi', '180', 'Others', 'tako sashimi.webp', 0, '2024-03-09 21:51:13', 'enabled'),
(196, 'HOT LEMONADE', '100', 'Drinks', 'Hot_Lemonade.jpg', 0, '2024-03-12 21:44:25', 'enabled'),
(197, 'Tekka Maki', '220', 'Others', 'Tekka_Maki.png', 0, '2024-03-16 19:26:18', 'enabled'),
(198, 'LEMON SOUR', '150', 'Drinks', 'Lemon_Sour.png', 0, '2024-03-22 21:50:47', 'enabled'),
(199, 'COLD SAKE 1 SHOT', '10', 'Main', 'Japanese_Sake.png', 0, '2024-03-22 22:01:55', 'enabled'),
(201, 'COLD SAKE (S)', '110', 'Drinks', 'Japanese_Sake.png', 0, '2024-03-24 14:29:00', 'enabled'),
(202, 'COLD SAKE (M)', '180', 'Drinks', 'Japanese_Sake.png', 0, '2024-03-24 14:29:28', 'enabled'),
(203, 'COLD SAKE (L)', '320', 'Drinks', 'Japanese_Sake.png', 0, '2024-03-24 14:29:51', 'enabled'),
(204, 'Tataki Sashimi', '220', 'Others', 'tataki.jpg', 0, '2024-04-03 21:07:54', 'enabled'),
(205, 'Jumbo Grilled Chicken', '230', 'Main', 'shutterstock_101642626.jpg', 0, '2024-04-03 21:16:20', 'enabled'),
(207, 'BREWED COFFEE', '80', 'Drinks', 'cup-of-coffee.jpg', 0, '2024-04-28 19:53:48', 'enabled'),
(208, 'SPICY CRUNCHY CHICKEN SALAD', '230', 'Salad', 'folder.ico', 0, '2024-05-01 17:38:23', 'enabled'),
(210, 'CREAMY POTATO SALAD', '180', 'Salad', 'folder.ico', 0, '2024-05-01 17:40:35', 'enabled'),
(211, 'CHICKEN CORDON BLEU CURRY WITH RICE', '250', 'Main', 'chicken-cordon-bleu-rice-sauce-22859389.webp', 0, '2024-05-01 17:42:37', 'enabled'),
(212, 'TONKATSU CURRY JUMBO TOAST', '250', 'Others', '3666227.png', 0, '2024-05-01 17:44:47', 'enabled'),
(213, 'HAMBURGE CURRY JUMBO TOAST', '260', 'Others', '', 0, '2024-05-01 17:45:56', 'enabled'),
(214, 'FRENCH OPEN SANDWICH', '180', 'Others', '3666227.png', 0, '2024-05-01 17:46:48', 'enabled'),
(215, 'TAIYAKI OPEN SANDWICH', '220', 'Others', '3666227.png', 0, '2024-05-01 17:47:29', 'enabled'),
(216, 'SAUSAGE FRENCH OPEN SANDWHICH', '230', 'Others', '3666227.png', 0, '2024-05-01 17:48:04', 'enabled'),
(217, 'ITALIAN STYLE MINCED CUTLET', '280', 'Main', 'folder.ico', 0, '2024-05-01 17:49:56', 'enabled'),
(218, 'ITALIAN STYLE CHICKEN CORDON BLUE', '230', 'Main', 'PB R&B f.ico', 0, '2024-05-01 17:50:58', 'enabled'),
(219, 'MISO SOUP', '50', 'Main', 'Miso_Soup.png', 0, '2024-05-01 17:51:34', 'enabled'),
(220, 'WHISKY HIGHBALL', '150', 'Drinks', 'Highball.png', 0, '2024-05-01 18:14:32', 'enabled'),
(223, 'MAGURO NIGIRI SUSHI', '150', 'Sushi', 'Maguro_Nigiri.png', 0, '2024-05-01 18:54:02', 'enabled'),
(224, 'SALMON NIGIRI SUSHI', '180', 'Sushi', 'assets/04_Sushi/Salmon_Nigiri.png', 0, '2024-05-01 18:55:07', 'enabled'),
(225, 'TAMAGO NIGIRI SUSHI', '120', 'Sushi', 'Tamago_Nigiri.jpg', 0, '2024-05-01 18:55:51', 'enabled'),
(226, 'LEGAZPI MAKI', '280', 'Sushi', '3666227.png', 0, '2024-05-01 18:56:13', 'enabled'),
(227, 'FUTO MAKI', '260', 'Sushi', 'OIP.jpg', 0, '2024-05-01 18:57:33', 'enabled'),
(228, 'TEKKA MAKI', '200', 'Sushi', '3666227.png', 0, '2024-05-01 18:58:08', 'enabled'),
(229, 'SALMON MAKI', '220', 'Sushi', '3666227.png', 0, '2024-05-01 18:58:39', 'enabled'),
(230, 'CALIFORNIA MAKI', '320', 'Sushi', 'CALIFORNIA.jpg', 0, '2024-05-01 18:59:07', 'enabled'),
(231, 'MAGURO SASHIMI', '230', 'Sashimi', '3666227.png', 0, '2024-05-01 19:00:32', 'enabled'),
(232, 'ATSUYAKI MAGAYON', '160', 'Sashimi', 'ATSUYAKI.jpg', 0, '2024-05-01 19:01:00', 'enabled'),
(233, 'ZARU SOBA', '200', 'Noodles', 'letter-n.svg', 0, '2024-05-01 19:02:51', 'enabled'),
(234, 'HIYASHI OROSHI ZOBA', '220', 'Noodles', 'letter-n.svg', 0, '2024-05-01 19:03:29', 'enabled'),
(235, 'HIYASHI KINOKO SOBA', '240', 'Noodles', 'letter-n.svg', 0, '2024-05-01 19:03:53', 'enabled'),
(236, 'ZARU UDON', '200', 'Noodles', 'Zaru_Udon.png', 0, '2024-05-01 19:04:12', 'enabled'),
(237, 'HIYASHI SOMEN', '200', 'Noodles', 'letter-n.svg', 0, '2024-05-01 19:05:11', 'enabled'),
(238, 'GYU DON', '220', 'Donburi', 'Gyu_Don.png', 0, '2024-05-01 19:07:15', 'enabled'),
(239, 'OYAKO DON', '200', 'Donburi', 'Oyako_Don.png', 0, '2024-05-01 19:07:47', 'enabled'),
(240, 'KATSU DON', '240', 'Donburi', 'Katsu_Don.png', 0, '2024-05-01 19:08:28', 'enabled'),
(241, 'MAGURO DON', '250', 'Donburi', 'Maguro_Don.png', 0, '2024-05-01 19:08:52', 'enabled'),
(242, 'MAGURO ZUKE DON', '270', 'Donburi', 'Zuke_Maguro_Don.png', 0, '2024-05-01 19:09:12', 'enabled'),
(243, 'MAGURO OKURA NATTO DON', '250', 'Donburi', 'Zuke_Maguro_Okura_Don.png', 0, '2024-05-01 19:09:43', 'enabled'),
(244, 'SALMON DON', '280', 'Donburi', 'Salmon_Don.png', 0, '2024-05-01 19:10:04', 'enabled'),
(245, 'SALMON CHAZUKE', '200', 'Donburi', 'OIP (7).jpg', 0, '2024-05-01 19:10:30', 'enabled'),
(246, 'SUKIYAKI', '380', 'Nabe Ryori', 'sukiyaki_hero.jpg', 0, '2024-05-01 19:11:48', 'enabled'),
(247, 'MIZUDAKI', '350', 'Nabe Ryori', 'Mizutaki-Chicken-Hot-Pot-8860-I-1.jpg', 0, '2024-05-01 19:12:32', 'enabled'),
(248, 'SALMON SASHIMI', '260', 'Sashimi', '05_Sashimi/Maguro_Sashimi.png', 0, '2024-05-01 19:18:13', 'enabled'),
(249, 'GOHAN', '30', 'Others', 'OIP (2).jpg', 0, '2024-05-01 19:20:56', 'enabled'),
(250, 'MISOSHIRU', '50', 'Others', 'Miso_Soup.png', 0, '2024-05-01 19:22:39', 'enabled'),
(251, 'COFFEE JELLY', '80', 'Dessert', '20180916_an_6.jpg', 0, '2024-05-01 21:04:36', 'enabled'),
(252, 'TAIYAKI SWEETS', '50', 'Dessert', '284171_orig.jpg', 0, '2024-05-01 21:05:49', 'enabled'),
(253, 'TAIYAKI SPECIAL', '150', 'Dessert', 'letter-t-logo-flat-icon-style-vector-5660751.jpg', 0, '2024-05-01 21:06:27', 'enabled'),
(255, 'SALMON NABE', '380', 'Nabe Ryori', '', 0, '2024-05-03 20:58:29', 'enabled'),
(256, 'TAMAGO', '100', 'Others', '', 0, '2024-05-03 21:54:57', 'enabled'),
(257, 'oneshot whisky', '120', 'Drinks', 'Shot_Whiskey.jpg', 0, '2024-05-04 17:38:31', 'enabled'),
(258, 'oneshot sojo', '120', 'Drinks', 'SojoShot.jpg', 0, '2024-05-04 17:41:51', 'enabled'),
(259, 'kinoko  misoshiru', '70', 'Others', '', 0, '2024-05-04 18:23:58', 'enabled'),
(261, 'KAMPYO', '150', 'Appetizer', 'OIP (7).jpg', 0, '2024-05-05 21:20:28', 'enabled'),
(262, 'MANGO SHAKE', '160', 'Drinks', 'mango-milkshake-recipe[1].jpg', 0, '2024-05-14 18:33:44', 'enabled'),
(263, 'ICHIBAN', '130', 'Drinks', 'ichiban.webp', 0, '2024-05-15 19:25:31', 'enabled'),
(264, 'OPEN SANDWICH', '160', 'Others', '', 0, '2024-05-15 20:17:10', 'enabled'),
(265, 'jumbo toast', '220', 'Others', '', 0, '2024-05-24 20:55:47', 'enabled'),
(266, 'A&W', '60', 'Drinks', '50053[1].jpg', 0, '2024-05-31 18:02:20', 'enabled'),
(267, 'BICOL ROLL', '150', 'Sushi', 'OIP (7).jpg', 0, '2024-06-01 18:20:14', 'enabled'),
(268, 'HIGHBALL', '150', 'Drinks', 'Highball.png', 0, '2024-06-01 20:06:47', 'enabled'),
(269, 'FORESEASON IN CAN', '60', 'Drinks', '4Seasons_can.webp', 0, '2024-06-01 21:06:27', 'enabled'),
(270, 'BANANA SHAKE', '160', 'Drinks', 'R (4).jpg', 0, '2024-06-02 19:55:29', 'enabled'),
(271, 'SAN MIGUEL FREE', '90', 'Drinks', 'SMG_Free.webp', 0, '2024-06-05 19:22:53', 'enabled'),
(272, 'SAN MIGUEL ZERO', '90', 'Drinks', 'OIP (7).jpg', 0, '2024-06-05 19:23:17', 'enabled'),
(273, 'SAN MIGUEL LYCHEE', '90', 'Drinks', 'OIP (7).jpg', 0, '2024-06-05 19:23:38', 'enabled'),
(274, 'SAN MIGUEL CERVEZA NEGRA', '120', 'Drinks', 'OIP (7).jpg', 0, '2024-06-05 19:24:08', 'enabled'),
(275, 'HEINEKEN', '120', 'Drinks', 'OIP (7).jpg', 0, '2024-06-05 19:25:32', 'enabled'),
(276, 'BUDWEISER', '120', 'Drinks', 'OIP (9).jpg', 0, '2024-06-05 19:25:59', 'enabled'),
(277, 'TIGER', '120', 'Drinks', 'OIP (7).jpg', 0, '2024-06-05 19:26:18', 'enabled'),
(278, 'DARAGA ROLL', '260', 'Sushi', '9b6d09b02a63439c9f744cbb8dc66a86[1].jpg', 0, '2024-06-05 20:38:55', 'enabled'),
(279, 'DRAGON FRIED', '400', 'Others', '', 0, '2024-06-05 20:45:54', 'enabled'),
(280, 'DRAGON CURRY', '350', 'Main', '', 0, '2024-06-05 20:46:31', 'enabled'),
(281, 'DRAGON SUSHI', '350', 'Main', '', 0, '2024-06-05 20:47:12', 'enabled'),
(282, 'LEMONADE FRESH JUICE', '120', 'Drinks', 'Lemon_juice.png', 0, '2024-06-05 22:00:13', 'enabled'),
(283, 'POTATO WINE', '180', 'Drinks', 'sunset[1].svg', 0, '2024-06-09 20:55:45', 'enabled'),
(284, 'MANGO JUICE', '130', 'Drinks', 'Mango_Juice.png', 0, '2024-06-11 18:44:15', 'enabled'),
(285, 'shochu greentea', '100', 'Drinks', '3666227 (1).png', 0, '2024-06-21 19:28:43', 'enabled'),
(286, 'kinoko udon', '200', 'Noodles', 'Kinoko_Udon.png', 0, '2024-06-21 21:21:57', 'enabled'),
(287, 'HOT SAKE', '320', 'Drinks', 'Sake.png', 0, '2024-06-27 21:57:01', 'enabled'),
(288, 'kirin ichiban', '130', 'Drinks', 'OIP[1].81LPsTN7GvNasoRItZsAhwHaJ4', 0, '2024-07-28 21:18:39', 'enabled'),
(289, 'Omiki', '380', 'Drinks', '', 0, '2024-08-02 15:22:43', 'enabled'),
(290, 'Kieju', '1200', 'Drinks', '', 0, '2024-08-02 15:26:32', 'enabled'),
(291, 'DRAGON MAKI', '400', 'Others', '', 0, '2024-08-10 19:21:18', 'enabled'),
(292, 'scramble egg', '30', 'Others', 'OIP[1].ZdZ0n1AMDa8ZqcgDcRAWLgHaE9', 0, '2024-08-29 20:11:48', 'enabled'),
(293, 'shake mix f', '160', 'Drinks', '', 0, '2024-09-04 19:22:31', 'enabled'),
(294, 'BANANA JUICE', '120', 'Drinks', '', 0, '2024-09-04 20:42:57', 'enabled'),
(295, 'Grape Salad', '180', 'Salad', '2Cynthia 円 fainal.jpg', 0, '2024-09-08 20:41:56', 'enabled'),
(296, 'Sprite Zero', '60', 'Drinks', 'coffee jelly 2.jpg', 0, '2024-10-01 20:47:55', 'enabled'),
(297, 'Tamgo', '120', 'Others', 'ATSUYAKI.jpg', 0, '2024-10-15 21:05:45', 'enabled'),
(298, 'YAKINIKU DON', '220', 'Donburi', '', 0, '2024-10-16 21:11:20', 'enabled');

-- --------------------------------------------------------

--
-- Table structure for table `reportlist`
--

CREATE TABLE `reportlist` (
  `id` int(11) NOT NULL,
  `table_number` varchar(10) NOT NULL,
  `order_number` varchar(20) NOT NULL,
  `order_details` varchar(500) NOT NULL,
  `order_quantity` int(5) NOT NULL,
  `total_price` int(10) NOT NULL,
  `order_stat` int(1) NOT NULL,
  `date_ordered` int(11) NOT NULL DEFAULT current_timestamp(),
  `order_option` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reportlist`
--

INSERT INTO `reportlist` (`id`, `table_number`, `order_number`, `order_details`, `order_quantity`, `total_price`, `order_stat`, `date_ordered`, `order_option`) VALUES
(0, '2', 'RYJ142', 'Mocktail', 1, 50, 0, 2023, ''),
(0, '3', 'LXJ243', 'Mocktail', 1, 50, 0, 2023, '');

-- --------------------------------------------------------

--
-- Table structure for table `tablenums`
--

CREATE TABLE `tablenums` (
  `id` int(11) NOT NULL,
  `table_number` int(5) NOT NULL,
  `status` varchar(10) NOT NULL,
  `code` varchar(20) NOT NULL DEFAULT '',
  `seats` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `seats_label` varchar(30) DEFAULT NULL,
  `area` varchar(40) NOT NULL DEFAULT 'Inside',
  `zone` varchar(10) NOT NULL DEFAULT '',
  `icon` enum('table','ktv') NOT NULL DEFAULT 'table',
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tablenums`
--

INSERT INTO `tablenums` (`id`, `table_number`, `status`, `code`, `seats`, `seats_label`, `area`, `zone`, `icon`, `sort_order`) VALUES
(74, 1, 'taken', 'UP - T1', 2, NULL, 'Outside', 'Up', 'table', 10),
(75, 2, 'taken', 'UP - T2', 2, NULL, 'Outside', 'Up', 'table', 20),
(76, 3, 'taken', 'UP - T3', 2, NULL, 'Outside', 'Up', 'table', 30),
(77, 4, 'taken', 'DN - T1', 4, NULL, 'Outside', 'Down', 'table', 40),
(78, 5, 'taken', 'DN - T2', 4, NULL, 'Outside', 'Down', 'table', 50),
(79, 6, 'available', 'DN - T3', 4, NULL, 'Outside', 'Down', 'table', 60),
(80, 7, 'taken', 'DN - T4', 4, NULL, 'Outside', 'Down', 'table', 70),
(81, 8, 'available', 'DN - T5', 4, NULL, 'Outside', 'Down', 'table', 80),
(82, 9, 'available', 'IN - T1', 4, NULL, 'Inside', '', 'table', 90),
(83, 10, 'available', 'IN - T2', 4, NULL, 'Inside', '', 'table', 100),
(84, 11, 'available', 'IN - T3', 4, NULL, 'Inside', '', 'table', 110),
(85, 12, 'available', 'IN - T4', 4, NULL, 'Inside', '', 'table', 120),
(86, 13, 'available', 'IN - T5', 4, NULL, 'Inside', '', 'table', 130),
(87, 14, 'available', 'IN - T6', 4, NULL, 'Inside', '', 'table', 140),
(88, 15, 'available', 'IN - T7', 4, NULL, 'Inside', '', 'table', 150),
(89, 16, 'available', 'IN - T8', 4, NULL, 'Inside', '', 'table', 160),
(90, 17, 'available', 'IN - T9', 4, NULL, 'Inside', '', 'table', 170),
(91, 18, 'available', 'IN - T10', 10, NULL, 'Inside', '', 'table', 180),
(92, 19, 'available', 'VIP - T1', 2, NULL, 'VIP Room', '', 'table', 190),
(93, 20, 'available', 'VIP - T2', 2, NULL, 'VIP Room', '', 'table', 200),
(94, 21, 'available', 'VIP - T3', 2, NULL, 'VIP Room', '', 'table', 210),
(95, 22, 'available', 'R5 - T1', 6, NULL, 'Room 5 - KTV Room', '', 'table', 220),
(96, 23, 'available', 'R5 - T2', 6, NULL, 'Room 5 - KTV Room', '', 'table', 230),
(97, 24, 'available', 'R5 - T3', 6, NULL, 'Room 5 - KTV Room', '', 'table', 240),
(98, 25, 'available', 'R5 - T4', 6, NULL, 'Room 5 - KTV Room', '', 'table', 250),
(99, 26, 'available', 'R5 - T5', 6, NULL, 'Room 5 - KTV Room', '', 'table', 260),
(100, 27, 'available', 'R5 - T6', 6, NULL, 'Room 5 - KTV Room', '', 'table', 270),
(101, 28, 'available', 'R6 - T1', 6, NULL, 'Room 6 - KTV Room', '', 'table', 280),
(102, 29, 'available', 'R6 - T2', 6, NULL, 'Room 6 - KTV Room', '', 'table', 290),
(103, 30, 'available', 'R6 - T3', 6, NULL, 'Room 6 - KTV Room', '', 'table', 300),
(104, 31, 'available', 'R6 - T4', 6, NULL, 'Room 6 - KTV Room', '', 'table', 310),
(105, 32, 'available', 'R6 - T5', 6, NULL, 'Room 6 - KTV Room', '', 'table', 320),
(106, 33, 'available', 'R6 - T6', 6, NULL, 'Room 6 - KTV Room', '', 'table', 330),
(107, 34, 'available', 'R6 - T7', 6, NULL, 'Room 6 - KTV Room', '', 'table', 340),
(108, 35, 'available', 'KTV ROOM', 20, '15 - 20 Pax', 'Room 8', '', 'ktv', 350);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(500) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` int(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `date_register` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `username`, `email`, `contact`, `password`, `date_register`, `role`) VALUES
(1, 'admin', 'admin', 'admin@email.com', 911, 'admin', '2022-10-19 06:19:13', 'Admin'),
(23, 'paul', 'paul', 'paul@email.com', 9584890, '$2y$12$kfrPq8nvHF3Z2/cHIvnXEOzos37MVL0sR4LGqzUnoOcbpgXk8e9UO', '2023-03-05 03:31:53', 'staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cashier_shift`
--
ALTER TABLE `cashier_shift`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_visit`
--
ALTER TABLE `customer_visit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_number` (`order_number`);

--
-- Indexes for table `orderlist`
--
ALTER TABLE `orderlist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tablenums`
--
ALTER TABLE `tablenums`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_table_number` (`table_number`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cashier_shift`
--
ALTER TABLE `cashier_shift`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `customer_visit`
--
ALTER TABLE `customer_visit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `orderlist`
--
ALTER TABLE `orderlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=902;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=299;

--
-- AUTO_INCREMENT for table `tablenums`
--
ALTER TABLE `tablenums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
