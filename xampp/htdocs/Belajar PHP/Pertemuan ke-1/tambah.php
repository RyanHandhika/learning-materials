<?php
  
// function perkenalan_murid($nama_lengkap,$alamat,$jurusan,$kelas="X")
// {
//     echo "<p>";
//     echo "Halo, perkenalkan nama lengkap saya {$nama_lengkap}..<br>";
//     echo "Saya duduk di kelas {$kelas} jurusan {$jurusan}..<br>";
//     echo "Saya tinggal di {$alamat}..";
//     echo "</p>"; 
// }
// perkenalan_murid("Muhammad Saleh Solahudin","Bogor","Rekayasa Perangkar Lunak");
// perkenalan_murid("Karmila Sriwulan","Jakarta","Multimedia","XII");

// // membuat class laptop
// class laptop {
//    // membuat property untuk class laptop
//    public $pemilik = "Joko";
//    // membuat method untuk class laptop
//    public function hidupkan_laptop() {
//      return "Laptop Milik $this->pemilik Dihidupkan";
//    }
// }
// // membuat object dari class laptop (instansiasi)
// $laptop = new laptop();
// echo $laptop->hidupkan_laptop();

class mobil{
  public static $harga;
  public static function beli(){
    return "saya membeli mobil baru";
  }
}
mobil::$harga = '98.535.515';
echo mobil::beli();
echo "<br>";
echo "Harga mobilnya adalah Rp".mobil::$harga;
?>