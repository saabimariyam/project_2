<?php 
include "connect.php";

$alertMessage = "";
$redirect = "";

if (isset($_POST['submit'])) {

    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if (!$firstName || !$lastName || !$username || !$password || !$confirmPassword) {
        $alertMessage = "Please fill all fields.";
    } elseif (strlen($password) < 6) {
        $alertMessage = "Password must be at least 6 characters.";
    } elseif ($password !== $confirmPassword) {
        $alertMessage = "Passwords do not match.";
    } else {
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $alertMessage = "Account already exists!";
        } else {
            $insert = "INSERT INTO users(firstName, lastName, username, password)
                       VALUES('$firstName','$lastName','$username','$password')";
            mysqli_query($conn, $insert);

            $alertMessage = "Registration successful!";
            $redirect = "loginPage.php";
        }
    }

    echo "<script>
            alert('$alertMessage');
            " . ($redirect ? "window.location.href='$redirect';" : "") . "
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="register_page.css">
</head>
<body>

<div class="registerPage">
    <h2 class="headLine">Registration Page</h2>

    <form class="container" id="RegisterPage" method="POST">

        <label>First Name</label>
        <input type="text" name="firstName">

        <label>Last Name</label>
        <input type="text" name="lastName">

        <label>Username</label>
        <input type="text" name="username">

        <label>Password</label>
        <input type="password" name="password">

        <label>Confirm Password</label>
        <input type="password" name="confirmPassword">

        <!-- ERROR MESSAGE -->
        <p id="error" class="error-message"></p>

        <input type="submit" name="submit" value="Submit" class="submit">
    </form>

    <p class="textLine1">Already have an account?
        <a href="loginPage.php" class="singup">Sign In</a>
    </p>
</div>

<script>
// Client-side validation
document.getElementById("RegisterPage").addEventListener("submit", function(e) {

    let f = document.getElementsByName("firstName")[0].value.trim();
    let l = document.getElementsByName("lastName")[0].value.trim();
    let u = document.getElementsByName("username")[0].value.trim();
    let p = document.getElementsByName("password")[0].value;
    let cp = document.getElementsByName("confirmPassword")[0].value;

    let error = document.getElementById("error");
    error.textContent = "";

    if (!f || !l || !u || !p || !cp) {
        e.preventDefault();
        error.textContent = "Please fill all fields.";
        return;
    }
    if (p.length < 6) {
        e.preventDefault();
        error.textContent = "Password must be at least 6 characters.";
        return;
    }
    if (p !== cp) {
        e.preventDefault();
        error.textContent = "Passwords do not match.";
        return;
    }
});
</script>

</body>
</html>
