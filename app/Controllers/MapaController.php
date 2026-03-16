<?php

/**
 * Responsalvel por:
 * - Buscar as Salas na model 
 * - Preparar os dados para View
 * - Incluir o header e o footer
 */
class MapaController
{


    public function index(): void
    {
        // Buscando dados no banco via Model
        $salaModel = new SalaModel();
        $salas = $salaModel->listarTodas();


        // -- Preparando os dados  para view
        // O status no banco vem como : disponivel, em_uso, manutencao
        // adicionando  em cada sala um css para o texto e um para background
        // Uso &$Sala é para alterar o proprio item do array dentro do loop. 

        foreach ($salas as &$sala) {
            switch ($sala['status']) {
                case 'disponivel':
                    $sala['badge_texto'] = 'Disponível';
                    $sala['badge_classe'] = 'badge-disponivel';
                    break;
                case 'em_uso':
                    $sala['badge_texto'] = 'Em uso';
                    $sala['badge_classe'] = 'badge-em-uso';
                    break;
                case 'manutencao':
                    $sala['badge_texto'] = 'Manutenção';
                    $sala['badge_classe'] = 'badge-manutencao';
                    break;
                default:
                    $sala['badge_texto'] = $sala['status'];
                    $sala['badge_classe'] = '';
            }
        }
        // Remove essa referencia  e evita erros 
        unset($sala);

        require INCLUDES_PATH . '/header.php';
        // Carrega o conteudo  especifico da pagina 
        require APP_PATH . '/Views/mapa.php';

        // require INCLUDES_PATH . '/footer.php';
    }
}
