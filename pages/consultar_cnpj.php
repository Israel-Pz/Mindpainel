<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cnpj = $_POST['cnpj'];

    // Simulação de dados fictícios
    $resultado = json_encode([
        'razao_social' => 'Empresa Exemplo Ltda.',
        'nome_fantasia' => 'Empresa Exemplo',
        'situacao' => 'Ativa'
    ]);

    // Salva a consulta no banco de dados
    $stmt = $pdo->prepare("INSERT INTO consultas (tipo, valor_consultado, resultado, usuario_id) VALUES (?, ?, ?, ?)");
    $stmt->execute(['CNPJ', $cnpj, $resultado, $_SESSION['user_id']]);

    echo "<h3>Resultado da Consulta</h3>";
    echo "<pre>" . json_encode(json_decode($resultado), JSON_PRETTY_PRINT) . "</pre>";
} else {
?>
<form action="index.php?page=consultar_cnpj" method="POST">
    <div class="input-group">
        <label for="cnpj">CNPJ</label>
        <input type="text" id="cnpj" name="cnpj" required>
    </div>
    <button type="submit">Consultar</button>
</form>
<?php
}
?>