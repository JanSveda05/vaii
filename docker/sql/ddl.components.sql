CREATE TABLE `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE
) DEFAULT CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE `components` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `categoryId` INT NULL,
    `price` DECIMAL(10, 2) UNSIGNED NOT NULL,
    `manufacturer` VARCHAR(100) NOT NULL,
    `powerW` INT UNSIGNED DEFAULT 0,
    `image` VARCHAR(255) DEFAULT NULL,
    CONSTRAINT `fk_component_category` FOREIGN KEY (`categoryId`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) DEFAULT CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'user'
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `builds` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `userId` INT NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `priceTotal` DECIMAL(10, 2) UNSIGNED NOT NULL DEFAULT 0.00,
    `createdAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_build_user` FOREIGN KEY (`userId`) REFERENCES `users`(`id`) ON DELETE CASCADE
) DEFAULT CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE `build_components` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `buildId` INT NOT NULL,
    `componentId` INT NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    UNIQUE KEY `uq_build_component` (`buildId`, `componentId`),
    CONSTRAINT `fk_bc_build` FOREIGN KEY (`buildId`) REFERENCES `builds`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bc_component` FOREIGN KEY (`componentId`) REFERENCES `components`(`id`) ON DELETE CASCADE
) DEFAULT CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci;


INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES (
  'Admin',
  'admin@pc.local',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'admin'
), (
  'User',
  'user@pc.local',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'user'
);


INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
    (1, 'Procesory', 'procesory'),
    (2, 'Základné dosky', 'zakladne-dosky'),
    (3, 'Grafické karty', 'graficke-karty'),
    (4, 'RAM', 'ram');


INSERT INTO `components` (`name`, `categoryId`, `price`, `manufacturer`, `powerW`, `image`) VALUES
    ('AMD Ryzen 9 9900X', 1, 373.90, 'AMD', 120, 'cpu.png'),
    ('ASROCK B650I LIGHTNING WIFI', 2, 154.90, 'ASROCK', 50, 'motherboard.png'),
    ('SAPPHIRE PURE AMD Radeon RX 9060 XT GAMING OC 16G', 3, 712.90, 'SAPPHIRE', 260, 'gpu.png'),
    ('Patriot Viper Venom 64 GB KIT DDR5 6000 MHz CL30', 4, 1290.90, 'Patriot', 30, 'memory.png');


INSERT INTO `builds` (`id`, `userId`, `name`, `priceTotal`) VALUES
    (1, 2, 'Dream PC 2027', 2532.60);

INSERT INTO `build_components` (`buildId`, `componentId`, `quantity`) VALUES
    (1, 1, 1),
    (1, 2, 1),
    (1, 3, 1),
    (1, 4, 1);