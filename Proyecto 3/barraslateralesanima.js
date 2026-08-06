
document.getElementById("btnLeft").addEventListener("click", function () {
    var izq = document.querySelector(".izq");
    izq.style.transform = izq.style.transform === "translateX(330px)" ? "translateX(0)" : "translateX(330px)";
});

document.getElementById("btnRight").addEventListener("click", function () {
    var der = document.querySelector(".der");
    der.style.transform = der.style.transform === "translateX(-330px)" ? "translateX(0)" : "translateX(-330px)";
});
