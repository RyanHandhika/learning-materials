<?php

$conn = mysqli_connect('localhost','root','','pengaduan_masyarakat');
$data = $conn->query("SELECT * FROM masyarakat");
if(!$conn){
    echo 'KONEKSI GAGAL';
}

class masyarakat{
    public $nik;
    public $nama;
    public $username;
    public $password;
    public $telp;

    function __construct($nik,$nama,$username,$password,$telp)
    {
        $this->nik = $nik;
        $this->nama = $nama;
        $this->username = $username;
        $this->password = $password;
        $this->telp = $telp;
    }

    function tambah_masyarakat(){
        global $conn;
        $conn->query("INSERT INTO masyarakat VALUES('$this->nik','$this->nama','$this->username','$this->password','$this->telp')");
    }

    function hapus_masyarakat(){
        global $conn;
        $conn->query("DELETE FROM masyarakat WHERE nik='$this->nik'");
    }

    function update_masyarakat($nama, $username, $password, $telp){
        global $conn;
        $conn->query("UPDATE `masyarakat` SET `nik`='$this->nik',`nama`='$this->nama',`username`='$this->username',`password`='$this->password',`telp`='$this->telp' WHERE nik=$this->nik");
    }

}

$masyarakat1 = new masyarakat('1234567890112233','Zaky Prayoga','Agoy','12345','098872334567');
// $masyarakat1->update_masyarakat('1234567890112233','','','');
// $masyarakat1->hapus_masyarakat('1234567890112233');
// $masyarakat1->tambah_masyarakat();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>
    <h1>Data Masyarakat</h1>
    <a href="tambah.php"><button>Tambah Masyarakat</button></a>
    <br><br>
    <table border="1" cellpadding="5px" cellspacing="0">
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>NAMA</th>
            <th>USERNAME</th>
            <th>PASSWORD</th>
            <th>TELEPON</th>
        </tr>
        <?php 
        $i = 1;
        foreach($data as $d) : 
        ?>
        <tr>
            <td><?= $i ?></td>
            <td><?= $d['nik'] ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['username'] ?></td>
            <td><?= $d['password'] ?></td>
            <td><?= $d['telp'] ?></td>
        </tr>
        <?php 
        $i++; 
        endforeach; 
        ?>
    </table>
</body>
</html>