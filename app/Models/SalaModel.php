<?php
/**
 * 
 * Responsalvel por toda comunicação com a tabela de "SALAS" no banco de dados. 
 * 
*/

require_once CONFIG_PATH .'/conexao.php';



class SalaModel 
{
    /**
     * Conexão PDO usada para executar as queries
     * @var PDO
    */
    private PDO $pdo;

    /**
     * Construtor: ao fazer um new SalaModel(), pega $pdo global e guardar em $this->pdo.
    */

    public function __construct()
    {
        global $pdo;
        if($pdo === null || !$pdo instanceof PDO){
            throw new \RuntimeException(
                ' Conexão com o banco não esta disponivel. Veirifique config/conexao.php'
            );
        }
        $this->pdo = $pdo;
    }


    /**
     * Listar todas as salas cadastradas no banco 
    */

    public function listarTodas() : array
    {
        // Monta a consulta SQL
        $sql = " SELECT id, nome, capacidade, andar, recursos, status
            FROM salas
            ORDER BY nome ASC;
        ";

        // excuta a query usando a conexão do banco 
        $stmt = $this->pdo->query($sql);

        // retorno todas as linhas como array de arrays associativos.
        return $stmt->fetchAll();

    }
}