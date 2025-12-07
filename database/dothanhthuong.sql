-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 05:27 AM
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
-- Database: `dothanhthuong`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent` tinyint(4) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `trash` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `slug`, `parent`, `status`, `trash`, `created_at`) VALUES
(1, 'Game PC', 'game-pc', 0, 1, 0, '2025-10-22 23:46:23'),
(2, 'Game Console', 'game-console', 0, 1, 0, '2025-09-15 11:08:11'),
(3, 'Game Online', 'game-online', 0, 1, 0, '2025-09-15 11:10:46'),
(4, 'Game Mobile', 'game-mobile', 0, 1, 0, '2025-10-22 23:44:56'),
(5, 'Game Offline', 'game-offline', 0, 1, 0, '2025-10-22 23:45:32'),
(6, 'Game Hành Động', 'game-hanh-dong', 1, 1, 0, '2025-09-15 11:14:31'),
(7, 'Game Nhập Vai', 'game-nhap-vai', 1, 1, 0, '2025-09-15 11:14:31'),
(8, 'Game Bắn Súng', 'game-ban-sung', 1, 1, 0, '2025-09-15 11:15:28'),
(9, 'Game Thể Thao', 'game-the-thao', 1, 1, 0, '2025-09-15 11:15:28'),
(10, 'Game Chiến Thuật', 'game-chien-thuat', 1, 1, 0, '2025-09-15 11:16:18'),
(11, 'PlayStation', 'playstation', 2, 1, 0, '2025-09-15 11:17:45'),
(12, 'XBox', 'xbox', 2, 1, 0, '2025-09-15 11:17:45'),
(13, 'Nintendo Switch', 'nintendo-switch', 2, 1, 0, '2025-09-15 11:19:13'),
(14, 'Console Độc Quyền', 'console-doc-quyen', 2, 1, 0, '2025-09-15 11:19:13'),
(15, 'Thực Tế Ảo VR', 'thuc-te-ao-vr', 2, 1, 0, '2025-09-15 11:23:28'),
(16, 'Game Moba', 'game-moba', 3, 1, 0, '2025-09-15 11:24:44'),
(17, 'Game Sinh Tồn', 'game-sinh-ton', 3, 0, 0, '2025-09-15 11:24:44'),
(18, 'Game MMORPG', 'game-mmorpg', 3, 0, 0, '2025-09-15 11:26:00'),
(19, 'Game Co-op', 'game-co-op', 3, 0, 0, '2025-09-15 11:26:00'),
(20, 'Game Thủ Thành', 'game-thu-thanh', 3, 1, 0, '2025-10-23 00:19:23');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `phone` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(200) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `title` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `content` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` bigint(20) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `address` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `total` bigint(20) NOT NULL DEFAULT 0,
  `delivery` int(11) DEFAULT 0 COMMENT '0: Đang chờ xác nhận\r\n1: Đã xác nhận\r\n2: Đang giao hàng\r\n3: Đã giao hàng\r\n4: Đã hủy hàng\r\n5: Trả hàng\r\n6: Giao không thành công'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `fullname`, `phone`, `email`, `order_date`, `address`, `total`, `delivery`) VALUES
(1, NULL, 1, 'Đỗ Thanh Thưởng', '0785310575', 'admin@gmail.com', '2025-10-30 08:25:29', 'Xã ABC, Tỉnh Bình Thường, Thành phố Vô Tận', 3590000, 0),
(13, NULL, 2, 'Trần Thị Mai Hoa', '0845792787', 'maihoatran14082006@gmail.com', '2025-10-30 08:40:40', 'Xã CDE, Tỉnh Bình Dương', 1679000, 0),
(14, NULL, 1, 'Đỗ Thanh Thưởng', '0785310575', 'admin@gmail.com', '2025-10-30 09:07:45', 'Xã ABC, Tỉnh Bình Thường, Thành phố Vô Tận', 999000, 1),
(15, NULL, 25, 'Nguyễn Xuân Thành', '0325178029', 'teemteem623@gmail.com', '2025-10-30 09:13:20', 'Xã XYZ, Tỉnh Gia Lai', 1140000, 2),
(16, NULL, 26, 'Đỗ Văn Tèo', '0123456789', 'teodepgai@gmail.com', '2025-10-30 09:20:00', 'Xã Chích Điện, tỉnh Tự Trị', 1500000, 3),
(17, NULL, 25, 'Nguyễn Xuân Thành', '0325178029', 'teemteem623@gmail.com', '2025-10-30 09:22:42', 'xã ABC, Tỉnh An Ninh', 10657000, 6);

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `trash` tinyint(1) DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`order_id`, `product_id`, `quantity`, `trash`, `status`) VALUES
(1, 31, 2, 0, 1),
(1, 51, 1, 0, 1),
(1, 71, 1, 0, 1),
(1, 77, 1, 0, 1),
(13, 40, 2, 0, 1),
(13, 75, 1, 0, 1),
(13, 80, 1, 0, 1),
(14, 13, 1, 0, 1),
(14, 73, 2, 0, 1),
(15, 24, 1, 0, 1),
(15, 26, 1, 0, 1),
(15, 29, 1, 0, 1),
(15, 74, 1, 0, 1),
(16, 77, 1, 0, 1),
(17, 2, 1, 0, 1),
(17, 19, 1, 0, 1),
(17, 23, 2, 0, 1),
(17, 37, 3, 0, 1),
(17, 77, 1, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `slug` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `short_description` mediumtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `content` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `metakey` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `metadesc` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` bigint(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `trash` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_image`
--

CREATE TABLE `post_image` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `image` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `trash` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cat_id` int(11) NOT NULL,
  `image` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `price` float NOT NULL,
  `description` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `metakey` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `metadesc` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `is_on_sale` tinyint(1) DEFAULT 0,
  `sale_price` double NOT NULL DEFAULT 0,
  `created_at` date DEFAULT NULL,
  `trash` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `views` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `product_name`, `slug`, `cat_id`, `image`, `price`, `description`, `metakey`, `metadesc`, `is_on_sale`, `sale_price`, `created_at`, `trash`, `status`, `views`) VALUES
(1, 'Grand Theft Auto V', 'grand-theft-auto-v', 6, 'gtav.jpg', 600000, 'Grand Theft Auto V (GTA V), tựa game hành động phiêu lưu thế giới mở của Rockstar Games, ra mắt lần đầu vào năm 2013, nhưng đến tận ngày nay vẫn giữ vững vị thế là một trong những tựa game được yêu thích và có ảnh hưởng nhất mọi thời đại. Không chỉ là một trò chơi cướp đường phố thông thường, GTA V đưa người chơi vào một thế giới sống động, chân thực đến không ngờ, với vô vàn hoạt động và câu chuyện để khám phá.\r\n\r\nBối cảnh game Grand Theft Auto V diễn ra tại thành phố hư cấu Los Santos của San Andreas, Mỹ vào năm 2013. Game phản ánh khá đầy đủ bức tranh đời sống nước Mỹ hiện tại với tình hình khủng hoảng kinh tế, trào lưu công nghệ...', NULL, NULL, 1, 350000, NULL, 0, 1, 8),
(2, 'Red Dead Redemption 2', 'red-read-redemption-2', 6, 'rdr2.jpg', 1359000, 'Red Dead Redemption 2 là game phiêu lưu hành động với chủ đề về miền Tây hoang dã, game do Rockstar Games phát triển và phát hành. Đây là phiên bản kế nhiệm của Red Dead Redemption (2010) và là phần thứ 3 trong series Red Dead đình đám. Bối cảnh game Red Dead Redemption 2 là năm 1899, tiếp nối câu chuyện của 1 gã du mục ngoài vòng pháp luật Arthur Morgan - thành viên của băng đảng Dutch Van der Linde.\r\n\r\nBối cảnh trong game Red Dead Redemption II là thành phố mở rộng lớn với cốt truyện sâu sắc, level được thiết kế chi tiết, tất cả tạo nên một hành trình khám phá miền Tây hoang dã hấp dẫn.', NULL, NULL, 0, 0, NULL, 0, 1, 6),
(3, 'Assassin’s Creed Valhalla', 'assassins-creed-valhalla', 6, 'acv.jpg', 990000, 'Đến với Assassin’s Creed Valhalla, người chơi sẽ nhập vai vào nhân vật Eivor và trải nghiệm hành trình phiêu lưu tại vùng đất của người Viking. Tương tự như các phiên bản trước, người chơi sẽ cần thực hiện các nhiệm vụ được giao bởi các nhân vật máy để dần khám phá cốt truyện chính của trò chơi.\r\n\r\nCơ chế chiến đấu mang đậm phong cách sát thủ vốn là nét đặc trưng của cả dòng game vẫn được giữ trọn vẹn trong trò chơi. Bạn hoàn toàn có thể thực hiện một cuộc đối đầu trực tiếp với đối thủ hoặc hành động lén lút để hạ gục chúng từ phía sau một cách nhanh chóng.', NULL, NULL, 1, 198000, NULL, 0, 1, 0),
(4, 'Assassin’s Creed Odyssey', 'assassins-creed-odyssey', 6, 'aco.jpg', 990000, 'Assassin\'s Creed Odyssey là một trò chơi nhập vai hành động do Ubisoft Quebec phát triển và Ubisoft xuất bản. Đây là phần chính thứ mười một trong loạt Assassin\'s Creed và kế thừa Assassin\'s Creed Origins năm 2017. Game phát hành trên toàn thế giới cho Microsoft Windows, PlayStation 4, Xbox One, và Nintendo Switch vào ngày 5 tháng 10 năm 2018, với phiên bản Stadia ra mắt cùng với dịch vụ vào năm 2019. Giống như tiền nhiệm, trò chơi có thế giới mở và áp dụng các yếu tố từ thể loại nhập vai, chú trọng vào chiến đấu và khám phá hơn là lén lút.', NULL, NULL, 1, 198000, NULL, 0, 1, 3),
(5, 'Watch Dogs: Legion', 'watch-dogs-legion', 6, 'wdl.jpg', 990000, 'Watch Dogs: Legion là một tựa game hành động phiêu lưu ra mắt năm 2020 do Ubisoft Toronto phát triểnvà Ubisoft phát hành . Đây là phần tiếp theo của Watch Dogs 2 năm 2016 và là phần thứ ba trong series Watch Dogs . Lấy bối cảnh London tương lai, giả tưởng , câu chuyện xoay quanh nhóm hacker DedSec trong hành trình xóa sạch tội danh sau khi bị gài bẫy cho một loạt vụ đánh bom khủng bố. Trong quá trình truy tìm thủ phạm thực sự, DedSec cũng nỗ lực giải phóng người dân London khỏi sự kiểm soát của Albion, một công ty quân sự tư nhân áp bức đã biến thành phố thành một nhà nước giám sát sau các vụ đánh bom.', NULL, NULL, 1, 100000, NULL, 0, 1, 1),
(6, 'Batman: Arkham Knight', 'batman-arkham-knight', 6, 'bak.jpg', 188000, 'Batman: Arkham Knight là một trò chơi phiêu lưu hành động năm 2015 do Rocksteady Studios phát triển và Warner Bros. Interactive Entertainment phát hành . Dựa trên siêu anh hùng Batman của DC Comics , đây là phiên bản kế nhiệm của trò chơi điện tử năm 2013 Batman: Arkham Origins , phần tiếp theo trực tiếp của Batman: Arkham City (2011) và là phần chính thứ tư trong loạt phim Batman: Arkham . Được viết bởi Sefton Hill, Ian Ball và Martin Lancaster, Arkham Knight lấy cảm hứng từ thần thoại truyện tranh dài tập. Lấy bối cảnh chín tháng sau các sự kiện của Arkham City , cốt truyện chính của trò chơi theo chân Batman khi anh đối đầu với Scarecrow , kẻ đã phát động một cuộc tấn công vào Thành phố Gotham và khiến toàn thành phố phải sơ tán. Scarecrow, với sự giúp đỡ của Arkham Knight bí ẩn, âm mưu thống nhất tất cả tội phạm của Gotham để cố gắng tiêu diệt Batman.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(7, 'Tomb Raider (2013)', 'tomb-raider-2013', 6, 'tr.jpg', 247500, 'Tomb Raider là một trò chơi phiêu lưu hành động năm 2013 do Crystal Dynamics phát triển và được phát hành bởi chi nhánh Châu Âu của Square Enix . Đây là mục chính thứ mười và là bản khởi động lại của loạt Tomb Raider , đóng vai trò là phần đầu tiên trong bộ ba Survivor tái hiện nguồn gốc của Lara Croft . Trò chơi được phát hành cho PlayStation 3 , Windows và Xbox 360 vào ngày 5 tháng 3 năm 2013. Lối chơi tập trung vào việc sinh tồn, với việc khám phá khi băng qua hòn đảo và ghé thăm các ngôi mộ tùy chọn khác nhau. Đây là trò chơi đầu tiên trong loạt trò chơi chính có nhiều người chơi và là trò chơi đầu tiên trong loạt trò chơi được Square Enix phát hành sau khi hãng này mua lại Eidos Interactive vào năm 2009.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(8, 'Rise of the Tomb Raider', 'rise-of-the-tomb-raider', 6, 'rottr.jpg', 495000, 'Rise of the Tomb Raider là một game phiêu lưu hành động được phát triển bởi Crystal Dynamics. Đây là phần tiếp theo của trò chơi Tomb Raider 2013, và mục thứ 11 của loạt game Tomb Raider. Trò chơi được Microsoft Studios phát hành cho Xbox Onevà Xbox 360 vào năm 2015. Square Enix đã phát hành trò chơi cho Microsoft Windows và PlayStation 4 vào năm 2016.\r\n\r\nCâu chuyện kể về Lara Croft khi cô đến vùng đất Siberia để tìm kiếm thành phố huyền thoại Kitezh và khám phá huyền thoại về sự bất tử, trong khi phải đối đầu với một tổ chức lâu đời tên Trinity cũng đang tìm hiểu về huyền thoại này. Lara phải chống chọi với thiên nhiên khắc nghiệt và chiến đấu với nhiều kẻ thù khác nhau, bao gồm cả các loài động vật và con người. Ngoài nhiệm vụ khám phá cốt truyện, người chơi có thể thám hiểm các lăng mộ ẩn để mở khóa các phần thưởng mới, hoàn thành nhiệm vụ phụ hay nhặt các tài nguyên để chế tạo vũ khí và dụng cụ,', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(9, 'Shadow of the Tomb Raider', 'shadow-of-the-tomb-raider', 6, 'sottr.jpg', 832500, 'Shadow of the Tomb Raider là một trò chơi video phiêu lưu hành động năm 2018 do Eidos Montréal phát triển và Square Enix phát hành. Game tiếp tục câu chuyện từ Rise of the Tomb Raider năm 2015 và là phần chính thứ mười hai trong loạt Tomb Raider. Trò chơi ban đầu phát hành trên toàn thế giới cho Microsoft Windows, PlayStation 4 và Xbox One. Các phiên bản dành cho macOS, Linux và Stadia, phát hành vào tháng 11 năm 2019. Sau khi phát hành, game có thêm phần mở rộng với nội dung có thể tải về trong cả mục season pass và các bản phát hành độc lập.\r\n\r\nNgay sau các sự kiện trong Rise of the Tomb Raider, Lara Croft rong đuổi qua Mesoamerica và Nam Mỹ để đến thành phố huyền thoại Paititi, chiến đấu với Tổ chức bán quân sự Trinity và chạy đua với thời gian để ngăn chặn Ngày tận thế của người Maya mà chính cô đã lỡ giải thoát. Lara phải đi qua nhiều địa hình, chiến đấu với kẻ địch bằng súng và lén lút khám phá mọi ngõ ngách. Trong những nơi đó, cô có thể trộm các ngôi mộ để mở khóa các phần thưởng mới, hoàn thành nhiệm vụ phụ và thu nhặt các món đồ có thể sử dụng để tạo các vật liệu hữu ích.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(10, 'Sleeping Dogs', 'sleeping-dogs', 6, 'sd.jpg', 146000, 'Sleeping Dogs là một trò chơi hành động phiêu lưu năm 2012 do United Front Games phát triển và Square Enix phát hành . Trò chơi được phát hành cho PlayStation 3 , Windows và Xbox 360 vào tháng 8 năm 2012. Lấy bối cảnh Hồng Kông đương đại , câu chuyện theo chân Wei Shen, một sĩ quan cảnh sát và võ sĩ người Mỹ gốc Hồng Kông, người đã bí mật thâm nhập vào tổ chức Sun On Yee Triad . Lối chơi tập trung vào các động tác võ thuật , khả năng chiến đấu, bắn súng và parkour của Wei Shen , cũng như các tiện ích có thể được sử dụng để chiến đấu và khám phá. Người chơi phải hoàn thành nhiệm vụ để mở khóa nội dung và tiếp tục câu chuyện, nhưng thay vào đó, họ có thể tự do đi lang thang trong môi trường thế giới mở của trò chơi và tham gia vào cả các hoạt động hợp pháp và tội phạm. Hoạt động sau có thể kích động phản ứng của cảnh sát, cường độ được kiểm soát bởi hệ thống \"nhiệt\". Các hành động như chiến đấu, lái xe và đua xe mang lại cho Shen phần thưởng thống kê và kiếm được thành tích của người chơi .', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(11, 'The Witcher 3: Wild Hunt', 'the-witcher-3-wild-hunt', 7, 'tw3wh.jpg', 660000, 'Dựa trên cuốn tiểu thuyết của Andrej Sapkowski, câu chuyện trong game là về một nhân vật mang tên Geralt, một người bình thường được đào tạo với khả năng biến đổi, phản xạ và sức khỏe tuyệt vời. Rong ruổi trên mình ngựa, bạn sẽ tìm thấy một thế giới tuyệt mỹ và cái kết hoành tráng cho câu chuyện của Geralt sau 3 phần The Witcher.\r\n\r\nKhông giống nhiều nhân vật anh hùng cứu thế khác, nhân vật Geralt trong game cũng chỉ là anh lính đánh thuê bình thường. Bên cạnh những giờ phút chiến đấu căng thẳng, anh cũng có những lúc ngồi suy tư và đan xen vào nội dung game sẽ là hành trình tìm kiếm người yêu Yennufer và cô con gái Ciri.', NULL, NULL, 0, 0, NULL, 0, 1, 3),
(12, 'Cyberpunk 2077', 'cyberpunk-2077', 7, 'c2077.jpg', 990000, 'Cyberpunk 2077 là một trò chơi điện tử hành động nhập vai năm 2020 do CD Projekt phát triển và phát hành. Cốt truyện của trò chơi diễn ra tại Night City, một thế giới mở lấy bối cảnh trong vũ trụ của Cyberpunk. Người chơi nhập vai từ góc nhìn thứ nhất vào một tên lính đánh thuê tên là V, người có khả năng chiến đấu cận chiến và tầm xa, cũng như học được các kỹ năng hack và vận hành máy móc.\r\n\r\nCyberpunk 2077 được phát triển bằng REDengine 4 bởi một đội ngũ khoảng 500 người, nhiều hơn so với trò chơi ngay trước đó của CD Projekt là The Witcher 3: Wild Hunt (2015). CD Projekt đã thành lập một bộ phận mới ở Wrocław, Ba Lan, đồng thời hợp tác với Digital Scapes, Nvidia, QLOC và Jali Research để hỗ trợ cho quá trình phát triển trò chơi. Tác giả của Cyberpunk Mike Pondsmith đóng vai trò cố vấn, và nam diễn viên Keanu Reeves thủ vai một nhân vật chính trong trò chơi. Trò chơi sử dụng âm nhạc tự sáng tác được Marcin Przybyłowicz chỉ đạo sản xuất, cũng như mua bản quyền các bài hát của một số nghệ sĩ khác.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(13, 'Skyrim Special Edition', 'skyrim-special-edition', 7, 'sse.jpg', 499000, 'The Elder Scrolls V: Skyrim là một trò chơi nhập vai hành động ra mắt năm 2011 do Bethesda Game Studios phát triểnvà Bethesda Softworks phát hành . Đây là phần thứ năm trong loạt game The Elder Scrolls , sau The Elder Scrolls IV: Oblivion (2006), và được phát hành trên toàn thế giới cho Windows , PlayStation 3 và Xbox 360 vào ngày 11 tháng 11 năm 2011. Skyrim được phát triển bằng Creation Engine , được xây dựng lại dành riêng cho trò chơi. Nhóm phát triển đã chọn một thế giới mở độc đáo và đa dạng hơn so với Tỉnh Cyrodiil của Đế chế Oblivion , nơi mà giám đốc trò chơi kiêm nhà sản xuất điều hành Todd Howard cho rằng kém thú vị hơn khi so sánh.\r\n\r\nTrò chơi lấy bối cảnh 200 năm sau sự kiện Oblivion và diễn ra tại Skyrim, tỉnh cực bắc của Tamriel , một lục địa trên hành tinh Nirn. Cốt truyện chính tập trung vào nhân vật người chơi, Dragonborn, trong hành trình đánh bại Alduin the World-Eater, một con rồng được tiên tri sẽ hủy diệt thế giới. Xuyên suốt trò chơi, người chơi hoàn thành các nhiệm vụ và phát triển nhân vật bằng cách cải thiện kỹ năng. Trò chơi tiếp tục truyền thống thế giới mở của các phiên bản trước bằng cách cho phép người chơi du hành đến các địa điểm được khám phá trong thế giới trò chơi bất cứ lúc nào, và bỏ qua hoặc trì hoãn cốt truyện chính vô thời hạn.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(14, 'Fallout 4', 'fallout-4', 7, 'f4.jpg', 450000, 'Fallout 4 là một game nhập vai hành động hậu tận thế do hãng Bethesda Game Studios phát triển và Bethesda Softworks phát hành. Đây là phần thứ năm trong dòng game Fallout và được phát hành trên toàn thế giới vào ngày 10 tháng 11 năm 2015, cho Microsoft Windows, PlayStation 4 và Xbox One. Trò chơi lấy bối cảnh trong môi trường thế giới mở hậu tận thế bao trùm cả thành phố Boston và khu vực xung quanh Massachusetts được gọi là \"Khối Thịnh vượng chung\" (The Commonwealth). Câu chuyện chính diễn ra vào năm 2287, mười năm sau sự kiện Fallout 3 và 210 năm sau \"Đại chiến\", gây ra sự tàn phá hạt nhân thảm khốc trên toàn nước Mỹ.\r\n\r\nNgười chơi vào vai một nhân vật được gọi là \"Sole Survivor\" (Kẻ sống sót duy nhất), xuất hiện từ một khu vực đông lạnh lâu dài ở Vault 111, một nơi trú ẩn hạt nhân dưới lòng đất. Sau khi chứng kiến ​​cảnh tượng vợ hoặc chồng mình bị sát hại và đứa con trai bị bắt cóc, Kẻ sống sót duy nhất mạo hiểm phiêu bạt Khối Thịnh vượng chung để tìm kiếm đứa con mất tích. Người chơi còn được dịp khám phá thế giới đổ nát thời hậu tận thế trong game, hoàn thành các nhiệm vụ khác nhau, giúp đỡ các phe phái và thu thập điểm kinh nghiệm để nâng cấp và tăng khả năng cho nhân vật của mình. Các tính năng mới của dòng game này bao gồm khả năng phát triển và quản lý các khu định cư và một hệ thống chế đồ phong phú, nơi các vật liệu được nhặt từ môi trường có thể được sử dụng để chế tạo thuốc và chất nổ, nâng cấp vũ khí và áo giáp, và xây dựng, cung cấp và cải thiện các khu định cư. Fallout 4 cũng đánh dấu là phiên bản đầu tiên trong sê-ri có nhân vật chính được lồng tiếng đầy đủ.', NULL, NULL, 1, 200000, NULL, 0, 1, 1),
(15, 'Dragon Age: Inquisition', 'dragon-age-inquisition', 7, 'dai.jpg', 790000, 'Dragon Age: Inquisition là một trò chơi điện tử nhập vai hành động ra mắt năm 2014 do BioWare phát triểnvà Electronic Arts phát hành . Là phần thứ ba trong loạt game Dragon Age , Inquisition là phần tiếp theo của Dragon Age II (2011). Câu chuyện xoay quanh một nhân vật người chơi được gọi là Inquisitor trong hành trình giải quyết tình trạng bất ổn dân sự ở lục địa Thedas và đóng một vết rách bí ẩn trên bầu trời có tên là \"Breach\", nơi giải phóng những con quỷ nguy hiểm trên thế giới. Lối chơi của Dragon Age: Inquisition tương tự như các phiên bản trước, mặc dù nó bao gồm một số thế giới bán mở để người chơi khám phá. Người chơi điều khiển Inquisitor hoặc đồng đội của họ chủ yếu từ góc nhìn thứ ba , mặc dù góc nhìn từ trên xuống truyền thống của trò chơi nhập vai cũng có sẵn.', NULL, NULL, 1, 197500, NULL, 0, 1, 0),
(16, 'Mass Effect Legendary Edition', 'mass-effect-legendary-edition', 7, 'mele.jpg', 990000, 'Mass Effect Legendary Edition chứa nội dung cơ bản chơi đơn từ cả ba tựa game trong bộ ba Mass Effect : Mass Effect (2007), Mass Effect 2 (2010) và Mass Effect 3 (2012). Bản tổng hợp này cũng bao gồm hầu hết nội dung tải xuống (DLC) chơi đơn ban đầu được phát hành cho mỗi trò chơi, chẳng hạn như vũ khí quảng cáo, áo giáp và gói. Bộ ba bao gồm các trò chơi nhập vai hành động trong đó người chơi đảm nhận vai trò Chỉ huy Shepard , một người lính tinh nhuệ phải đoàn kết cộng đồng thiên hà chống lại một chủng tộc máy móc tiên tiến của các phi thuyền hữu cơ tổng hợp được gọi là Reapers . Shepard là một nhân vật có thể tùy chỉnh, giới tính, ngoại hình, lý lịch quân sự, huấn luyện chiến đấu và tên riêng do người chơi xác định. Trong mỗi trò chơi, người chơi đưa ra những lựa chọn có thể tác động đến câu chuyện theo nhiều cách khác nhau, bao gồm cả những hậu quả có thể được thực hiện trong suốt bộ ba.', NULL, NULL, 1, 99000, NULL, 0, 1, 0),
(17, 'Divinity: Original Sin 2', 'divinity-original-sin-2', 7, 'dos2.jpg', 350000, 'Divinity: Original Sin II là một trò chơi điện tử nhập vai ra mắt năm 2017 của Larian Studios . Là phần tiếp theo của Divinity: Original Sin (2014) và là phần thứ năm trong loạt game Divinity , trò chơi ban đầu được phát hành cho Windows vào tháng 9 năm 2017. Người chơi điều khiển một \"Godwoken\", một người sử dụng ma thuật mạnh mẽ được gọi là Source, bị truy đuổi và trở thành nhân vật chủ chốt trong cuộc chiến chống lại Voidwoken, những sinh vật quái dị tàn phá thế giới giả tưởng thời trung cổ Rivellon.\r\n\r\nDivinity: Original Sin II sở hữu lối chơi nhập vai chiến thuật theo lượt, được chơi từ góc nhìn đẳng cự . Trò chơi tập trung vào phát triển nhân vật, khám phá và tương tác với các nhân vật không phải người chơi (NPC), cho phép người chơi đưa ra những quyết định ảnh hưởng đến cốt truyện và thế giới. Hệ thống nhiệm vụ linh hoạt cho phép người chơi có nhiều cách tiếp cận khác nhau để giải quyết nhiệm vụ. Original Sin II được thiết kế để chơi đơn hoặc chơi nhiều người , và người chơi có thể chơi một mình, điều khiển một nhóm từ một đến bốn Godwoken, hoặc chơi theo nhóm từ hai đến bốn người, chia đều các nhân vật có thể chơi cho họ.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(18, 'Baldur’s Gate 3', 'baldurs-gate-3', 7, 'bgt3.jpg', 990000, 'Baldur\'s Gate 3 (còn được gọi là BG3 và Baldur\'s Gate III ) là một trò chơi điện tử nhập vai ra mắt năm 2023 của Larian Studios . Đây là phần thứ ba trong loạt game Baldur\'s Gate . Trò chơi được phát hành chính thức trên Windows vào tháng 8, sau đó là PlayStation 5 , macOS và Xbox Series X/S vào cuối năm đó. Cốt truyện của trò chơi xoay quanh việc nhóm bạn tìm cách chữa trị cho một con nòng nọc ký sinh đang lây nhiễm não. Trò chơi có thể chơi một mình hoặc theo nhóm .\r\n\r\nĐược chuyển thể từ phiên bản thứ năm của trò chơi nhập vai trên bàn Dungeons & Dragons , Baldur\'s Gate 3 tiếp nối cơ chế và bối cảnh Forgotten Realms từ trò chơi trên bàn. Người chơi tạo ra một nhân vật có khả năng tùy chỉnh cao và bắt đầu nhiệm vụ cùng một nhóm bạn đồng hành được lồng tiếng. Hoặc, họ có thể chơi với tư cách là một người bạn đồng hành. Lối chơi bao gồm khám phá thời gian thực các khu vực rộng lớn, chiến đấu theo lượt và các lựa chọn cốt truyện tác động đến nhóm và thế giới rộng lớn hơn. Kết quả chiến đấu, hội thoại và tương tác trong thế giới thường được xác định bằng cách tung xúc xắc 20 mặt .', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(19, 'Diablo IV', 'diablo-iv', 7, 'diablo4.jpg', 1200000, 'Diablo IV là một trò chơi nhập vai hành động ra mắt năm 2023 do Blizzard Entertainment phát triển và phát hành. Đây là phần thứ tư trong series Diablo . Được công bố tại BlizzCon 2019 , trò chơi được phát hành vào ngày 5 tháng 6 năm 2023 cho PlayStation 4 và PlayStation 5 , Xbox One , Xbox Series X và S , và Microsoft Windows . Người chơi sẽ tạo một nhân vật từ một trong sáu lớp nhân vật có thể chơi được—Barbarian, Druid, Necromancer, Rogue, Sorcerer hoặc Spiritborn—và sử dụng kỹ năng của họ để hoàn thành nhiệm vụ thông qua chiến đấu.\r\n\r\nCác tính năng chính đã quay trở lại từ các phần trước trong loạt game này, chẳng hạn như tập trung vào các ngục tối có thể chơi lại, được tạo theo thủ tục và xây dựng nhân vật tập trung vào chiến lợi phẩm, đồng thời có các cơ chế mới trong loạt game, bao gồm thế giới mở và chiến đấu giữa người chơi với người chơi .', NULL, NULL, 0, 0, NULL, 0, 1, 7),
(20, 'Monster Hunter: World', 'monster-hunter-world', 7, 'mhw.jpg', 620000, 'Monster Hunter: World là một trò chơi nhập vai hành động năm 2018 do Capcom phát triển và phát hành. Phần thứ năm trong dòng game Monster Hunter , được phát hành trên toàn thế giới cho PlayStation 4 và Xbox One vào tháng 1 năm 2018, với phiên bản Windows theo sau vào tháng 8 năm 2018. Trong trò chơi, người chơi vào vai một Thợ săn, có nhiệm vụ săn lùng và giết hoặc bẫy quái vật lang thang trong một trong một số không gian môi trường. Nếu thành công, người chơi sẽ được thưởng chiến lợi phẩm bao gồm các bộ phận từ quái vật và các yếu tố khác được sử dụng để chế tạo vũ khí và áo giáp, cùng với các thiết bị khác. Vòng lặp cốt lõi của trò chơi có người chơi chế tạo trang bị phù hợp để có thể săn lùng những con quái vật khó hơn, từ đó cung cấp các bộ phận dẫn đến trang bị mạnh hơn. Người chơi có thể săn một mình hoặc trong một nhóm tối đa bốn người chơi thông qua chế độ nhiều người chơi trực tuyến của trò chơi.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(21, 'Counter-Strike: Global Offensive (CS:GO)', 'counter-strike-global-offensive', 8, 'csgo.jpg', 0, 'Counter-Strike: Global Offensive (viết tắt là CS:GO) là một trò chơi máy tính thuộc thể loại bắn súng góc nhìn thứ nhất, chiến thuật nhiều người chơi được phát triển bởi Valve Corporation và Hidden Path Entertainment (Mỹ), đơn vị cũng đã tiếp tục duy trì Counter-Strike: Source sau khi phát hành. Đây là phiên bản thứ tư trong dòng game nổi tiếng Counter-Strike nếu không tính hai phiên bản trực tuyến là Counter-Strike Online (2007) và Counter-Strike Online 2 (2013). Counter Strike: Global Offensive được phát hành vào ngày 21 tháng 8 năm 2012 dành cho Microsoft Windows và OS X thông qua Steam, Xbox Live Arcade, và một phiên bản khu vực Bắc Mỹ trên PlayStation Network.[1] Game được phát triển dựa trên các nội dung gốc từ Counter-Strike 1.6 như là một phiên bản tân trang của các bản đồ kinh điển, vũ khí cũng như thêm vào các bản đồ, nhân vật và chế độ chơi mới. Mục chơi mạng kết nối đa nền tảng được lên kế hoạch giữa Windows, OS X và những người chơi PSN,[2] nhưng sau cùng đã bị giới hạn cho Windows và OS X vì sự khác biệt trong số lần cập nhật giữa các hệ thống.[3] Phiên bản PSN cung cấp ba phương thức kiểm soát đầu vào, bao gồm cách sử dụng một bộ điều khiển DualShock 3, PlayStation Move hoặc USB bàn phím/chuột.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(22, 'Valorant', 'valorant', 8, 'valorant.jpg', 0, 'Valorant là một game bắn súng chiến thuật online theo đội 5 vs 5 và là game FPS lấy bối cảnh trong một tương lai gần. Người chơi điều khiển các Đặc vụ (Agent) đến từ rất nhiều quốc gia và nền văn hóa trên thế giới với các đặc tính và kỹ năng riêng biệt.\r\n\r\nValorant hiện tại đang có các chế độ chơi tùy chọn: Đấu Thường (Unrated), Siêu Tốc (Swiftplay), Thi Đấu Xếp Hạng (Competitive), Đặt Spike Nhanh (Spike Rush), Sinh Tử (Deathmatch), Sinh Tử Đội (Team Deathmatch) và Chơi Tự Do (Custom Game). Chế độ chơi đặc biệt có Tăng Tiến (Escalation), Nhân Bản (Replication), Đấu bóng tuyết (Snowball fight), được mở theo từng tuần.', NULL, NULL, 0, 0, NULL, 0, 1, 2),
(23, 'Call of Duty: Modern Warfare II', 'call-of-duty-modern-warfare-2', 8, 'codmw2.jpg', 1799000, 'Call of Duty: Modern Warfare II là một trò chơi bắn súng góc nhìn thứ nhất năm 2022 do Infinity Ward phát triển và Activision phát hành . Đây là phần thứ mười chín của loạt game Call of Duty , đóng vai trò là phần tiếp theo của phiên bản khởi động lại năm 2019 của loạt game phụ Modern Warfare . Trò chơi được phát hành vào ngày 28 tháng 10 năm 2022, cho PlayStation 4 , PlayStation 5 , Windows , Xbox One và Xbox Series X/S.\r\n\r\nGiống như phiên bản tiền nhiệm, trò chơi diễn ra trong bối cảnh hiện đại và chân thực. Chiến dịch theo chân đơn vị tác chiến đặc biệt đa quốc gia Task Force 141 và đơn vị Lực lượng Đặc nhiệm Mexico Los Vaqueros trong hành trình truy tìm thủ lĩnh khủng bố Hassan Zyani, kẻ đang sở hữu tên lửa đạn đạo do Mỹ sản xuất . Được hỗ trợ bởi phiên bản mới của engine IW , Modern Warfare II tiếp tục hỗ trợ chế độ nhiều người chơi đa nền tảng và cũng có chế độ battle royale miễn phí , Warzone 2.0 , phiên bản tiếp theo của Warzone gốc , tất cả đều nằm trong một trình khởi chạy đa nền tảng duy nhất, được gọi là Call of Duty HQ .', NULL, NULL, 0, 0, NULL, 0, 1, 2),
(24, 'Call of Duty: Warzone', 'call-of-duty-warzone', 8, 'codw.jpg', 0, 'all of Duty: Warzone ​​là một trò chơi bắn súng góc nhìn thứ nhất battle royale miễn phí năm 2020 do Raven Software và Infinity Ward phát triển và Activision phát hành . Trò chơi được phát hành vào ngày 10 tháng 3 năm 2020 cho PlayStation 4 , Windows và Xbox One như một phần của Call of Duty: Modern Warfare (2019) và sau đó được kết nối với Call of Duty: Black Ops Cold War (2020) và Call of Duty: Vanguard (2021), nhưng không yêu cầu mua bất kỳ tựa game nào đã đề cập ở trên. Warzone cho phép chiến đấu nhiều người chơi trực tuyến giữa 150 người chơi và có cả tính năng chơi đa nền tảng và tiến trình đa nền tảng giữa ba tựa game đã đề cập ở trên.\r\n\r\nKhi ra mắt, trò chơi có hai chế độ chơi chính: Battle Royale và Plunder. Warzone giới thiệu một hệ thống tiền tệ mới trong trò chơi, có thể được sử dụng tại các \"Trạm Mua\" trong và xung quanh bản đồ. \"Loadout Drops\" là một vật phẩm quan trọng trong trò chơi, cho phép người chơi truy cập và chuyển đổi giữa các lớp nhân vật tùy chỉnh, bao gồm các tổ hợp vũ khí và đặc quyền được chọn trước, và có thể nhận được thông qua việc mua bằng tiền mặt. Khi ra mắt, Warzone chỉ cung cấp chế độ Trio, cho phép tổ đội ba người chơi; chế độ Solo, Duo và Quad được thêm vào trò chơi thông qua các bản cập nhật sau khi ra mắt.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(25, 'Battlefield V', 'battlefield-v', 8, 'battlefield5.jpg', 890000, 'Battlefield V là một game bắn súng góc nhìn thứ nhất ra mắt năm 2018 do DICE phát triển và Electronic Arts phát hành . Đây là phiên bản kế nhiệm của Battlefield 1 (2016) và là phần thứ mười sáu trong series Battlefield . Battlefield V lấy bối cảnh Thế chiến II và là phần tiếp theo của phiên bản tiền nhiệm Battlefield 1 lấy bối cảnh Thế chiến I. Trò chơi được phát hành cho PlayStation 4 , Windows và Xbox One vào tháng 11 năm 2018.\r\n\r\nPhản ứng trước khi phát hành của Battlefield V khá trái chiều, với đoạn giới thiệu thông báo gây ra phản ứng dữ dội từ một số người hâm mộ series này. Sau khi ra mắt, trò chơi nhận được đánh giá tích cực từ các nhà phê bình, khen ngợi lối chơi và chế độ nhiều người chơi mới, nhưng lại bị chỉ trích vì thiếu nội dung và thiếu sự đổi mới khi ra mắt. Battlefield V đã bán được 7,3 triệu bản vào cuối năm 2018, nhưng lại là một thất vọng về mặt thương mại đối với Electronic Arts. Vào tháng 4 năm 2020, Electronic Arts thông báo rằng việc hỗ trợ trò chơi sẽ tiếp tục cho đến mùa hè năm 2020, khi trò chơi nhận được bản cập nhật lớn cuối cùng.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(26, 'Battlefield 2042', 'battlefield-2042', 8, 'battlefield2042.jpg', 990000, 'Battlefield 2042 (tên ban đầu: Battlefield 6, tạm dịch là Chiến trường rực lửa 2042) là một trò chơi điện tử online bắn súng góc nhìn thứ nhất và là phần thứ 17 nằm trong phần series game Battlefield, game được phát triển bởi DICE, Ripple Effect Studio, Criteron và phát hành bởi Electronic Art. Vào năm 2021, Battlefield 2042 hứa hẹn sẽ là \"bước ngoặt lớn\" cho cả series, vốn không có sự thay đổi đáng kể nào suốt 3 năm trước đó (chính xác là từ thời điểm Battlefield V ra mắt bản mở rộng cuối cùng).', NULL, NULL, 0, 0, NULL, 0, 1, 3),
(27, 'DOOM Eternal', 'doom-eternal', 8, 'de.jpg', 499000, 'Doom Eternal là một trò chơi bắn súng góc nhìn thứ nhất năm 2020 do id Software phát triển và Bethesda Softworks phát hành . Là phần tiếp theo của Doom (2016), và là phần thứ bảy trong series Doom , trò chơi được phát hành cho PlayStation 4 , Stadia , Windows và Xbox One vào ngày 20 tháng 3 năm 2020. Phiên bản port cho Nintendo Switch được phát hành vào ngày 8 tháng 12 năm 2020, và phiên bản cho PlayStation 5 và Xbox Series X/S được phát hành vào ngày 29 tháng 6 năm 2021.\r\n\r\nLấy bối cảnh một thời gian sau các sự kiện của trò chơi năm 2016, câu chuyện một lần nữa theo chân Doom Slayer , trong nhiệm vụ chấm dứt sự xâm chiếm Trái Đất của Địa Ngục và ngăn chặn kế hoạch tiêu diệt loài người của tên người ngoài hành tinh Khan Maykr. Cùng với chiến dịch chơi đơn, chế độ nhiều người chơi, Battlemode, đã được giới thiệu. Trong chế độ này, người chơi có thể vào vai Doom Slayer hoặc một con quỷ, và chiến đấu cho đến khi Doom Slayer đánh bại lũ quỷ, hoặc ngược lại. Một chế độ Horde đã được bổ sung vào tháng 10 năm 2021. The Ancient Gods , một DLC chiến dịch độc lập gồm hai phần lấy bối cảnh sau các sự kiện của trò chơi chính, đã được phát hành từ tháng 10 năm 2020 đến tháng 3 năm 2021.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(28, 'Overwatch 2', 'overwatch-2', 8, 'overwatch2.jpg', 360000, 'Overwatch 2 là một game bắn súng anh hùng , nơi người chơi được chia thành hai đội, mỗi đội năm nhân vật được gọi là \"anh hùng\" từ danh sách hơn 40 nhân vật . Anh hùng được chia thành vai trò \"sát thương\", chịu trách nhiệm tấn công; vai trò \"hỗ trợ\", chịu trách nhiệm hồi máu và tăng sức mạnh; và vai trò \"đỡ đòn\", chịu trách nhiệm tạo khoảng trống cho đồng đội. Mỗi nhân vật sở hữu một bộ kỹ năng riêng biệt, bao gồm các kỹ năng chủ động, bị động và tối thượng. Giống như phiên bản tiền nhiệm, Overwatch 2 chủ yếu tập trung vào chiến đấu người chơi với người chơi (PvP) trên nhiều chế độ và bản đồ khác nhau, bao gồm cả các trận đấu thông thường và cạnh tranh xếp hạng, cũng như các chế độ arcade không ghép trận.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(29, 'Apex Legends', 'apex-legends', 8, 'al.jpg', 0, 'Apex Legends là một trò chơi điện tử bắn súng battle royale - hero năm 2019 do Respawn Entertainment phát triển và Electronic Arts phát hành , lấy bối cảnh trong cùng vũ trụ khoa học viễn tưởng với loạt game Titanfall của Respawn . Trò chơi được cung cấp miễn phí và liên tục được cập nhật theo mô hình trò chơi dưới dạng dịch vụ ; trò chơi ban đầu được phát hành cho PlayStation 4 , Windows và Xbox One vào tháng 2 năm 2019 và sau đó là các phiên bản cho Nintendo Switch vào năm 2021 và cả PlayStation 5 và Xbox Series X/S vào năm 2022, và Nintendo Switch 2 vào năm 2025. Tất cả các phiên bản đều hỗ trợ nhiều người chơi đa nền tảng . Một phiên bản di động được thiết kế cho màn hình cảm ứng đã có sẵn trong thời gian ngắn cho đến khi ngừng phát hành vào năm 2023.\r\n\r\nTrước trận đấu, người chơi sẽ chia thành các đội hai hoặc ba người chơi , và chọn từ các nhân vật được thiết kế sẵn với các khả năng đặc biệt, được gọi là \"Huyền thoại\". Trò chơi có ba chế độ chơi - Trios, Duos và Solos. Trong \" Battle Royale \", tối đa 20 đội ba người hoặc 30 đội đôi hai người sẽ đổ bộ lên một hòn đảo và tìm kiếm vũ khí cùng nhu yếu phẩm trước khi cố gắng đánh bại tất cả người chơi khác trong trận chiến. Khu vực chơi khả dụng trên đảo sẽ thu hẹp theo thời gian, buộc người chơi phải tiếp tục di chuyển, nếu không sẽ thấy mình ở ngoài khu vực chơi, điều này có thể gây tử vong. Đội cuối cùng còn sống sẽ giành chiến thắng trong vòng đấu. Trong \"Đấu trường\" , người chơi sẽ chia thành các đội ba người chơi và chiến đấu với một đội khác trong trận đấu tử thần đồng đội 3 đấu 3 qua một loạt các vòng để xác định người chiến thắng. Các đội chiến thắng khi đội của họ có ít nhất 3 điểm và dẫn trước 2 điểm.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(30, 'Rainbow Six Siege', 'rainbow-six-siege', 8, 'rss.jpg', 0, 'Tom Clancy\'s Rainbow Six Siege [ b ] là một game bắn súng chiến thuật ra mắt năm 2015 do Ubisoft Montreal phát triểnvà Ubisoft phát hành . Trò chơi tập trung mạnh vào việc phá hủy môi trường và hợp tác giữa người chơi. Mỗi người chơi sẽ điều khiển một bên tấn công hoặc một bên phòng thủ trong các chế độ chơi khác nhau, chẳng hạn như giải cứu con tin, gỡ bom, hoặc chiếm giữ một mục tiêu trong phòng. Tựa game này không có phần chơi chiến dịch nhưng có các chế độ luyện tập ngoại tuyến có thể chơi solo.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(31, 'FIFA 23', 'fifa-23', 9, 'fifa23.jpg', 50000, 'FIFA 23 là một trò chơi điện tử bóng đá do EA Sports phát hành . Đây là phần thứ 30 và cũng là phần cuối cùng trong loạt game FIFA do EA Sports phát triển và được phát hành trên toàn thế giới vào ngày 30 tháng 9 năm 2022 cho Nintendo Switch , PlayStation 4 , PlayStation 5 , Windows , Xbox One , Xbox Series X/S và Stadia.\r\n\r\nKylian Mbappé và Sam Kerr là những vận động viên trang bìa cho phiên bản tiêu chuẩn và phiên bản cũ.\r\n\r\nĐược ghi vào Sách Kỷ lục Guinness Thế giới là thương hiệu trò chơi điện tử thể thao bán chạy nhất thế giới, trò chơi này là phiên bản cuối cùng trong mối quan hệ hợp tác kéo dài 29 năm giữa EA và FIFA . Các trò chơi bóng đá trong tương lai của EA sẽ được đặt tên dưới biểu ngữ EA Sports FC , bắt đầu với EA Sports FC 24. Máy chủ trực tuyến của trò chơi sẽ ngừng hoạt động vào ngày 30 tháng 10 năm 2025.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(32, 'eFootball 2023 (PES)', 'efootball-2023', 9, 'efb2023.jpg', 0, 'eFootball 2023 (PES 2023)là một trò chơi điện tử bóng đá từ nhà phát hành Konami. Hiện tại, Konami đã thay đổi tên PES thành eFootball và eFootball 2023 đang là phiên bản mới nhất của trò chơi bóng đá này. Trò chơi này được công bố lần đầu vào ngày 25/8/2022 và có sẵn cho nhiều nền tảng từ Microsoft Windows đến Playstation, Xbox, Android và iOS.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(33, 'NBA 2K23', 'nba-2k23', 9, 'nba2k23.jpg', 0, 'NBA 2K23 là một trò chơi điện tử bóng rổ năm 2022 do Visual Concepts phát triển và 2K phát hành . Dựa trên Hiệp hội Bóng rổ Quốc gia (NBA), đây là phần thứ 24 trong loạt trò chơi NBA 2K , phần tiếp theo của NBA 2K22 và tiền thân của NBA 2K24 . Trò chơi được phát hành vào ngày 9 tháng 9 năm 2022 trên Windows , Nintendo Switch , PlayStation 4 , PlayStation 5 , Xbox One và Xbox Series X/S . Phiên bản NBA 2K23 Arcade Edition được phát hành trên iOS , macOS và tvOS thông qua Apple Arcade vào ngày 18 tháng 10 năm 2022.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(34, 'Madden NFL 23', 'madden-nfl-23', 9, 'nfl23.jpg', 0, 'Madden NFL 21 là một trò chơi điện tử bóng bầu dục Mỹ dựa trên Giải bóng bầu dục quốc gia (NFL), được phát triển bởi EA Tiburon và phát hành bởi Electronic Arts . Đây là một phần của loạt trò chơi Madden NFL lâu đời. Trò chơi được phát hành cho Microsoft Windows , PlayStation 4 và Xbox One vào ngày 28 tháng 8 năm 2020 và cho PlayStation 5 và Xbox Series X/S vào ngày 4 tháng 12 năm 2020. Trò chơi có tiền vệ Lamar Jackson của Baltimore Ravens là vận động viên trang bìa, và Brandon Gaudin và Charles Davis là bình luận viên trong trò chơi. Trò chơi nhận được nhiều đánh giá trái chiều từ các nhà phê bình, những người khen ngợi lối chơi của trò chơi nhưng lại chỉ trích các vấn đề kỹ thuật, trong khi phản hồi của người chơi là tiêu cực, với nhiều người chỉ trích nặng nề việc thiếu đổi mới.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(35, 'F1 22', 'f1-22', 9, 'f122.jpg', 0, 'F1 22 là một trò chơi điện tử đua xe được Codemasters phát triển và EA Sports phát hành . Đây là mục thứ mười lăm trong loạt F1 của Codemasters. Trò chơi có giấy phép chính thức của giải vô địch Công thức 1 và Công thức 2 năm 2022. Trò chơi được phát hành cho PlayStation 4 , PlayStation 5 , Windows , Xbox One và Xbox Series X/S vào ngày 1 tháng 7. Trò chơi cũng ra mắt trên nền tảng Origin của EA với tư cách là nền tảng chính của họ, cũng có thể chơi được trong ứng dụng EA Desktop, cũng như Epic Games Store . Trong các mục trước, Steam là nền tảng duy nhất có sẵn cho người chơi PC. Trò chơi đã bị hủy niêm yết vào tháng 3 năm 2024 sau thông báo về F1 24 sắp ra mắt.\r\n\r\nTrò chơi nhận được phần lớn đánh giá tích cực từ các nhà phê bình, trong khi hầu hết những lời chỉ trích của người dùng nhắm vào việc thiếu sự đổi mới so với các tựa game trước và chế độ \"F1 Life\" mới, cũng như mô hình điều khiển xe trong trò chơi đã được sửa đổi, gây tranh cãi về hệ thống lực kéo mới, liên quan đến sự thay đổi quy định ngoài đời thực mà Công thức 1 chứng kiến ​​trong mùa giải 2022.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(36, 'F1 Manager 2022', 'f1-manager-2022', 9, 'f12022.jpg', 50000, 'Là một trò chơi quản lý đua xe , F1 Manager 2022 cung cấp một lớp sự nghiệp chi tiết hơn so với chế độ My Team mà Codemasters đã giới thiệu trong F1 2020. Trò chơi cung cấp một trình chỉnh sửa chiến lược, nơi người chơi có thể lên lịch dừng pit , lốp xe và tốc độ cho mỗi lượt. Trò chơi có tính năng phát triển các bộ phận, giới hạn chi phí, ERS cũng như camera trên xe được các đội Công thức Một sử dụng trong đời thực . Trò chơi cũng có giọng bình luận viên chuyên nghiệp người Anh là Karun Chandhok và David Croft , cũng như tiêu đề mở đầu cho các chương trình phát sóng Công thức Một được hiển thị sau logo Frontier Developments , trong khi các chuyển tiếp được tạo lại nhưng vẫn trung thành hơn với các chương trình phát sóng Công thức Một. Trò chơi bao gồm các kỹ sư và tay đua thực sự từ Công thức Một , Công thức 2 và Công thức 3. Đài phát thanh của đội từ các tay đua và kỹ sư đua Công thức Một thực sự cũng có sẵn. Cờ đỏ cũng có trong trò chơi. ', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(37, 'WWE 2K22', 'wwe-2k22', 9, 'wwe2k22.jpg', 1000000, 'WWE 2K22 là một trò chơi điện tử thể thao đấu vật chuyên nghiệp năm 2022 do Visual Concepts phát triển và 2K phát hành . Đây là phần thứ hai mươi hai của loạt trò chơi điện tử dựa trên WWE , trò chơi thứ tám dưới biểu ngữ WWE 2K , và là phần kế thừa của WWE 2K20 năm 2019. Nó được phát hành vào ngày 11 tháng 3 năm 2022, cho PlayStation 4 , PlayStation 5 , Windows , Xbox One và Xbox Series X/S . Tựa game tiếp theo, WWE 2K23 , được phát hành vào ngày 14 tháng 3 năm 2023.\r\n\r\nMyCareer của WWE 2K đã được đổi tên thành MyRISE và tập trung vào những câu chuyện riêng biệt cho cả đô vật nam và nữ. Sử dụng các nhân vật được tạo sẵn, người chơi có thể thành lập liên minh, gây thù chuốc oán và mở rộng cốt truyện phụ dựa trên lựa chọn của người chơi. Trò chơi này đã loại bỏ tùy chọn Advance Entrance khi tạo lối vào tùy chỉnh cho siêu sao, thay vào đó chỉ còn lại tùy chọn Easy Entrance.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(38, 'Tony Hawk’s Pro Skater', 'tony-hawks-pro-skater', 9, 'thps.jpg', 0, 'Tony Hawk\'s Pro Skater lấy bối cảnh một đô thị ngập tràn âm hưởng nhạc punk rock và ska punk . Người chơi sẽ điều khiển nhiều vận động viên trượt ván khác nhau và phải hoàn thành nhiệm vụ bằng cách thực hiện các động tác trượt ván và thu thập vật phẩm. Trò chơi cung cấp nhiều chế độ chơi, bao gồm chế độ sự nghiệp (người chơi phải hoàn thành các mục tiêu và phát triển các thuộc tính của nhân vật), chế độ chơi đơn (người chơi phải đạt điểm cao trong vòng hai phút), chế độ trượt ván tự do (người chơi có thể trượt ván mà không cần bất kỳ mục tiêu nào), và chế độ nhiều người chơi với nhiều màn chơi cạnh tranh.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(39, 'Russian Fishing 4', 'russian-fishing-4', 9, 'rf4.jpg', 0, 'Trong Russian Fishing 4 , người chơi bắt đầu với bộ dụng cụ câu cá cơ bản gồm cần câu và mồi câu , và có thể kiếm tiền bằng cách câu cá và hoàn thành nhiệm vụ trong quán cà phê. Tiền có thể được dùng để nâng cấp dụng cụ câu cá, mua thiết bị mới và tiếp cận các địa điểm câu cá mới.\r\n\r\nTrò chơi có nhiều kỹ thuật câu cá khác nhau, chẳng hạn như câu cá nổi , câu cá đáy , câu cá quay . Người chơi cũng có thể lựa chọn nhiều loại mồi câu khác nhau, chẳng hạn như giun, mồi quay, mồi câu Crankbaits, mồi câu Jerkbaits, mồi câu rau củ và mồi câu cá .\r\n\r\nTrò chơi có nhiều loại cá, như cá chó , cá rô , cá ngủ Trung Quốc , cá tráp , cá ếch , động vật có vỏ , v.v. Mỗi loài cá có tập tính riêng và yêu cầu các kỹ thuật câu cá và thiết bị khác nhau để bắt.\r\n\r\nĐồ họa và hiệu ứng âm thanh của trò chơi được thiết kế để mang đến trải nghiệm câu cá chân thực, với hiệu ứng nước chi tiết, chuyển động của cá chân thực và âm thanh thiên nhiên xung quanh. Trò chơi cũng có thời tiết động và chu kỳ ngày đêm, có thể ảnh hưởng đến điều kiện câu cá.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(40, 'Umamusume: Pretty Derby', 'umamusume-pretty-derby', 9, 'umamusume.jpg', 0, 'Umamusume: Pretty Derby là một thương hiệu đa phương tiện của Nhật Bản do Cygames tạo ra . Thương hiệu này xoay quanh những chú ngựa đua được nhân cách hóa , được gọi là Umamusume (ウマ娘; nghĩa đen là \' những cô gái ngựa \' ) , tham gia các cuộc đua lấy cảm hứng từ những đường đua ngoài đời thực do Hiệp hội Đua ngựa Nhật Bản quản lý . Hầu hết các cô gái đều được đặt tên và mô phỏng theo những chú ngựa đua thực tế, phản ánh tính cách, thành tích đua ngựa và mối quan hệ của những chú ngựa đua cùng tên. Ban đầu được công bố vào năm 2016 dưới dạng trò chơi di động , dự án đã sớm mở rộng để bao gồm nhiều bộ anime , manga và các buổi hòa nhạc trực tiếp.  ', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(41, 'Age of Empires IV', 'age-of-empires-4', 10, 'aoe4.jpg', 480000, 'Age of Empires IV là một game chiến lược thời gian thực (RTS) sắp ra mắt do hãng Relic Entertainment phát triển và Xbox Game Studios phát hành. Đây là phần thứ tư của dòng game Age of Empires. Trò chơi dự kiến phát hành vào ngày 28 tháng 10 năm 2021 cho Windows.\r\n\r\nCác sự kiện trong game đều lấy bối cảnh thời Trung Cổ. Trong số này sẽ có một chiến dịch kể câu chuyện về biến cố người Norman chinh phạt nước Anh.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(42, 'Civilization VI', 'civilization-6', 10, 'civilization6.jpg', 705000, 'Civilization VI xây dựng dựa trên lối chơi chung của Civilization V, bao gồm cả việc tiếp tục sử dụng ô vuông hình lục giác từng được giới thiệu trong Civilization V. Cái mới của Civilization VI chính là ý tưởng \"thành phố không chồng lấn\": một số cải tiến dành cho thành phố phải được đặt trong ô lục giác nằm trong phạm vi của thành phố nhưng không phải trong không gian chính thành phố đó, trong lúc ở các bản trước đó, tất cả các cải tiến đều được coi là xếp chồng lên nhau trên cùng một bản đồ ô lục giác hoặc ô vuông ngay tại vị trí thành phố nằm đó. Người chơi phải xác định một ô lục giác riêng biệt là \"quận\" bên trong thành phố, trong đó có những hạn chế nhất định ngoại trừ việc tăng điểm thưởng cho những cải tiến được đặt trong quận đó.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(43, 'Total War: Warhammer III', 'total-war-warhammer-3', 10, 'tww3.jpg', 1061500, 'Total War: Warhammer III là một trò chơi điện tử chiến thuật theo lượt và chiến thuật thời gian thực do Creative Assembly phát triển và Sega phát hành.\r\n\r\nTrong chiến dịch, người chơi di chuyển quân đội và nhân vật trên bản đồ và quản lý các khu định cư theo lượt. Người chơi tham gia ngoại giao và chiến đấu chống lại các phe phái do AI điều khiển. Khi quân đội gặp nhau, họ sẽ chiến đấu theo thời gian thực. Trò chơi có chế độ chiến đấu tùy chỉnh, nơi người chơi có thể tạo các trận chiến thời gian thực tùy chỉnh, cũng như các trận chiến nhiều người chơi trực tuyến. Những người sở hữu chủng tộc từ hai phần đầu tiên sẽ được mở khóa các chủng tộc tương tự cho chế độ nhiều người chơi trong phần thứ ba; một bản đồ thế giới kết hợp, được đặt tên là \"Immortal Empires\", tương tự như chiến dịch \"Mortal Empires\" trong Total War: Warhammer II dành cho người chơi hai phần đầu tiên. Immortal Empires được phát hành dưới dạng Beta vào ngày 23 tháng 8 năm 2022 với bản vá 2.0.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(44, 'Starcraft II', 'starcraft-2', 10, 'starcraft2.jpg', 0, 'tarCraft II is a real-time strategy video game created by Blizzard Entertainment, first released in 2010. A sequel to the successful StarCraft, released in 1998, it is set in a militaristic far future. The narrative centers on a galactic struggle for dominance among various races.\r\n\r\nStarCraft II single-player campaign is split into three installments, each of which focuses on one of the three races: StarCraft II: Wings of Liberty (released in 2010), Heart of the Swarm (2013) and Legacy of the Void (2015).[1] A final campaign pack called StarCraft II: Nova Covert Ops was released in 2016.\r\n\r\nStarCraft II multi-player gameplay spawned a separate esports competition that later drew interest from companies other than Blizzard, and attracted attention in South Korea and elsewhere, similar to the original StarCraft esports.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(45, 'Warcraft 3 Reforged', 'warcraft-3-reforged', 10, 'w3r.jpg', 793000, 'Warcraft III: Reforged là phiên bản làm lại củatrò chơi điện tử chiến thuật thời gian thực Warcraft III: Reign of Chaos năm 2002 và bản mở rộng The Frozen Throne . Ra mắt vào ngày 28 tháng 1 năm 2020, phiên bản này bổ sung đồ họa được cải tiến, thiết lập lối chơi chiến dịch mới cũng như các tính năng Battle.net trực tuyến hiện đại . Trò chơi nhận được nhiều đánh giá trái chiều từ các nhà phê bình và phần lớn người chơi đều phản hồi tiêu cực do những thay đổi so với bản gốc, thiếu nhiều tính năng đã được công bố và các vấn đề kỹ thuật.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(46, 'Xcom 2', 'xcom-2', 10, 'xcom2.jpg', 1010000, 'XCOM 2 là một trò chơi điện tử chiến thuật theo lượt năm 2016 do Firaxis Games phát triển và 2K phát hành . Đây là phần tiếp theo của phiên bản khởi động lại năm 2012 của loạt trò chơi, XCOM: Enemy Unknown ; trò chơi diễn ra 20 năm sau các sự kiện của Enemy Unknown . XCOM, một tổ chức quân sự đang cố gắng chống lại cuộc xâm lược của người ngoài hành tinh , đã thua cuộc chiến và hiện là lực lượng kháng chiến chống lại sự chiếm đóng Trái đất và chế độ toàn trị và độc tài quân sự đã được thiết lập . Lối chơi được chia thành chiến đấu theo lượt, trong đó người chơi chỉ huy một đội quân chiến đấu với kẻ thù và các yếu tố chiến lược, trong đó người chơi quản lý và điều khiển các hoạt động của Avenger, một con tàu ngoài hành tinh được sử dụng làm căn cứ di động cho XCOM.', NULL, NULL, 1, 50500, NULL, 0, 1, 0),
(47, 'Cities Skylines', 'cities-skylines', 10, 'cities.jpg', 498000, 'Bắt đầu trò chơi, người chơi nhập vai một thị trưởng, được cung cấp số tiền vốn ban đầu và một ô đất hình vuông cạnh 2 nhân 2 kilômét (1,2 mi × 1,2 mi), cùng với một nút giao từ một đường cao tốc lân cận và một số tiền nhất định (khoảng $70.000). Những người chơi phải xây dựng những con đường đầu tiên, cùng với xây dựng quy hoạch sử dụng đất (nhà ở, thương mại và công nghiệp) và các dịch vụ thiết yếu như điện, nước để khuyến khích người dân chuyển vào và cho họ việc làm.\r\n\r\nTrò chơi này với chủ đề là xây dựng thành phố thông qua các công việc quy hoạch đô thị, xây dựng đường đi, các trường học, bệnh viện, an ninh, cứu hỏa, các bến xe, sân bay, giao thông công cộng, cùng việc điều chỉnh chính sách, thuế, qua đó mô phỏng \"thành phố mơ ước\" của người chơi.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(48, 'Planet Zoo', 'Planet-zoo', 10, 'planetzoo.jpg', 721000, 'Planet Zoo giao cho người chơi nhiệm vụ xây dựng một sở thú , với 76 loài động vật trong trò chơi gốc và 132 loài mới có sẵn thông qua 20 gói nội dung tải xuống riêng biệt và Phiên bản Deluxe. Động vật, được điều khiển bởi trí tuệ nhân tạo , hành xử tương tự như các đối tác ngoài đời thực của chúng. Ví dụ, loài sói có tâm lý bầy đàn và động vật ở đồng bằng châu Phi (như voi , hươu cao cổ , ngựa vằn , linh dương đầu bò và trâu ) có thể sống cùng nhau trong một môi trường sống hỗn hợp các loài duy nhất. Mỗi loài có các yêu cầu và nhu cầu riêng mà người chơi phải đáp ứng thông qua việc tạo ra một môi trường triển lãm phù hợp và làm phong phú hành vi đầy đủ . Động vật ăn thịt có thể tấn công và giết chết các loài động vật khác, nhưng không giống như trong Zoo Tycoon , không thể tấn công khách. Mỗi loài động vật có bộ gen riêng trong hệ thống nhân giống của trò chơi, phản ánh tuổi thọ, kích thước, sức khỏe và khả năng sinh sản của chúng và có thể được truyền qua con cái. Do đó, các yếu tố như cận huyết có thể có hậu quả tiêu cực đến con cháu . ', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(49, 'Football Manager 2024', 'football-manager-2024', 10, 'fm2024.jpg', 1090000, 'Football Manager 2024 là một trò chơi điện tử mô phỏng quản lý bóng đá và là phần thứ hai mươi mốt trong loạt Football Manager do Sports Interactive phát triển và Sega phát hành . Trò chơi được phát hành vào ngày 6 tháng 11 năm 2023. Football Manager 2024 Mobile được ra mắt độc quyền trên Netflix Games.\r\n\r\nFootball Manager 2024 có ý nghĩa quan trọng vì có hai lần ra mắt trong loạt Football Manager . Đây là tựa game đầu tiên trong lịch sử studio được phát hành tại Nhật Bản, và cũng bao gồm các giải đấu J1 , J2 và J3 được cấp phép đầy đủ từ Nhật Bản. Lần đầu tiên trong loạt Football Manager , người chơi có thể chuyển các tệp lưu của họ từ các trò chơi trước đó trong Football Manager 2023 và tiếp tục chơi chúng trong Football Manager 2024. Tính năng này sẽ tiếp tục trong các bản phát hành trong tương lai, cho phép các tệp lưu Football Manager 2024 được chơi trong các phiên bản trong tương lai. Những người sử dụng tính năng này sẽ không thể mở khóa các thành tích .', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(50, 'The Sims 4', 'the-sims-4', 10, 'sims4.jpg', 0, 'The Sims 4 là một tựa game mô phỏng. Đây là phần thứ tư trong dòng game The Sims. Trò chơi được phát triển bởi Maxis và The Sims Studio và được xuất bản cũng như công bố bởi hãng Electronic Arts vào ngày 6 tháng 5 năm 2013, được phát hành cho hệ điều hành Microsoft Windows và OS X vào cuối năm 2014. Giữa năm 2017, Electronic Arts đã phát hành phiên bản The Sims 4 cho hệ máy Console.\r\n\r\nThe Sims 4 có lối chơi tương tự như phần game tiền nhiệm, The Sims 3. Người chơi điều khiển nhân vật (được gọi là Sim) một cách tự do và tương tự như đời thật. Tựa game, như bao phần trước không có mục đích cuối cùng, là lối chơi phi tuyến tính.', NULL, NULL, 0, 0, NULL, 0, 1, 1);
INSERT INTO `product` (`id`, `product_name`, `slug`, `cat_id`, `image`, `price`, `description`, `metakey`, `metadesc`, `is_on_sale`, `sale_price`, `created_at`, `trash`, `status`, `views`) VALUES
(51, 'God of War Ragnarok', 'god-of-war-ragnarok', 11, 'ragnarok.jpg', 1000000, 'God of War Ragnarök là một trò chơi phiêu lưu hành động năm 2022 do Santa Monica Studio phát triển và Sony Interactive Entertainment phát hành . Trò chơi được phát hành trên toàn thế giới vào ngày 9 tháng 11 năm 2022 cho cả PlayStation 4 và PlayStation 5 , đánh dấu lần phát hành đa thế hệ đầu tiên trong loạt God of War và được phát hành cho Windows vào ngày 19 tháng 9 năm 2024. Đây là phần thứ chín trong loạt trò chơi, phần thứ chín theo trình tự thời gian và là phần tiếp theo của God of War năm 2018. Dựa trên thần thoại Bắc Âu , trò chơi lấy bối cảnh ở Scandinavia cổ đại và có nhân vật chính của loạt trò chơi, Kratos và cậu con trai tuổi teen của anh, Atreus . Kết thúc kỷ nguyên Bắc Âu của loạt trò chơi, câu chuyện theo chân những nỗ lực của Kratos và Atreus để ngăn chặn chín cõi khỏi bị phá hủy bởi Ragnarök , sự kiện tận thế là trung tâm của thần thoại Bắc Âu và được báo trước sẽ xảy ra trong trò chơi trước sau khi Kratos giết chếtvị thần Aesir Baldur .\r\n\r\nLối chơi tương tự như phần trước năm 2018. Phiên bản này có hệ thống chiến đấu kết hợp , cùng với các yếu tố giải đố và nhập vai . Các cải tiến và bổ sung bao gồm vũ khí chính của Kratos: một chiếc rìu chiến ma thuật và lưỡi kiếm xích đôi , cùng một cây giáo ma thuật mới ; khiên của anh đã trở nên đa năng hơn, với nhiều loại khiên khác nhau, có khả năng tấn công và phòng thủ khác nhau. Con trai anh , Atreus , cũng như một số nhân vật khác, hỗ trợ chiến đấu và có thể được điều khiển thụ động, mặc dù là một tính năng mới trong series, Atreus có thể được điều khiển hoàn toàn trong một số phân đoạn cốt truyện cụ thể.', NULL, NULL, 0, 0, NULL, 0, 1, 2),
(52, 'God of War 2018', 'god-of-war-2018', 11, 'gow2018.jpg', 900000, 'God of War [ b ] là một trò chơi hành động phiêu lưu năm 2018 do Santa Monica Studio phát triểnvà Sony Interactive Entertainment phát hành . Trò chơi được phát hành trên toàn thế giới cho PlayStation 4 vào tháng 4 năm 2018, với phiên bản Windows được phát hành vào tháng 1 năm 2022. Đây là phần thứ tám trong loạt God of War , phần thứ tám theo thứ tự thời gian, và là phần tiếp theo của God of War III năm 2010 .\r\n\r\nKhông giống như các trò chơi trước, dựa trên thần thoại Hy Lạp một cách lỏng lẻo , phần này đã chuyển đổi loạt trò chơi sang thần thoại Bắc Âu , với phần lớn bối cảnh diễn ra ở Scandinavia cổ đại trong vương quốc Midgard . Lần đầu tiên trong loạt trò chơi, có 2 nhân vật chính: Kratos , cựu Thần chiến tranh Hy Lạp, người vẫn là nhân vật duy nhất có thể chơi được , và con trai nhỏ của ông, Atreus . Sau cái chết của người vợ thứ hai của Kratos và mẹ của Atreus, Faye, hai người bắt đầu một cuộc hành trình để thực hiện yêu cầu của bà là rải tro cốt của bà ở đỉnh cao nhất của chín cõi . Kratos giữ bí mật về quá khứ rắc rối của mình với Atreus, người không biết về bản chất thần thánh của anh . Trong suốt cuộc hành trình của họ, họ xung đột với quái vật và các vị thần của thế giới Bắc Âu .', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(53, 'The Last of Us Part I', 'the-last-of-us-part-1', 11, 'tlofu1.jpg', 450000, 'The Last of Us Phần I là một trò chơi phiêu lưu hành động năm 2022 do Naughty Dog phát triểnvà Sony Interactive Entertainment phát hành . Là phiên bản làm lại của trò chơi The Last of Us năm 2013 , trò chơi có lối chơi được cải tiến, bao gồm chiến đấu và khám phá được nâng cao, cùng các tùy chọn trợ năng được mở rộng. Người chơi sẽ điều khiển Joel , người được giao nhiệm vụ hộ tống cô bé Ellie quanước Mỹ hậu tận thế và bảo vệ cô bé khỏi những sinh vật ăn thịt người bị nhiễm một chủng nấm Cordyceps đột biến . Trò chơi bao gồm phiên bản làm lại của gói mở rộng năm 2014 The Last of Us: Left Behind , kể về Ellie và người bạn thân nhất của cô bé là Riley.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(54, 'The Last of Us Part II', 'the-last-of-us-part-2', 11, 'tlofu2.jpg', 450000, 'The Last of Us Phần II là một trò chơi hành động phiêu lưu năm 2020 do Naughty Dog phát triểnvà Sony Interactive Entertainment phát hành . Lấy bối cảnh bốn năm sau The Last of Us (2013), trò chơi tập trung vào hai nhân vật có thể chơi được ởHoa Kỳ hậu tận thế, những cuộc đời đan xen: Ellie , người lên đường trả thù chocái chết của Joel , và Abby , một người lính đã giết Joel và bị cuốn vào cuộc xung đột giữa lực lượng dân quân của cô và một giáo phái tôn giáo. Trò chơi sử dụng góc nhìn thứ ba ; người chơi phải chiến đấu với kẻ thù là con người và các sinh vật giống thây ma bằng súng ống, vũ khí tự chế và kỹ năng tàng hình.', NULL, NULL, 0, 0, NULL, 0, 1, 8),
(55, 'Ghost of Tsushima', 'ghost-of-tsushima', 11, 'got.jpg', 100000, 'Ghost of Tsushima là một trò chơi hành động phiêu lưu do Sucker Punch Productions phát triển và Sony Interactive Entertainment phát hành. Trong một thế giới mở, người chơi sẽ điều khiển Jin Sakai, một samurai mang nhiệm vụ bảo vệ đảo Tsushima trước cuộc xâm lược Nhật Bản đầu tiên của người Mông Cổ. Trò chơi phát hành cho PlayStation 4 ngày 17 tháng 7 năm 2020, và bản Director\'s Cut cho PlayStation 4 và PlayStation 5 được phát hành ngày 20 tháng 8 năm 2021. Game nhận nhiều lời khen ngợi về hình ảnh và chiến đấu nhưng lại bị chỉ trích vì thiết kế của thế giới mở. Ghost of Tsushima cũng giành được một số đề cử giải thưởng và chiến thắng, bán được 6,5 triệu bản tính đến tháng 3 năm 2021.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(56, 'Marvel\'s Spider-man', 'marvels-spider-man', 11, 'spiderman.jpg', 1050000, 'Marvel\'s Spider-Man là một trò chơi phiêu lưu hành động năm 2018 do Insomniac Games phát triểnvà Sony Interactive Entertainment phát hành . Phần đầu tiên trong loạt trò chơi Marvel\'s Spider-Man , dựa trênnhân vật Spider-Man của Marvel Comics và kể một câu chuyện gốc lấy cảm hứng từ thần thoại truyện tranh dài tập, đồng thời cũng rút ra từ nhiều bản chuyển thể khác nhau trên các phương tiện truyền thông khác . Trong câu chuyện chính, trùm tội phạm siêu phàm Mister Negative dàn dựng một âm mưu để giành quyền kiểm soát thế giới ngầm tội phạm của Thành phố New York . Khi Mister Negative đe dọa phát tán một loại virus chết người, Spider-Man phải đối đầu với hắn và bảo vệ thành phố trong khi giải quyết các vấn đề cá nhân của nhân vật thường dân của mình, Peter Parker.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(57, 'Marvel\'s Spider-Man: Miles Morales', 'marvels-spider-man-miles-morales', 11, 'spidermanmm.jpg', 987000, 'Marvel\'s Spider-Man: Miles Morales là một trò chơi phiêu lưu hành động năm 2020 do Insomniac Games phát triển và Sony Interactive Entertainment phát hành . Dựa trênnhân vật Miles Morales của Marvel Comics , trò chơi được lấy cảm hứng từ cả thần thoại truyện tranh kéo dài hàng thập kỷ của nhân vật này và sự xuất hiện trên các phương tiện truyền thông khác . Trò chơi là phần phụ và phần tiếp theo của Marvel\'s Spider-Man (2018) và là phần thứ hai trong loạt phim Spider-Man của Insomniac . Câu chuyện tập trung vào cuộc đấu tranh của Miles để cân bằng giữa nhiệm vụ của một thường dân và vai trò là Người Nhện thứ hai khi ngôi nhà mới của anh, Harlem , bị đe dọa bởi cuộc chiến giữa Tập đoàn Năng lượng Roxxon và một đội quân tội phạm công nghệ cao có tên là Underground, do Tinkerer bí ẩn chỉ huy.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(58, 'Horizon Zero Dawn', 'horizon-zero-dawn', 11, 'hzd.jpg', 950000, 'Horizon Zero Dawn là một trò chơi nhập vai hành động năm 2017 được phát triển bởi Guerrilla Games và được Sony Interactive Entertainment phát hành cho PlayStation 4. Một cổng cho Windows đã được phát hành vào năm 2020 như là phần đầu tiên trong một loạt các trò chơi điện tử độc quyền của PlayStation đến với Microsoft Windows . Phần đầu tiên trong loạt trò chơi điện tử Horizon , theo chân Aloy , một thợ săn trẻ tuổi trong một thế giới bị máy móc tàn phá, người đặt ra để khám phá quá khứ của mình. Người chơi sử dụng vũ khí tầm xa, một ngọn giáo và tàng hình để chiến đấu với các sinh vật cơ khí và các lực lượng kẻ thù khác. Một cây kỹ năng cung cấp cho người chơi các khả năng và phần thưởng mới. Người chơi có thể khám phá thế giới mở để khám phá các địa điểm và thực hiện các nhiệm vụ phụ .', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(59, 'Horizon Forbidden West', 'horizon-forbidden-west', 11, 'hfw.jpg', 250000, 'Horizon Forbidden West là một trò chơi nhập vai hành động năm 2022 do Guerrilla Games phát triển và Sony Interactive Entertainment phát hành. Phần tiếp theo của Horizon Zero Dawn (2017), trò chơi lấy bối cảnh ở phiên bản hậu tận thế của miền Tây Hoa Kỳ , đang phục hồi sau hậu quả của sự kiện tuyệt chủng do một đàn robot độc hại gây ra . Người chơi, đảm nhận vai trò điều khiển Aloy , phải mạo hiểm vào Forbidden West để tìm nguồn gốc của một bệnh dịch bí ẩn giết chết tất cả những gì nó lây nhiễm. Người chơi có thể khám phá thế giới mở và hoàn thành nhiệm vụ bằng vũ khí tầm xa và cận chiến chống lại các sinh vật máy móc và quân nổi dậy thù địch. Forbidden West đã giới thiệu cơ chế chơi trò chơi mới cho loạt trò chơi, chẳng hạn như các công cụ di chuyển mới, khám phá dưới nước và chiến đấu cận chiến được mở rộng.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(60, 'Bloodborne', 'bloodborne', 11, 'bloodborne.jpg', 520000, 'Bloodborne là một trò chơi nhập vai hành động ra mắt năm 2015 do FromSoftware phát triển và Sony Computer Entertainment phát hành cho PlayStation 4. Trò chơi theo chân một Thợ săn quathành phố Yharnam đổ nát, mang phong cách Gothic , lấy cảm hứng từ thời Victoria ở châu Âu , nơi cư dân mắc phải một căn bệnh truyền nhiễm qua máu , biến họ thành những con quái thú kinh hoàng. Trong hành trình tìm kiếm nguồn gốc của bệnh dịch, nhân vật của người chơi phải khám phá những bí ẩn của thành phố trong khi chiến đấu với vô số kẻ thù.\r\n\r\nBloodborne được chơi ở góc nhìn thứ ba . Người chơi điều khiển một nhân vật chính có thể tùy chỉnh, và lối chơi tập trung vào chiến đấu và khám phá dựa trên vũ khí chiến lược. Người chơi chiến đấu với nhiều kẻ thù khác nhau trong khi sử dụng các vật phẩm như vũ khí ma thuật và súng ống, khám phá các địa điểm khác nhau, tương tác với các nhân vật không phải người chơi và khám phá những bí ẩn của thành phố. Bloodborne bắt đầu được phát triển vào năm 2012 với tên tạm thời là Project Beast . Mang nhiều điểm tương đồng với loạt Dark Souls của FromSoftware , Bloodborne được lấy cảm hứng từ các tác phẩm văn học của các tác giả HP Lovecraft và Bram Stoker , cũng như thiết kế kiến ​​trúc của các địa điểm ngoài đời thực ở các quốc gia như Romania và Cộng hòa Séc.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(61, 'Halo Infinite', 'halo-infinite', 12, 'haloinfinite.jpg', 650000, 'Halo Infinite là một game bắn súng góc nhìn thứ nhất . Trong chế độ cốt truyện, người chơi sẽ vào vai nhân vật Master Chief , người chơi sẽ tham gia cuộc chiến chống lại Banished, một phe phái ngoài hành tinh. Người chơi sẽ du hành qua thế giới mở Zeta Halo, chiến đấu với Banished bằng nhiều loại phương tiện và vũ khí. Người chơi cũng có thể sử dụng các thiết bị đặc biệt, chẳng hạn như Grappleshot, giúp kéo Chief về phía kẻ thù, lấy vật phẩm hoặc hỗ trợ di chuyển trên địa hình. ', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(62, 'Halo: The Master Chief Collection', 'halo-the-master-chief-collection', 12, 'htmcc.jpg', 150000, 'Halo: The Master Chief Collection làbộ sưu tập các trò chơi bắn súng góc nhìn thứ nhất do 343 Industries , Certain Affinity và Saber Interactive phát triển và Xbox Game Studios phát hành . Nó bao gồm sáu phần game chính đầu tiên trong loạt game Halo được phát hành từ năm 2001 đến năm 2012, ban đầu do Bungie và 343 Industries phát triển. Trò chơi được phát hành cho Xbox One vào ngày 11 tháng 11 năm 2014.\r\n\r\nKhi ra mắt, bộ sưu tập bao gồm Halo: Combat Evolved Anniversary (2011), Halo 2 (2004), Halo 3 (2007) và Halo 4 (2012) cùng các gói phần chơi mạng tương ứng, với những cải tiến về đồ họa và hiệu suất, bao gồm độ phân giải và tốc độ khung hình. Halo 2 đã được làm lại thành Halo 2 Anniversary , với hình ảnh, âm thanh mới, một bộ bản đồ nhiều người chơi được làm lại và các đoạn phim cắt cảnh điện ảnh mới do Blur Studio sản xuất để kỷ niệm 10 năm ra mắt trò chơi. Chế độ chơi đơn của Halo 3: ODST (2009) đã được bổ sung vào tháng 5 năm 2015.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(63, 'Forza Horizon 5', 'forza-horizon-5', 12, 'horizon5.jpg', 950000, 'Forza Horizon 5 là một trò chơi điện tử đua xe lấy bối cảnh là một môi trường thế giới mở dựa trên một đại diện hư cấu của Mexico. Trò chơi có bản đồ lớn nhất trong toàn bộ loạt Forza Horizon , lớn hơn 50% so với người tiền nhiệm của nó, Forza Horizon 4 , đồng thời cũng có điểm cao nhất trong loạt Horizon. Mô tả là một trong những bản đồ Forza Horizon đa dạng nhất mà nhóm đã xây dựng. Bản đồ chứa một ngọn núi lửa miệng núi lửa đang hoạt động , rừng rậm và bãi biển, đền thờ Maya cổ đại và các thị trấn và thành phố như Guanajuato . Người chơi có thể tự do khám phá thế giới mở, mặc dù họ cũng có thể tham gia các cuộc đua nhiều người chơi và hoàn thành chế độ chiến dịch. Cả những chiếc xe có trong trò chơi và nhân vật người chơi đều có thể được tùy chỉnh rộng rãi. Người chơi có thể tạo các bộ trang phục và giai điệu tùy chỉnh cho ô tô và thực hiện hoán đổi động cơ , hoán đổi hệ thống truyền động hoặc lắp bộ thân xe trên một số phương tiện nhất định. Trò chơi là trò chơi đầu tiên trong loạt trò chơi hỗ trợ dò tia trên ô tô. Nó giới thiệu một hệ thống thời tiết mới (thời tiết địa phương) trong đó người chơi có thể đến một bên của bản đồ và có thể nhìn thấy rõ ràng một cơn bão. Vì Mexico là một quốc gia rộng lớn với nhiều độ cao khác nhau, nhiều kiểu khí hậu sẽ xuất hiện trong trò chơi cùng một lúc. Bốn mùa vẫn tồn tại nhưng sẽ ảnh hưởng đến mười một quần xã sinh vật độc đáo trên bản đồ. Ví dụ, vào mùa khô , bão bụi sẽ xuất hiện, trong khi bão nhiệt đới xảy ra trong suốt mùa bão mùa thu. Một chi tiết khác là trong rừng rậm, nơi môi trường bây giờ sẽ phản ứng với thời tiết; một ví dụ về điều này là lá cây bay khắp nơi. ', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(64, 'Forza Motorsport 2023', 'forza-motorsport-2023', 12, 'motorsport2023.jpg', 530000, 'Forza Motorsport là một trò chơi đua xe mô phỏng . Khi ra mắt, trò chơi có hơn 500 xe và 800 nâng cấp, cũng như 20 đường đua mới được xây dựng. Trong khi hơn 100 trong số này là mới đối với loạt trò chơi, nhiều trong số chúng trở lại từ các trò chơi Forza Motorsport trước đó. Forza Motorsport bao gồm các yếu tố như dò tia theo thời gian thực trên đường đua, độ mòn lốp, thời gian động trong ngày, thay đổi mô hình hư hỏng với thiệt hại được xác định rõ hơn, bong tróc sơn và tích tụ bụi bẩn. Ngoài ra còn có các hiệu ứng khác, chẳng hạn như \"cuộc sống đường đua hoạt hình\", \"hiệu ứng ánh sáng vật lý và sương mù thể tích\", và \"hệ thống đám mây hoàn toàn theo quy trình\". Trò chơi cũng bao gồm chế độ sự nghiệp chơi đơn và một số chế độ nhiều người chơi trực tuyến. Forza Motorsport ra mắt với bốn gói DLC dành cho người chơi. Trò chơi có hệ thống tiến trình lấy cảm hứng từ các trò chơi điện tử nhập vai . Khi người chơi tiến bộ, họ sẽ mở khóa \"Điểm Xe\" cho từng chiếc xe riêng lẻ, cho phép người chơi nâng cấp và thay đổi hiệu suất của xe như tốc độ tối đa, khả năng tăng tốc và khả năng điều khiển trong các sự kiện đua xe.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(65, 'Gears 5', 'gears-5', 12, 'gears5.jpg', 434000, 'Gears 5 là một game bắn súng góc nhìn thứ ba hành động phiêu lưu, là phần thứ năm trong chuỗi game Gears of War và được phát triển bởi The Coalition, một bộ phận của Xbox Game Studios. Game có chế độ chơi Co-op cho phép tối đa ba người chơi, trong đó người chơi thứ ba có thể là người máy Jack, hỗ trợ đắc lực cho đồng đội trong cuộc chiến chống lại kẻ thù.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(66, 'Sea of Thieves', 'sea of thieves', 12, 'thieves.jpg', 850000, 'Sea of ​​Thieves là một trò chơi hành động phiêu lưu năm 2018 do Rare phát triểnvà Xbox Game Studios phát hành . Người chơi vào vai một tên cướp biển thực hiện các chuyến hải trình từ nhiều công ty thương mại khác nhau . Trong chế độ nhiều người chơi , người chơi sẽ khám phá một thế giới mở trên một con tàu cướp biển từ góc nhìn thứ nhất . Người chơi có thể chạm trán nhau trong suốt cuộc phiêu lưu, đôi khi hình thành liên minh, và đôi khi đối đầu trực diện.\r\n\r\nÝ tưởng về Sea of ​​Thieves được thai nghén vào năm 2014. Rare lấy cảm hứng từ những người chơi các trò chơi PC như Eve Online (2003), DayZ (2018) và Rust (2018), những người đã sử dụng các công cụ trò chơi để tạo ra câu chuyện của riêng mình. Rare đã khám phá các bối cảnh khác nhau, chẳng hạn như ma cà rồng và khủng long, trước khi quyết định chọn chủ đề cướp biển lấy cảm hứng từ loạt phim Cướp biển vùng Caribe và The Goonies (1985). Trò chơi có hệ thống tiến trình chỉ mở khóa các vật phẩm trang trí vì nhóm phát triển muốn khuyến khích cả người chơi thông thường và người chơi có kinh nghiệm chơi cùng nhau. Rare đã thoát khỏi danh tiếng về sự bí mật trong quá trình phát triển Sea of ​​Thieves , mời người hâm mộ thử nghiệm các bản dựng đầu tiên.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(67, 'State of Decay 2', 'state-of-decay 2', 12, 'sod2.jpg', 40000, 'State of Decay 2 là một trò chơi sinh tồn zombie , tập trung vào việc thu thập vật phẩm, trong đó lối chơi được trải nghiệm từ góc nhìn thứ ba . Trò chơi được đặt trong môi trường thế giới mở và có lối chơi hợp tác với tối đa ba người chơi khác. Người chơi có thể chọn từ một số địa điểm để xây dựng căn cứ, sau đó củng cố và cải thiện nó bằng nhiều tiện ích khác nhau như tháp canh, vườn, phòng ngủ, nhà bếp, xưởng, khu y tế, v.v. để giúp những người sống sót an toàn và khỏe mạnh. Một phần của trò chơi là cân bằng việc sử dụng các nguồn tài nguyên: thực phẩm, thuốc men, đạn dược và vật liệu xây dựng. Chúng có thể thu được bằng cách thu thập hoặc trao đổi với NPC . Người chơi có thể tương tác với những người sống sót bên ngoài nhóm của họ: giao dịch với họ, giúp đỡ họ hoặc tuyển dụng họ. Chỉ có thể điều khiển một người sống sót tại một thời điểm, mặc dù người chơi có thể yêu cầu một người sống sót do AI điều khiển đi cùng họ và trong một số nhiệm vụ nhất định, một hoặc nhiều người sống sót do AI điều khiển sẽ đi cùng người chơi. Chế độ nhiều người chơi hợp tác cũng có sẵn cho phép người chơi chiêu mộ một người bạn tạm thời tham gia trò chơi của họ để hỗ trợ họ đạt được mục tiêu.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(68, 'Ori and The Blind Forest', 'ori-and-the-blind-forest', 12, 'oatbf.jpg', 250000, 'Ori and the Blind Forest là một Metroidvania 2D; một trò chơi nền tảng tập trung vào khám phá, thu thập vật phẩm và nâng cấp, và quay trở lại các khu vực trước đây không thể tiếp cận. Người chơi điều khiển Ori, một linh hồn hộ mệnh màu trắng, và Sein, người là ánh sáng và đôi mắt của Spirit Tree. Với tư cách là Ori, người chơi phải nhảy, leo trèo và sử dụng nhiều khả năng khác nhau để điều hướng thế giới của trò chơi. Sein có thể bắn Spirit Flames để chiến đấu với kẻ thù hoặc phá vỡ chướng ngại vật. Ori được yêu cầu tương tác với môi trường bằng cách nhảy từ các nền tảng và giải câu đố, và phải đối mặt với nhiều kẻ thù khác nhau. Người chơi giúp Ori thu thập tế bào sức khỏe, tế bào năng lượng, khả năng mới và nâng cấp. Thế giới trò chơi mở ra cho người chơi theo phong cách Metroidvania , với các khả năng mới cho phép người chơi tiếp cận các khu vực trước đây không thể tiếp cận.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(69, 'Ori and The Will of The Wisps', 'ori-and-the-will-of-the-wisps', 12, 'oatwotw.jpg', 250000, 'Ori and the Will of the Wisps là một game Metroidvania 2D; một game nền tảng tập trung vào việc khám phá, thu thập vật phẩm và nâng cấp, cũng như quay trở lại những khu vực trước đây không thể tiếp cận. Người chơi điều khiển Ori, một linh hồn hộ mệnh màu trắng. Trong vai Ori, người chơi phải nhảy, leo trèo, lướt và bơi giữa các nền tảng khác nhau để giải những câu đố phức tạp. Lối chơi được mở ra dưới dạng một Metroidvania , với những khả năng và nâng cấp mới cho phép người chơi mở khóa những khu vực trước đây không thể tiếp cận trên bản đồ. Một số yếu tố nền tảng của trò chơi được lấy cảm hứng từ loạt game Rayman và Metroid . [ 6 ]\r\n\r\nKhông giống như phiên bản tiền nhiệm Blind Forest , Will of the Wisps dựa vào tính năng tự động lưu thay vì \"liên kết linh hồn\" được đặt thủ công. Hệ thống nâng cấp tuần tự của phiên bản đầu tiên đã bị loại bỏ và thay vào đó là hệ thống \"mảnh vỡ\" (lấy cảm hứng từ hệ thống \"materia\" của series Final Fantasy ), có thể được mua hoặc tìm thấy trong suốt trò chơi để nâng cấp hoặc điều chỉnh chỉ số và đòn tấn công của Ori. Các đòn tấn công của Ori có thể được điều khiển thông qua một menu hình tròn tiện lợi, và các quả cầu để tăng máu và năng lượng của Ori có thể được tìm thấy trên khắp bản đồ. Không giống như Ori and the Blind Forest , Ori không du hành cùng Sein.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(70, 'Flight Simulators 2020', 'flight-simulators-2020', 12, 'flight2024.jpg', 350000, 'Microsoft Flight Simulator là một trò chơi điện tử mô phỏng chuyến bay năm 2020 do Asobo Studio phát triểnvà Xbox Game Studios phát hành . Đây là phần tiếp theo của Microsoft Flight Simulator X (2006) và là bản khởi động lại của loạt Microsoft Flight Simulator , bắt đầu vào năm 1982. Quá trình phát triển trò chơi đã bắt đầu sáu năm trước khi phát hành. Trò chơi được phát hành vào ngày 18 tháng 8 năm 2020 cho Windows , với phiên bản thực tế ảo (VR) được phát hành vào tháng 12 cùng năm như một phần của bản cập nhật miễn phí. Microsoft Flight Simulator là phần đầu tiên trong loạt trò chơi được phát hành trên VR và console , được phát hành trên Xbox Series X và Series S vào ngày 27 tháng 7 năm 2021.\r\n\r\nFlight Simulator mô phỏng địa hình Trái Đất bằng dữ liệu từ Bing Maps . Trí tuệ nhân tạo (AI) của Microsoft Azure tạo ra các biểu diễn ba chiều về các đặc điểm của Trái Đất, sử dụng điện toán đám mây để kết xuất và nâng cao hình ảnh, và dữ liệu thực tế để tạo ra thời tiết và hiệu ứng theo thời gian thực. Flight Simulator có một công cụ vật lý để cung cấp các bề mặt điều khiển bay chân thực , với hơn 1.000 bề mặt được mô phỏng, cũng như gió thực tế được mô phỏng trên đồi núi. Một số địa điểm được làm thủ công, được giới thiệu trong các bản cập nhật dành riêng cho từng khu vực. Để tăng thêm tính chân thực, Azure kết hợp các yếu tố thời gian thực như thời tiết tự nhiên và lưu lượng hàng không thực tế.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(71, 'The Legend of Zelda: Breath of the Wild', 'the-legend-of-zelda-breath-of-the-wild', 13, 'tlozbotw.jpg', 990000, 'The Legend of Zelda: Breath of the Wild là trò chơi thuộc thể loại hành động phiêu lưu được phát triển và phát hành bởi Nintendo. Trò chơi là một phần của series The Legend of Zelda, được phát hành trên hệ máy Nintendo Switch và Wii U vào ngày 3 tháng 3 năm 2017. Câu chuyện theo chân Link, người thức tỉnh khỏi một giấc ngủ một trăm năm bởi một giọng nói kì lạ dẫn lối cho cậu đánh bại Calamity Ganon trước khi hắn ta phá hủy vương quốc Hyrule.\r\n\r\nTrò chơi thuộc thể loại thế giới mở. Giống như các phiên bản trò chơi trước trong series Legend of Zelda, người chơi được cho một ít hướng dẫn và có thể tự do khám phá. Link có thể thu thập các vật phẩm như quần áo, vũ khí, và thức ăn với nhiều các sử dụng khác nhau. Xuyên suốt thế giới trong trò chơi là những hướng dẫn chỉ đường bởi các NPC để người chơi có thể đi theo. Bên cạnh những nhiệm vụ chính, người chơi có thể giải những nhiệm vụ phụ được cho bởi các NPC, giải những câu đố. Thế giới của Breath of the Wild không theo cấu trúc, cho phép người chơi có thể thử nghiệm và hoàn tất trò chơi theo nhiều cách khác nhau.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(72, 'The Legend of Zelda: Tears of the Kingdom', 'the-legend-of-zelda-tears-of-the-kingdom', 13, 'tloztotk.jpg', 850000, 'Tears of the Kingdom vẫn giữ nguyên lối chơi theo phong cách phiêu lưu hành động thế giới mở từ phiên bản trước đó của dòng trò chơi Zelda là Breath of the Wild (2017). Khi vào vai nhân vật Link, người chơi có thể tương tác và khám phá vào vương quốc Hyrule đồng thời còn được bổ sung thêm hai khu vực mới là Sky Islands và Depths, hai khu vực này được sử dụng để tìm vũ khí, tài nguyên và hoàn thành các nhiệm vụ được giao. Người chơi có thể khám phá bằng nhiều hoạt động khác nhau như đi bộ, chạy, leo trèo, bơi, và bay với một chiếc dù lượn.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(73, 'Super Mario Odyssey', 'super-mario-odyssey', 13, 'marioodyssey.jpg', 250000, 'Super Mario Bros: Odyssey là một trò chơi đi cảnh 2D được lấy cảm hứng từ những trò chơi truyền thống trong loạt trò chơi Super Mario, nơi bạn có thể tận hưởng một trò chơi kết hợp lối chơi của các trò chơi cổ điển với một số khái niệm mới từ các trò chơi mới nhất trong loạt này.\r\n\r\nĐiều đầu tiên về Super Mario Bros: Odyssey thu hút bạn chính là cốt truyện được phát triển rất tốt mà bạn sẽ phải theo dõi. Bạn có thể chọn Mario hoặc Luigi, nhưng dù sao bạn cũng phải đối mặt với các cấp độ khác nhau trong trò chơi, luôn nhớ rằng mục tiêu chính của bạn là khôi phục sự sống cho Vương quốc Nấm.', NULL, NULL, 0, 0, NULL, 0, 1, 2),
(74, 'Super Smash Bros Ultimate', 'super-smash-bros-ultimate', 13, 'ssbu.jpg', 150000, 'Nói đến thể loại đối kháng, Super Smash Bros. là một thương hiệu khổng lồ ở thị trường thế giới mà hiện nay thực chất game thủ ở Việt Nam còn nhiều phần chưa biết tới. Thậm chí có thể nói, Super Smash Bros. là một huyền thoại game đối kháng cực kỳ nổi tiếng suốt hàng chục năm nay. Các phiên bản của tựa game này luôn được các fan cứng tìm hiểu và mê mệt, nằm trong hàng ngũ các tựa game thi đấu thể thao chuyên nghiệp, ngang hàng với Street Fighter, Mortal Kombat…', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(75, 'Mario Kart 8 Deluxe', 'mario-kart-8-deluxe', 13, 'mariok8d.jpg', 680000, 'Mario Kart 8 Deluxe là một tựa game đua xe cực hay và hấp dẫn của Nintendo Switch mà bạn nhất định phải mua về lấp đầy bộ sưu tập của mình (thực tế trò chơi đã có được sự đón nhận bùng nổ từ giới game thủ). Game được cải tiến từ Mario Kart 8 với rất nhiều nội dung, tinh chỉnh, mang lại những trải nghiệm hoàn toàn mới, cao cấp hơn cho cả phần chơi đơn lẫn chơi mạng.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(76, 'Pokémon Sword and Shield', 'pokemon-sword-and-shield', 13, 'pokemonsas.jpg', 1030500, 'Pokémon Sword and Shield là trò chơi điện tử nhập vai có yếu tố phiêu lưu, hầu hết các phân cảnh đều ở góc quay cố định, góc nhìn của người thứ ba; trong một số trường hợp nhất định có thể di chuyển camera tự do. Người chơi điều khiển một Trainer trẻ tuổi, có nhiệm vụ bắt và huấn luyện các sinh vật gọi là Pokémon và giành chiến thắng trong trận chiến với các nhà huấn luyện khác.\r\n\r\nBằng cách đánh bại Pokémon đối thủ trong các trận chiến theo lượt, Pokémon của người chơi sẽ có thêm kinh nghiệm, lên cấp và tăng thống kê về trận chiến, học các chiêu thức mới và trong một số trường hợp, tiến hóa thành các Pokémon mạnh hơn. Người chơi có thể bắt Pokémon hoang dã, có thể tìm thấy trong các cuộc chạm trán ở Khu vực Hoang dã, bằng cách làm suy yếu chúng trong trận chiến và bắt chúng bằng Poké Balls, cũng như thêm chúng vào nhóm.\r\n', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(77, 'Pokémon Scarlet and Violet', 'pokemon-scarlet-and-violet', 13, 'pokemonsav.jpg', 1500000, 'Pokémon Scarlet và Pokémon Violet là những trò chơi video nhập vai do Game Freak phát triển, The Pokémon Company và Nintendo phát hành cho Nintendo Switch. Được công bố vào tháng 2 năm 2022, đây là phần đầu tiên trong thế hệ thứ chín của loạt trò chơi điện tử Pokémon và sẽ được phát hành vào ngày 18 tháng 11 năm 2022.\r\n\r\nScarlet và Violet diễn ra trong một thế giới mở không giống như các phần Pokémon trước. Các trò chơi diễn ra ở vùng Paldea, dựa trên Bán đảo Iberia. Có ba câu chuyện riêng biệt mà người chơi có thể hoàn thành. Scarlet và Violet giới thiệu 110 Pokémon mới, cùng với hai dạng khu vực mới. Cũng được giới thiệu là những sinh vật dịch chuyển thời gian được gọi là Pokémon nghịch lý và hiện tượng Terastal,[c] cho phép Pokémon biến đổi thành \"Loại Tera\" độc quyền của nó \". Các trò chơi duy trì các tính năng từ các trò chơi Pokémon hiện đại trước đây, bao gồm các khu vực rộng mở và Pokémon xuất hiện trong thế giới bên kia.', NULL, NULL, 0, 0, NULL, 0, 1, 3),
(78, 'Animal Crossing: New Horizons', 'animal-crossing-new-horizons', 13, 'acnh.jpg', 130000, 'Animal Crossing: New Horizons là một trò chơi mô phỏng xã hội ra mắt năm 2020 do Nintendo phát triển và phát hành cho Nintendo Switch; đây là phần chính thứ năm trong loạt Animal Crossing. Trong New Horizons, người chơi sẽ điều khiển một nhân vật có thể tùy chỉnh vẻ ngoài, nhân vật này sẽ bay đi định cư trên một hòn đảo hoang, sau khi mua gói nghỉ dưỡng từ Tom Nook. Trò chơi đi theo lối chơi phi tuyến tính, người chơi có thể phát triển hòn đảo tùy theo ý thích. Người chơi sẽ thu thập và chế tạo các vật phẩm, tùy chỉnh hòn đảo và phát triển nó thành một cộng đồng động vật được nhân hóa.', NULL, NULL, 0, 0, NULL, 0, 1, 3),
(79, 'Splatoon 3', 'splatoon-3', 13, 'splatoon3.jpg', 980000, 'Splatoon 3 là game bắn súng góc nhìn thứ ba được phát triển và xuất bản bởi Nintendo cho Nintendo Switch. Giống như những phần trước trong loạt  game Splatoon, trò chơi này bao gồm chế độ nhiều người chơi trực tuyến cạnh tranh (PvP và PvE) cùng với chế độ chơi đơn theo cốt truyện.', NULL, NULL, 0, 0, NULL, 0, 1, 7),
(80, 'Kirby and the Forgotten Land', 'kirby-and-the-forgotten-land', 13, 'katfl.jpg', 999000, 'Kirby and the Forgotten Land là game đi cảnh 3D dễ thương và đầy màu sắc. Game là một phần trong series game xoay quanh cuộc phiêu lưu của anh hùng màu hồng Kirby trên nhiều vùng đất độc đáo.', NULL, NULL, 0, 0, NULL, 0, 1, 21);

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `image` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `sort_order` tinyint(4) DEFAULT NULL,
  `position` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `gender` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `avatar` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `birthday` date DEFAULT NULL,
  `note` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` bigint(20) DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `trash` tinyint(1) DEFAULT 0,
  `role` varchar(50) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `name`, `gender`, `avatar`, `email`, `phone`, `address`, `birthday`, `note`, `created_at`, `status`, `trash`, `role`) VALUES
(1, 'Admin', '$2y$10$ZTahQd16K2jq/KR5K.ffSuTJHWmkDbHXn4okGyC/1zprDuC2/2Nd.', 'Đỗ Thanh Thưởng', 'Nam', 'avatar_admin.jpg', 'admin@gmail.com', '0785310575', 'Tỉnh Tây Ninh', '2006-12-12', NULL, NULL, 1, 0, 'admin'),
(2, 'Flower', '$2y$10$eSQTtWp2LZ1zypbP9vzJsuwP2e9vVJu2rzxIADC9.FJ0jB4pRFy8S', 'Trần Thị Mai Hoa', 'Nu', 'avatar_flower.jpg', 'maihoatran14082006@gmail.com', '0845792787', 'Tỉnh Tây Ninh', '2006-08-14', NULL, NULL, 1, 0, 'user'),
(25, 'teem', '$2y$10$ob8RcKHjilZAlcC14URPD.4YXrZ1NL5JMuiCQQdDtJ5xhZM1EIkme', 'Nguyễn Xuân Thành', 'Nam', 'avatar_boy.jpg', 'teemteem623@gmail.com', '0325178029', 'Xã XYZ, Tỉnh Gia Lai', '2005-05-10', NULL, NULL, 1, 0, 'user'),
(26, 'nhannhan', '$2y$10$6tzuUTiAU9KEb4jCnFMXPuDLF/0KRNc7MbLQQmchkR6YyraMYtovi', 'Đỗ Văn Thành Nhân', 'Nam', 'picture4.jpg', 'thanhnhan470@gmail.com', '0869753010', 'xã ABC, Tỉnh An Ninh', '2006-08-27', NULL, NULL, 1, 0, 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`order_id`,`product_id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post_image`
--
ALTER TABLE `post_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_image`
--
ALTER TABLE `post_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
