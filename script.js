let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .flex .navbar');

menu.onclick = () => {
	menu.classList.toggle('fa-times');
	navbar.classList.toggle('active');
}


window.onscroll = () => {
	menu.classList.remove('fa-times');
	navbar.classList.remove('active');
}

formOpenBtn = document.querySelector("#open");
home = document.querySelector(".home");
formContainer = document.querySelector(".form-container");
formCloseBtn = document.querySelector(".close");
signupBtn = document.querySelector("#signup");
loginBtn = document.querySelector("#login");

formOpenBtn.addEventListener("click", () => home.classList.add("show"));
formCloseBtn.addEventListener("click", () => home.classList.remove("show"));

signupBtn.addEventListener("click", (e) => {
	e.preventDefault();
	formContainer.classList.add("active");
});

loginBtn.addEventListener("click", (e) => {
	e.preventDefault();
	formContainer.classList.remove("active");
});




  