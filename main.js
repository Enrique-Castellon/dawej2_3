let sumart = document.getElementById("agregar");
let borrart = document.getElementById("borrar");
let tareasn = document.getElementById("ntareas");
let list = document.getElementById("lista");

window.onload = ntareas;

function ntareas() {
    if (localStorage.length == null || localStorage.length == 0) {
        tareasn.textContent = "0";
    } else {
        tareasn.textContent = localStorage.length;
    }
}
