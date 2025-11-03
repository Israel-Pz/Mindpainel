<?php
// Inicia a sessão
session_start();

// Inclui o arquivo de conexão com o banco de dados
require_once 'conexao.php';

// Função para verificar se o usuário está logado
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

// Função para redirecionar para a página de login se não estiver logado
function protect_page()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

// Função para verificar se o usuário é administrador
function is_admin()
{
    return (is_logged_in() && $_SESSION['user_nivel'] === 'admin');
}

// Função para proteger páginas de administradores
function admin_only()
{
    if (!is_admin()) {
        header('Location: index.php');
        exit();
    }
}

// Função para gerar uma resposta de IA (placeholder)
function gerarRespostaIA($texto)
{
    // TODO: Implementar a lógica de conexão com a API de IA no futuro
    return "Esta é uma resposta de IA para: " . htmlspecialchars($texto);
}
?>