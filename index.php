<?php
require_once 'includes/funcoes.php';
protect_page();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindPanel - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <?php
            // Define a página atual para ser usada no header e no conteúdo
            $page = isset($_GET['page']) ? $_GET['page'] : 'inicio';
            include 'includes/header.php'; 
            ?>
            <div class="content">
                <?php
                $page_path = "pages/{$page}.php";

                if (file_exists($page_path)) {
                    include $page_path;
                } else {
                    echo "<h2>Página não encontrada</h2>";
                }
                ?>
            </div>
        </main>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>