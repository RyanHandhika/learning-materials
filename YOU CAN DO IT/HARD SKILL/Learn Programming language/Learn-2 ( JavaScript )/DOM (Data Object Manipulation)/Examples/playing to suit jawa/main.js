function getPilihanComputer(){
    let comp = Math.random();
    if(comp < 0.34) return 'gajah';  
    if(comp >= 0.34 && comp < 0.67) return 'orang';
    return 'semut';
}

function getHasil(comp, player){
    if(player == comp) return 'SERI!';
    if(player == 'gajah') return (comp == 'orang') ? 'MENANG!' : 'KALAH😞';
    if(player == 'orang') return (comp == 'semut') ? 'MENANG!' : 'KALAH😞';
    if(player == 'semut') return (comp == 'gajah') ? 'MENANG!' : 'KALAH😞';
}

function putar() {
    const imgComputer = document.querySelector('.img-komputer');
    const gambar = ['gajah', 'semut', 'orang'];
    let i = 0;
    const waktuMulai = new Date().getTime();
    setInterval(function() {
        if(new Date().getTime() - waktuMulai > 1000){
            clearInterval;
            return
        }
        imgComputer.setAttribute('src', `images/${gambar[i++]}.png`);if(i == gambar.length) i = 0;
    }, 100)
}

const scorePlayer = document.querySelector('.scorePlayer');
const scoreComputer = document.querySelector('.scoreComputer');
const pilihan = document.querySelectorAll('li img');
scorePlayer.innerHTML = 0;
scoreComputer.innerHTML = 0;

pilihan.forEach(pil => {
    pil.addEventListener('click', function(){
        const pilihanComputer = getPilihanComputer();
        const pilihanPlayer = pil.className;
        const hasil = getHasil(pilihanComputer, pilihanPlayer);
        
        putar();
        
        setTimeout(function() {
            const imgComputer = document.querySelector('.img-komputer');
            imgComputer.setAttribute('src', `images/${pilihanComputer}.png`);
            
            const info = document.querySelector('.info');
            info.innerHTML = hasil;
            if(hasil == 'MENANG!') return scorePlayer.innerHTML = Number(scorePlayer.innerHTML) + 1;
            if(hasil == 'KALAH😞') return scoreComputer.innerHTML = Number(scoreComputer.innerHTML) + 1;
        }, 1000);
    })
});