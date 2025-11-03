<?php
admin_only();

// Adicionar usuário
if (isset($_POST['add_user'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $nivel = $_POST['nivel'];

    $stmt = $pdo->prepare("INSERT INTO users (nome, email, senha, nivel) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senha, $nivel]);
}

// Excluir usuário
if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<h3>Adicionar Novo Usuário</h3>
<form action="index.php?page=gerenciar_usuarios" method="POST">
    <input type="hidden" name="add_user" value="1">
    <div class="input-group">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" required>
    </div>
    <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
    </div>
    <div class="input-group">
        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required>
    </div>
    <div class="input-group">
        <label for="nivel">Nível</label>
        <select id="nivel" name="nivel">
            <option value="user">Usuário</option>
            <option value="admin">Administrador</option>
        </select>
    </div>
    <button type="submit">Adicionar</button>
</form>

<h3>Lista de Usuários</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Nível</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['nome']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo $user['nivel']; ?></td>
                <td>
                    <a href="index.php?page=gerenciar_usuarios&delete_user=<?php echo $user['id']; ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>