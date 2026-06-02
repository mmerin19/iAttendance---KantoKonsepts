<?php
include_once __DIR__ . '/../db.php'; 
require_once __DIR__ . '/../helper/sendEmail.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Manila');
$action = $_GET['action'] ?? '';

if ($action == 'logout') {
    session_unset();
    session_destroy();
    header("Location: index.php?view=login"); 
    exit();
}

if ($action == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = mysqli_real_escape_string($conn, trim($_POST['user'] ?? ''));
    $p = trim($_POST['pass'] ?? '');

    $sql = "SELECT * FROM employees WHERE username = '$u' LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($p, $row['password'])) {
            $_SESSION['staff_id'] = $row['employee_id'];
            $_SESSION['role'] = trim($row['role']);
            $_SESSION['full_name'] = $row['first_name'] . " " . $row['last_name'];
            echo trim($row['role']);
        } else {
            echo "invalid";
        }
    } else {
        echo "invalid";
    }
    exit();
}

if ($action == 'log_attendance') {
    if (!isset($_SESSION['staff_id'])) {
        header("Location: index.php?view=login");
        exit();
    }

    $emp_id = $_SESSION['staff_id'];
    $type   = $_GET['type'] ?? '';
    $today  = date('Y-m-d');

    $check_res = mysqli_query($conn, "SELECT * FROM attendances WHERE employee_id = '$emp_id' AND attendance_date = '$today' LIMIT 1");
    $row = mysqli_fetch_assoc($check_res);

    if ($type == 'Time In' && !$row) {
        $status = (date('H:i') > '08:00') ? 4 : 3;
        $sql = "INSERT INTO attendances (employee_id, attendance_date, time_in, time_out, status_in_id)
                VALUES ('$emp_id', '$today', NOW(), NULL, '$status')";
        mysqli_query($conn, $sql);
    }
    elseif ($type == 'Time Out' && $row) {
        if (empty($row['time_out']) || str_starts_with($row['time_out'], '0000-00-00') || $row['time_out'] == '00:00:00') {
            $sql = "UPDATE attendances SET time_out = NOW()
                    WHERE employee_id = '$emp_id' AND attendance_date = '$today'";
            mysqli_query($conn, $sql);
        }
    }
    
    $redirect = (isset($_SESSION['role']) && trim($_SESSION['role']) === 'Admin') ? 'admin' : 'employee';
    header("Location: index.php?view=$redirect");
    exit();
}

if ($action == 'save_reg' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = mysqli_real_escape_string($conn, $_POST['user'] ?? '');
    
    $password_raw = $_POST['plain_pass'] ?? $_POST['pass'] ?? '';

    if (!preg_match('/[a-z]/', $password_raw) || 
        !preg_match('/[A-Z]/', $password_raw) || 
        !preg_match('/[0-9]/', $password_raw) || 
        !preg_match('/[@$!%*?&]/', $password_raw) ||
        strlen($password_raw) < 8) {
        exit("Error: Ang password ay hindi sumunod sa kumpletong security requirements.");
    }
    
    $p = password_hash($password_raw, PASSWORD_ARGON2ID);
    
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $f = mysqli_real_escape_string($conn, trim($_POST['fname'] ?? ''));
    $l = mysqli_real_escape_string($conn, trim($_POST['lname'] ?? ''));

    if (strlen($f) > 45 || strlen($l) > 45) exit("Error: First/Last Name exceeds 45 characters.");
    if (strlen($email) > 60) exit("Error: Email exceeds 60 characters.");
    if (strlen($p) > 255) exit("Error: Exceeds Characters limit.");
    if (strlen($u) > 50) exit("Error: Username exceeds 50 characters.");

    if (!preg_match("/^[a-zA-Z\s\-]+$/", $f) || !preg_match("/^[a-zA-Z\s\-]+$/", $l)) {
        exit("Error: Name should only contain letters.");
    }

    $gen_id = mysqli_real_escape_string($conn, $_POST['gender_id'] ?? '');
    $bday   = mysqli_real_escape_string($conn, $_POST['bday'] ?? '');
    $addr   = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    $pos_id = mysqli_real_escape_string($conn, $_POST['pos_id'] ?? '');
    $hired  = mysqli_real_escape_string($conn, $_POST['hired'] ?? '');
    $s_in   = mysqli_real_escape_string($conn, $_POST['s_start'] ?? '');
    $s_out  = mysqli_real_escape_string($conn, $_POST['s_end'] ?? '');

    $today = date('Y-m-d');
    if ($bday > $today || $hired > $today) exit("Error: Dates cannot be in the future.");

    $time_start = strtotime("2026-01-01 $s_in");
    $time_end = strtotime("2026-01-01 $s_out");
    if ($time_end < $time_start) $time_end = strtotime("+1 day", $time_end);
    $duration = ($time_end - $time_start) / 3600;
    if (round($duration) != 8) exit("Error: Shift must be exactly 8 hours.");

    $role = ($pos_id == '6' || $pos_id == '4') ? 'Admin' : 'Staff';

    $sql = "INSERT INTO employees (username, password, email, first_name, last_name, role, position_id, gender_id, birthdate, address, date_hired, shift_start, shift_end, account_status_id) 
            VALUES ('$u', '$p', '$email', '$f', '$l', '$role', '$pos_id', '$gen_id', '$bday', '$addr', '$hired', '$s_in', '$s_out', 1)";

    if (mysqli_query($conn, $sql)) {
        $subject = "iAttendance Account Activation - KantoKonsepts";
        $login_url = "http://localhost:3000/iAttendance_KantoKonsepts/index.php?view=login";
        
        $body = '
        <!DOCTYPE html>
        <html lang="tl">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>iAttendance Account Activation</title>
            <style>
                body {
                    font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif;
                    background-color: #fafafa;
                    margin: 0;
                    padding: 0;
                    -webkit-font-smoothing: antialiased;
                }
                .email-container {
                    max-width: 540px;
                    margin: 40px auto;
                    background-color: #ffffff;
                    border-radius: 24px;
                    overflow: hidden;
                    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.03);
                    border: 1px solid #efeef2;
                }
                .header {
                    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                    padding: 45px 40px;
                    text-align: center;
                }
                .header h1 {
                    color: #ffffff;
                    font-size: 24px;
                    font-weight: 800;
                    margin: 0;
                    letter-spacing: 1.5px;
                    text-transform: uppercase;
                }
                .header h1 span {
                    color: #3b82f6;
                }
                .header p {
                    color: #94a3b8;
                    font-size: 11px;
                    text-transform: uppercase;
                    letter-spacing: 2px;
                    margin: 6px 0 0 0;
                }
                .content {
                    padding: 45px 40px;
                    color: #334155;
                    line-height: 1.7;
                }
                .welcome-msg {
                    font-size: 22px;
                    font-weight: 700;
                    color: #0f172a;
                    margin-top: 0;
                    margin-bottom: 18px;
                }
                .main-text {
                    font-size: 15px;
                    color: #475569;
                    margin-bottom: 32px;
                }
                .requirement-card {
                    background-color: #f8fafc;
                    border-left: 4px solid #3b82f6;
                    padding: 22px;
                    border-radius: 4px 16px 16px 4px;
                    margin-bottom: 35px;
                }
                .requirement-card h4 {
                    margin: 0 0 6px 0;
                    color: #1e293b;
                    font-size: 13px;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    font-weight: 700;
                }
                .requirement-card p {
                    margin: 0;
                    font-size: 14px;
                    color: #64748b;
                }
                .cta-container {
                    text-align: center;
                    margin: 35px 0 15px 0;
                }
                .cta-button {
                    display: inline-block;
                    background-color: #2563eb;
                    color: #ffffff !important;
                    text-decoration: none;
                    padding: 15px 38px;
                    font-weight: 600;
                    font-size: 15px;
                    border-radius: 10px;
                    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
                }
                .footer {
                    background-color: #ffffff;
                    padding: 0 40px 40px 40px;
                    text-align: center;
                }
                .footer-line {
                    border: 0;
                    border-top: 1px solid #f1f5f9;
                    margin-bottom: 25px;
                }
                .footer p {
                    font-size: 11px;
                    color: #94a3b8;
                    margin: 4px 0;
                }
                .footer .highlight {
                    color: #64748b;
                    font-weight: 600;
                    letter-spacing: 0.3px;
                }
            </style>
        </head>
        <body>

            <div class="email-container">
                <div class="header">
                    <h1>Kanto<span>Konsepts</span></h1>
                    <p>iAttendance Management System</p>
                </div>

                <div class="content">
                    <h2 class="welcome-msg">Welcome to the Team, ' . $f . '! 👋</h2>
                    
                    <p class="main-text">
                        Your official employee account has been successfully deployed. You are now officially part of our digital attendance ecosystem. You can now log in to manage your schedule and view your dashboard.
                    </p>

                    <div class="requirement-card">
                        <h4>Daily Requirement</h4>
                        <p>Please log your <strong>Time-In</strong> and <strong>Time-Out everyday</strong> to ensure accurate payroll computation and performance tracking.</p>
                    </div>

                    <div class="cta-container">
                        <a href="' . $login_url . '" class="cta-button" style="color: #ffffff;">Access Your Dashboard</a>
                    </div>
                </div>

                <div class="footer">
                    <hr class="footer-line">
                    <p>This is an automated system notification from KantoKonsepts HR Department.</p>
                    <p class="highlight">Precision in Attendance. Excellence in Work.</p>
                </div>
            </div>

        </body>
        </html>
        ';

        if (sendEmail($email, "$f $l", $subject, $body)) {
            echo "success";
        } else {
            echo "Email Error";
        }
    } else {
        echo mysqli_error($conn);
    }
    exit();
}

if ($action == 'update_emp' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id     = mysqli_real_escape_string($conn, $_POST['emp_id'] ?? '');
    $u      = mysqli_real_escape_string($conn, trim($_POST['user'] ?? ''));
    $f      = mysqli_real_escape_string($conn, trim($_POST['fname'] ?? ''));
    $l      = mysqli_real_escape_string($conn, trim($_POST['lname'] ?? ''));
    
    $gen_id = mysqli_real_escape_string($conn, $_POST['gender_id'] ?? '');
    $addr   = mysqli_real_escape_string($conn, trim($_POST['address'] ?? ''));
    $bday   = mysqli_real_escape_string($conn, $_POST['bday'] ?? '');
    $s_in   = mysqli_real_escape_string($conn, $_POST['shift_start'] ?? '');
    $s_out  = mysqli_real_escape_string($conn, $_POST['shift_end'] ?? '');
    $pos_id = $_POST['pos_id'] ?? '1';

    $role = ($pos_id == '6' || $pos_id == '4') ? 'Admin' : 'Staff';

    $sql = "UPDATE employees SET 
            username='$u', first_name='$f', last_name='$l', 
            gender_id='$gen_id', address='$addr', birthdate='$bday', 
            shift_start='$s_in', shift_end='$s_out', 
            position_id='$pos_id', role='$role' 
            WHERE employee_id='$id'";
    
    echo mysqli_query($conn, $sql) ? "success" : mysqli_error($conn);
    exit();
}

if ($action == 'delete_emp' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($conn, $_POST['deleteIndex'] ?? '');
    $sql = "DELETE FROM employees WHERE employee_id = '$id'";
    echo mysqli_query($conn, $sql) ? "success" : "error";
    exit();
}
?>