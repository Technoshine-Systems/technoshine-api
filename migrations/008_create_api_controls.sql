CREATE TABLE `api_controls` (
  `control_key` varchar(50) NOT NULL,
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`control_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `api_controls` (`control_key`, `is_blocked`) VALUES
  ('admin', 0),
  ('public', 0)
ON DUPLICATE KEY UPDATE `control_key` = `control_key`;
