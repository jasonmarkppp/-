-- 赵贺个人数码配件电商网站 数据库建表脚本
-- 数据库名：mysite

CREATE DATABASE IF NOT EXISTS `mysite` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `mysite`;

-- 商品表
DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `picture` varchar(10) DEFAULT NULL,
  `name` varchar(10) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `introduce` longtext,
  `classification` varchar(10) DEFAULT NULL,
  `number` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 用户表
DROP TABLE IF EXISTS `member`;
CREATE TABLE `member` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(20) DEFAULT NULL,
  `password` varchar(32) DEFAULT NULL,
  `phone` varchar(11) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `regtime` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 新闻表
DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(50) DEFAULT NULL,
  `content` longtext,
  `picture` varchar(50) DEFAULT NULL,
  `addtime` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 插入示例商品数据
INSERT INTO `product` (`picture`, `name`, `price`, `introduce`, `classification`, `number`) VALUES
('p1.webp', 'TypeC线', 29.90, '高品质USB-C数据线，支持快充，线长1米，兼容多种数码设备。', '数据线', 100),
('p2.webp', '蓝牙耳机', 199.00, '无线蓝牙耳机，降噪功能，续航24小时，佩戴舒适。', '耳机', 80),
('p3.webp', '手机支架', 39.90, '铝合金手机支架，多角度调节，桌面办公必备。', '支架', 150),
('p4.webp', '钢化膜', 19.90, '9H硬度钢化玻璃膜，高清透明，防刮防指纹。', '贴膜', 200),
('p5.webp', '充电宝', 129.00, '20000mAh大容量移动电源，双向快充，轻薄便携。', '电源', 60),
('p6.webp', '无线鼠标', 89.00, '2.4G无线鼠标，静音按键，人体工学设计。', '鼠标', 90),
('p7.webp', '键盘膜', 15.90, '硅胶键盘保护膜，防尘防水，贴合紧密。', '贴膜', 120),
('p8.webp', 'U盘32G', 49.90, 'USB3.0高速U盘，32GB容量，金属外壳。', '存储', 70);

-- 插入示例新闻数据
INSERT INTO `news` (`title`, `content`, `picture`, `addtime`) VALUES
('春季数码配件新品上市', '本店春季新品已全面上架，包括多款Type-C数据线、无线耳机等热门配件，欢迎选购！', 'n1.webp', '2026-03-15 10:00:00'),
('五一促销活动预告', '五一劳动节期间，全场配件满100减20，更多优惠敬请期待。', 'n2.webp', '2026-04-20 14:30:00'),
('如何选购优质充电宝', '选购充电宝时应注意容量、快充协议、安全认证等因素，本文为您详细解读。', 'n3.webp', '2026-05-08 09:00:00'),
('蓝牙耳机保养小贴士', '正确使用和保养蓝牙耳机可延长使用寿命，定期清洁、避免潮湿环境。', 'n4.webp', '2026-06-01 16:00:00');

-- 插入测试用户（密码123456的MD5值）
INSERT INTO `member` (`username`, `password`, `phone`, `email`, `regtime`) VALUES
('testuser', 'e10adc3949ba59abbe56e057f20f883e', '13800138000', 'test@email.com', '2026-01-01 12:00:00');
