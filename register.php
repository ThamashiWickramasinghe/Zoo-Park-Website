
<?php
require_once "db_connect.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if (
        empty($name) || empty($email) ||
        empty($address) || empty($phone) ||
        empty($password) || empty($confirm)
    ) {
        $error = "Please complete all fields.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    }
    elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    }
    else {

        // Check whether the email already exists
        $check = $conn->prepare(
            "SELECT user_email FROM user_data
             WHERE user_email = ?
             UNION
             SELECT user_email FROM admin_data
             WHERE user_email = ?"
        );

        $check->bind_param("ss", $email, $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "This email address is already registered.";
        } else {

            // Secure password hashing
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO user_data
                (name, user_email, address, phonenumber, password)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $name,
                $email,
                $address,
                $phone,
                $hashedPassword
            );

            if ($stmt->execute()) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Zoo Parc</title>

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
    justify-content: center;
    align-items: center;
    padding: 35px 15px;
    background:
        linear-gradient(rgba(7,30,18,.78), rgba(7,30,18,.78)),
        url("images/panda.gif") center/cover fixed;
}

.register-container {
    width: 100%;
    max-width: 520px;
    padding: 38px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 15px 45px rgba(0,0,0,.2);
}

.logo {
    text-align: center;
    font-family: 'Playfair Display', serif;
    font-size: 35px;
    font-weight: 800;
    color: #174b35;
}

.logo span {
    color: #d4a84f;
}

.subtitle {
    text-align: center;
    color: #777f77;
    font-size: 13px;
    margin: 8px 0 27px;
}

h2 {
    color: #174b35;
    font-family: 'Playfair Display', serif;
    margin-bottom: 20px;
    text-align: center;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 700;
    color: #34473b;
}

input {
    width: 100%;
    padding: 13px;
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
    font-weight: 700;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background: #d4a84f;
    color: #103524;
}

.message {
    padding: 12px;
    border-radius: 6px;
    font-size: 13px;
    margin-bottom: 15px;
}

.error {
    background: #ffe8e8;
    color: #a52b2b;
}

.success {
    background: #e6f5e9;
    color: #176332;
}

.footer-text {
    text-align: center;
    font-size: 13px;
    color: #777f77;
    margin-top: 20px;
}

.footer-text a {
    color: #174b35;
    font-weight: 800;
    text-decoration: none;
}

.back-home {
    display: block;
    text-align: center;
    margin-top: 18px;
    color: #174b35;
    font-size: 12px;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="register-container">

    <div class="logo">Zoo<span>Parc</span></div>

    <p class="subtitle">Become a member of our wildlife community</p>

    <h2>Create Your Account</h2>

    <?php if ($error): ?>
        <div class="message error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name"
                   placeholder="Enter your full name"
                   required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email"
                   required>
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address"
                   placeholder="Enter your address"
                   required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone"
                   placeholder="Enter your phone number"
                   required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Minimum 8 characters"
                   minlength="8" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password"
                   placeholder="Confirm your password"
                   required>
        </div>

        <button type="submit">Create Account</button>

    </form>

    <p class="footer-text">
        Already have an account?
        <a href="login.php">Login</a>
    </p>

    <a href="home.html" class="back-home">
        ← Back to Zoo Parc Home
    </a>

</div>

</body>
</html>
