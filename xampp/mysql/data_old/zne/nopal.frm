TYPE=VIEW
query=select `zne`.`tb_transaksi`.`biaya_tambahan` AS `biaya_tambahan`,`zne`.`tb_member`.`jenis_kelamin` AS `jenis_kelamin` from (`zne`.`tb_transaksi` join `zne`.`tb_member` on(`zne`.`tb_transaksi`.`id_member` = `zne`.`tb_member`.`id`))
md5=2859d7d07d0ef077e589f10dcdefc0c4
updatable=1
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001693445951959686
create-version=2
source=SELECT tb_transaksi.biaya_tambahan, tb_member.jenis_kelamin\nFROM tb_transaksi\nINNER JOIN tb_member ON tb_transaksi.id_member = tb_member.id
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_unicode_ci
view_body_utf8=select `zne`.`tb_transaksi`.`biaya_tambahan` AS `biaya_tambahan`,`zne`.`tb_member`.`jenis_kelamin` AS `jenis_kelamin` from (`zne`.`tb_transaksi` join `zne`.`tb_member` on(`zne`.`tb_transaksi`.`id_member` = `zne`.`tb_member`.`id`))
mariadb-version=100427
