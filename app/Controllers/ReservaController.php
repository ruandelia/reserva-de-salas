<?php

/* 
    * Controlador responsável por lidar com as requisições relacionadas às reservas
    * Ele recebe as requisições, interage com o modelo de reserva e retorna as respostas adequadas
    * 
    * Ele é o intermediário entre a camada de visualização (views) e a camada de modelo (models)
    * Ele processa os dados recebidos das views, chama os métodos do modelo para manipular os dados e retorna as respostas para as views
    * 
    * Ele é responsável por garantir que as regras de negócio sejam aplicadas corretamente ao lidar com as reservas
    * Ele pode validar os dados recebidos, verificar permissões de acesso, lidar com erros e garantir que as operações sejam realizadas de forma segura e eficiente
    * 
    * Em resumo, o controlador de reserva é a peça central que conecta a interface do usuário com a lógica de negócios relacionada às reservas, garantindo que as operações sejam realizadas corretamente e que os usuários tenham uma experiência fluida ao interagir com o sistema de reservas.
*/


class ReservaController {

    public function salasDisponiveis() : void{
        header('Content-Type: application/json; charset=utf-8');
        if(!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Usuário não autenticado']);
            return;
        }
        // Lê e normaliza os parâmetros de entrada
        $data = trim($_GET['data'] ?? '');
        $hora_inicio = trim($_GET['hora_inicio'] ?? '');
        $hora_fim = trim($_GET['hora_fim'] ?? '');

        // Valida os parâmetros de entrada
        if($data === '' || $hora_inicio === '' || $hora_fim === '' || $hora_fim <= $hora_inicio) {
            http_response_code(400);
            echo json_encode(['error' => 'Parâmetros de data e horário são obrigatórios']);
            return;
        }

        $reservaModel = new ReservaModel();
        $salaModel = new SalaModel();
        $ocupadas = $reservaModel->salaIdsOcupadasNoHorario($data, $hora_inicio, $hora_fim);
        $todas = $salaModel->listarTodas();

        $disponiveis = [];
        foreach($todas as $sala) {
            if(!in_array($sala['id'], $ocupadas, true)) {
                $disponiveis[] = $sala;
            }
        }

        echo json_encode($disponiveis); 
    }

}