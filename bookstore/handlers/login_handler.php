<?php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = cleanInput($_POST['username']);
    $password = $_POST['password'];
    
    $errorMessages = array();
    
    // Validation
    if (empty($username)) {
        $errorMessages[] = "Username is required";
    }
    
    if (empty($password)) {
        $errorMessages[] = "Password is required";
    }
    
    if (empty($errorMessages)) {
        // Prepare SQL statement
        $query = "SELECT user_id, name, username, password_hash FROM users WHERE username = ?";
        
        if ($stmt = mysqli_prepare($db_connection, $query)) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $user_id, $name, $user_name, $password_hash);
                    
                    if (mysqli_stmt_fetch($stmt)) {
                        if (password_verify($password, $password_hash)) {
                            // Login successful
                            $_SESSION["logged_in"] = true;
                            $_SESSION["user_id"] = $user_id;
                            $_SESSION["username"] = $user_name;
                            $_SESSION["name"] = $name;
                            
                            header("location: ../pages/catalog.php");
                            exit();
                        } else {
                            $errorMessages[] = "Invalid username or password";
                        }
                    }
                } else {
                    $errorMessages[] = "Invalid username or password";
                }
            } else {
                $errorMessages[] = "Something went wrong. Please try again.";
            }
            
            mysqli_stmt_close($stmt);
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
            <title>Login Failed</title>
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
                <h2 class="error-heading">Login Failed</h2>
                <ul class="error-items">';
        
        foreach ($errorMessages as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        
        echo '</ul>
                <a href="../pages/login.html" class="back-link">Back to Login</a>
            </div>
        </body>
        </html>';
    }
}
?>