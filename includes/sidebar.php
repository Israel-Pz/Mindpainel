<aside class="sidebar">
    <div class="logo">
        <a href="index.php">MindPanel</a>
    </div>
    <nav>
        <ul>
            <li><a href="index.php?page=inicio">Início</a></li>
            <li><a href="index.php?page=consultar_cpf">Consultar CPF</a></li>
            <li><a href="index.php?page=consultar_cnpj">Consultar CNPJ</a></li>
            <li><a href="index.php?page=historico">Histórico</a></li>
            <?php if (is_admin()): ?>
                <li><a href="index.php?page=gerenciar_usuarios">Gerenciar Usuários</a></li>
            <?php endif; ?>
            <li><a href="index.php?page=configuracoes">Configurações</a></li>
            <li><a href="logout.php">Sair</a></li>
        </ul>
    </nav>
</aside>