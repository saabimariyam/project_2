<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>loginPage</title>
    <link href="loginPage.css" rel="stylesheet">
</head>
<body>
    <div class="loginPage">

    <form class="container" id="LoginPage">

    <label>User Name</label>
    <input type="text" id="loginUsername" required>
    <br><br>

    <label>Password</label>
    <input type="password" id="loginPassword" required>
    <br>

    <p id="loginError" class="error"></p>
    <input type="submit" value="LogIn" class="login">
    <br>
    
    <a href="#" class="textLine1">Forgetten Password?</a>
    </form>

    <span class="textLine2">Don't have account yet?</span>
    <a href="registerPage.php" class="singin" id="loginPage">SingIn</a>
    </div>

    <script src="script.js"></script>
</body>
</html>