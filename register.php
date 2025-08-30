<?php
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $user_data_file = "users.json";

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $users = file_exists($user_data_file) ? json_decode(file_get_contents($user_data_file), true) : [];

        if (isset($users[$username])) {
            $error = "Username already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $users[$username] = $hashed_password;
            file_put_contents($user_data_file, json_encode($users, JSON_PRETTY_PRINT));
            $success = "Registration successful! You can now <a href='login.php'>login</a>.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="IMAGES/favicon.ico" type="image/x-icon">
    <title>Register</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<div class="form-container">
    <h2>Register</h2>
    <?php 
        if (!empty($error)) echo "<p class='error'>$error</p>"; 
        if (!empty($success)) echo "<p class='success'>$success</p>"; 
    ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="password" name="confirm_password" placeholder="Confirm Password" required />
        <button type="submit">Register</button>
        <p><a href="login.php">Already have an account? Login</a></p>
    </form>
</div>
</body>
</html>
