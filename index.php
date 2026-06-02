<?php
/** @var mysqli $conn */
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; 

if (isset($_GET['action'])) {
    $action = $_GET['action'];

    if (in_array($action, ['login', 'logout', 'delete_emp', 'save_reg', 'update_emp', 'log_attendance'])) {
        ob_end_clean(); 
        if (file_exists('controllers/main_controller.php')) {
            include 'controllers/main_controller.php';
        }
        exit(); 
    }
}

$view = $_GET['view'] ?? 'landing';
$is_logged_in = isset($_SESSION['staff_id']);
$role = isset($_SESSION['role']) ? trim($_SESSION['role']) : null;

if ($is_logged_in && ($view === 'login' || $view === 'landing')) {
    header("Location: index.php?view=" . ($role === 'Admin' ? 'admin' : 'employee'));
    exit();
}

if (!$is_logged_in && ($view === 'admin' || $view === 'employee')) {
    header("Location: index.php?view=login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iAttendance | Kanto Konsepts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> 
        .glass-ui { backdrop-filter: blur(16px); background: rgba(3, 7, 18, 0.5); } 
        body { background-color: #030712; color: white; min-height: 100vh; overflow-x: hidden; }
    </style>
</head>
<body>
    <?php 
    $path = "views/{$view}.php";
    if (file_exists($path)) { 
        include $path; 
    } else { 
        include "views/landing.php"; 
    }
    ?>
</body>
</html>
<?php ob_end_flush(); ?>