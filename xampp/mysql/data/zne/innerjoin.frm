TYPE=VIEW
query=select `zne`.`tb_transaksi`.`dibayar` AS `dibayar`,`zne`.`tb_member`.`nama` AS `nama`,`zne`.`tb_user`.`role` AS `role`,`zne`.`tb_outlet`.`alamat` AS `alamat` from (((`zne`.`tb_transaksi` join `zne`.`tb_member` on(`zne`.`tb_transaksi`.`id_member` = `zne`.`tb_member`.`id`)) join `zne`.`tb_user` on(`zne`.`tb_transaksi`.`id_user` = `zne`.`tb_user`.`id`)) join `zne`.`tb_outlet` on(`zne`.`tb_transaksi`.`id_outlet` = `zne`.`tb_outlet`.`id`))
md5=3ad470b9f8857aa55cb418211c46feb5
updatable=1
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001693444654876751
create-version=2
source=SELECT tb_transaksi.dibayar, tb_member.nama, tb_user.role, tb_outlet.alamat\nFROM tb_transaksi\nINNER JOIN tb_member ON tb_transaksi.id_member = tb_member.id\nINNER JOIN tb_user ON tb_transaksi.id_user = tb_user.id\nINNER JOIN tb_outlet ON tb_transaksi.id_outlet = tb_outlet.id
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_unicode_ci
view_body_utf8=select `zne`.`tb_transaksi`.`dibayar` AS `dibayar`,`zne`.`tb_member`.`nama` AS `nama`,`zne`.`tb_user`.`role` AS `role`,`zne`.`tb_outlet`.`alamat` AS `alamat` from (((`zne`.`tb_transaksi` join `zne`.`tb_member` on(`zne`.`tb_transaksi`.`id_member` = `zne`.`tb_member`.`id`)) join `zne`.`tb_user` on(`zne`.`tb_transaksi`.`id_user` = `zne`.`tb_user`.`id`)) join `zne`.`tb_outlet` on(`zne`.`tb_transaksi`.`id_outlet` = `zne`.`tb_outlet`.`id`))
mariadb-version=100427
