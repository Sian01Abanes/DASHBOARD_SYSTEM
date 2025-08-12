<?php
session_start();
include 'config.php';

// Registration
if (isset($_POST['register'])) {
    $f_name = $conn->real_escape_string($_POST['new_f_name']);
    $l_name = $conn->real_escape_string($_POST['new_l_name']);
    $email = $conn->real_escape_string($_POST['new_email']);
    $password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // Check if email exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check && $check->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists!']);
        exit();
    }

    $sql = "INSERT INTO users (f_name, l_name, email, password) VALUES ('$f_name', '$l_name', '$email', '$password')";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Registration successful!', 'redirect' => 'index.php']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $conn->error]);
    }
    exit();
}

// Login
if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Admin login
    if ($email === 'admin@gmail.com' && $password === '11111111') {
        $_SESSION['admin'] = true;
        echo json_encode(['success' => true, 'message' => 'Admin login successful!', 'redirect' => '../ADMIN_PAGE/admin_panel.php']);
        exit();
    }

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['id'];
            $_SESSION['f_name'] = $row['f_name'];
            echo json_encode(['success' => true, 'message' => 'Login successful!', 'redirect' => '../USER_PAGE/user_panel.php']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid password!']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found!']);
    }
    exit();
}
?>
