alert("Hola mundo"); 
const	nombre = document.getElementById("nombre");
const	apellido = document.getElementById("apellido");
const	correo = document.getElementById("correo");
const	telefono = document.getElementById("telefono");
const	contraseña = document.getElementById("password");
const	contraseña2 = document.getElementById("repeatPassword");
const	terminosycondiciones = document.getElementById("termsAndConditions");
const	form = document.getElementById("form");
const	listInputs = document.querySelectorAll(".form-input");

form.addEventListener("submit", (e) => {
e.preventDefault();

if(nombre.value.length < 1 || nombre.value.trin() == ""){
	let elemento = document.querySelectorAll(".nombre");
	elemento.lastElementChild.innerHTML = "Nombre no valido";
}
if(apellido.value.length < 1 || apellido.value.trin() == ""){
	console.error("error");
}
}