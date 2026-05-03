// // DOM (Document Object Manipulation)

// Selection

// // document.getElementById('');
// // menghasilkan sebuah element
// const judul = document.getElementById('judul');
// judul.style.color = 'red';
// judul.style.backgroundColor = '#00f';
// judul.style.textAlign = 'center';
// judul.innerHTML = "Muhammad Ryan Handhika Susanto";

// // document.getElementsByTagName('');
// // menghasilkan sebuah htmlcollection
// const pTag = document.getElementsByTagName('p');
// for(let i = 0; i < pTag.length; i++){
//     pTag[i].style.backgroundColor = 'yellow';
// };

// // document.getElementsByClassName('');
// // menghasilkan sebuah htmlcollection
// const pClass = document.getElementsByClassName('p1');
// pClass[0].innerHTML = 'ini adalah paragraf dari javascript';

// // querySelector('');
// // menghasilkan sebuah element
// const p4 = document.querySelector('#b p');
// p4.style.color = 'red';
// p4.style.fontSize = '30px';

// const li2 = document.querySelector('section#b ul li:nth-child(2)');
// li2.style.color = 'red';
// li2.style.fontSize = '20px';

// // querySelectorAll('');
// // menghasilkan sebuah nodelist
// let p4 = document.querySelectorAll('p');
// for(let i = 0; i < p4.length; i++){
//     p4[i].style.background = 'red';
// }

// Manipulation Method

// manipulation element
// element.innerHTML
// let div = document.getElementsByTagName('div')[0];
// div.setAttribute('class','div');
// let a = document.querySelector('section#a a');

// // manipulation node
// let pBaru = document.createElement('p');
// let teksBaru = document.createTextNode('Ini adalah paragraf baru');
// pBaru.appendChild(teksBaru);

// let sectionA = document.querySelector('section#a');
// sectionA.appendChild(pBaru);

// let liBaru = document.createElement('li');
// let teksLi = document.createTextNode('Ini adalah item baru');
// liBaru.appendChild(teksLi);
// let sectionB = document.querySelector('section#b ul');
// let li2 = sectionB.querySelector('li:nth-child(2)');
// sectionB.insertBefore(liBaru, li2);

// // sectionA.removeChild(pBaru);

// const ubahP = document.createElement('h2');
// const textUbahP = document.createTextNode('ini adalah element baru');
// ubahP.appendChild(textUbahP);
// sectionA.replaceChild(ubahP, pBaru)

// // Latihan Mandiri
// // 1. change the background to light blue
// const bckgrnd = document.body.classList.add('biru-muda');
// // 2. select all property in *
// const elements = document.querySelectorAll('*');
// // 3. create new value for property border
// const borderBaru = '1.875px solid #000';
// // 4. change to border color
// // karena elements itu menghasilkan nodeList, jadinya kita perlu mengulang pengambilan propertynya sampai ketemu property yang kita ingin ubah nilainya
// // Cara A (menggunakan for loop)
// for(let i = 0; i < elements.length; i++){
//     // jika sudah menemkan properti yang ingin kita ubah maka jalankan kode dibawah ini
//     elements[i].style.border = borderBaru;
// }
// // Cara B (menggunakan foreach/pengulangan khusus untuk array)
// // untuk langkah-langkah nya kurang lebih sama seperti for loop, hanya saja jika kita menggunakan perulangan foreach akan lebih singkat dari segi penulisan kodenya
// // Array.from(document.querySelectorAll('*')).forEach(element => {
// //   element.style.border = borderBaru;
// // });
// // 5. change the Hello World to Ryan Handhika
// const judul = document.getElementById('judul');
// judul.innerHTML = 'Ryan Handhika';
// judul.style.textAlign = 'center';
// judul.style.background = '#fff';

// const p1 = document.getElementsByClassName('p1')[0];
// p1.innerHTML = 'INSTAGRAM';
// p1.style.fontSize = '20px';
// p1.style.background = 'lightGreen';
// p1.style.fontWeight = '700';

// const link = document.querySelector('section#a a');
// link.innerHTML = 'instagram : Muhammad Ryan Handhika Susanto';

// const p2 = document.getElementsByClassName('p2')[0];
// p2.innerHTML = 'Programmer, Content Creator, Translatter, CEO R_Store';

// const p3 = document.getElementsByClassName('p3')[0];
// p3.innerHTML = 'Telp : 0813-1702-2906';

// const p4 = document.querySelector('section#b p');
// p4.innerHTML = 'My Hobbies';
// p4.style.fontSize = '20px';
// p4.style.background = 'orange';
// p4.style.fontWeight = '700';

// const item1 = document.querySelector('section#b ul li:nth-child(1)');
// item1.innerHTML = 'Coding';
// item1.style.fontWeight = '700';
// item1.style.background = 'red';
// item1.style.color = 'white';

// const item2 = document.querySelector('section#b ul li:nth-child(2)');
// item2.innerHTML = 'Reading';
// item2.style.fontWeight = '700';
// item2.style.background = 'yellow';

// const item3 = document.querySelector('section#b ul li:nth-child(3)');
// item3.innerHTML = 'Traveling';
// item3.style.fontWeight = '700';
// item3.style.background = 'blue';
// item3.style.color = 'white';

// const liBaru = document.createElement('li');
// const textLiBaru = document.createTextNode('Exercise');
// liBaru.appendChild(textLiBaru);
// const locationLiBaru = document.querySelector('section#b ul');
// const li2 = locationLiBaru.querySelector('li:nth-child(3)');
// locationLiBaru.appendChild(liBaru,li2);

// const liBaru2 = document.createElement('li');
// const textLiBaru2 = document.createTextNode('Examples');
// liBaru2.appendChild(textLiBaru2);
// const locationLiBaru2 = document.querySelector('section#b ul');
// const li3 = locationLiBaru2.querySelector('li:nth-child(5)');
// locationLiBaru.appendChild(liBaru2,liBaru);

// const locationKe4 = document.querySelector('section#b ul li:nth-child(4)');
// locationKe4.style.background = 'pink';
// locationKe4.style.fontWeight = '700';
// locationKe4.style.border = '2px solid #000';

// const locationKe5 = document.querySelector('section#b ul li:nth-child(5)');
// locationKe5.style.background = 'pink';
// locationKe5.style.fontWeight = '700';
// locationKe5.style.border = '2px solid #000';

// locationLiBaru.removeChild(liBaru);
// locationLiBaru.replaceChild(liBaru,liBaru2);

// const p2 = document.querySelector('.p2');

// function ubahWarnap1(){
//     p1.style.background = 'lightBlue';
// }
// function ubahWarnap2(){
//     p2.style.background = 'lightBlue';
// }

// const p1 = document.querySelector('.p1');
// p1.onclick = ubahWarnap1;

// const p4 = document.querySelector('section#b p');
// p4.addEventListener('click', function(){
//     const wadah = document.querySelector('section#b ul');
//     const bungaTerakhir = document.querySelector('li:nth-child(3)');
//     const liBaru = document.createElement('li');
//     const teksLiBaru = document.createTextNode('New List');
//     liBaru.appendChild(teksLiBaru);

//     wadah.appendChild(liBaru,bungaTerakhir);
// });

// const p3 = document.querySelector('.p3');

// p3.onclick = function(){
//     p3.style.background = 'lightBlue';
// }
// p3.onclick = function(){
//     p3.style.color = 'red';
// }

// p3.addEventListener('click', function(){
//     p3.style.background = 'lightBlue';
// });
// p3.addEventListener('click', function(){
//     p3.style.color = 'red';
// });

