<?php
require_once 'includes/funcoes.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    $login_success = false;

    if ($user) {
        // Verifica a senha com o hash seguro
        if (password_verify($senha, $user['senha'])) {
            $login_success = true;
        } 
        // Fallback: Se a senha no banco for 'admin' (texto puro), atualiza o hash
        else if ($user['senha'] === 'admin' && $senha === 'admin') {
            $new_hash = password_hash($senha, PASSWORD_DEFAULT);
            $update_stmt = $pdo->prepare("UPDATE users SET senha = ? WHERE id = ?");
            $update_stmt->execute([$new_hash, $user['id']]);
            $login_success = true;
        }
    }

    if ($login_success) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nome'] = $user['nome'];
        $_SESSION['user_nivel'] = $user['nivel'];
        header('Location: index.php');
        exit();
    } else {
        $error = 'Email ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindPanel - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h1>MindPanel</h1>
            <?php if ($error): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            <form action="login.php" method="POST">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required>
                </div>
                <button type="submit">Entrar</button>
            </form>
        </div>
    </div>
</body>
</html>