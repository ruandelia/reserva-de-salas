<?php

/**
 * Função de Controlar as reservas.
 */

class ReservaController
{
    public function salasDisponiveis(): void
    {
        // Garante que a resposta seja interpretada como JSON pelo Navegador/front-end
        header('Content-type: aplication/json; charset=utf-8');

        // Garante que apenas os usuarios autenticados pode consultar possibilidades
        if (!isset($_SESSION['usuario_id'])) {
            echo json_encode([]);
            return;
        }

        // Lê as informações e normaliza parametros da URL (evitar espaços em branco)
        $data = trim($_GET['data'] ?? '');
        $hora_inicio = trim($_GET['hora_inicio'] ?? '');
        $hora_fim = trim($_GET['hora_fim'] ?? '');

        // Rejeitar requisições com parametros faltando no intervalo incoerente
        if ($data === '' || $hora_inicio === '' || $hora_fim === '' || $hora_fim <= $hora_inicio) {
            echo json_encode([]);
            return;
        }

        // Consultar quais salas já estão reservados no intervalo informado
        $reservaModel = new ReservaModel();
        $salaModel = new SalaModel();
        $ocupadas = $reservaModel->salaIdsOcupadasNoHorario($data, $hora_inicio, $hora_fim);
        $todas = $reservaModel->listarTodas();

        // Filtrar: Incluir na resposta só as salas cujo o ID não está em $ocupadas
        $disponiveis = [];
        foreach ($todas as $sala) {
            if (!in_array($sala['id'], $ocupadas, true)) {
                $disponiveis[] = ['id' => $sala['id'], 'nome' => $sala['nome']];
            }
        }

        echo json_encode($disponiveis);
    }

    /**
     * Processa a criação de uma nova reserva (apenas via POST)
     */

    public function criar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . urlIndex() . '?=minhas-reeservas');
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

        if ($sala_id <= 0 || $data === '' || $hora_inicio === '' || $hora_fim === '') {
            $_SESSION['erro_reserva'] = 'Preencha sala, data e horários.';
            header('Location: ' . urlIndex() . '?c=minhas-reservas');
            exit;
        }

        // Validação da data que não pode ser no passado
        $hoje = date('y-m-d');
        if ($data < $hoje) {
            $_SERVER['erro_reserva'] = 'A data da reserva não pode ser no passado.';
            header('Location: ' . urlIndex() . '?c=minhas-reservas');
        }

        // Validação de horário.
        if ($hora_fim <= $hora_inicio) {
            $_SERVER['erro_reserva'] = 'o horário final não pode ser antes do horário de inicio.';
            header('Location: ' . urlIndex() . '?c=minhas-reservas');
        }

        $reservaModel = new ReservaModel();

        // Verifica se a sala está disponivel no horário
        if (!$reservaModel->salaDisponivel($sala_id, $data, $hora_inicio, $hora_fim)) {
            $_SESSION['erro_reserva'] = 'Esta sala já está reservada no horário escolhido. Escolha 
            outro horário.';
            header('Location: ' . urlIndex() . '?c=minhas-reservas');
            exit;
        }

        try {
            $usuario_id = $_SESSION['usuario_id'];
            $reservaModel->criar($usuario_id, $sala_id, $data, $hora_inicio, $hora_fim, $observacoes);
            unset($_SESSION['erro_reserva']);
            $_SESSION['sucesso_reserva'] = 'Reserva realizada com sucesso'; 
        } catch (PDOException $e) {
            $_SESSION['erro_reserva'] = 'Erro ao salvar a reserva. Tente novamente';
        }

        header('Location: ' . urlIndex() . '?=minhas-reservas');
        exit;
    }
}
