// // Creating object use type Object Literal

// let jkt_48_member1 = {
//     name: 'Adel',
//     gender: 'Wanita',
//     age: 17,
//     hobi: {
//         olahraga: ['Biliar','Voli','Bulutangkis'],
//         lukis: ['Wajah','Pemandangan']
//     },
//     sayHello: function(_sayHello){
//         console.log(`Hai ${this.name}, selamat sore 😊`);
//     }
// };

// let jkt_48_member2 = {
//     name: 'Shani',
//     gender: 'Wanita',
//     age: 23,
//     hobi: {
//         olahraga: ['Biliar','Voli','Bulutangkis'],
//         lukis: ['Wajah','Pemandangan']
//     },
//     sayHello: function(_sayHello){
//         console.log(`Hai ${this.name}, selamat sore 😊`);
//     }
// };

// jkt_48_member1.sayHello();
// jkt_48_member2.sayHello();

// // Creating object use type Function Declaration

// function jkt_48(name,gender,age,hobi){
//     let member = {};
//     member.name = name;
//     member.gender = gender;
//     member.age = age;
//     member.hobi = hobi;
//     return member;
// };
// let isiMember1 = jkt_48('Adel', 'Wanita', 17, 'Olahraga');
// let isiMember2 = jkt_48('Shani', 'Wanita', 23, 'Dance');

// // Creating object use type Constructor

function jkt_48(name,gender,age,hobi) {
    this.name = name;
    this.gender = gender;
    this.age = age;
    this.hobi = hobi;
}
let member3 = new jkt_48('Cristoy', 'Wanita', 18, 'Dance');
console.log(member3)