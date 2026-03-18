<?php 

/**
 * Funções auxiliares pelos controllers
 */

function urlIndex(): string {
    return (BASE_URL === '' ? '' : BASE_URL . '/') . 'index.php';
}

/**
 * Redireciona o usuário para a tela de login se não estiver logado
 */

function exigirLogin(): void {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ' . urlIndex() . '?c=auth&a=login');
        exit;
    }
}