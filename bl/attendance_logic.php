<?php
/** @var mysqli $conn */

if (isset($_GET['action']) && $_GET['action'] == 'log_attendance') {
    
    include_once('db.php'); 

    $type = $_GET['type'] ?? '';
    $today = date('Y-m-d'); 
    
    if (!isset($_SESSION['staff_id'])) {
        header("Location: index.php?view=login");
        exit();
    }
    
    $emp_id = $_SESSION['staff_id'];
    $role = $_SESSION['role'] ?? 'Staff';

    if ($type == 'Time In') {
        $check = mysqli_query($conn, "SELECT * FROM attendances WHERE employee_id = '$emp_id' AND attendance_date = '$today' LIMIT 1");
        
        if (mysqli_num_rows($check) > 0) {
            $_SESSION['msg'] = "ALREADY TIMED IN TODAY";
            $_SESSION['msg_type'] = "error";
        } else {
            $sql = "INSERT INTO attendances (employee_id, attendance_date, time_in, status_in_id) 
                    VALUES ('$emp_id', '$today', NOW(), 1)";
            
            if (!mysqli_query($conn, $sql)) {
                die("DB Error (Time In): " . mysqli_error($conn));
            }
            $_SESSION['msg'] = "Time In Success!";
            $_SESSION['msg_type'] = "success";
        }
    } 
    
    elseif ($type == 'Time Out') {
        $check_in = mysqli_query($conn, "SELECT * FROM attendances 
                                       WHERE employee_id = '$emp_id' 
                                       AND attendance_date = '$today' 
                                       AND (time_out IS NULL OR time_out LIKE '0000-00-00%' OR time_out = '') 
                                       ORDER BY attendance_id DESC LIMIT 1");
        
        if (mysqli_num_rows($check_in) == 0) {
            $_SESSION['msg'] = "NO ACTIVE TIME IN FOUND";
            $_SESSION['msg_type'] = "error";
        } else {
            $row = mysqli_fetch_assoc($check_in);
            $att_id = $row['attendance_id'];
            
            $sql = "UPDATE attendances SET time_out = NOW(), status_out_id = 1 WHERE attendance_id = '$att_id'";
            
            if (!mysqli_query($conn, $sql)) {
                die("DB Error (Time Out): " . mysqli_error($conn));
            }
            $_SESSION['msg'] = "Time Out Success!";
            $_SESSION['msg_type'] = "success";
        }
    }

    $target_view = ($role == 'Admin') ? 'admin' : 'employee';
    header("Location: index.php?view=$target_view");
    exit();
}