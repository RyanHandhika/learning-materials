// Topic in blog
const cyberSecurity = document.getElementById('cyberSecurity');
const robotic = document.getElementById('robotic');
const btnCyberSecurity = document.getElementById('btnCyberSecurity');
const btnRobotic = document.getElementById('btnRobotic');
const btnAllTopic = document.getElementById('btnAllTopic');

btnCyberSecurity.addEventListener('click', function() {
    cyberSecurity.style.display = 'block';
    robotic.style.display = 'none';
});

btnRobotic.addEventListener('click', function() {
    cyberSecurity.style.display = 'none';
    robotic.style.display = 'block';
});

btnAllTopic.addEventListener('click', function() {
    cyberSecurity.style.display = 'block';
    robotic.style.display = 'block';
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