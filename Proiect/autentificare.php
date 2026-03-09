<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user = trim($_POST['user']);
    $parola = $_POST['parola'];
    $redirect = $_POST['redirect'] ?? 'homepage.php';

    $stmt = $conn->prepare(
        "SELECT id, username, parola FROM users 
         WHERE email = ? OR username = ?"
    );
    $stmt->bind_param("ss", $user, $user);
    $stmt->execute();
    $result = $stmt->get_result();
    $u = $result->fetch_assoc();

    if ($u && password_verify($parola, $u['parola'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['username'] = $u['username'];

        header("Location: $redirect");
        exit;
    } else {
        header("Location: $redirect?login=error");
        exit;
    }
}
