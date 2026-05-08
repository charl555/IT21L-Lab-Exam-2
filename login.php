<?php
session_start();
include ('db.php');

$errors = [];
$loginError = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') {
        $errors['username'] = 'Username is required.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && $user['password'] === $password) {
            $_SESSION['user'] = $username;
            header('Location: dashboard.php');
            exit;
        } else {
            $loginError = 'Invalid username or password.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <style>
       
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e6f0fa;
            color: #1a365d;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 360px;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 80, 150, 0.15);
            border: 1px solid #bee0f7;
        }

        h2 {
            text-align: center;
            color: #1e5090;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #cbd5e0;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        input:focus {
            border-color: #3182ce;
            box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.2);
        }

        .error-message {
            color: #c53030;
            font-size: 0.85rem;
            margin-top: 0.3rem;
            display: block;
        }

        /* General login error above form */
        .login-error {
            color: #c53030;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2b6cb0;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 0.5rem;
        }

        button:hover {
            background: #2c5282;
        }

        button:active {
            background: #1a365d;
        }

    </style>
</head>
<body>

<div class="container">
    <h2>Admin Login</h2>

    <?php if ($loginError): ?>
        <div class="login-error"><?php echo htmlspecialchars($loginError); ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <input type="text" name="username" placeholder="Username"
                   value="<?php echo htmlspecialchars($username); ?>"
                   required>
            <?php if (isset($errors['username'])): ?>
                <span class="error-message"><?php echo htmlspecialchars($errors['username']); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
            <?php if (isset($errors['password'])): ?>
                <span class="error-message"><?php echo htmlspecialchars($errors['password']); ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" name="login">Login</button>
    </form>


</div>

</body>
</html>