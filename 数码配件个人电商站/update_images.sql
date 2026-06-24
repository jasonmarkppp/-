-- 同步 images 目录实际图片到数据库
-- 商品图：images/product/p1.webp ~ p8.webp
-- 新闻图：images/news/n1.webp ~ n4.webp
USE `mysite`;

UPDATE `product` SET `picture` = REPLACE(`picture`, '.jpg', '.webp') WHERE `picture` LIKE '%.jpg';
UPDATE `news` SET `picture` = REPLACE(`picture`, '.jpg', '.webp') WHERE `picture` LIKE '%.jpg';

UPDATE `product` SET `picture`='p1.webp' WHERE `ID`=1;
UPDATE `product` SET `picture`='p2.webp' WHERE `ID`=2;
UPDATE `product` SET `picture`='p3.webp' WHERE `ID`=3;
UPDATE `product` SET `picture`='p4.webp' WHERE `ID`=4;
UPDATE `product` SET `picture`='p5.webp' WHERE `ID`=5;
UPDATE `product` SET `picture`='p6.webp' WHERE `ID`=6;
UPDATE `product` SET `picture`='p7.webp' WHERE `ID`=7;
UPDATE `product` SET `picture`='p8.webp' WHERE `ID`=8;

UPDATE `news` SET `picture`='n1.webp' WHERE `id`=1;
UPDATE `news` SET `picture`='n2.webp' WHERE `id`=2;
UPDATE `news` SET `picture`='n3.webp' WHERE `id`=3;
UPDATE `news` SET `picture`='n4.webp' WHERE `id`=4;
