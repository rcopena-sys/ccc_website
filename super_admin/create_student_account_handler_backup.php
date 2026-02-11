<?php
include 'db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $student_name = $_POST['student_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    
    // Validation
    if (empty($student_id) || empty($student_name) || empty($email) || empty($username) || empty($role)) {
        $response['message'] = 'Student ID, name, email, username, and role are required';
        echo json_encode($response);
        exit;
    }
    
    // Auto-generate password if not provided
    if (empty($password)) {
        $password = generateSecurePassword();
    }
    
    if (strlen($password) < 6) {
        $response['message'] = 'Password must be at least 6 characters long';
        echo json_encode($response);
        exit;
    }
    
    // Check if username already exists
    $check_query = "SELECT COUNT(*) as count FROM signin_db WHERE username = '$username'";
    $check_result = $conn->query($check_query);
    if ($check_result && $row = $check_result->fetch_assoc()) {
        if ($row['count'] > 0) {
            $response['message'] = 'Username already exists';
            echo json_encode($response);
            exit;
        }
    }
    
    // Check if student already has an account
    $check_student_query = "SELECT COUNT(*) as count FROM signin_db WHERE student_id = '$student_id' OR email = '$email'";
    $check_student_result = $conn->query($check_student_query);
    if ($check_student_result && $row = $check_student_result->fetch_assoc()) {
        if ($row['count'] > 0) {
            $response['message'] = 'Student already has an account';
            echo json_encode($response);
            exit;
        }
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new account
    $insert_query = "INSERT INTO signin_db (student_id, firstname, lastname, email, username, password, role_name, created_at) 
                    VALUES ('$student_id', '$student_name', '', '$email', '$username', '$hashed_password', '$role', NOW())";
    
    if ($conn->query($insert_query)) {
        // Try PHPMailer first, fallback to PHP mail
        $emailSent = sendCredentialsEmailPHPMailer($student_name, $email, $username, $password);
        
        if (!$emailSent) {
            // Fallback to PHP mail
            $emailSent = sendCredentialsEmailPHP($student_name, $email, $username, $password);
        }
        
        if ($emailSent) {
            $response['success'] = true;
            $response['message'] = 'Account created successfully! Credentials sent to student email.';
            $response['password'] = $password;
        } else {
            $response['success'] = true;
            $response['message'] = 'Account created successfully! However, email failed to send. Password: ' . $password;
            $response['password'] = $password;
        }
    } else {
        $response['message'] = 'Error creating account: ' . $conn->error;
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);

// Function to generate secure password
function generateSecurePassword($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $password = '';
    
    // Ensure at least one lowercase, one uppercase, one digit, and one special character
    $password .= strtolower($chars[rand(0, 25)]);
    $password .= strtoupper($chars[rand(26, 51)]);
    $password .= $chars[rand(52, 61)];
    $password .= $chars[rand(62, 71)];
    
    // Fill the rest
    for ($i = 4; $i < $length; $i++) {
        $password .= $chars[rand(0, 71)];
    }
    
    return str_shuffle($password);
}

// PHPMailer function
function sendCredentialsEmailPHPMailer($studentName, $email, $username, $password) {
    try {
        // Include PHPMailer classes
        require_once 'vendor/autoload.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'rozzo4968@gmail.com';
        $mail->Password   = 'elduyrelyltgjhdr';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        
        // Recipients
        $mail->setFrom('rozzo4968@gmail.com', 'Student Account System');
        $mail->addAddress($email, $studentName);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Student Account Credentials';
        
        $mail->Body    = "
            <html>
            <body>
                <h2>🎓 Student Account Created</h2>
                <p>Dear <strong>{$studentName}</strong>,</p>
                <p>Your student account has been successfully created! Below are your login credentials:</p>
                
                <div style='background: #f8f9fa; padding: 20px; border-left: 4px solid #1e3a8a; margin: 20px 0;'>
                    <h3>📋 Account Information</h3>
                    <p><strong>Username:</strong> {$username}</p>
                    <p><strong>Password:</strong> <code style='background: #e9ecef; padding: 5px 10px; border-radius: 3px;'>{$password}</code></p>
                    <p><strong>Role:</strong> Student</p>
                </div>
                
                <p><strong>📝 Important Notes:</strong></p>
                <ul>
                    <li>Please change your password after first login for security</li>
                    <li>Keep your credentials safe and do not share them with others</li>
                </ul>
                
                <p>Best regards,<br>Student Account System</p>
            </body>
            </html>";
        
        $mail->AltBody = "
            Dear {$studentName},
            
            Your student account has been successfully created! Below are your login credentials:
            
            Username: {$username}
            Password: {$password}
            Role: Student
            
            Please change your password after first login for security.
            
            Best regards,
            Student Account System
        ";
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log('PHPMailer Error: ' . $e->getMessage());
        return false;
    }
}

// PHP mail fallback function
function sendCredentialsEmailPHP($studentName, $email, $username, $password) {
    $to = $email;
    $subject = 'Your Student Account Credentials';
    
    $message = "
    Dear {$studentName},
    
    Your student account has been successfully created! Below are your login credentials:
    
    Username: {$username}
    Password: {$password}
    Role: Student
    
    Please change your password after first login for security.
    
    Best regards,
    Student Account System
    DCI Administration
    ";
    
    $headers = [
        'From: Student Account System <rozzo4968@gmail.com>',
        'Reply-To: rozzo4968@gmail.com',
        'X-Mailer: PHP/' . phpversion(),
        'Content-Type: text/plain; charset=UTF-8'
    ];
    
    return mail($to, $subject, $message, implode("\r\n", $headers));
}
?>
