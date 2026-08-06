

const	nombre = document.querySelector("[name=Nombre]");
const	apellido = document.querySelector("[name=Apellido]");
const	correo = document.querySelector("[name=Correo]");
const	telefono = document.querySelector("[name=Telefono]");
const	password = document.querySelector("[name=Contraseña]");
const	repeatPassword = document.querySelector("[name=RepetirContraseña]");
const	termsAndConditions = document.querySelector("[name=termsAndConditions]");
// const	apellido = document.getElementById("apellido");
// const	correo = document.getElementById("correo");
// const	telefono = document.getElementById("telefono");
// const	contraseña = document.getElementById("password");
// const	contraseña2 = document.getElementById("repeatPassword");
// const	terminosycondiciones = document.getElementById("termsAndConditions");
const	form = document.getElementById("form");
const	listInputs = document.querySelectorAll(".form-input");


form.addEventListener("submit", (e) => {

e.preventDefault();
let condicion = validacionForm();
if (condicion == true) {
	enviarFormulario();
}})


// function validacionForm(){
// 	form.lastElementChild.innerHTML = "";
// 	let condicion = true;
// listInputs.forEach((element) => {
// 	element.lastElementChild.innerHTML = "";
// });

// if(nombre.value.length < 1 || nombre.value.trin == ""){
// 	mostrarMensajeError("nombre", "Nombre no valido*");
// 	let condicion = false;

// }
// if(apellido.value.length < 1 || apellido.value.trin == ""){
// 	mostrarMensajeError("apellido", "Apellido no valido*");
// 	let condicion = false;
// }

// if(correo.value.length < 1 || correo.value.trin == ""){
// 	mostrarMensajeError("correo", "Correo no valido*");
// 	let condicion = false;
// }
// if(telefono.value.length != 11 || telefono.value.trin == "" || isNaN(telefono.value)){
// 	mostrarMensajeError("telefono", "Teléfono no valido*");
// 	let condicion = false;
// }
// if(contraseña.value.length < 1 || contraseña.value.trin == ""){
// 	mostrarMensajeError("password", "Contraseña no valido*");
// 	let condicion = false;
// }
// if(contraseña2.value != contraseña.value){
// 	mostrarMensajeError("repeatPassword", "las contraseñas no coindiden*");
// 	let condicion = false;
// }
// if(!termsAndConditions.checked){

// mostrarMensajeError("termsAndConditions", "Acepte*");
// let condicion = false;
// } else{
// 	mostrarMensajeError("termsAndConditions", "");
	
// }
// return condicion;
// }

// function mostrarMensajeError(claseInput , mensaje){
// 	let elemento = document.querySelectorAll(`.${claseInput}`);
// 	elemento.lastElementChild.innerHTML = mensaje;
// }

// function enviarFormulario(){
// 	form.reset();
// 	form.lastElementChild.innerHTML = "Su registro se ha realizado con éxito!!";
// }
 const validarcampo =  (e) =>{
 	//Capturo el valor del campo
	const field = e.target;
	const fieldValue = e.target.value;
	//Reviso si el campo esta vacio
	if(fieldValue.length == 0 || fieldValue.trim() == ""){
	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `${field.name} es requerido`;
	let condicion = false;
} else {
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

}

 }

 const validarformatoemail = e =>{
 	const field = e.target;
 	const fieldValue = e.target.value;
 	const regex = new RegExp(/^\w+([.-_+]?\w+)*@\w+([.-]?\w+)*(\.\w{2,10})+$/); // /^[\w-\.]+@([\w-]+\.)+\.)+[\w-]{2,4}$/);
 	// const emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}
 	// [a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
 	if(fieldValue.trim().length > 5  && !regex.test(fieldValue)){
	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `${field.name} es invalido`;
	let condicion = false;
} else {
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

}
 }

// (telefono.value.length != 11 || telefono.value.trin == "" || isNaN(telefono.value))
 const validartelefono = e =>{

	const field = e.target;
 	const fieldValue = e.target.value;

 	if(fieldValue.trim().length !=11 || isNaN(fieldValue)){
	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `${field.name} es invalido`;
	let condicion = false;
} else {
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

}
 }

  const compararcontraseñas = e =>{

	const field = e.target;
 	const fieldValue = e.target.value;

 	if(fieldValue.trim().length == 0  || password != repeatPassword){
	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `${field.name} las contraseñas no coinciden`;
	let condicion = false;
} else {
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

}
 }

 const validarcheck = e =>{

	const field = e.target;
 	const fieldValue = e.target.value;

 if(!termsAndConditions.checked){

	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `Acepte los terminos.`;
let condicion = false;
} else{
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

 }}

nombre.addEventListener("blur", validarcampo);
apellido.addEventListener("blur", validarcampo);
correo.addEventListener("blur", validarcampo);
telefono.addEventListener("blur", validarcampo);
password.addEventListener("blur", validarcampo);
repeatPassword.addEventListener("blur", validarcampo);

correo.addEventListener("input", validarformatoemail);

telefono.addEventListener("input", validartelefono);
repeatPassword.addEventListener("input", compararcontraseñas);

validacionForm(){
	const validarcampo =  (e) => {
 	//Capturo el valor del campo
	const field = e.target;
	const fieldValue = e.target.value;
	//Reviso si el campo esta vacio
	if(fieldValue.length == 0 || fieldValue.trim() == ""){
	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `${field.name} es requerido`;
	let condicion = false;
} else {
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

}

 }


 const validarformatoemail = e =>{
 	const field = e.target;
 	const fieldValue = e.target.value;
 	const regex = new RegExp(/^\w+([.-_+]?\w+)*@\w+([.-]?\w+)*(\.\w{2,10})+$/); // /^[\w-\.]+@([\w-]+\.)+\.)+[\w-]{2,4}$/);
 	// const emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}
 	// [a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
 	if(fieldValue.trim().length > 5  && !regex.test(fieldValue)){
	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `${field.name} es invalido`;
	let condicion = false;
} else {
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

}
 }

// (telefono.value.length != 11 || telefono.value.trin == "" || isNaN(telefono.value))
 const validartelefono = e =>{

	const field = e.target;
 	const fieldValue = e.target.value;

 	if(fieldValue.trim().length !=11 || isNaN(fieldValue)){
	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `${field.name} es invalido`;
	let condicion = false;
} else {
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

}
 }

  const compararcontraseñas = e =>{

	const field = e.target;
 	const fieldValue = e.target.value;

 	if(fieldValue.trim().length == 0  || password != repeatPassword){
	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `${field.name} las contraseñas no coinciden`;
	let condicion = false;
} else {
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

}
 }

 const validarcheck = e =>{

	const field = e.target;
 	const fieldValue = e.target.value;

 if(!termsAndConditions.checked){

	field.classList.add("invalid");
	field.nextElementSibling.classList.add("error");
	field.nextElementSibling.innerText = `Acepte los terminos.`;
let condicion = false;
} else{
	field.classList.remove("invalid");
	field.nextElementSibling.classList.remove("error");
	field.nextElementSibling.innerText = "";

 }}
}



	return condicion;


function enviarFormulario(){
	form.reset();
	form.lastElementChild.innerHTML = "Su registro se ha realizado con éxito!!";
}

