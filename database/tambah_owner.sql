-- Jalankan SEKALI di phpMyAdmin (tab SQL) pada database `pangeran_gym`,
-- setelah pangeran_gym.sql diimpor.

-- 1) Tambah role owner
ALTER TABLE `users`
  MODIFY `role` ENUM('owner','admin','kasir','member') NOT NULL DEFAULT 'member';

-- 2) Buat akun owner pertama.
--    Ganti nilai password dengan hash bcrypt. Cara membuatnya (XAMPP, Windows):
--    C:\xampp\php\php.exe -r "echo password_hash('SandiOwnerKamu', PASSWORD_DEFAULT);"
INSERT INTO `users` (`nama`, `email`, `no_hp`, `password`, `role`)
VALUES ('Owner Pangeran Gym', 'owner@gmail.com', '081200000000', 'GANTI_DENGAN_HASH_BCRYPT', 'owner');
