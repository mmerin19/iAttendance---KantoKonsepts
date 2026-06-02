<?php

require_once __DIR__ . "/../helper/sendEmail.php";

$name = htmlspecialchars("Melvin Merin");
$email = filter_var("iattendancekantokonsepts@gmail.com", FILTER_VALIDATE_EMAIL);
$message = htmlspecialchars("Hello World! This is a test of the new design.");

if (!$email) {
    die("Error: Invalid email address provided.");
}

$bodyContent = "
    <p>A new form submission has been received. Details are listed below:</p>
    
    <table width='100%' style='border-collapse: collapse; margin: 20px 0;'>
        <tr>
            <td style='padding: 12px; border-bottom: 1px solid #edf2f7; font-weight: bold; color: #64748b;'>Name</td>
            <td style='padding: 12px; border-bottom: 1px solid #edf2f7;'>$name</td>
        </tr>
        <tr>
            <td style='padding: 12px; border-bottom: 1px solid #edf2f7; font-weight: bold; color: #64748b;'>Email</td>
            <td style='padding: 12px; border-bottom: 1px solid #edf2f7;'>
                <a href='mailto:$email' style='color: #2563eb; text-decoration: none;'>$email</a>
            </td>
        </tr>
        <tr>
            <td colspan='2' style='padding: 12px; font-weight: bold; color: #64748b;'>Message:</td>
        </tr>
        <tr>
            <td colspan='2' style='padding: 12px; background-color: #f8fafc; border-radius: 8px; font-style: italic;'>
                " . nl2br($message) . "
            </td>
        </tr>
    </table>

    <div style='text-align: center; margin-top: 30px;'>
        <a href='mailto:$email' style='background-color: #2563eb; color: #ffffff; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>
            Reply to Message
        </a>
    </div>
";

$result = sendEmail(
    "iattendancekantokonsepts@gmail.com", 
    "Admin",
    "Contact Form Submission",
    $bodyContent
);

if ($result === true) {
    echo "<h2>Success!</h2><p>Please check your inbox..</p>";
} else {
    echo "<h2>Failed!</h2><p>Error: $result</p>";
}