TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER update_nama_user\n    BEFORE UPDATE \n    ON tb_user\n    FOR EACH ROW \nBEGIN\n    INSERT INTO log_user\n    set id = OLD.id,\n    nama_lama=old.nama,\n    nama_baru=new.nama,\n    waktu = NOW(); \nEND' 'CREATE DEFINER=`root`@`localhost` TRIGGER update_nama \n    BEFORE UPDATE \n    ON tb_user\n    FOR EACH ROW \nBEGIN\n    INSERT INTO log_user\n    set id = OLD.id,\n    nama_lama=old.nama,\n    nama_baru=new.nama,\n    waktu_pengubahan = NOW(); \nEND'
sql_modes=1098907648 1098907648
definers='root@localhost' 'root@localhost'
client_cs_names='utf8mb4' 'utf8mb4'
connection_cl_names='utf8mb4_unicode_ci' 'utf8mb4_unicode_ci'
db_cl_names='utf8mb4_general_ci' 'utf8mb4_general_ci'
created=1692585024354318 1692585495232310
