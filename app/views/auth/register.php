<?php

// mapa de URLS nos links e na action no formalulario 
$urlLogin = (BASE_URL === '' ? '' : BASE_URL . '/') . 'index.php?c=auth&a=login';
$urlRegister = (BASE_URL === '' ? '' : BASE_URL . '/') . 'index.php?c=auth&a=register';

//mensagens vindas da sessão ( definida na nossa controller)
$erro = $_SESSION['erro_cadastro'] ?? null;

//Limpando a sessão apos exibir erros 
if (isset($_SESSION['erro_cadastro'])) unset($_SESSION['erro_cadastro']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro - Sistema de Reserva de Salas</title>

    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/base.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/auth.css">
</head>

<body class="auth-body">

    <div class="auth-card">
        <h1>Sistema de Reserva de Salas</h1>
        <h2>Criar conta</h2>

        <?php if ($erro) : ?>
            <p class="auth-erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars($urlRegister) ?>">
            <div class="form-group">
                <label>Nome</label>
                <input type="text" placeholder="Digite seu nome completo" name="nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" placeholder="Digite seu email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Senha</label>
                <input type="password" placeholder="Crie uma senha (min. 6 caractere)" name="senha" require>
            </div>

            <div class="form-group">
                <label>Confirmar senha</label>
                <input type="password" placeholder="Repita sua senha" name="confirmar_senha" required>
            </div>

            <button type="submit" class="btn-primary">
                Cadastrar
            </button>
        </form>

        <p class="auth-link">
            Já tem conta?
            <a href="<?= htmlspecialchars($urlLogin)?>">Entrar</a>
        </p>
    </div>

</body>

</html>