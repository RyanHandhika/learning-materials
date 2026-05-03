let penumpang = [];
let tambahPenumpang = function( namaPenumpang, penumpang ) {
    // jika angkot kosong
    if( penumpang.length == 0 ) {
        // tambah penumpang di awal array
        penumpang.push(namaPenumpang);
        // kembalikan isi array dan keluar dari function
        return penumpang;
    } else {
        // telusuri kursi dari awal
        for( let i = 0; i < penumpang.length; i++ ) {
            // jika ada kursi kosong
            if(penumpang[i] == undefined) {
                // tambah penumpang di kursi tersebut
                penumpang[i] = namaPenumpang;
                // kembalikan isi array dan keluar dari function
                return penumpang;
            } else if (penumpang[i] == namaPenumpang) {
                // tampilkan pesan kesalahan
                console.log(namaPenumpang + ' sudah tersedia, silahkan daftar dengan nama yang lain');
                // kembalikan isi array dan keluar dari function
                return namaPenumpang;
            } else if (i == penumpang.length - 1){
                // tambah penumpang di akhir array
                penumpang.push(namaPenumpang);
                // kembalikan isi array dan keluar dari function
                return penumpang;
            };
        };
    };
};

let hapusPenumpang = (namaPenumpang, penumpang) => {
    // jika angkot kosong
    if(penumpang.length == 0){
        // tampilkan pesan bahwa angkot kosong, dan
        // tidak mungkin ada penumpang turun
        console.log("Angkot masih kosong.");
    } else {
        // telusuri seluruh kursi dari awal
        for(let i = 0; i < penumpang.length; i++) {
            // jika nama penumpang sesuai
            if(penumpang[i] == namaPenumpang){
                // hapus penumpang dengan mengubah namanya menjadi undefined
                penumpang[i] = undefined;
                // kembalikan isi array dan keluar dari function
                return penumpang;
            } else if(i == penumpang.length - 1){
                // jika tidak ada nama yang sesuai
                // tampilkan pesan kesalahan
                console.log(`${namaPenumpang} tidak ada di dalam angkot`);
                // kembalikan isi array dan keluar dari function
                return penumpang;
            };
        };
    };
    return penumpang;
};