<?php

/**
 * Buscar reservas do usuario logado, preparar os dados para view e carregar a lista de salas
 */

class MinhasReservasController
{

    public function index(): void
    {

        // Proteção de rota, só usuário logado pode ver minhas reservas
        exigirLogin();

        // Busca apenas as reservas do usuário logado
        $reservasModel = new ReservaModel();
        $reservas = $reservasModel->listarPorUsuario($_SESSION['usuario_id']);

        $salaModel = new SalaModel();
        $salas = $salaModel->listarTodas();

        foreach ($reservas as &$reserva) {
            switch ($reserva['status']) {
                case 'confirmada':
                    $reserva['badge_texto'] = 'Confirmada';
                    $reserva['badge_classe'] = 'badge-confirmada';
                    break;
                case 'em_uso':
                    $reserva['badge_texto'] = 'Pendente';
                    $reserva['badge_classe'] = 'badge-pendente';
                    break;
                case 'cancelada':
                    $reserva['badge_texto'] = 'Cancelada';
                    $reserva['badge_classe'] = 'badge-cancelada';
                    break;
                default:
                    $reserva['badge_texto'] = $reserva['status'];
                    $reserva['badge_classe'] = '';
            }
        }

        // Data formada para dd/mm/aaaa para exibir
        $reserva['data_formatada'] = date('d/m/y', strtotime($reserva['data_reserva']));
        // Horario formatado ex: 14:00 - 16:00
        $reserva['horario_formatado'] = date('H:i', strtotime($reserva['hora_inicio'])) . '-' . 
        date('H:i', strtotime($reserva['hora_fim']));
        unset($reserva);

        $hoje = date('y-m-d');
        $agora = date('H:i:s');

        // Filtra as reservas ativas para realizar o calculo, o ativo significa que a reserva não está cancelada
        $ativas = array_filter($reservas, fn($r) => $r['status'] !== 'cancelada');

        // Ordena as ativas por data e hora (da mais antiga para mais nova)
        // Regra: Compara primeira data_reserva; se for o mesmo dia, compara hora_inicio
        usort($ativas, function ($a, $b) {
            // strcmp: negativo => $a for antes de $b | zero => iguais | positivo => $a depois $b
            $cmp = strcmp($a['data_reserva'], $b['data_reserva']);

            // Se a data já decidir a ordem usa ela, se empatar, decide pela hora de inicio
            return $cmp !== 0 ? $cmp : strcmp($a['hora_inicio'], $b['hora_inicio']);
        });

        // Percorrer as reservas em ordem e pegar a primeira que ainda não começou
        // Regra: 'ainda não comecou' se: a data é maior que hoje ou a data é hoje e a hora de inicio e maior que agora
        $proximaReserva = null;
        foreach ($ativas as $r) {
            $aindaNaoComecou = $r['data_reserva'] > $hoje || ($r['data_reserva'] === $hoje && $r['hora_inicio'] > $agora);

            if ($aindaNaoComecou) {
                $proximaReserva = $r;
                break;
            }
        }
    }
}
