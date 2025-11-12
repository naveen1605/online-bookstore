<?php
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = cleanInput($_POST['fullname']);
    $username = cleanInput($_POST['username']);
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errorMessages = array();
    
    // Validation
    if (empty($fullname) || strlen($fullname) < 3) {
        $errorMessages[] = "Full name must be at least 3 characters long";
    }
    
    if (empty($username) || strlen($username) < 3) {
        $errorMessages[] = "Username must be at least 3 characters long";
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $errorMessages[] = "Username can only contain letters, numbers, and underscores (3-20 characters)";
    }
    
    if (empty($email)) {
        $errorMessages[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessages[] = "Invalid email format";
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errorMessages[] = "Password must be at least 6 characters long";
    }
    
    if ($password !== $confirm_password) {
        $errorMessages[] = "Passwords do not match";
    }
    
    // Check for duplicate username or email
    if (empty($errorMessages)) {
        $check_query = "SELECT user_id FROM users WHERE username = ? OR email = ?";
        
        if ($check_stmt = mysqli_prepare($db_connection, $check_query)) {
            mysqli_stmt_bind_param($check_stmt, "ss", $username, $email);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if (mysqli_stmt_num_rows($check_stmt) > 0) {
                $errorMessages[] = "Username or email already exists";
            }
            
            mysqli_stmt_close($check_stmt);
        }
    }
    
    // Insert new user
    if (empty($errorMessages)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $insert_query = "INSERT INTO users (name, username, email, password_hash) VALUES (?, ?, ?, ?)";
        
        if ($insert_stmt = mysqli_prepare($db_connection, $insert_query)) {
            mysqli_stmt_bind_param($insert_stmt, "ssss", $fullname, $username, $email, $hashed_password);
            
            if (mysqli_stmt_execute($insert_stmt)) {
                mysqli_stmt_close($insert_stmt);
                terminateConnection();
                
                // Success page
                echo '<!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Registration Successful</title>
                    <link rel="stylesheet" href="../assets/styles.css">
                    <style>
                        .success-wrapper {
                            max-width: 500px;
                            margin: 100px auto;
                            padding: 40px;
                            background: white;
                            border-radius: 8px;
                            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
                            text-align: center;
                        }
                        .success-symbol {
                            font-size: 80px;
                            margin-bottom: 20px;
                            color: #34a853;
                        }
                        .success-heading {
                            color: #34a853;
                            font-size: 32px;
                            margin-bottom: 16px;
                            font-weight: 600;
                        }
                        .success-info {
                            color: #5f6368;
                            margin-bottom: 30px;
                            font-size: 16px;
                            line-height: 1.6;
                        }
                        .success-link {
                            display: inline-block;
                            padding: 14px 40px;
                            background: #1a73e8;
                            color: white;
                            text-decoration: none;
                            border-radius: 4px;
                            font-weight: 500;
                            transition: background 0.2s;
                        }
                        .success-link:hover {
                            background: #1557b0;
                        }
                    </style>
                </head>
                <body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center;">
                    <div class="success-wrapper">
                        <div class="success-symbol">CHECK</div>
                        <h2 class="success-heading">Registration Successful!</h2>
                        <p class="success-info">Welcome to BookStore, ' . htmlspecialchars($fullname) . '! Your account has been created successfully.</p>
                        <a href="../pages/login.html" class="success-link">Sign In Now</a>
                    </div>
                </body>
                </html>';
                exit();
            } else {
                $errorMessages[] = "Something went wrong. Please try again.";
            }
            
            mysqli_stmt_close($insert_stmt);
        }
    }
    
    terminateConnection();
    
    // Display errors
    if (!empty($errorMessages)) {
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Registration Failed</title>
            <link rel="stylesheet" href="../assets/styles.css">
            <style>
                .error-wrapper {
                    max-width: 500px;
                    margin: 100px auto;
                    padding: 40px;
                    background: white;
                    border-radius: 8px;
                    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
                    text-align: center;
                }
                .error-symbol {
                    font-size: 64px;
                    margin-bottom: 20px;
                    color: #ea4335;
                }
                .error-heading {
                    color: #ea4335;
                    font-size: 28px;
                    margin-bottom: 20px;
                    font-weight: 600;
                }
                .error-items {
                    text-align: left;
                    margin: 20px 0;
                    color: #202124;
                }
                .error-items li {
                    margin: 10px 0;
                    line-height: 1.6;
                }
                .back-link {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 12px 30px;
                    background: #1a73e8;
                    color: white;
                    text-decoration: none;
                    border-radius: 4px;
                    font-weight: 500;
                    transition: background 0.2s;
                }
                .back-link:hover {
                    background: #1557b0;
                }
            </style>
        </head>
        <body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center;">
            <div class="error-wrapper">
                <div class="error-symbol">X</div>
                <h2 class="error-heading">Registration Failed</h2>
                <ul class="error-items">';
        
        foreach ($errorMessages as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        
        echo '</ul>
                <a href="../pages/register.html" class="back-link">Back to Registration</a>
            </div>
        </body>
        </html>';
    }
}
?>