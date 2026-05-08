<?php
session_start();
include ('db.php');

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$errors = [];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $formData['student_id'] = trim($_POST['student_id'] ?? '');
    $formData['fullname'] = trim($_POST['fullname'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['course'] = trim($_POST['course'] ?? '');
    $formData['course_description'] = trim($_POST['course_description'] ?? '');

    if ($formData['student_id'] === '') {
        $errors['student_id'] = 'Student ID is required.';
    } elseif (!preg_match('/^[0-9]+$/', $formData['student_id'])) {
        $errors['student_id'] = 'Student ID must contain only numbers.';
    }

    if ($formData['fullname'] === '') {
        $errors['fullname'] = 'Full name is required.';
    } elseif (strlen($formData['fullname']) < 3) {
        $errors['fullname'] = 'Full name must be at least 3 characters.';
    }

    if ($formData['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (strpos($formData['email'], '@') === false) {
        $errors['email'] = 'Email must contain the @ symbol.';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($formData['course'] === '') {
        $errors['course'] = 'Course is required.';
    }

    if ($formData['course_description'] === '') {
        $errors['course_description'] = 'Course description is required.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO students (student_id, fullname, email, course, course_description) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $formData['student_id'], $formData['fullname'], $formData['email'], $formData['course'], $formData['course_description']);
        $stmt->execute();
        $stmt->close();
        header('Location: dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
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
            width: 420px;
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

        label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 600;
            color: #2c5282;
            font-size: 0.95rem;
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

        .back-link {
            text-align: center;
            margin-top: 1rem;
        }

        .back-link a {
            color: #2b6cb0;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Student</h2>

        <form method="POST" novalidate>

            <div class="form-group">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id" placeholder="e.g., 538386"
                       value="<?php echo htmlspecialchars($formData['student_id'] ?? ''); ?>">
                <?php if (isset($errors['student_id'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['student_id']); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter full name"
                       value="<?php echo htmlspecialchars($formData['fullname'] ?? ''); ?>">
                <?php if (isset($errors['fullname'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['fullname']); ?></span>
                <?php endif; ?>
            </div>

            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="example@school.edu"
                       value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>">
                <?php if (isset($errors['email'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['email']); ?></span>
                <?php endif; ?>
            </div>


            <div class="form-group">
                <label for="course">Course</label>
                <input type="text" id="course" name="course" placeholder="e.g., IT21L"
                       value="<?php echo htmlspecialchars($formData['course'] ?? ''); ?>">
                <?php if (isset($errors['course'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['course']); ?></span>
                <?php endif; ?>
            </div>

          
            <div class="form-group">
                <label for="course_description">Course Description</label>
                <input type="text" id="course_description" name="course_description" placeholder="Description"
                       value="<?php echo htmlspecialchars($formData['course_description'] ?? ''); ?>">
                <?php if (isset($errors['course_description'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['course_description']); ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" name="add">Add Student</button>
        </form>

        <div class="back-link">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>