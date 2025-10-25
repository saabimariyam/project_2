<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RegisterPage</title>
    <link href="registerPage.css" rel="stylesheet">
</head>
<body>
    <div class="registerPage">
        <span class="headLine">Registration Page</span>

    <form class="container" id="RegisterPage">

        <label>First Name</label>
        <input type="text" id="firstName">
        <br><br>

        <label>Last Name</label>
        <input type="text" id="lastName">
        <br><br>

        <label>User Name</label>
        <input type="text" id="username" >
        <br><br>

        <label>Password</label>
        <input type="password" id="password">
        <br><br>

        <label>Confrim Password</label>
        <input type="password" id="confirmPassword">
        <br>

        <p id="error" class="error"></p>
        <input type="submit" value="Submit" class="submit">
    </form>

    <span class="textLine1">Already have an account?</span>
    <a href="loginPage.php" class="singup" id="RegisterPage">SingUp</a>

    <p class="content">
        <span class="or">Or</span>
        <br>
        <button class="google"><a href="https://www.google.com/">Continue with Google</a></button>
        <br>
        <button class="facebook"><a href="https://www.facebook.com/">Continue with Facebook</a></button>
    </p>
    </div>

    <script src="script.js"></script>

</body>
</html>