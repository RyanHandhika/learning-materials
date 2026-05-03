// Perulangan menggunakan for

// for(i = 1; i <= 10; i++) {
//     console.log('Hello World');
// }

// Operator Objek

// const car = {
//     color: 'red',
//     "tgl lahir": "19-01-2006"
// }
// car["tempat lahir"] = 'jakarta'
// delete car["tempat lahir"]
// console.log(car)

// Operator Array

// let days = ["Senin","Selasa","Rabu"];
// console.log(days);
// days[3] = "kamis";
// console.log(days);
// days.push("jum'at")
// console.log(days)


// let pekan = ["Sabtu","Minggu"]

// Operator Spread

// let minggu1 = [...hari,...pekan]
// console.log(minggu1)

// Operator Map

// const myMap = new Map([
//     ['1', 'a String key'],
//     [1, 'a number key'],
//     [true, true]
// ]);
// const oneKey = myMap.delete(1)
// console.log(oneKey)

// Operator Set

// const numberSet = new Set([1, 4, 6, 4, 1]);
// numberSet.add(5);
// numberSet.add(10);
// numberSet.add(6);

// console.log(numberSet);

// weakmap dan weakset

// const evenNumber = [];

// for (let i = 1; i <= 100; i++) {
//   if (i % 2 === 0) {
//     evenNumber.push(i);
//   }
// }
// console.log(evenNumber)

// const currency = new Map([
//   ["USD", 14000],
//   ["JPY", 131],
//   ["SGD", 11000],
//   ["MYR", 3500]
// ]);

// const priceInJPY = 5000;

// let priceInIDR = priceInJPY * currency.get("JPY")

// console.log(priceInIDR)

// const phoneticAlphabet = ["Alpha", "Bravo", "Delta"];
// phoneticAlphabet.splice(2,1,"Ryan");
// console.log(phoneticAlphabet);

// let days = [1,"dua",true];
// console.log(typeof(days))

// let penampung = [];
// for(let angka = 1; angka <= 50; angka++){
//     if(angka%2==0){
//         penampung.push(angka);
//     }
// }
// console.log(penampung)

// projek sederhana 1
// let modal = 1000000;
// let pendapatan = "10000000";
// let donasi = 50000000;
// let untung = pendapatan - modal;
// let untungTambahDonasi = Number(pendapatan) + donasi;

// console.log(untung);
// console.log(untungTambahDonasi);

// const nama = ["Dika","Rehan","Alifi"];

// for(let i = 0;i<nama.length;i++){
//     console.log(nama[i]);
// }

// App kalkulator
// const hadiah = 100;
// const gagal = 20;
// const totalHadiah = 0;
// for(let i = 10; i>0; i--){
//     gagal += 20;
//     totalHadiah = i * hadiah - gagal;
// }
// console.log(totalHadiah);

// Perulangan menggunakan while

// let ulang = true;

// while(ulang){
//     console.log("Semangat ya belajarnya sayang");
//     ulang = confirm("Apakah ingin disemangatin lagi?");
// }

// let nilaiAwal = 1;
// while(nilaiAwal <= 10){
//     console.log(`Hello World ${nilaiAwal}`);
//     nilaiAwal++;
// }

// Membuat berbagai macam bentuk bangun datar menggunakan perulangan dan pengkondisian
// let s = "";
// for(let a = 10; a >= 1; a--){
//     for(let i = 1; i <= a; i++){
//             s += "*";
//         }
//         s += "\n";
// };
// console.log(s);

// class car{
//     constructor(brand,color,maxSpeed){
//         this.brand = brand;
//         this.color = color;
//         this.maxSpeed = maxSpeed;
//     }
// }

// const car1 = new car("BMW","white","200");
// console.log(car1);


// class Animal {
//     constructor(name, age, isMammal) {
//       this.name = name;
//       this.age = age;
//       this.isMammal = isMammal;
//     }
//   }
  
//   class Rabbit extends Animal {
//     constructor(name, age) {
//       super(name, age, true);
//     }
  
//     eat() {
//       return `${this.name} sedang makan!`;
//     }
//   }
  
//   class Eagle extends Animal {
//     constructor(name, age) {
//       super(name, age, false);
//     }
  
//     fly() {
//       return `${this.name} sedang terbang!`;
//     }
//   }
  
//   const myRabbit = new Rabbit("Labi", 2);
  
//   const myEagle = new Eagle("Elo", 4);

//   console.log(myRabbit);

// membuat class menggunakan syntax class
// class personal{
//   constructor(firstName,lastName,age,address){
//     this.firstName = firstName;
//     this.lastName = lastName;
//     this.age = age;
//     this.address = address;
//   }

//   smile(){
//     console.log(`Hello everyone my name is ${this.firstName} ${this.lastName}, i am ${this.age} years old`);
//   }

//   alived(){
//     console.log(`I live in ${this.address}`);
//   }
// };

// const personal1 = new personal('Ryan','Handhika','17','Pondok cikampek');
// console.log(personal1);
// personal1.smile();

// // membuat class menggunakan syntax constructor function

// function car(brand,color,maxSpeed) {
//   this.brand = brand;
//   this.color = color;
//   this.maxSpeed = maxSpeed;
// }

// car.prototype.drive = function(){
//   console.log(`${this.brand} ${this.color} sedang berjalan dengan maksimal kecepatan ${this.maxSpeed}`)
// }

// const car1 = new car('Avanza','White','250km/jam')
// console.log(car1)

// global scope / window scope
// let a = 2; // variabel global: variabel yang bisa dipanggil di dalam atau di luar function
// function tes() {
//   let a = 1; // variabel local: variabel yang hanya bisa dipanggil di dalam function saja
//   console.log(a);
// }; 
// tes();

// Rekusris adalah sebuah function yang menjalankan sebuah perulangan seperti looping
// base case adalah cara memberhentikan perulangan yang dilakukan oleh function rekursif
// konsep rekursif juga bisa mempermudah kita untuk mengerjakan faktorial dalam pelajaran matematika
// konsep tampilAngka(n) {
//   if(n === 0){ // if di samping adalah sebuah base case yang digunakan untuk memberhentikan sebuah perulangan dari konsep rekursif
//     return;
//   };
//   console.log(n);
//   return tampilAngka(n-1);
// };
// tampilAngka(10);

// contoh mengerjakan faktorial menggunakan konsep rekursif
// function faktorial(n) {
//   if(n === 0) return 1;
//   return n * faktorial(n-1);
// };
// console.log(faktorial(5));

// perbedaan antara penulisan function declaration dengan function expression
// function declaration
// function functionName(name) {
//   alert(`Hello ${name}`);
// };
// function expression biasanya disimpan kedalam sebuah variabel
// let functionName = function(name) {
//   alert(`Hello ${name}`);
// };

// paradigma functional programming

// pengulangan menggunakan for untuk mengulang isi dari array
// method .lenght pada array berfungsi untuk menghitung isi/value yang ada di dalam array
// let arr = ['Ryan','Zaldi','Ari'];
// for(let i = 0; i < arr.length; i++){
//     console.log('Siswa ke-' + i + ' : ' + arr[i]);
// }

// method splice dan slice pada array
// splice digunakan untuk menambahkan value baru kedalam array dengan posisi yang di tentukan
// splice(index awal, mau dihapus berapa, elemenBaru1, elemenBaru2, ...)
// let array = [1,2,3,4,5,6,7,8,9];
// array.splice(3, 6, 'Ryan');
// console.log(array.join(' - '));

// slice digunakan untuk memotong array yang ingin ditampilkan
// slice(awal, akhir)
// let array = [1,2,3,4,5,6,7,8,9];
// let array2 = array.slice(3, 8);
// console.log(array2.join(' - '));

// foreach
// foreach itu tidak bisa mengembalikan sebuah nilai, seperti menggunakan kerword return
// let angka = [1,2,3,4,5,6,7,8];
// for(let i = 0; i < angka.length; i++){
//         console.log(angka[i]);
// };
// angka.forEach(function(e) {
//             console.log(e);
// });

// map
// map bisa mengembalikan nilai, salah satunya menggunakan keyword return
// let angka = [1,2,3,4,5,6,7,8];
// let angka2 = angka.forEach(function(e){
//     return e * 2;
// });
// console.log(angka2.join(' - '));

// sort
// berfungsi untuk mengurutkan nilai/value dalam array dari yang terkecil sampai yang terbesar
// let array = [1,5,10,4,3,20,6,7,8,9];
// console.log(array.join(' - ')); // sebelum diurutkan
// array.sort(function(a,b){
//     return a-b; // digunakan untuk mengurutkan value yang bernilai 2 digit
// });
// console.log(array.join(' - ')); // sesudah diurutkan

// method filter dan find
// digunakan untuk mencari sebuah nilai/value pada array

// filter 
// filter biasanya digunakan untuk mengembalikan sebuah nilai dari array yang jumlahnya lebih dari satu nilai/value
// let array = [1,5,10,4,3,20,6,7,8,9];
// let filter = array.filter(function(x) {
//     return x > 5;
// });
// console.log(filter.join(' - '));

// find
// find biasanya digunakan untuk mencari sebuah nilai dalam array dan hanya mengambil satu nilai saja
// let array = [1,5,10,4,3,20,6,7,8,9];
// let find = array.find(function(x) {
//     return x == 5;
// });
// console.log(find);