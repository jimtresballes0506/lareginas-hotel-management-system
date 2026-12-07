-- Run once on an existing regina_db created from the old dump.
-- Plain-text passwords keep working: each one is upgraded to a hash
-- the next time that user logs in (see login.php).
ALTER TABLE `tbl_users`
  MODIFY `password` varchar(255) NOT NULL,
  ADD COLUMN `role` varchar(20) NOT NULL DEFAULT 'client' AFTER `password`,
  ADD UNIQUE KEY `uniq_username` (`username`);

-- Then create your admin account from the project folder:
--   php tools/create_admin.php <username>
