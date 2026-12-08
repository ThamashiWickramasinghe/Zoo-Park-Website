
<?php
require_once "db_connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // First check administrator accounts
    $stmt = $conn->prepare(
        "SELECT id, user_name, user_email, password
         FROM admin_data
         WHERE user_email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    $role = "admin";
    $account = $result->fetch_assoc();
    $stmt->close();

    // If not admin, check member accounts
    if (!$account) {

        $stmt = $conn->prepare(
            "SELECT id, name, user_email, password
             FROM user_data
             WHERE user_email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        $account = $result->fetch_assoc();
        $stmt->close();

        $role = "member";
    }

    if ($account) {

        $storedPassword = $account["password"];

        // Support existing plain-text passwords
        $isValid = password_verify($password, $storedPassword);

        if (!$isValid && hash_equals($storedPassword, $password)) {
            $isValid = true;

            // Upgrade old password to secure hash
            $newHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $table = ($role === "admin")
                ? "admin_data"
                : "user_data";

            $update = $conn->prepare(
                "UPDATE $table SET password = ? WHERE id = ?"
            );

            $update->bind_param(
                "si",
                $newHash,
                $account["id"]
            );

            $update->execute();
            $update->close();
        }

        if ($isValid) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $account["id"];
            $_SESSION["user_email"] = $account["user_email"];
            $_SESSION["user_name"] =
                ($role === "admin")
                ? $account["user_name"]
                : $account["name"];

            $_SESSION["role"] = $role;

            if ($role === "admin") {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: member_dashboard.php");
            }

            exit();

        } else {
            $error = "Incorrect email or password.";
        }

    } else {
        $error = "Incorrect email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | Zoo Parc</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background:
        linear-gradient(rgba(7,30,18,.75), rgba(7,30,18,.75)),
        url("images/panda.gif") center/cover fixed;
}

.login-container {
    width: 100%;
    max-width: 430px;
    padding: 42px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 15px 45px rgba(0,0,0,.2);
}

.logo {
    text-align: center;
    font-family: 'Playfair Display', serif;
    font-size: 37px;
    font-weight: 800;
    color: #174b35;
}

.logo span {
    color: #d4a84f;
}

.subtitle {
    text-align: center;
    font-size: 13px;
    color: #777f77;
    margin: 8px 0 30px;
}

h2 {
    font-family: 'Playfair Display', serif;
    color: #174b35;
    text-align: center;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 19px;
}

label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #34473b;
    margin-bottom: 8px;
}

input {
    width: 100%;
    padding: 14px;
    border: 1px solid #e1e6dd;
    border-radius: 7px;
    outline: none;
    font-size: 13px;
}

input:focus {
    border-color: #174b35;
}

button {
    width: 100%;
    padding: 14px;
    background: #174b35;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background: #d4a84f;
    color: #103524;
}

.error {
    padding: 12px;
    background: #ffe8e8;
    color: #a52b2b;
    border-radius: 6px;
    margin-bottom: 18px;
    font-size: 13px;
}

.register-link {
    text-align: center;
    margin-top: 23px;
    color: #777f77;
    font-size: 13px;
}

.register-link a {
    color: #174b35;
    font-weight: 800;
    text-decoration: none;
}

.back-home {
    display: block;
    text-align: center;
    margin-top: 20px;
    font-size: 12px;
    color: #174b35;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="login-container">

    <div class="logo">Zoo<span>Parc</span></div>

    <p class="subtitle">
        Welcome back to our wildlife community
    </p>

    <h2>Login to Your Account</h2>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="form-group">
            <label>Email Address</label>

            <input type="email"
                   name="email"
                   placeholder="Enter your email address"
                   required>
        </div>

        <div class="form-group">
            <label>Password</label>

            <input type="password"
                   name="password"
                   placeholder="Enter your password"
                   required>
        </div>

        <button type="submit">Login</button>

    </form>

    <p class="register-link">
        Don't have an account?
        <a href="register.php">Register Now</a>
    </p>

    <a href="home.html" class="back-home">
        ← Back to Zoo Parc Home
    </a>

</div>

</body>
</html>
