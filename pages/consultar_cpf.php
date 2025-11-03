<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cpf = $_POST['cpf'];

    // Simulação de dados fictícios
    $resultado = json_encode([
        'nome' => 'João da Silva',
        'data_nascimento' => '1990-01-01',
        'situacao' => 'Regular'
    ]);

    // Salva a consulta no banco de dados
    $stmt = $pdo->prepare("INSERT INTO consultas (tipo, valor_consultado, resultado, usuario_id) VALUES (?, ?, ?, ?)");
    $stmt->execute(['CPF', $cpf, $resultado, $_SESSION['user_id']]);

    echo "<h3>Resultado da Consulta</h3>";
    echo "<pre>" . json_encode(json_decode($resultado), JSON_PRETTY_PRINT) . "</pre>";
} else {
?>
<form action="index.php?page=consultar_cpf" method="POST">
    <div class="input-group">
        <label for="cpf">CPF</label>
        <input type="text" id="cpf" name="cpf" required>
    </div>
    <button type="submit">Consultar</button>
</form>
<?php
}
?>