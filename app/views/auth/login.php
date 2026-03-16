<?php

// mapa de URLS nos links e na action no formalulario 
$urlLogin = (BASE_URL === '' ? '' : BASE_URL . '/') . 'index.php?c=auth&a=login';
$urlRegister = (BASE_URL === '' ? '' : BASE_URL . '/') . 'index.php?c=auth&a=register';
$urlMapa = (BASE_URL === '' ? '' : BASE_URL . '/') . 'index.php?c=mapa';

//mensagens vindas da sessão ( definida na nossa controller)
$erro = $_SESSION['erro_login'] ?? null;
$sucesso = $_SESSION['sucesso_cadastro'] ?? null;

//Limpando a sessão apos exibir erros 
if (isset($_SESSION['erro_login'])) unset($_SESSION['erro_login']);
if (isset($_SESSION['sucesso_cadastro'])) unset($_SESSION['sucesso_cadastro']);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Reserva de Salas</title>

    <!-- CAMINHO ABSOLUTO COM NOME DO PROJETO -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/auth.css">
</head>

<body class="auth-body">

    <div class="auth-card">
        <h1>Sistema de Reserva de Salas</h1>
        <h2>Entrar</h2>
        <?php // exibe a mensagem de erro de Login 
        ?>
        <?php if ($erro): ?>
            <p class="auth-erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>
        <?php // exibir a mensagem de sucesso de cadastro 
        ?>
        <?php if ($sucesso) : ?>
            <p class="auth-sucesso"><?= htmlspecialchars($sucesso) ?></p>
        <?php endif; ?>
        <form id="form-login" method="post" action="<?= htmlspecialchars($urlLogin) ?>">
            <div class="form-group">
                <label>Email</label>
                <input type="email" placeholder="Digite seu email" name="email" required>
            </div>

            <div class="form-group">
                <label>Senha</label>
                <input type="password" placeholder="Digite sua senha" name="senha" require>
            </div>

            <button type="submit" class="btn-primary">
                Entrar
            </button>
        </form>

        <p class="auth-link">
            Não tem conta?
            <a href="<?= htmlspecialchars($urlRegister) ?>">Cadastre-se</a>
        </p>
    </div>

</body>

</html>