// Create to tittle
const judulGame = document.createElement('h1');
const kataJudulGame = document.createTextNode('Game To Change Background Color');
judulGame.appendChild(kataJudulGame);
judulGame.style.fontSize = '50px';
judulGame.style.margin = '50px';
document.body.append(judulGame);
document.body.style.textAlign = 'center';

// Create the button to change favorit backgrorund color
const tombolWarna = document.createElement('button');
const kataTombol = document.createTextNode('Change Background Color');
tombolWarna.append(kataTombol);
document.body.append(tombolWarna);
tombolWarna.style.padding = '10px';
tombolWarna.style.fontSize = '20px';
tombolWarna.style.color = 'white';
tombolWarna.style.backgroundColor = 'grey';
tombolWarna.style.borderRadius = '25px';
tombolWarna.style.margin = '0 35%';
tombolWarna.style.cursor = 'pointer';
tombolWarna.setAttribute('type','button');

tombolWarna.onclick = function(){
    document.body.classList.toggle('warna');
}

// Create the button to change random backgrorund color
const tombolWarna2 = document.createElement('button');
const kataTombol2 = document.createTextNode('Change Background Color');
tombolWarna2.append(kataTombol2);
document.body.append(tombolWarna2);
tombolWarna2.style.padding = '10px';
tombolWarna2.style.fontSize = '20px';
tombolWarna2.style.color = 'white';
tombolWarna2.style.backgroundColor = 'grey';
tombolWarna2.style.borderRadius = '25px';
tombolWarna2.style.margin = '0 35%';
tombolWarna2.style.cursor = 'pointer';
tombolWarna2.setAttribute('type','button');

tombolWarna2.addEventListener('click', function(){
    const r = Math.round(Math.random() * 255 + 1);
    const g = Math.round(Math.random() * 255 + 1);
    const b = Math.round(Math.random() * 255 + 1);
    document.body.style.backgroundColor = `rgb(${r}, ${g}, ${b})`;
});

// Change to red color
const boxColor1 = document.createElement('div');
boxColor1.style.width = '50px';
boxColor1.style.height = '50px';
boxColor1.style.backgroundColor = 'red';
boxColor1.style.margin = '10px auto';
document.body.append(boxColor1);

const sliderColor1 = document.createElement('input');
sliderColor1.setAttribute('type', 'range');
sliderColor1.setAttribute('name', 'sliderMerah');
sliderColor1.setAttribute('min', '0');
sliderColor1.setAttribute('max', '255');
document.body.append(sliderColor1);

// Change to green color
const boxColor2 = document.createElement('div');
boxColor2.style.width = '50px';
boxColor2.style.height = '50px';
boxColor2.style.backgroundColor = 'green';
boxColor2.style.margin = '10px auto';
document.body.append(boxColor2);

const sliderColor2 = document.createElement('input');
sliderColor2.setAttribute('type', 'range');
sliderColor2.setAttribute('name', 'sliderHijau');
sliderColor2.setAttribute('min', '0');
sliderColor2.setAttribute('max', '255');
document.body.append(sliderColor2);

// Change to blue color
const boxColor3 = document.createElement('div');
boxColor3.style.width = '50px';
boxColor3.style.height = '50px';
boxColor3.style.backgroundColor = 'blue';
boxColor3.style.margin = '10px auto';
document.body.append(boxColor3);

const sliderColor3 = document.createElement('input');
sliderColor3.setAttribute('type', 'range');
sliderColor3.setAttribute('name', 'sliderBiru');
sliderColor3.setAttribute('min', '0');
sliderColor3.setAttribute('max', '255');
document.body.append(sliderColor3);

// function to change background color
sliderColor1.addEventListener('change', function(){
    const sr = sliderColor1.value
    const sg = sliderColor2.value
    const sb = sliderColor3.value
    document.body.style.background = `rgb(${sr},${sg},${sb})`;
});

sliderColor2.addEventListener('change', function(){
    const sr = sliderColor1.value
    const sg = sliderColor2.value
    const sb = sliderColor3.value
    document.body.style.background = `rgb(${sr},${sg},${sb})`;
});

sliderColor3.addEventListener('change', function(){
    const sr = sliderColor1.value
    const sg = sliderColor2.value
    const sb = sliderColor3.value
    document.body.style.background = `rgb(${sr},${sg},${sb})`;
});

// random background color by cursor
document.body.addEventListener('mousemove', function(event){
    const xPos = Math.round((event.clientX / window.innerWidth) * 255);
    const yPos = Math.round((event.clientY / window.innerHeight) * 255);
    document.body.style.backgroundColor = `rgb(${xPos},${yPos},100)`;
});