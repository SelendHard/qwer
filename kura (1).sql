-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Май 05 2026 г., 12:23
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `kura`
--

-- --------------------------------------------------------

--
-- Структура таблицы `att`
--

CREATE TABLE `att` (
  `id` int NOT NULL,
  `vid` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `att`
--

INSERT INTO `att` (`id`, `vid`) VALUES
(1, 'промежуточная'),
(2, 'сессия');

-- --------------------------------------------------------

--
-- Структура таблицы `dis`
--

CREATE TABLE `dis` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `dis`
--

INSERT INTO `dis` (`id`, `name`) VALUES
(1, 'математика'),
(2, 'химия');

-- --------------------------------------------------------

--
-- Структура таблицы `mater`
--

CREATE TABLE `mater` (
  `id` int NOT NULL,
  `file` varchar(255) NOT NULL,
  `id_kur` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `mater`
--

INSERT INTO `mater` (`id`, `file`, `id_kur`) VALUES
(1, 'курс математики', 1),
(2, 'курс химии', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `posesh`
--

CREATE TABLE `posesh` (
  `id` int NOT NULL,
  `id_stud` int NOT NULL,
  `data` int NOT NULL,
  `prichina` varchar(100) NOT NULL,
  `chasi` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `posesh`
--

INSERT INTO `posesh` (`id`, `id_stud`, `data`, `prichina`, `chasi`) VALUES
(1, 1, 20260501, 'уважительная', 2),
(2, 2, 20260502, 'уважительная', 4);

-- --------------------------------------------------------

--
-- Структура таблицы `students`
--

CREATE TABLE `students` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` int NOT NULL,
  `e-mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `students`
--

INSERT INTO `students` (`id`, `id_user`, `name`, `phone`, `e-mail`, `password`) VALUES
(1, 3, 'Петров Иван Алексеевич', 2147483647, 'ivan@mail.ru', 'pass123'),
(2, 4, 'Сидорова Анна Дмитриевна', 2147483647, 'anna@mail.ru', 'qwerty');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` int NOT NULL,
  `e-mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `e-mail`, `password`, `status`) VALUES
(1, 'Тихонова Елизавета Игоревна', 2147483647, 'tih@gmail.com', '1234', 'админ'),
(2, 'Горова Мария Викторовна', 2147483644, 'gor@gmail.com', '1234', 'куратор');

-- --------------------------------------------------------

--
-- Структура таблицы `uspev`
--

CREATE TABLE `uspev` (
  `id` int NOT NULL,
  `id_stud` int NOT NULL,
  `id_att` int NOT NULL,
  `id_dis` int NOT NULL,
  `ocenka` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `uspev`
--

INSERT INTO `uspev` (`id`, `id_stud`, `id_att`, `id_dis`, `ocenka`) VALUES
(1, 1, 1, 1, 4),
(2, 2, 2, 2, 5);

-- --------------------------------------------------------

--
-- Структура таблицы `wireframes`
--

CREATE TABLE `wireframes` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `xml_data` longtext NOT NULL,
  `png_data` longtext,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `att`
--
ALTER TABLE `att`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `dis`
--
ALTER TABLE `dis`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `mater`
--
ALTER TABLE `mater`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kur` (`id_kur`);

--
-- Индексы таблицы `posesh`
--
ALTER TABLE `posesh`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_stud` (`id_stud`);

--
-- Индексы таблицы `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `uspev`
--
ALTER TABLE `uspev`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_stud` (`id_stud`,`id_att`,`id_dis`);

--
-- Индексы таблицы `wireframes`
--
ALTER TABLE `wireframes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `att`
--
ALTER TABLE `att`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `dis`
--
ALTER TABLE `dis`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `mater`
--
ALTER TABLE `mater`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `posesh`
--
ALTER TABLE `posesh`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `students`
--
ALTER TABLE `students`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `uspev`
--
ALTER TABLE `uspev`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `wireframes`
--
ALTER TABLE `wireframes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
