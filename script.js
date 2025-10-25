//REGISTRATION FUNCTION
const RegisterPage = document.getElementById("RegisterPage");
if (RegisterPage) {
    RegisterPage.addEventListener("submit", (e) => {
    e.preventDefault();

    const first = document.getElementById("firstName").value.trim();
    const last = document.getElementById("lastName").value.trim();
    const user = document.getElementById("username").value.trim();
    const pass = document.getElementById("password").value;
    const confirm = document.getElementById("confirmPassword").value;
    const error = document.getElementById("error");

    if (!first || !last || !user || !pass || !confirm) {
        error.textContent = "Please fill all fields";
        return;
    }
    if (pass.length < 6) {
        error.textContent = "Password must be at least 6 characters";
        return;
    }
    if (pass !== confirm) {
        error.textContent = "Passwords do not match";
        return;
    }

    // // Save user
    // localStorage.setItem("user_" + user, JSON.stringify({ first, last, user, pass }));
    // // alert("Signup successful! Redirecting to login...");
    // window.location.href ="loginPage.php";
    });
}

// LOGIN FUNCTION
const LoginPage = document.getElementById("LoginPage");
if (LoginPage) {
    LoginPage.addEventListener("submit", (e) => {
    e.preventDefault();

    const user = document.getElementById("loginUsername").value.trim();
    const pass = document.getElementById("loginPassword").value;
    const error = document.getElementById("loginError");

    const stored = localStorage.getItem("user_" + user);
    if (!stored) {
        error.textContent = "User not found. Please register";
        return;
    }

//     const data = JSON.parse(stored);
//     if (data.pass === pass) {
// // Save current login session
//         localStorage.setItem("currentUser", JSON.stringify(data));
//         window.location.href = "homePage.php";
//     } else {
//         error.textContent = "Incorrect password";
//     }
    });
}





