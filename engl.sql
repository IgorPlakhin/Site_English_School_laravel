-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:3306
-- Время создания: Ноя 14 2026 г., 03:49
-- Версия сервера: 5.7.24
-- Версия PHP: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `engl`
--

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'Plahi_ct01', '$2y$10$o.WmIOkYoswXbiFTER5UqObC/zzfSSAOaLMLeFoi5gCi1/qJyAunO'),
(2, '3433456345', '$2y$10$pp80lNw5vZg2lGhn/ebZzeUuEc74PqobYGNEOUqcgMjBc.5AZ6/yG'),
(3, 'Игорь', '$2y$10$DlNeGkE7XeYw.eEfj6dtvuLDPuBIOl533eWZYULauvNjIv3jAUajm'),
(4, 'Игорь123123', '$2y$10$Vdco2meKP2jW3IZXIyVbc.U88IKQD4Ku9vyf13WYhHdPxL.D9Szaa'),
(5, 'Игорь22', '$2y$10$3QPM4EEtr2/k1xMQaEuTNOXzB0u3V.aAUsG2IqxxJJoyxbQ4Hkhsq'),
(6, 'Igor', '$2y$10$VKEfxC1iSEdq3bEkZslMYOvIpCP1889noJGmlCKvfryo1GTIPYPJ6'),
(7, 'Tbd82@mail.ru', '$2y$10$06xf3/tvzPUIPD38C1noaOPqx3UBBQfjicpadhV3cxbhwtlUd9wze'),
(8, '1234', '$2y$10$vSbaW43EOpblCmlWUm7dcOAzSnIgDfTp6lt.LYdKy05js43BiAxW2'),
(9, 'Игорь1', '$2y$10$ka3KgshfXlpBEVtET3XbfexFJ18VLKBR1OOZ/XpGVpXPXirIeztz6'),
(10, 'Igors2023', '$2y$10$Z43f0.fhXQ1eolJeb/hm9eM.ppVwYsGjvU80sLWJOQf.3p3PljGeS'),
(11, '989', '$2y$10$z4OUTrweHI7fH6caB4NfduWvkO..haePmhHGfJOJA373pqXgUkmEK'),
(12, '123', '$2y$10$EQ6DA5l4TFzLo5iJ2F0.4.UPK9y49HOJ3F2FeUicKtnlp7Vzm9mt6'),
(13, 'Игорь1123', '$2y$10$Bwo1bwdBLZKpUD41YuhF6Ok0KN0RFbMHCOxRdIf9AspnIO1Xngf3q'),
(14, 'Игорь82', '$2y$10$hFEzpJIylT92.G8W8vZonuVcTANa0/SQs5HooD3L0dq/ZaftIEWny'),
(15, 'Марина', '$2y$10$TIqS5/VfElwyVVlVQ2XUIOAmWrwchMo/eUhtZKZBvQJeqXANxZ7yu');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
