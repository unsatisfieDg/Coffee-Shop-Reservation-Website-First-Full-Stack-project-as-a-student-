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
logoutBtn = document.querySelector("#logout");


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

logoutBtn.addEventListener("click", () => {
	localStorage.removeItem('usertoken'); 
    userloggedIn = false;
    togglereservation();
});


function validateForm() {
	var password = document.getElementById("password").value;

	var upperCaseRegex = /[A-Z]/;
	var lowerCaseRegex = /[a-z]/;
	var symbolRegex = /[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/;
	var numberRegex = /[0-9]/;

	var isUpperCase = upperCaseRegex.test(password);
	var isLowerCase = lowerCaseRegex.test(password);
	var isSymbol = symbolRegex.test(password);
	var isNumber = numberRegex.test(password);
	var isLengthValid = password.length >= 8 && password.length <= 16;

	if (!isUpperCase || !isLowerCase || !isSymbol || !isNumber || !isLengthValid) {
		alert("Password must meet the following requirements:\n" +
			"- At least 1 uppercase letter\n" +
			"- At least 1 lowercase letter\n" +
			"- At least 1 symbol\n" +
			"- At least 1 number\n" +
			"- Between 8 and 16 characters in length");
		return false;
	}


	return true;
}

var userloggedIn = true;

function togglereservation() {
	var reservelink = document.getElementById('reservelink');
	var reservationform = document.getElementById('reservationform');
	var loginbutton = document.getElementById('open');
	var logoutbutton = document.getElementById('logout');

	if (userloggedIn) {
		reservelink.style.display = 'inline-block';
		reservationform.style.display = 'block';
		loginbutton.style.display = 'none';
		logoutbutton.style.display = 'inline-block';
	} else {
		reservelink.style.display = 'none';
		reservationform.style.display = 'none';
		loginbutton.style.display = 'inline-block';
		logoutbutton.style.display = 'none';
	}
}

window.onload = togglereservation;




