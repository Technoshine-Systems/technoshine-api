ALTER TABLE `api_controls`
  ADD COLUMN `message` varchar(500) NOT NULL DEFAULT '' AFTER `is_blocked`;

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
  ('public:employees', 0, '')
ON DUPLICATE KEY UPDATE `control_key` = `control_key`;
