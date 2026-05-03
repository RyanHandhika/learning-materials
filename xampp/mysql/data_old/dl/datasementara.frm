TYPE=VIEW
query=select `dl`.`peminjams`.`user_id` AS `user_id`,`dl`.`peminjams`.`post_id` AS `post_id`,`dl`.`peminjams`.`tanggal_peminjam` AS `tanggal_peminjam`,`dl`.`peminjams`.`tanggal_pengembalian` AS `tanggal_pengembalian`,`dl`.`peminjams`.`status_peminjaman` AS `status_peminjaman` from `dl`.`peminjams`
md5=50209926a50641faefdc8eb57cb9be64
updatable=1
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001706752742140291
create-version=2
source=SELECT user_id, post_id, tanggal_peminjam, tanggal_pengembalian, status_peminjaman\nFROM peminjams
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_unicode_ci
view_body_utf8=select `dl`.`peminjams`.`user_id` AS `user_id`,`dl`.`peminjams`.`post_id` AS `post_id`,`dl`.`peminjams`.`tanggal_peminjam` AS `tanggal_peminjam`,`dl`.`peminjams`.`tanggal_pengembalian` AS `tanggal_pengembalian`,`dl`.`peminjams`.`status_peminjaman` AS `status_peminjaman` from `dl`.`peminjams`
mariadb-version=100427
