-- Append new roles without changing the roles of existing users.
ALTER TABLE `users`
  MODIFY COLUMN `role` ENUM('admin','editor','superadmin','product_manager','product_encoder','viewer')
  NOT NULL DEFAULT 'admin';
