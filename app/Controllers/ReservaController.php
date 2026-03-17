<?php


/**
 * Função de Controlar as reservas.
 *  
*/

class ReservaController 
{
    public function salasDisponiveis() : void
    {
        // Garante que a resposta seja interpretada como JSON pelo Navegador/front-end
        header('Content-type: aplication/json; charset=utf-8');

        //Garante que apenas usaurios autenticados  pode consultar disponibilidades
        if(!isset($_SESSION['usuario_id'])){
            echo json_encode([]);
            return;
        }

        // Lê e normaliza parametros da URL (evitar espaços em branco)
        $data = trim($_GET['data'] ?? '');
        $hora_inicio = trim($_GET['hora_inicio'] ?? '');
        $hora_fim = trim($_GET['hora_fim'] ?? '');

        // Rejeitar requisições com  parametros faltando ou intrvalo incoerente
        if ($data === '' || $hora_inicio === '' || $hora_fim === '' || $hora_fim <= $hora_inicio){
            echo json_encode([]);
            return;
        }

        // Consultar quais salas já estão reservadas no intsrevalo  informado
        $reservaModel = new ReservaModel();
        $salaModel = new SalaModel();
        $ocupadas = $reservaModel->salaIdsOcupadasNoHorario($data, $hora_inicio, $hora_fim);
        $todas = $salaModel->listarTodas();

        // Filtrar: Incluir na resposta so as salas cujo o ID não esta em $ocupadas
        $disponiveis = [];
        foreach ($todas as $sala) {
            if(!in_array( $sala['id'], $ocupadas, true)) {
                $disponiveis[] = ['id' => $sala['id'], 'nome' => $sala['nome']];
            }
        }
        echo json_encode($disponiveis);
    }

    /**
     * Processa a criação de uma nova reserva( apenas via POST) 
    */

    public function criar() :void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . urlIndex() . '?c=minhas-reservas');
            exit;
        }

        // Proteção de rota só o usuario logado pode criar reservas
        exigirLogin();

        // Dados vindos do Formulario (modal Nova reserva)
        $sala_id = isset($_POST['sala']) ? $_POST['sala'] : 0;
        $data = trim($_POST['data'] ?? '');
        $hora_inicio = trim($_POST['hora_inicio'] ?? '');
        $hora_fim = trim($_POST['hora_fim'] ?? '');
        $observacoes = trim($_POST['observacoes'] ?? '');

        // validação de campos vazios
        if($sala_id <= 0 || $data === '' || $hora_inicio === '' || $hora_fim === '') {
            $_SESSION['erro_reserva'] = 'Preencha sala, data e horários.';
            header('Location: '. urlIndex() . '?c=minhas-reservas');
            exit;
        }

        // Validação de data que não pode ser no passado
        $hoje = date('Y-m-d');
        if($data < $hoje) {
            $_SESSION['erro_reserva'] = 'A data da reserva não pode ser no passado.';
            header('Location: '. urlIndex() . '?c=minhas-reservas');
            exit;
        }

        //Validação de horario.
        if($hora_fim <= $hora_inicio) {
            $_SESSION['erro_reserva'] = 'O horário de término  deve ser após o horário de Inicio.';
            header('Location: '. urlIndex() . '?c=minhas-reservas');
            exit;
        }

        // Instancia do modelo de reserva para validar disponibilidade da sala no horario informado
        $reservaModel = new ReservaModel();

        // Validação de disponibilidade da sala no horario informado
        if(!$reservaModel->salasDisponiveis($sala_id, $data, $hora_inicio, $hora_fim)){
            // A sala não esta disponivel nesse horario
            $_SESSION['erro_reserva'] = 'A sala selecionada não está disponível nesse horário.';
            // Redireciona de volta para a tela de minhas reservas com a mensagem de erro
            header('Location: '. urlIndex() . '?c=minhas-reservas');
            exit;
        }
        try{
            // Criar a reserva no banco de dados
            $usuario_id = $_SESSION['usuario_id'];
            // O status inicial da reserva sempre sera 'confirmada'
            $reservaModel->criar($usuario_id, $sala_id, $data, $hora_inicio, $hora_fim, $observacoes);
            // Limpa mensagens de erro anteriores e seta mensagem de sucesso
            unset($_SESSION['erro_reserva']);
            $_SESSION['sucesso_reserva'] = 'Reserva criada com sucesso!';
            // Redireciona de volta para a tela de minhas reservas com a mensagem de sucesso
            header('Location: '. urlIndex() . '?c=minhas-reservas');
        } catch (Exception $e) {
            $_SESSION['erro_reserva'] = 'Ocorreu um erro ao criar a reserva: ' . $e->getMessage();
        }

         header('Location: '. urlIndex() . '?c=minhas-reservas'); 
         exit;

    }

}
