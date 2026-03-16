<?php

/**
 * Model Usuario 
 * 
 * Responsavel pela tabela usuario, busca e criar ou altera usuario
 * senha ao criar usar a hash e quando loga veryfica no controller 
 */


require_once CONFIG_PATH .'/conexao.php';


class UsuarioModel
{

    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    //Busca do usario pelo email

    public function buscarPorEmail(string $email): ?array
    {
        $sql = "SELECT id, nome, email, senha FROM  usuarios WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);

        // retorna um array/null de uma linha 
        $row = $stmt->fetch();
        // Converte o false em null para retornar sempre um array ou null
        return $row ?: null;
    }

    public function criar(string $nome, string $email, string $senhaHash): bool
    {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (? ,? ,?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nome, $email, $senhaHash]);
        return true;
    }




}