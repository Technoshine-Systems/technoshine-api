-- Synthetic OJT sample database. Import into a new, empty technosh_data_ojt_sample database.
-- Demo accounts: ojt-admin@example.test (admin) and ojt-editor@example.test (editor)
-- Demo password for both accounts: OjtDemo123! (change before any public deployment)

SET NAMES utf8mb4;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) NOT NULL,
  `name` varchar(120) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','editor','superadmin') NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `content_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `section_key` varchar(120) NOT NULL,
  `title` varchar(190) NOT NULL,
  `body_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`body_json`)),
  `body_text` mediumtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `content_sections_section_key_unique` (`section_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` varchar(30) NOT NULL,
  `name` varchar(190) NOT NULL,
  `position` varchar(190) NOT NULL,
  `department` varchar(120) NOT NULL DEFAULT '',
  `org_group` enum('board','leadership','dept','staff') NOT NULL DEFAULT 'staff',
  `reports_to_employee_id` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `emergency_contact_name` varchar(190) DEFAULT NULL,
  `emergency_contact_number` varchar(50) DEFAULT NULL,
  `photo_url` varchar(500) DEFAULT NULL,
  `signature_url` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_employee_id_unique` (`employee_id`),
  KEY `employees_department_index` (`department`),
  KEY `employees_reports_to_employee_id_index` (`reports_to_employee_id`),
  CONSTRAINT `employees_reports_to_employee_id_foreign`
    FOREIGN KEY (`reports_to_employee_id`) REFERENCES `employees` (`employee_id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `gallery_images` (
  `id` varchar(80) NOT NULL,
  `title` varchar(190) NOT NULL,
  `location` varchar(190) NOT NULL DEFAULT '',
  `image_url` varchar(500) NOT NULL,
  `alt_text` varchar(255) NOT NULL DEFAULT '',
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_hero` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `gallery_images_sort_order_index` (`sort_order`),
  KEY `gallery_images_is_published_index` (`is_published`),
  KEY `gallery_images_is_featured_index` (`is_featured`),
  KEY `gallery_images_is_hero_index` (`is_hero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(190) NOT NULL,
  `title` varchar(190) NOT NULL,
  `summary` text NOT NULL,
  `hero_image_url` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_pages_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_slug` varchar(190) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `alt_text` varchar(255) NOT NULL DEFAULT '',
  `caption` varchar(190) NOT NULL DEFAULT '',
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_images_service_slug_sort_order_unique` (`service_slug`,`sort_order`),
  KEY `service_images_service_slug_index` (`service_slug`),
  CONSTRAINT `service_images_service_slug_foreign`
    FOREIGN KEY (`service_slug`) REFERENCES `service_pages` (`slug`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `token_hash` char(64) NOT NULL,
  `remember_me` tinyint(1) NOT NULL DEFAULT 0,
  `expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sessions_token_hash_unique` (`token_hash`),
  KEY `sessions_user_id_index` (`user_id`),
  CONSTRAINT `sessions_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `social_reels` (
  `id` varchar(80) NOT NULL,
  `title` varchar(190) NOT NULL,
  `href` varchar(500) NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `social_reels_sort_order_index` (`sort_order`),
  KEY `social_reels_is_published_index` (`is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `visitor_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `visitor_id` varchar(80) NOT NULL,
  `visit_id` varchar(80) NOT NULL,
  `event_type` enum('page_view','heartbeat') NOT NULL DEFAULT 'page_view',
  `path` varchar(500) NOT NULL DEFAULT '/',
  `device_type` enum('desktop','mobile','tablet','unknown') NOT NULL DEFAULT 'unknown',
  `user_agent_hash` char(64) DEFAULT NULL,
  `occurred_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `visitor_events_occurred_at_index` (`occurred_at`),
  KEY `visitor_events_visit_id_index` (`visit_id`),
  KEY `visitor_events_event_type_index` (`event_type`),
  KEY `visitor_events_device_type_index` (`device_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `visitor_sessions` (
  `visitor_id` varchar(80) NOT NULL,
  `last_path` varchar(500) NOT NULL DEFAULT '/',
  `user_agent_hash` char(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`visitor_id`),
  KEY `visitor_sessions_last_seen_index` (`last_seen_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `action` enum('created','updated','deleted') NOT NULL,
  `resource` varchar(80) NOT NULL,
  `resource_id` varchar(191) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_index` (`user_id`),
  KEY `audit_logs_resource_index` (`resource`,`resource_id`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE `api_controls` (
  `control_key` varchar(50) NOT NULL,
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `message` varchar(500) NOT NULL DEFAULT '',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`control_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`email`, `name`, `password_hash`, `role`) VALUES
  ('ojt-admin@example.test', 'OJT Admin', '$2y$10$Vr1RqiC8k3pu/8LQIjS7Suu7Gxqn7EgrTdq4VOhCltk6eU05WZnWm', 'admin'),
  ('ojt-editor@example.test', 'OJT Editor', '$2y$10$Vr1RqiC8k3pu/8LQIjS7Suu7Gxqn7EgrTdq4VOhCltk6eU05WZnWm', 'editor');

INSERT INTO `content_sections` (`section_key`, `title`, `body_json`, `body_text`) VALUES
  ('ojt-home-hero', 'OJT Sample Home Hero', '{"headline":"Synthetic OJT sample","button_label":"Learn more"}', 'Sample content for local testing only.'),
  ('ojt-about', 'OJT Sample About', '{"summary":"This is fictional demo content."}', 'This is fictional demo content.');

INSERT INTO `employees`
  (`employee_id`, `name`, `position`, `department`, `org_group`, `photo_url`, `status`)
VALUES
  ('OJT-001', 'Sample Manager', 'Demo Administrator', 'Operations', 'leadership', 'uploads/employees/demo-manager.png', 'active');

INSERT INTO `employees`
  (`employee_id`, `name`, `position`, `department`, `org_group`, `reports_to_employee_id`, `photo_url`, `status`)
VALUES
  ('OJT-002', 'Sample Employee', 'Demo Staff', 'Operations', 'staff', 'OJT-001', 'uploads/employees/demo-employee.png', 'active');

INSERT INTO `gallery_images`
  (`id`, `title`, `location`, `image_url`, `alt_text`, `sort_order`, `is_featured`, `is_hero`, `is_published`)
VALUES
  ('ojt-gallery-1', 'OJT Sample Gallery', 'Demo Project', 'uploads/gallery/demo-gallery.jpg', 'Synthetic OJT sample image', 1, 1, 0, 1);

INSERT INTO `service_pages` (`slug`, `title`, `summary`, `hero_image_url`)
VALUES ('ojt-demo-service', 'OJT Demo Service', 'Synthetic service page for practice.', 'uploads/services/demo-service.jpg');

INSERT INTO `service_images` (`service_slug`, `image_url`, `alt_text`, `caption`, `sort_order`)
VALUES ('ojt-demo-service', 'uploads/services/demo-service-detail.jpg', 'Synthetic demo service', 'OJT sample image', 1);

INSERT INTO `social_reels` (`id`, `title`, `href`, `sort_order`, `is_published`)
VALUES ('ojt-reel-1', 'OJT Demo Reel', 'https://example.test/demo-reel', 1, 1);

INSERT INTO `visitor_sessions` (`visitor_id`, `last_path`, `user_agent_hash`)
VALUES ('ojt-visitor-1', '/', SHA2('synthetic OJT browser', 256));

INSERT INTO `visitor_events` (`visitor_id`, `visit_id`, `event_type`, `path`, `device_type`, `user_agent_hash`)
VALUES
  ('ojt-visitor-1', 'ojt-visit-1', 'page_view', '/', 'desktop', SHA2('synthetic OJT browser', 256)),
  ('ojt-visitor-1', 'ojt-visit-1', 'page_view', '/services/ojt-demo-service', 'desktop', SHA2('synthetic OJT browser', 256));

INSERT INTO `audit_logs` (`user_id`, `action`, `resource`, `resource_id`) VALUES
  (1, 'deleted', 'employees', 'OJT-003'),
  (2, 'created', 'gallery-images', 'ojt-gallery-1');

INSERT INTO `api_request_stats` (`method`, `endpoint`, `hit_count`) VALUES
  ('GET', '/api/public/gallery-images', 42),
  ('GET', '/api/services', 17),
  ('GET', '/api/users', 9);

INSERT INTO `api_request_logs` (`method`, `endpoint`, `path`, `status_code`, `error_message`) VALUES
  ('GET', '/api/public/gallery-images', '/api/public/gallery-images', 200, NULL),
  ('GET', '/api/users', '/api/users', 401, 'Unauthorized. Bearer token is required.'),
  ('GET', '/api/services', '/api/services/not-found', 404, 'Service not found.');

INSERT INTO `api_controls` (`control_key`, `is_blocked`, `message`) VALUES
  ('admin', 0, ''),
  ('admin:login', 0, ''),
  ('admin:dashboard', 0, ''),
  ('admin:services', 0, ''),
  ('admin:content-sections', 0, ''),
  ('admin:employees', 0, ''),
  ('admin:gallery-images', 0, ''),
  ('admin:service-images', 0, ''),
  ('admin:social-reels', 0, ''),
  ('admin:visitor-events', 0, ''),
  ('admin:visitor-sessions', 0, ''),
  ('admin:users', 0, ''),
  ('admin:audit-logs', 0, ''),
  ('admin:api-logs', 0, ''),
  ('public', 0, ''),
  ('public:services', 0, ''),
  ('public:service-images', 0, ''),
  ('public:gallery-images', 0, ''),
  ('public:social-reels', 0, ''),
  ('public:employees', 0, '');
