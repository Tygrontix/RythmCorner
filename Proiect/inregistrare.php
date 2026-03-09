<?php
include 'db.php';

$eroare = "";
$succes = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $parola = $_POST['parola'];

    if (empty($username) || empty($email) || empty($parola)) {
        $eroare = "Completează toate câmpurile!";
    } else {

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $eroare = "Email sau username deja folosit!";
        } else {

            $parola_hash = password_hash($parola, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, email, parola) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $parola_hash);

            if ($stmt->execute()) {
                // Login automat
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['username'] = $username;

                // Redirecționare
                $allowed_pages = ['homepage.php', 'magazin.php'];
                $redirect = isset($_GET['redirect']) && in_array($_GET['redirect'], $allowed_pages) ? $_GET['redirect'] : 'homepage.php';
                header("Location: $redirect");
                exit();
            } else {
                $eroare = "Eroare la crearea contului!";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<head> 
    <title>RythmCorner - Inregistrare</title> 
    <link rel="stylesheet" href="CSS/inregistrare.css">
    <script src="https://kit.fontawesome.com/2fc0e8b0f0.js" crossorigin="anonymous"></script>
</head>     
    <body> 
        <div class="box">
            <div class="logo"></div>
            <form method="POST"> 
                <h2>Creaza un cont</h2>
                <p>Nume de utilizator *</p>
                <input type="text" name="username" required> 
                <p>E-mail *</p>
                <input type="email" name="email" required> 

                <p>Parola *</p>
                <div class="cutie_parola">
                    <input type="password" name="parola" class="input_parola" required>
                    <i class="fa-regular fa-eye ochi_parola"></i>
                </div>

                <p class="redirectionare_autentificare"> Ai deja cont?
                    <a href="autentificare.php?redirect=homepage.php">Intra in contul tau</a>
                </p>
                <button class="signin_submit">Inregistrare</button>

                <div class="login_social">
                    <button class="social google">
                        <i class="fa-brands fa-google"></i> Google
                    </button>
                    <button class="social apple">
                        <i class="fa-brands fa-apple"></i> Apple
                    </button>
                    <button class="social facebook">
                        <i class="fa-brands fa-facebook-f"></i> Facebook
                    </button>
                </div>
            </form> 
            
            <?php if ($eroare): ?> 
                <div class="eroare"><?= $eroare ?></div> 
            <?php endif; ?> 

            <?php if ($succes): ?> 
                <div class="succes"><?= $succes ?></div> <?php endif; ?> 
        </div>

        <script src="JS/script_ochi_parola.js"></script>

    </body> 
</html>
