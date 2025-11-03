<?php
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE users SET nome = ?, email = ? WHERE id = ?");
    $stmt->execute([$nome, $email, $user_id]);

    if (!empty($_POST['senha'])) {
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET senha = ? WHERE id = ?");
        $stmt->execute([$senha, $user_id]);
    }

    $_SESSION['user_nome'] = $nome;
    echo "<p class='success'>Informações atualizadas com sucesso!</p>";
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<h3>Configurações Pessoais</h3>
<form action="index.php?page=configuracoes" method="POST">
    <div class="input-group">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" value="<?php echo $user['nome']; ?>" required>
    </div>
    <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>
    </div>
    <div class="input-group">
        <label for="senha">Nova Senha (deixe em branco para não alterar)</label>
        <input type="password" id="senha" name="senha">
    </div>
    <button type="submit">Salvar</button>
</form>