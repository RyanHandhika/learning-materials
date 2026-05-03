// // DOM SELECTOR
// const card = document.querySelector('.card');
// const close = document.querySelector('.close');

// close.addEventListener('click', function(){
//     card.style.display = 'none';
// })

// DOM TRAVERSAL
// const close = document.querySelectorAll('.close');
// // // penyelesaian masalah menggunakan perulangan for
// // for(let i = 0; i < close.length; i++){
//     //     close[i].addEventListener('click', function(event){
//         //         event.target.parentElement.style.display = 'none';
//         //     })
//         // }
        
// // penyelesaian masalah menggunakan perulangan forEach
// close.forEach((item) => {
//     item.addEventListener('click', function(event){
//         event.target.parentElement.style.display = 'none';
//         // method preventDefault digunakan untuk menghentikan aksi default dari sebuah tag
//         event.preventDefault();
//         // method stopPropaganation digunakan untuk menghilangkan sistem bubbling nya, agar jika ada dua buah event yang diberikan pada satu bungkus.
//         // si program akan tetap menjalankan satu event aja yang di klik
//         event.stopPropagation();
//     })      
// });

// // event bubbling
// // jika terdapat dua event di bungkus yang sama, maka secara otomatis kedua event tersebut akan terpanggil dua duanya
// const cards = document.querySelectorAll('.card');
// cards.forEach(function(card){
//     card.addEventListener('click', function(e){
//         alert('Goog Morning');
//     })
// });

// const container = document.querySelector('.container');
// container.addEventListener('click', function(e){
//     if( e.target.className == 'close' ){
//         e.target.parentElement.style.display = 'none';
//         e.preventDefault();
//     }
// });