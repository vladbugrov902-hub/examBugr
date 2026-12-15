-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 15 2026 г., 14:47
-- Версия сервера: 5.7.39
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `internet_elk`
--

-- --------------------------------------------------------

--
-- Структура таблицы `toys`
--

CREATE TABLE `toys` (
  `toy_id` int(11) NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `maker` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `material` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'without-photo.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `toys`
--

INSERT INTO `toys` (`toy_id`, `title`, `maker`, `material`, `price`, `image`) VALUES
(1, 'Снегурочка', 'Ёлочка', 'Фарфор', 650, 'snegurochka.png'),
(2, 'Щелкунчик', 'Щелкунчик', 'Фарфор', 630, 'shchelkunchik.png'),
(3, 'Новогодняя фигурка 1', 'Снегурочка', 'Пластик', 620, 'figurka1.png'),
(4, 'Домик', 'Ёлочка', 'Фарфор', 660, 'domik.png'),
(5, 'Новогодняя фигурка 2', 'Снегурочка', 'Пластик', 625, 'figurka2.png'),
(6, 'Шар на ёлку', 'Мороз', 'Пластик', 400, 'ball.png');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `toys`
--
ALTER TABLE `toys`
  ADD PRIMARY KEY (`toy_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `toys`
--
ALTER TABLE `toys`
  MODIFY `toy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
