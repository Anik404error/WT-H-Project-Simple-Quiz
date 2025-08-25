<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Hardcoded credentials (for demo only)
    $correct_username = 'user123';
    $correct_password = 'pass123';

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $correct_username && $password === $correct_password) {
        // Set session variable and redirect to protected page
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if ($error): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label>Username:
            <input type="text" name="username" required />
        </label><br><br>
        <label>Password:
            <input type="password" name="password" required />
        </label><br><br>
        <button type="submit">Login</button>
		<p>don't have account?please signup</p> 
		<a href="SignupPage.html">Student Signup </a>
		<p> for faculty member please sign up here</p>
				<a href="faculty.html">Faculty Signup </a>

    </form>
</body>
</html>
