let tanya = true;
while(tanya === true){
    // Menangkap pilihan player
    let player = prompt("Silahkan kamu pilih antara gajah, semut, dan orang");

    // Menangkap pilihan komputer
    // Membangkitkan bilangan random
    let computer = Math.random();

    if(computer < 0.34){
        computer = "gajah";
    } else if(computer >= 0.34 && computer < 0.67){
        computer = "orang";
    } else {
        computer = "semut";
    };

    let hasil = "";
    // Menentukan rules
    if(player === computer){
        hasil = "SERI!";
    } else if(player === "gajah"){
        if(computer === "orang"){
            hasil = "MENANG!!!";
        } else {
            hasil = "KALAH!";
        };
        hasil = (computer === "orang") ? "MENANG!!!" : "KALAH!"; 
    } else if(player === "orang"){
        hasil = (computer === "semut") ? "MENANG!!!" : "KALAH!";
    } else if(player === "semut"){
        hasil = (computer === "orang") ? "KALAH!" : "MENANG!!!";
    } else{
        hasil = "meilih pilihan yang salah";
    };

    // Menampilkan hasil
    alert(`Kamu memilih ${player} dan komputer memilih ${computer},\nmaka hasilnya : kamu ${hasil}`);

    tanya = confirm("Apakah kamu ingin bermain lagi???");
};

alert("Terimakasih sudah mau bermain suit jawa ini 😊");