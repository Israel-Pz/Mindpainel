<?php
$user_id = $_SESSION['user_id'];

// Paginação
$por_pagina = 10;
$pagina_atual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$inicio = ($pagina_atual - 1) * $por_pagina;

// Busca as consultas do usuário
$stmt = $pdo->prepare("SELECT * FROM consultas WHERE usuario_id = ? ORDER BY data_consulta DESC LIMIT ?, ?");
$stmt->execute([$user_id, $inicio, $por_pagina]);
$consultas = $stmt->fetchAll();

// Total de consultas
$total_consultas = $pdo->query("SELECT count(*) FROM consultas WHERE usuario_id = $user_id")->fetchColumn();
$total_paginas = ceil($total_consultas / $por_pagina);
?>

<h3>Histórico de Consultas</h3>

<table>
    <thead>
        <tr>
            <th>Tipo</th>
            <th>Valor Consultado</th>
            <th>Data</th>
            <th>Resultado</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($consultas as $consulta): ?>
            <tr>
                <td><?php echo $consulta['tipo']; ?></td>
                <td><?php echo $consulta['valor_consultado']; ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($consulta['data_consulta'])); ?></td>
                <td><pre><?php echo json_encode(json_decode($consulta['resultado']), JSON_PRETTY_PRINT); ?></pre></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="paginacao">
    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
        <a href="index.php?page=historico&p=<?php echo $i; ?>" class="<?php echo ($i === $pagina_atual) ? 'active' : ''; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
</div>