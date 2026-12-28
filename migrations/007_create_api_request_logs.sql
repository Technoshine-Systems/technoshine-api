CREATE TABLE `api_request_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `method` varchar(10) NOT NULL,
  `endpoint` varchar(190) NOT NULL,
  `path` varchar(255) NOT NULL,
  `status_code` smallint(5) unsigned NOT NULL,
  `error_message` varchar(500) DEFAULT NULL,
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `api_request_logs_requested_at_index` (`requested_at`),
  KEY `api_request_logs_status_code_index` (`status_code`),
  KEY `api_request_logs_endpoint_index` (`endpoint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
