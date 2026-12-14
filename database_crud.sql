CREATE TABLE IF NOT EXISTS `article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `article` (`judul`, `isi`, `gambar`, `tanggal`, `username`)
SELECT 'Artikel Pertama', 'Ini adalah contoh isi artikel untuk menguji fitur Read Data.', '', NOW(), 'admin'
WHERE NOT EXISTS (SELECT 1 FROM `article` LIMIT 1);
