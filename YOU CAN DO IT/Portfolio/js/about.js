const btnTechStack = document.getElementById('btnTechStack');
const btnTools = document.getElementById('btnTools');

const techStack = document.getElementById('techStack');
const tools = document.getElementById('tools');

btnTechStack.addEventListener('click', function() {
    techStack.style.display = 'block';
    tools.style.display = 'none';
    btnTechStack.classList.add('bg-white');
    btnTools.classList.remove('bg-white');
    btnTechStack.style.color = "#000";
    btnTools.style.color = "#fff";
});

btnTools.addEventListener('click', function() {
    tools.style.display = 'block';
    techStack.style.display = 'none';
    btnTechStack.classList.remove('bg-white');
    btnTools.classList.add('bg-white');
    btnTechStack.style.color = "#fff";
    btnTools.style.color = "#000";
});

const abilities = document.querySelectorAll('.ability');

abilities.forEach(ability => {
    ability.addEventListener('mouseover', function() {
        ability.style.cursor = "pointer";
        ability.style.background = "#cfcfcf";
        ability.style.color = "#000";
        const skillLevel = ability.querySelector('.skillLevel');
        if (skillLevel) {
            skillLevel.style.display = "block";
        }
    });
    
    ability.addEventListener('mouseout', function() {
        ability.style.background = "";
        ability.style.color = "";
        const skillLevel = ability.querySelector('.skillLevel');
        if (skillLevel) {
            skillLevel.style.display = "none";
        }
    });
});

// Scroll Top
const backToTopBtn = document.getElementById("backToTop");

window.onscroll = function() {
    scrollFunction();
};

function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        backToTopBtn.style.display = "block";
    } else {
        backToTopBtn.style.display = "none";
    }
}

backToTopBtn.onclick = function() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
};