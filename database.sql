SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `chart_budget` (
  `id` int(11) NOT NULL,
  `sector` varchar(50) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


INSERT INTO `chart_budget` (`id`, `sector`, `amount`) VALUES
(1, 'R&D', 5000),
(2, 'Marketing', 3000),
(3, 'Support', 2000),
(4, 'Logistics', 1500),
(5, 'IT Infrastructure', 4500),
(6, 'HR', 1200);


CREATE TABLE `chart_devices` (
  `id` int(11) NOT NULL,
  `device` varchar(50) DEFAULT NULL,
  `share` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


INSERT INTO `chart_devices` (`id`, `device`, `share`) VALUES
(1, 'Mobile', 65),
(2, 'Desktop', 25),
(3, 'Tablet', 10),
(4, 'Smart TV', 5);


CREATE TABLE `chart_langs` (
  `id` int(11) NOT NULL,
  `lang` varchar(50) DEFAULT NULL,
  `users` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


INSERT INTO `chart_langs` (`id`, `lang`, `users`) VALUES
(1, 'PHP', 450),
(2, 'Python', 600),
(3, 'JavaScript', 850),
(4, 'C++', 300),
(5, 'TypeScript', 550),
(6, 'Go', 200),
(7, 'Rust', 150);


CREATE TABLE `chart_sales` (
  `id` int(11) NOT NULL,
  `item` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


INSERT INTO `chart_sales` (`id`, `item`, `quantity`) VALUES
(1, 'Laptops', 150),
(2, 'Smartphones', 320),
(3, 'Tablets', 90),
(4, 'Monitors', 120),
(5, 'Smartwatches', 210),
(6, 'Headphones', 450),
(7, 'Webcams', 85);


ALTER TABLE `chart_budget`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `chart_devices`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `chart_langs`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `chart_sales`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `chart_budget`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;


ALTER TABLE `chart_devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;


ALTER TABLE `chart_langs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;


ALTER TABLE `chart_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

