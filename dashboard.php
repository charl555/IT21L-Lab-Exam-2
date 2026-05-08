<?php
session_start();
include ('db.php');

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

function maskEmail($email)
{
    $parts = explode('@', $email);
    if (count($parts) !== 2)
        return 'Invalid Email';
    $local = $parts[0];
    $domain = $parts[1];
    $maskedLocal = substr($local, 0, 1) . str_repeat('*', strlen($local) - 1);
    return $maskedLocal . '@' . $domain;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Student Management</title>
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
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 960px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 80, 150, 0.15);
            border: 1px solid #bee0f7;
            padding: 2rem;
            position: relative;
        }

        h2 {
            color: #1e5090;
            margin-bottom: 0.5rem;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
            cursor: pointer;
            border: none;
            font-size: 0.95rem;
            line-height: 1.5;
            font-family: inherit;
        }

        .btn-primary {
            background: #2b6cb0;
            color: white;
        }

        .btn-primary:hover {
            background: #2c5282;
        }

        .btn-outline {
            background: transparent;
            color: #2b6cb0;
            border: 2px solid #2b6cb0;
        }

        .btn-outline:hover {
            background: #2b6cb0;
            color: white;
        }

        .btn-danger {
            background: #c53030;
            color: white;
        }

        .btn-danger:hover {
            background: #9b2c2c;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        th {
            background: #2b6cb0;
            color: white;
            padding: 12px 10px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:nth-child(even) {
            background-color: #f7fafc;
        }

        tr:hover {
            background-color: #ebf4ff;
        }

        .masked-email {
            font-family: monospace;
            color: #4a5568;
        }

      
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .modal-backdrop.active {
            display: flex;
            opacity: 1;
        }

        .modal {
            background: white;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 8px 30px rgba(0, 80, 150, 0.2);
            border: 1px solid #bee0f7;
            z-index: 1001;
            transform: translateY(20px);
            transition: transform 0.2s ease;
        }

        .modal-backdrop.active .modal {
            transform: translateY(0);
        }

        .modal-header {
            padding: 1.5rem 1.5rem 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-header h3 {
            color: #1e5090;
            font-size: 1.3rem;
        }

        .modal-body {
            padding: 1rem 1.5rem;
            color: #2d3748;
            line-height: 1.5;
        }

        .modal-body strong {
            color: #1a365d;
        }

        .modal-footer {
            padding: 1rem 1.5rem 1.5rem;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 600px) {
            body {
                padding: 1rem;
            }
            .container {
                padding: 1rem;
            }
            table {
                font-size: 0.9rem;
            }
            .modal {
                width: 95%;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></h2>

    <div class="header-actions">
        <a href="add_student.php" class="btn btn-primary">+ Add Student</a>
        <a href="logout.php" class="btn btn-outline">Logout</a>
    </div>

    <h3>Student List</h3>

    <?php
    $result = mysqli_query($conn, 'SELECT * FROM students');
    if (mysqli_num_rows($result) > 0):
        ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td class="masked-email"><?php echo htmlspecialchars(maskEmail($row['email'])); ?></td>
                <td><?php echo htmlspecialchars($row['course']); ?></td>
                <td>
                    <button type="button"
                            class="btn btn-danger btn-small delete-trigger"
                            data-id="<?php echo (int) $row['id']; ?>"
                            data-name="<?php echo htmlspecialchars($row['fullname']); ?>">
                        Delete
                    </button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No students found. Click "Add Student" to create one.</p>
    <?php endif; ?>
</div>


<div class="modal-backdrop" id="deleteModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Confirm Deletion</h3>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete <strong id="modalStudentName"></strong>?</p>
            <p style="font-size:0.9rem; color:#4a5568;">This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" id="cancelDelete">Cancel</button>
            <a href="#" class="btn btn-danger" id="confirmDelete">Delete</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('deleteModal');
        const studentNameSpan = document.getElementById('modalStudentName');
        const confirmDeleteLink = document.getElementById('confirmDelete');
        const cancelBtn = document.getElementById('cancelDelete');
        const deleteButtons = document.querySelectorAll('.delete-trigger');

        let deleteUrl = '';

        
        function showModal() {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden'; 
            cancelBtn.focus();
        }

        
        function hideModal() {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const studentId = this.getAttribute('data-id');
                const studentName = this.getAttribute('data-name');
                studentNameSpan.textContent = studentName;
                deleteUrl = 'delete_student.php?id=' + studentId;
                confirmDeleteLink.setAttribute('href', deleteUrl);
                showModal();
            });
        });

        
        cancelBtn.addEventListener('click', hideModal);

        
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                hideModal();
            }
        });

       
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                hideModal();
            }
        });
    });
</script>
</body>
</html>