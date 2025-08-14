let loginForm = document.querySelector('.login-form-container');
let navbar = document.querySelector('.navbar');
let formBtn = document.getElementById("login-btn");
let formClose = document.getElementById("form-close");
let formClose1 = document.getElementById("form-close1");

// window.onscroll = () =>{
   
//     navbar.classList.remove('active');
//     loginForm.classList.remove('active');
// }

formBtn.addEventListener('click', () =>{
    loginForm.classList.add('active');
});

formClose.addEventListener('click', () =>{
    loginForm.classList.remove('active');
});

formClose1.addEventListener('click', () =>{
    loginForm.classList.remove('active');
});

let login_btn = document.querySelector('#login-btn');
login_btn.addEventListener('click', function() {
    loginForm.style.display = block;
});

let btn1 = document.getElementById("btn1");
let btn2 = document.getElementById("btn2");
let login_form = document.getElementById("login-form");
let signup_form = document.getElementById("signup-form");

btn1.addEventListener("click", function() {
    btn1.style.background = "orange";
    btn1.style.color = "white";
    btn2.style.background = "white";
    btn2.style.color = "black";

    signup_form.style.display = "flex";
    login_form.style.display = "none";
});

btn2.addEventListener("click", function() {
    btn2.style.background = "orange";
    btn2.style.color = "white";
    btn1.style.background = "white";
    btn1.style.color = "black";

    signup_form.style.display = "none";
    login_form.style.display = "flex";
});

let name_input = document.querySelector('#name');
let email_input = document.querySelector('#email');
let password_input = document.querySelector('#set-password');
let repeat_password_input = document.querySelector('#repeat-password');

name_input.addEventListener("focus", function() {
    document.getElementById("name-input-container").style.borderColor = "orange";
});

name_input.addEventListener("blur", function() {
    document.getElementById("name-input-container").style.borderColor = "grey";
});

email_input.addEventListener("focus", function() {
    document.getElementById("email-input-container").style.borderColor = "orange";
});

email_input.addEventListener("blur", function() {
    document.getElementById("email-input-container").style.borderColor = "grey";
});

password_input.addEventListener("focus", function() {
    document.getElementById("password-input-container").style.borderColor = "orange";
});

password_input.addEventListener("blur", function() {
    document.getElementById("password-input-container").style.borderColor = "grey";
});

repeat_password_input.addEventListener("focus", function() {
    document.getElementById("repeat-password-input-container").style.borderColor = "orange";
});

repeat_password_input.addEventListener("blur", function() {
    document.getElementById("repeat-password-input-container").style.borderColor = "grey";
});