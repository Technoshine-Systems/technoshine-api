ALTER TABLE `users`
  ADD COLUMN `name` varchar(120) DEFAULT NULL AFTER `email`;

-- Itakda ang tunay na pangalan ng superadmin para lumabas sa welcome message.
-- Palitan ang 'Your Real Name' at patakbuhin nang isang beses sa phpMyAdmin:
-- UPDATE `users` SET `name` = 'Your Real Name' WHERE `role` = 'superadmin';
