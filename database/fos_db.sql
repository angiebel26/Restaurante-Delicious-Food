-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 20, 2022 at 05:37 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `fos_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `food_customer`
--

CREATE TABLE `food_customer` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(50) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `food_customer`
--

INSERT INTO `food_customer` (`id`, `name`, `email`, `password`, `phone`, `address`) VALUES
(1, 'Mark Cooper', 'mcooper@mail.com', '202cb962ac59075b964b07152d234b70', '1234567890', 'A - 1111 Street road, Newyork USA.'),
(2, 'Samantha Miller', 'sam23@mail.com', '45bff2a14658fc9b21c6e5e9bf75186b', '0913245879', 'My Sample Address'),
(3, 'Clairy Blake', 'cblake@mail.com', '4744ddea876b11dcb1d169fadf494418', '09654789123', 'Sample Address 101');

-- --------------------------------------------------------

--
-- Table structure for table `food_items`
--

CREATE TABLE `food_items` (
  `id` int(30) NOT NULL,
  `name` varchar(30) NOT NULL,
  `price` int(30) NOT NULL,
  `description` varchar(200) NOT NULL,
  `images` varchar(200) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'ENABLE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `food_items`
--

INSERT INTO `food_items` (`id`, `name`, `price`, `description`, `images`, `status`) VALUES
(1, 'Perro Sencillo', 7500, 'Consiste en una salchicha servida en el interior de un pan alargado, generalmente acompañada de diversos condimentos.', './imagenes/Perro Sencillo.jpeg', 'ENABLE'),
(2, 'Hamburguesa Sencilla', 5000, 'Pan ligero partido en dos que posee forma de óvalo o redondeada. Suele estar acompañada de aros de cebolla, hojas de lechuga, alguna rodaja de tomate, láminas de encurtidos y papas fritas.', './imagenes/Hamburguesa Sencilla.jpg', 'ENABLE'),
(3, 'Nachos', 10000, 'Consiste en freír trozos de tortilla de maíz cubiertos con un queso especial llamado "queso para nachos".', './imagenes/nachos.jpg', 'ENABLE'),
(4, 'Pizza', 14500, 'Especie de torta de harina amasada, encima de la cual se pone queso, tomate frito y otros ingredientes, y que se cuece en el horno.', './imagenes/Pizza.png', 'ENABLE'),
(5, 'Pollo Asado', 11500, 'Es un plato genérico elaborado con un pollo expuesto directamente al fuego', './imagenes/Pollo Asado.jpg', 'ENABLE'),
(6, 'Pollo a la parrilla', 13500, 'Carne tierna con vegetales', './imagenes/Pollo a la Parrilla.jpg', 'ENABLE'),
(7, 'Hamburguesa Especial', 11500, 'Hamburguesa con carne, queso, cebolla, tomate y salsas.', './imagenes/Hamburguesa.png', 'ENABLE'),
(8, 'Perro Especial', 13500, 'Una salchicha en un panecillo, acompañada de salsas mostaza y kétchup.', './imagenes/Perro Especial.jpeg', 'ENABLE'),
(9, 'Salchipa Mixta', 15000, 'Salchipapa con papa frita, salchicha, queso y salsas.', './imagenes/Salchipapa.jpg', 'ENABLE'),
(10, 'carne a la plancha', 18000, 'Carne a la plancha, papa frita, tomate, ensalada', './imagenes/Carne a la plancha.jpg', 'ENABLE'),
(11, 'Alitas BBQ', 11500, '6 presas de pollo, cilantro, platano y salsa BBQ', './imagenes/Alitas BBQ.jpg', 'ENABLE'),
(12, 'Pollo Frito', 14000, 'Acompañado de papa frita, arepa, platano, yuca y salsas.', './imagenes/Pollo Frito.jpg', 'ENABLE'),
(13, 'Cocacola', 2000, 'Cocacola Personalizada.', './imagenes/Cocacola.jpg', 'ENABLE'),
(14, 'Vino Morado', 15000, 'Bebida Refrescante de uva y alcohol etilico.', './imagenes/Vino.jpg', 'ENABLE'),
(15, 'Fanta', 3500, 'Fanta sabor a Cereza.', './imagenes/Fanta.jpg', 'ENABLE'),
(16, 'Jugo de Naranja', 5000, 'Jugo Natural de Naranja.', './imagenes/Jugo de naranja.jpg', 'ENABLE');


--
-- Table structure for table `food_orders`
--

CREATE TABLE `food_orders` (
  `id` int(30) NOT NULL,
  `item_id` int(30) NOT NULL,
  `name` varchar(30) NOT NULL,
  `price` int(30) NOT NULL,
  `quantity` int(30) NOT NULL,
  `order_date` date NOT NULL,
  `order_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `food_orders`
--

INSERT INTO `food_orders` (`id`, `item_id`, `name`, `price`, `quantity`, `order_date`, `order_id`) VALUES
(1, 3, 'Nachos', 105, 1, '2022-06-20', '944886993025460519'),
(2, 2, 'Fries', 50, 1, '2022-06-20', '944886993025460519');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `food_customer`
--
ALTER TABLE `food_customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_items`
--
ALTER TABLE `food_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `food_customer`
--
ALTER TABLE `food_customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `food_items`
--
ALTER TABLE `food_items`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `food_orders`
--
ALTER TABLE `food_orders`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD CONSTRAINT `item_id_fk` FOREIGN KEY (`item_id`) REFERENCES `food_items` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

