<?php 


/**
 * Responsalvel pela comunicação com a tabela de reservas no banco 
*/

require_once CONFIG_PATH .'/conexao.php';

class ReservaModel 
{
    /**
     * Conexão com o PDO 
     * @var PDO
    */

    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }


    /**
     * Listar todas as reservas cadstradaa, com o nome da sala
     */
    public function listarTodas() :array {
        
        $sql = "SELECT r.id, r.sala_id, r.data_reserva, r.hora_inicio, r.hora_fim, r.observacoes, r.status, s.nome AS sala_nome
                FROM reservas r
                INNER JOIN salas s ON r.sala_id = s.id
                ORDER BY r.data_reserva DESC, r.hora_inicio DESC
        ";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
    

    /**
     * Listar apenas as reservas  do usuario  informado
     */
    public function listarPorUsuario($usuario_id): array {

        $sql =  "SELECT r.id, r.sala_id, r.data_reserva, r.hora_inicio, r.hora_fim, r.observacoes, r.status, s.nome AS sala_nome
                FROM reservas r
                INNER JOIN salas s ON r.sala_id = s.id
                WHERE r.usuario_id = :usuario_id -- :usuario_id é nosso placeholders igual o ?
                ORDER BY r.data_reserva DESC, r.hora_inicio DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        return $stmt->fetchAll();
    }


    /**
     * Retornar os Ids de Sala em uso em um periodo de tempo    
     * 
    */

    public function salaIdsEmUsoAgora() : array {

        $sql = "SELECT DISTINCT sala_id FROM reservas
                WHERE data_reserva = CURDATE()
                    AND CURTIME() >= hora_inicio
                    AND CURTIME () < hora_fim
                    AND status IN  ('pendente', 'confirmado')
        
        ";
        $stmt = $this->pdo->query($sql);
        return array_column($stmt->fetchAll(), 'sala_id');
    }

    /**
     * Responsavel por trazer os ids  das salas ocupadas ( com reserva ativa) no horario informado 
     * Usado na hora de filtrar no formulario de reserva 
    */

    public function salaIdsOcupadasNoHorario($data_reserva, $hora_inicio, $hora_fim) : array {
        $sql = " SELECT DISTINCT sala_id FROM reservas
                 WHERE data_reserva = :data_reserva
                    AND status IND ('pendente','confirmada')
                    AND hora_inicio < :hora_fim
                    AND  hora_fim > :hora_inicio
        
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'data_reserva' => $data_reserva,
            'hora_inicio' => $hora_inicio,
            'hora_fim' => $hora_fim,
        ]);

        return array_map('intval', array_column($stmt->fetchAll(), 'sala_id'));

    }

    /** 
     *  Veridicar se a sala esta dispnivel no diae horario 
    */

    public function salaDisponivel ($sala_id, $data_reserva, $hora_inicio, $hora_fim, $excluir_reserva_id = null): bool {
        $sql = " SELECT COUNT(*) FROM reservas
                 WHERE sala_id = :sala_id
                    AND data_reserva = :data_reserva
                    AND status IND ('pendente','confirmada')
                    AND hora_inicio < :hora_fim
                    AND  hora_fim > :hora_inicio
        
        ";

        $params =[
            'sala_id' => $sala_id,
            'data_reserva' => $data_reserva,
            'hora_inicio' => $hora_inicio,
            'hora_fim' => $hora_fim,
        ];
        if($excluir_reserva_id !== null) {
            $sql .= "AND id != :excluir_id";
            $params['excluir_id'] = $excluir_reserva_id;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $count = $stmt->fetchColumn();
        return $count === 0;
    }

    /**
     * Criar uma Reserva no banco 
     * Status inicial sempre sera confirmada
    */
    public function criar($usuario_id, $sala_id,$data_reserva, $hora_inicio, $hora_fim,
     $observacoes) :void
    {
        $sql = "INSERT INTO reservas ( ususario_id, sala_id,  data_reserva, hora_inicio, hora_fim, observacoes, status)
                VALUES (:ususario_id, :sala_id,  :data_reserva, :hora_inicio, :hora_fim, :observacoes, 'confirmada')";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $usuario_id,
            'sala_id' => $sala_id,
            'data_reserva' => $data_reserva,
            'hora_inicio' => $hora_inicio,
            'hora_fim' => $hora_fim,
            'observacoes' => $observacoes,

        ]);
    }


}


