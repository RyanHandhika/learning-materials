var app = document.getElementById("app");

var Typewriter = new Typewriter(app, {
    loop: true,
    delay: 75,
});

Typewriter
    .typeString('Full-stack Engineer')
    .pauseFor(2000)
    .deleteChars(19)
    .typeString('Data Analytics')
    .pauseFor(2000)
    .deleteChars(14)
    .typeString('Robotics Engineer')
    .pauseFor(2000)
    .deleteChars(17)
    .start()