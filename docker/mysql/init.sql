SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `logins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'operator',
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `client` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `company` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `inn` text,
  `kpp` text,
  `ogrn` text,
  `comment` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `clients_company` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `inn` text,
  `kpp` text,
  `ogrn` text,
  `comment` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `client` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kontragent` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `company_address` text,
  `bank` text,
  `swift_code` text,
  `bank_address` text,
  `nomer_cheta` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `deal` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `date_create` varchar(255) DEFAULT NULL,
  `summa` text,
  `komissia` text,
  `clients_company` int(11) DEFAULT NULL,
  `company` int(11) DEFAULT NULL,
  `kontragent` int(11) DEFAULT NULL,
  `client` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `dogovor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `number` varchar(255) NOT NULL,
  `date1` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `path` text,
  `type` varchar(50) DEFAULT NULL,
  `deal` int(11) DEFAULT NULL,
  `company` int(11) DEFAULT NULL,
  `kontragent` int(11) DEFAULT NULL,
  `clients_company` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_date` date DEFAULT NULL,
  `deal` int(11) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `summa` text,
  `komissia` text,
  `currency` varchar(50) DEFAULT NULL,
  `course` varchar(50) DEFAULT NULL,
  `commentari` text,
  `company` int(11) DEFAULT NULL,
  `kontragent` int(11) DEFAULT NULL,
  `client` int(11) DEFAULT NULL,
  `clients_company` int(11) DEFAULT NULL,
  `osnovanie_platezha` varchar(255) DEFAULT NULL,
  `dogovor` int(11) DEFAULT NULL,
  `k_vydache` varchar(255) DEFAULT NULL,
  `data_vydachi` varchar(255) DEFAULT NULL,
  `vydano` int(1) DEFAULT 0,
  `komissii_rub` varchar(255) DEFAULT NULL,
  `zakryvayushchie_sdelany` int(1) DEFAULT 0,
  `zakryvayushchie_otpravleny` int(1) DEFAULT 0,
  `nomer_kontrakta` varchar(255) DEFAULT NULL,
  `otpravleno` int(1) DEFAULT 0,
  `otmecheno` int(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- admin / admin  (password = md5('admin'))
INSERT INTO `logins` (`login`, `password`, `role`) VALUES
('admin', '21232f297a57a5a743894a0e4a801fc3', 'admin')
ON DUPLICATE KEY UPDATE `password` = VALUES(`password`), `role` = VALUES(`role`);

SET FOREIGN_KEY_CHECKS = 1;
