-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 08 2024 г., 11:03
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `diplom`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `total_price` decimal(10,3) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(200) NOT NULL DEFAULT 'Ожидание'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `quant` varchar(255) DEFAULT NULL,
  `color` varchar(255) NOT NULL,
  `price` decimal(10,3) NOT NULL,
  `slider` varchar(255) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `osob` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `pokrut` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `material` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `krom` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tolshina` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `type` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `mater` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `style` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `product_name`, `image_url`, `category`, `quant`, `color`, `price`, `slider`, `description`, `osob`, `pokrut`, `material`, `krom`, `tolshina`, `type`, `mater`, `style`) VALUES
(1, 'Дверь Скинни-14 / Цвет П-23 (Белый) / Двери Браво', 'img/door1.webp', 'door', '49', 'Светлые ', '4.134', 'img/door1.webp', 'Межкомнатная царговая дверь серии ATUM. Покрытие - Эко Шпон', 'Бескромочная технология; полнотелая конструкция', 'Антивандальная структурная ПВХ, износостойкая кромка из ПВХ толщиной 0,4 мм.', 'Брус хвойных пород, МДФ, сотовый наполнитель.', 'RAL 9010 - Белый (англ. Pure white, нем. Reinweiß).', '36', 'Глухая', 'Экошпон', 'Модерн'),
(2, 'Дверь Гост-0 / Цвет Л-12 (МиланОрех) / Двери Браво', 'img/door2.webp', 'door', '17', 'Темные', '1.937', 'img/door2.webp', 'Межкомнатная складная дверь (\"дверь-книжка\") - идеальное решение, когда необходимо максимально сохранить пространство.', 'Бескромочная технология; полнотелая конструкция', 'Finish Flex 2D — декоративный материал с защитным лаком. Германия, Польша.', 'Брус хвойных пород, МДФ, кромка ПВХ, жесткий сотовый наполнитель.', 'RAL 9010 - Темный (англ. Pure white, нем. Reinweiß).', '38', 'Звонкая', 'Экошпон', 'Ретро'),
(3, 'Дверь Браво-22 / Цвет Brut Beton / Стекло Magic Fog / Двери Браво', 'img/door3.webp', 'door', '69', 'Темные', '2.925', 'img/door3.webp', 'Межкомнатная царговая дверь серии ATUM. Покрытие - Эко Шпон', 'Рамочные (царговые) двери изготовлены из ЛВЛ (англ. Laminated Veneer Lumber, LVL) или высококачественного соснового бруса и плитных материалов, без пустот. Бескромочная технология производства, торцы защищены по технологии 2-Edge. Крепеж из закаленной стали надежно фиксирует детали двери в 8 точках (у других производителей, как правило, не более 4).', 'Finish Flex 2D — декоративный материал с защитным лаком. Германия, Польша.', 'Hard Flex AR — декоративный материал с защитным лаком электронно-лучевого отверждения, отличается высокой* стойкостью к истиранию и механическим повреждениям (Германия). Отделка осуществляется с использованием PUR-клея необратимой полимеризации.', 'Погонажные изделия двух видов: телескопические для качественного регулируемого монтажа и нерегулируемые для экономного покупателя. Дверная коробка с TPE-уплотнителем для мягкого закрывания. Благодаря особой форме уплотнителя отсутствует закусывание со стороны петель.', '36', 'Звонкая', 'Экошпон', 'Модерн'),
(4, 'Межкомнатная дверь Турин 04 / Цвет Дуб бежевый вералинга / Стекло \"Лакобель\" / Двери Верда', 'img/door4.webp', 'door', '79', 'Светлые', '8.400', 'img/door4.webp', 'Межкомнатная царговая дверь серии ATUM. Покрытие - Эко Шпон', 'Бескромочная технология; полнотелая конструкция', 'Finish Flex 2D — декоративный материал с защитным лаком. Германия, Польша.', 'Экошпон', 'Погонажные изделия двух видов: телескопические для качественного регулируемого монтажа и нерегулируемые для экономного покупателя. Дверная коробка с TPE-уплотнителем для мягкого закрывания. Благодаря особой форме уплотнителя отсутствует закусывание со стороны петель.', '44', 'Глухая', 'Экошпон', 'Модерн'),
(5, 'Дверь влагостойкая пластиковая KAPELLI Eco Дуб Неаполь кремовый поперечный', 'img/door5.webp', 'door', '14', 'Светлые', '9.399', 'img/door5.webp', 'Межкомнатная царговая дверь серии ATUM. Покрытие - Эко Шпон', 'Бескромочная технология; полнотелая конструкция', 'Эко Шпон с защитным слоем лака (Германия)', 'Композитный материал с применением MDF и древесно-стружечного бруса', 'RAL 9010 - Темный (англ. Pure white, нем. Reinweiß).', '40', 'Глухая', 'Экошпон', 'Модерн'),
(6, 'Межкомнатная дверь Турин 13 / Цвет Дуб шервуд вералинга / Стекло \"Лакобель\" / Двери Верда', 'img/door6.webp', 'door', '14', 'Темные', '11.900', 'img/door6.webp', 'Межкомнатная складная дверь (\"дверь-книжка\") - идеальное решение, когда необходимо максимально сохранить пространство.', 'Рамочные (царговые) двери изготовлены из ЛВЛ (англ. Laminated Veneer Lumber, LVL) или высококачественного соснового бруса и плитных материалов, без пустот. Бескромочная технология производства, торцы защищены по технологии 2-Edge. Крепеж из закаленной стали надежно фиксирует детали двери в 8 точках (у других производителей, как правило, не более 4).', 'Эко Шпон с защитным слоем лака (Германия)', 'Экошпон', 'ПВХ', '44', 'Глухая', 'Экошпон', 'Модерн'),
(7, 'Дверь влагостойкая пластиковая KAPELLI classic ДО Гладкая Титан ДО', 'img/door7.webp', 'door', '8', 'Светлые', '11.630', 'img/door7.webp', 'Межкомнатная царговая дверь серии ATUM. Покрытие - Эко Шпон', 'Бескромочная технология; полнотелая конструкция', 'Finish Flex 2D — декоративный материал с защитным лаком. Германия, Польша.', 'Композитный материал с применением MDF и древесно-стружечного бруса', 'Погонажные изделия двух видов: телескопические для качественного регулируемого монтажа и нерегулируемые для экономного покупателя. Дверная коробка с TPE-уплотнителем для мягкого закрывания. Благодаря особой форме уплотнителя отсутствует закусывание со стороны петель.', '38', 'Звонкая', 'Экошпон', 'Ретро'),
(8, 'Дверь Atum 6 / Lin Vellum / Владимирские двери', 'img/door8.webp', 'Периферия', '59', 'Светлые', '4.784', 'img/door8.webp', 'Межкомнатная царговая дверь серии ATUM. Покрытие - Эко Шпон', 'Бескромочная технология; полнотелая конструкция', 'Эко Шпон с защитным слоем лака (Германия)', 'Композитный материал с применением MDF и древесно-стружечного бруса', '\"Бескромочная\" технология, окутывание всех элементов двери на 360*', '39', 'Глухая', 'Экошпон', 'Модерн');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `login` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT '../avatars/default.svg',
  `role` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `email`, `password`, `avatar`, `role`) VALUES
(8, '21', '21@mail.ru', '3c59dc048e8850243be8079a5c74d079', '../avatars/default.svg', 1);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=229;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
