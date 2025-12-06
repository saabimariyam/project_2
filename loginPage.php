<?php 
include "connect.php";

$loginMessage = "";
$success = false;

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) === 0) {
        $loginMessage = "User not found.";
    } else {
        $data = mysqli_fetch_assoc($res);
        if ($data['password'] != $password) {
            $loginMessage = "Incorrect password.";
        } else {
            $success = true;
            $loginMessage = "Login Successful!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="login_page.css">
</head>
<body>

<div class="loginPage">

<form method="POST" class="container">

    <label>Username</label>
    <input type="text" name="username">

    <label>Password</label>
    <input type="password" name="password">

     <?php if($loginMessage && !$success): ?>
        <p class="error-message"><?php echo $loginMessage; ?></p>
    <?php endif; ?>

    <input type="submit" value="Login" name="submit" class="login" style="margin-top: 16px;">

    
</form>

<p class="textLine2">Don't have an account?
    <a href="registerPage.php" class="singin">Sign Up</a>
</p>

</div>

<?php if($success): ?>
<script>
    alert("<?php echo $loginMessage; ?>");
    window.location.href='homePage.php';
</script>
<?php endif; ?>

</body>
</html>
