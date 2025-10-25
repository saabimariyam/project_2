<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>
    <link rel="stylesheet" href="homePage.css">
</head>

<body>
    <div class="container">
        <h1>Welcome to our HomePage</h1>
        <p id="welcome"></p>
        <button class="button" id="logoutBtn">Logout</button>
    </div>

<script>
    // // Check if user logged in
    // const current = localStorage.getItem("currentUser");
    // if (!current) {
    //     window.location.href = "loginPage.php";
    // } else {
    //     const user = JSON.parse(current);
    //     document.getElementById("welcome").textContent =
    //     "Hello, " + user.first + user.last + "!";
    // }

    // Logout
    document.getElementById("logoutBtn").addEventListener("click", () => {
        localStorage.removeItem("currentUser");
        window.location.href = "loginPage.php";
    });

</script>

</body>
</html>
