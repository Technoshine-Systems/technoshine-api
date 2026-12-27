CREATE TABLE `api_request_stats` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `method` varchar(10) NOT NULL,
  `endpoint` varchar(190) NOT NULL,
  `hit_count` bigint(20) unsigned NOT NULL DEFAULT 1,
  `first_requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_request_stats_method_endpoint_unique` (`method`,`endpoint`),
  KEY `api_request_stats_endpoint_index` (`endpoint`),
  KEY `api_request_stats_hit_count_index` (`hit_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
