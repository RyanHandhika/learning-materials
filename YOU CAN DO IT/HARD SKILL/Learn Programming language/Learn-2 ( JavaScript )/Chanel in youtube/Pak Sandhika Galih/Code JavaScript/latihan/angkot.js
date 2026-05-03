// let jumlahAngkot = 10;
// let angkotBeroperasi = 6;
// let angkotYangLembur = 8;
// let noAngkot = 1;
// for(noAngkot; noAngkot<=jumlahAngkot; noAngkot++){
//     if(noAngkot <= angkotBeroperasi && noAngkot != 5){
//         console.log(`Angkot No. ${noAngkot} beroperasi dengan baik.`);
//     } else if(noAngkot == 5 || noAngkot == angkotYangLembur || noAngkot == jumlahAngkot){
//         console.log(`Angkot No. ${noAngkot} sedang lembur`);
//     } else {
//         console.log(`Angkot No. ${noAngkot} sedang tidak beroperasi`);
//     };
// };

// while(noAngkot <= angkotBeroperasi){
//     console.log(`Angkot No. ${noAngkot} beroperasi dengan baik.`);
// noAngkot++;
// };
// for(noAngko = angkotBeroperasi + 1; noAngkot <= jumlahAngkot; noAngkot++){
//     console.log(`Angkot No. ${noAngkot} sedang tidak beroperasi.`)
// }; 

// let angka = prompt('Masukan Angka :');
// if(angka % 2 == 0 ){
//     alert(`${angka} adalah bilangan genap`);
// } else if(angka % 2 == 1){
//     alert(`${angka} adalah bilangan ganjil`);
// } else {
//     alert("Yang anda masukan bukan angka, silahkan masukan angka yang benar!!!");
// };

// let latihan = ""
// for(let i = 0; i < 10; i++){
//     latihan += "*";
//     latihan += "\n";
// };
// console.log(latihan);

// function greeting() {
//     console.log("Hello everyone, good morning");
// };
// greeting();

// let latihan = (nama,jam) => {
//     console.log(`Tidur ${nama} udah jam ${jam}. tidur buru`);
// };
// latihan("Sayang","21.30");

/**
 * TODO:
 * 1. Buatlah fungsi bernama minimal dengan ketentuan berikut:
 *    - Menerima dua buah argumen number, a dan b.
 *    - Mengembalikan nilai terkecil antara a atau b.
 *    - Bila nilai keduanya sama, maka kembalikan dengan nilai a
 *
 *    contoh:
 *    minimal(1, 4) // output: 1
 *    minimal(3, 2) // output: 2
 *    minimal(3, 3) // output: 3
 *
 * 2. Buatlah sebuah function bernama findIndex yang menerima dua parameter, yaitu array dan number.
 *    Fungsi tersebut harus mengembalikan index dari angka yang sesuai pada array tersebut.
 *    Jika angka tidak ditemukan, maka kembalikan nilai -1.
 *
 *    contoh:
 *    findIndex([1, 2, 3, 4, 5], 3) // output: 2
 *    findIndex([1, 2, 3, 4, 5], 6) // output: -1
 *    findIndex([1, 2, 3, 4, 5], 5) // output: 4
 */

// Tulis kode di bawah ini
// function minimal(a,b){
// 	if(a<b){
//     	return a;
//     } else if(a>b){
//     	return b;
//     } else{
//     	return a;;
//     };
// };

// function findIndex(arr,num){
// 	for(let i = 0; i < arr.length; i++){
//     	if(arr[i] === num){
//         	return i;
//         };
//     };
//   return -1;
// };