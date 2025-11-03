<header class="header">
    <div class="header-content">
        <button id="menu-toggle" class="menu-toggle-btn">&#9776;</button>
        <h2><?php echo ucfirst(str_replace('_', ' ', $page)); ?></h2>
        <div class="user-info">
            <span>Olá, <?php echo $_SESSION['user_nome']; ?></span>
        </div>
    </div>
</header>