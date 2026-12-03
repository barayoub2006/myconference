let form = document.getElementById("login-form");

let email = document.getElementById("email");

let password = document.getElementById("password");

let message = document.getElementById("message");


form.addEventListener("submit", function(event) {

    event.preventDefault();

    let emailValue = email.value.trim();

    let passwordValue = password.value;


    if (emailValue === "" || passwordValue === "") {

        message.textContent = "Please fill in all fields.";

        message.style.color = "red";

    }

    else if (!email.checkValidity()) {

        message.textContent = "Please enter a valid email.";

        message.style.color = "red";

    }

    else if (passwordValue.length < 8) {

        message.textContent = "Password must contain at least 8 characters.";

        message.style.color = "red";

    }

   

});
